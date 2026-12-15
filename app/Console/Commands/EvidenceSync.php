<?php

namespace App\Console\Commands;

use App\Models\AiTask;
use App\Models\AiTaskEvidence;
use App\Services\TaskEvidenceService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Sübut fayllarını bir diskdən digərinə köçürür (məs. lokal "evidence" → "r2"), sha256 yoxlaması ilə.
 * Mənbə fayl silinmir. meta.json yeni diskdə yenidən yazılır.
 */
class EvidenceSync extends Command
{
    protected $signature = 'ai:evidence-sync {to=r2 : hədəf disk} {--dry : yalnız siyahı}';

    protected $description = 'AI tapşırıq sübut fayllarını hədəf diskə (R2) köçür';

    public function handle(): int
    {
        $to = (string) $this->argument('to');
        $rows = AiTaskEvidence::whereNotNull('fayl_yolu')->where('disk', '!=', $to)->get();
        $this->info("Köçürüləcək: {$rows->count()} fayl → {$to}");
        $ok = 0;
        $fail = 0;
        $tasks = [];

        foreach ($rows as $e) {
            if ($this->option('dry')) {
                $this->line("{$e->disk}:{$e->fayl_yolu}");
                continue;
            }
            try {
                $src = Storage::disk($e->disk);
                $stream = $src->readStream($e->fayl_yolu);
                Storage::disk($to)->writeStream($e->fayl_yolu, $stream);
                if (is_resource($stream)) {
                    fclose($stream);
                }
                $hash = hash('sha256', Storage::disk($to)->get($e->fayl_yolu));
                if ($e->sha256 && $hash !== $e->sha256) {
                    throw new \RuntimeException('sha256 uyğun gəlmir');
                }
                $e->update(['disk' => $to]);
                $tasks[$e->task_id] = true;
                $ok++;
            } catch (\Throwable $ex) {
                $fail++;
                $this->error("#{$e->id} {$e->fayl_yolu}: {$ex->getMessage()}");
            }
        }

        if (!$this->option('dry') && config('filesystems.evidence_disk') === $to) {
            $svc = app(TaskEvidenceService::class);
            AiTask::whereIn('id', array_keys($tasks))->get()->each(fn ($t) => $svc->writeMeta($t));
        }

        $this->info("Hazır: {$ok}, xəta: {$fail}");
        return $fail ? self::FAILURE : self::SUCCESS;
    }
}
