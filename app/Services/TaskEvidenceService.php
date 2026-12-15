<?php

namespace App\Services;

use App\Models\AiTask;
use App\Models\AiTaskEvidence;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Tapşırıq sübut arxivi.
 * Fayllar: rs-code-tasks/{YYYY}/{MM}/{DD}/{şirkət-slug}/{task-id}/ (orijinal fayl + meta.json).
 * Gün — mesajın orijinal tarixi (Bakı vaxtı); yoxdursa tapşırığın gəliş vaxtı.
 * Disk: EVIDENCE_DISK (R2 açarı qoyulana qədər lokal "evidence" diski; sonra "r2" + ai:evidence-sync).
 */
class TaskEvidenceService
{
    public const ROOT = 'rs-code-tasks';

    public static function disk(): string
    {
        return (string) config('filesystems.evidence_disk', 'evidence');
    }

    /** Layihə adı → şirkət (config/ai_clients.php, köhnə adlar daxil) → slug */
    public static function companySlug(?string $company): string
    {
        $company = (string) $company;
        $aliases = config('ai_clients._aliases', []);
        foreach ($aliases as $main => $olds) {
            if (in_array($company, $olds, true)) {
                $company = $main;
                break;
            }
        }
        foreach (collect(config('ai_clients', []))->except('_aliases') as $client => $projects) {
            if ($company === $client || in_array($company, $projects, true)) {
                return Str::slug($client) ?: 'diger';
            }
        }
        return Str::slug($company) ?: 'diger';
    }

    public static function folder(AiTask $task, $at = null): string
    {
        $at = \Illuminate\Support\Carbon::parse($at ?? $task->received_at ?? $task->created_at ?? now())
            ->setTimezone(config('app.timezone'));
        return sprintf('%s/%s/%s/%s/%s/%d', self::ROOT, $at->format('Y'), $at->format('m'), $at->format('d'),
            self::companySlug($task->company), $task->id);
    }

    /**
     * Sübut yaz (eyni task + mesaj_id təkrar gəlsə, mövcud yazı qaytarılır — fayl yenidən yazılmır).
     */
    public function record(AiTask $task, array $data, ?UploadedFile $file = null): AiTaskEvidence
    {
        if (!empty($data['mesaj_id'])) {
            $old = AiTaskEvidence::where('task_id', $task->id)->where('mesaj_id', $data['mesaj_id'])->first();
            if ($old) {
                if (!empty($data['transkript']) && !$old->transkript) {
                    $old->update(['transkript' => $data['transkript']]);
                }
                if ($file && !$old->fayl_yolu) {
                    $old->update($this->storeFile($task, $old->mesaj_id, $file, $old->mesaj_vaxti));
                    $this->writeMeta($task);
                }
                return $old;
            }
        }

        $row = array_merge($data, ['task_id' => $task->id]);
        if ($file) {
            $row = array_merge($row, $this->storeFile($task, $data['mesaj_id'] ?? null, $file, $data['mesaj_vaxti'] ?? null, $data['fayl_adi'] ?? null));
        }
        try {
            $ev = AiTaskEvidence::create($row);
        } catch (\Throwable $e) {
            if (!empty($row['fayl_yolu'])) {
                Storage::disk($row['disk'])->delete($row['fayl_yolu']);   // yazısız fayl qalmasın
            }
            throw $e;
        }
        $this->writeMeta($task);

        return $ev;
    }

    /** Tapşırıq API/panel ilə yaradılanda (gözətçi fayl göndərmirsə) mənbə məlumatından sübut */
    public function fromTask(AiTask $task, string $kanal): AiTaskEvidence
    {
        $contact = (string) $task->client_contact;
        $isEmail = str_contains($contact, '@');

        return $this->record($task, [
            'kanal'       => $kanal,
            'gonderen'    => $task->client_name,
            'email'       => $isEmail ? $contact : null,
            'telefon'     => !$isEmail && $contact !== '' ? $contact : null,
            'mesaj_id'    => $task->source_ref ?: 'task:' . $task->id,
            'mesaj_tipi'  => 'chat',
            'mesaj_vaxti' => $task->received_at,
            'metn'        => $task->request ?: $task->title,
            'meta'        => ['title' => $task->title, 'company' => $task->company, 'channel' => $task->channel],
        ]);
    }

    private function storeFile(AiTask $task, ?string $mesajId, UploadedFile $file, $at = null, ?string $origName = null): array
    {
        $orig = $origName ?: ($file->getClientOriginalName() ?: ('fayl.' . ($file->extension() ?: 'bin')));
        $ext  = strtolower(pathinfo($orig, PATHINFO_EXTENSION) ?: ($file->extension() ?: 'bin'));
        $base = Str::slug(pathinfo($orig, PATHINFO_FILENAME)) ?: 'fayl';
        $tag  = $mesajId ? substr(preg_replace('/[^A-Za-z0-9]/', '', $mesajId), -12) : Str::random(8);
        $name = now()->format('Ymd-His') . '_' . $tag . '_' . Str::limit($base, 60, '') . '.' . $ext;

        $path = Storage::disk(self::disk())->putFileAs(self::folder($task, $at), $file, $name);

        return [
            'disk'      => self::disk(),
            'fayl_yolu' => $path,
            'fayl_adi'  => $orig,
            'mime'      => $file->getClientMimeType() ?: $file->getMimeType(),
            'olcu'      => $file->getSize(),
            'sha256'    => hash_file('sha256', $file->getRealPath()),
        ];
    }

    /** meta.json — tapşırığın və bütün sübutlarının sənədi; tapşırığın faylı olan hər gün qovluğuna yazılır */
    public function writeMeta(AiTask $task): void
    {
        $rows = AiTaskEvidence::where('task_id', $task->id)->orderBy('id')->get();
        $meta = [
            'task' => [
                'id'          => $task->id,
                'company'     => $task->company,
                'company_dir' => self::companySlug($task->company),
                'title'       => $task->title,
                'client_name' => $task->client_name,
                'contact'     => $task->client_contact,
                'channel'     => $task->channel,
                'source_ref'  => $task->source_ref,
                'received_at' => optional($task->received_at)->toIso8601String(),
            ],
            'evidence' => $rows->map(fn (AiTaskEvidence $e) => [
                    'id'          => $e->id,
                    'kanal'       => $e->kanalLabel(),
                    'gonderen'    => $e->gonderen,
                    'telefon'     => $e->telefon,
                    'email'       => $e->email,
                    'chat'        => $e->chat,
                    'is_group'    => $e->is_group,
                    'mesaj_id'    => $e->mesaj_id,
                    'mesaj_tipi'  => $e->mesaj_tipi,
                    'mesaj_vaxti' => optional($e->mesaj_vaxti)->toIso8601String(),
                    'metn'        => $e->metn,
                    'transkript'  => $e->transkript,
                    'fayl'        => $e->fayl_yolu ? basename($e->fayl_yolu) : null,
                    'fayl_adi'    => $e->fayl_adi,
                    'mime'        => $e->mime,
                    'olcu'        => $e->olcu,
                    'sha256'      => $e->sha256,
                    'yazilib'     => $e->created_at->toIso8601String(),
                ])->all(),
            'yenilenib' => now()->toIso8601String(),
        ];

        $json = json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $dirs = $rows->toBase()->filter(fn ($e) => $e->fayl_yolu)->map(fn ($e) => dirname($e->fayl_yolu))
            ->push(self::folder($task, $rows->first()?->mesaj_vaxti))->unique();
        foreach ($dirs as $dir) {
            Storage::disk(self::disk())->put($dir . '/meta.json', $json);
        }
    }
}
