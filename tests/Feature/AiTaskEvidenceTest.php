<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\AiTask;
use App\Models\AiTaskEvidence;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Tapşırıq sübut arxivi: /api/ai/tasks/{id}/evidence, panel sübut bölməsi, fayl ötürmə.
 * Lokal MySQL-ə toxunmamaq üçün sqlite :memory:, disk — fake.
 */
class AiTaskEvidenceTest extends TestCase
{
    private const TOKEN = 'test-token-ev';

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        Config::set('services.ai_tasks.token', self::TOKEN);
        Config::set('filesystems.evidence_disk', 'evidence');
        DB::purge('sqlite');
        Storage::fake('evidence');

        Schema::create('admins', function ($t) {
            $t->id();
            $t->string('name')->nullable();
            $t->string('email');
            $t->string('password');
            $t->rememberToken();
            $t->timestamps();
        });
        (require database_path('migrations/2026_12_01_150000_create_ai_agents_and_tasks_tables.php'))->up();
        (require database_path('migrations/2026_12_15_120000_create_ai_task_evidence_table.php'))->up();
    }

    private function api(): array
    {
        return ['Authorization' => 'Bearer ' . self::TOKEN, 'Accept' => 'application/json'];
    }

    private function waTask(): AiTask
    {
        $this->postJson('/api/ai/tasks', [
            'company' => 'my.adpk.edu.az', 'title' => 'Cədvəl', 'channel' => 'whatsapp',
            'received_at' => '2026-12-15T06:30:00Z', 'source_ref' => 'wa:false_123@c.us_ABC',
        ], $this->api())->assertStatus(201);

        return AiTask::first();
    }

    public function test_watcher_task_has_no_auto_evidence_and_requires_token(): void
    {
        $task = $this->waTask();
        $this->assertSame(0, AiTaskEvidence::count());
        $this->post("/api/ai/tasks/{$task->id}/evidence", ['kanal' => 'whatsapp'], ['Accept' => 'application/json'])->assertStatus(401);
    }

    public function test_voice_message_evidence_is_stored_with_sha256_and_folder(): void
    {
        $task = $this->waTask();
        $file = UploadedFile::fake()->createWithContent('ses.ogg', 'OGGDATA-123');

        $r = $this->post("/api/ai/tasks/{$task->id}/evidence", [
            'kanal' => 'whatsapp', 'hesab' => '06 07', 'gonderen' => 'Xanımqız', 'telefon' => '+994501112233',
            'chat' => 'Dərs cədvəli', 'is_group' => '1', 'mesaj_id' => 'false_123@c.us_ABC', 'mesaj_tipi' => 'ptt',
            'mesaj_vaxti' => '2026-12-14T21:30:00Z', 'metn' => '', 'file' => $file,
        ], $this->api())->assertStatus(201);

        $ev = AiTaskEvidence::first();
        // 21:30Z = 15.12 01:30 Bakı → gün qovluğu 15
        $this->assertStringStartsWith("rs-code-tasks/2026/12/15/adpk/{$task->id}/", $ev->fayl_yolu);
        $this->assertSame(hash('sha256', 'OGGDATA-123'), $ev->sha256);
        $this->assertSame('WhatsApp 06 07', $ev->kanalLabel());
        $this->assertTrue($ev->is_group);
        Storage::disk('evidence')->assertExists($ev->fayl_yolu);
        $meta = json_decode(Storage::disk('evidence')->get(dirname($ev->fayl_yolu) . '/meta.json'), true);
        $this->assertSame('Xanımqız', $meta['evidence'][0]['gonderen']);
        $this->assertSame($ev->sha256, $meta['evidence'][0]['sha256']);
        $r->assertJson(['ok' => true, 'sha256' => $ev->sha256]);

        // təkrar göndərmə — yeni yazı yaranmır; transkript sonradan
        $this->post("/api/ai/tasks/{$task->id}/evidence", ['kanal' => 'whatsapp', 'mesaj_id' => 'false_123@c.us_ABC'], $this->api())->assertOk();
        $this->assertSame(1, AiTaskEvidence::count());
        $this->patchJson("/api/ai/evidence/{$ev->id}", ['transkript' => 'Salam, cədvəli dəyiş'], $this->api())->assertOk();
        $this->assertSame('Salam, cədvəli dəyiş', $ev->fresh()->transkript);
    }

    public function test_payload_json_field_is_used_for_utf8_values(): void
    {
        $task = $this->waTask();
        $this->post("/api/ai/tasks/{$task->id}/evidence", [
            'payload' => json_encode(['kanal' => 'whatsapp', 'gonderen' => 'Şəhla Ağayeva', 'mesaj_id' => 'p1',
                'fayl_adi' => 'Məktub.pdf', 'meta' => ['kind' => 'support']], JSON_UNESCAPED_UNICODE),
            'file' => UploadedFile::fake()->createWithContent('x.pdf', 'PDF'),
        ], $this->api())->assertStatus(201);
        $ev = AiTaskEvidence::first();
        $this->assertSame('Şəhla Ağayeva', $ev->gonderen);
        $this->assertSame('Məktub.pdf', $ev->fayl_adi);
        $this->assertSame(['kind' => 'support'], $ev->meta);
        $this->assertStringEndsWith('_p1_mektub.pdf', $ev->fayl_yolu);
    }

    public function test_terminal_and_email_tasks_get_auto_evidence(): void
    {
        $this->postJson('/api/ai/tasks', [
            'company' => 'adpu.edu.az', 'title' => 'Xəbər əlavə et', 'channel' => 'email',
            'client_name' => 'Taleh', 'client_contact' => 'taleh@adpu.edu.az', 'request' => 'Məktub mətni',
            'source_ref' => 'mail:abc',
        ], $this->api())->assertStatus(201);

        $ev = AiTaskEvidence::first();
        $this->assertSame('email', $ev->kanal);
        $this->assertSame('taleh@adpu.edu.az', $ev->email);
        $this->assertNull($ev->telefon);
        $this->assertSame('Məktub mətni', $ev->metn);
        $this->assertSame('mail:abc', $ev->mesaj_id);
        $task = AiTask::first();
        Storage::disk('evidence')->assertExists(\App\Services\TaskEvidenceService::folder($task) . '/meta.json');

        // gözətçidən mətn-only sübut — 201 (meta.json faylsız da yazılır)
        $this->post("/api/ai/tasks/{$task->id}/evidence", ['kanal' => 'whatsapp', 'mesaj_id' => 'txt1', 'metn' => 'salam'], $this->api())
            ->assertStatus(201);
    }

    public function test_status_patch_does_not_touch_evidence(): void
    {
        $task = $this->waTask();
        $this->patchJson("/api/ai/tasks/{$task->id}", ['status' => 'bitdi'], $this->api())->assertOk();
        $this->assertSame(0, AiTaskEvidence::count());
    }

    public function test_admin_sees_evidence_and_downloads_file_guest_cannot(): void
    {
        $task = $this->waTask();
        $this->post("/api/ai/tasks/{$task->id}/evidence", [
            'kanal' => 'whatsapp', 'hesab' => '99 89', 'gonderen' => 'Rail', 'mesaj_id' => 'm1',
            'mesaj_tipi' => 'image', 'mesaj_vaxti' => '2026-12-15T08:00:00Z',
            'file' => UploadedFile::fake()->createWithContent('sekil.jpg', 'JPEGDATA'),
        ], $this->api())->assertStatus(201);
        $ev = AiTaskEvidence::first();

        $this->get("/admin/ai-tasks/{$task->id}/evidence")->assertRedirect('/admin/login');
        $this->get("/admin/ai-evidence/{$ev->id}/file")->assertRedirect('/admin/login');

        $admin = Admin::create(['name' => 'Rahim', 'email' => 'admin@rs-code.az', 'password' => bcrypt('x')]);
        $this->actingAs($admin)->getJson("/admin/ai-tasks/{$task->id}/evidence")
            ->assertOk()->assertJsonPath('0.kanal', 'WhatsApp 99 89')->assertJsonPath('0.gonderen', 'Rail')
            ->assertJsonPath('0.fayl.sha256', hash('sha256', 'JPEGDATA'));
        $res = $this->actingAs($admin)->get("/admin/ai-evidence/{$ev->id}/file")->assertOk();
        $this->assertSame('JPEGDATA', $res->streamedContent());

        $this->actingAs($admin)->getJson('/admin/ai-office/tasks')->assertOk()->assertJsonPath('tasks.0.evidence', 1);
    }

    public function test_company_slug_uses_client_groups_and_aliases(): void
    {
        $this->assertSame('rs-code-oz-mehsullar', \App\Services\TaskEvidenceService::companySlug('vuvaz'));
        $this->assertSame('senan-suleymanli', \App\Services\TaskEvidenceService::companySlug('affidacon'));
        $this->assertSame('corn', \App\Services\TaskEvidenceService::companySlug('mml.corn.az'));
        $this->assertSame('yeni-musteri', \App\Services\TaskEvidenceService::companySlug('Yeni Müştəri'));
    }
}
