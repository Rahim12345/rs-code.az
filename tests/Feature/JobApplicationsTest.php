<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Vakansiyalar modulu: /admin/jobs və /api/ai/jobs.
 * Lokal MySQL-ə toxunmamaq üçün sqlite :memory:.
 */
class JobApplicationsTest extends TestCase
{
    private const TOKEN = 'test-token-123';

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        Config::set('services.ai_tasks.token', self::TOKEN);
        DB::purge('sqlite');

        Schema::create('admins', function ($t) {
            $t->id();
            $t->string('name')->nullable();
            $t->string('email');
            $t->string('password');
            $t->rememberToken();
            $t->timestamps();
        });
        (require database_path('migrations/2026_12_08_200000_create_job_applications_table.php'))->up();
    }

    private function api(): array
    {
        return ['Authorization' => 'Bearer ' . self::TOKEN, 'Accept' => 'application/json'];
    }

    private function job(array $over = []): array
    {
        return array_merge([
            'source'  => 'jobsearch.az',
            'url'     => 'https://jobsearch.az/vacancies/php-developer-123',
            'title'   => 'PHP Developer',
            'company' => 'Test MMC',
        ], $over);
    }

    public function test_api_requires_token(): void
    {
        $this->postJson('/api/ai/jobs', $this->job())->assertStatus(401);
        $this->postJson('/api/ai/jobs', $this->job(), ['Authorization' => 'Bearer yanlis'])->assertStatus(401);
        $this->getJson('/api/ai/jobs?url=x')->assertStatus(401);
        $this->assertSame(0, JobApplication::count());
    }

    public function test_store_creates_with_tapildi_status(): void
    {
        $this->postJson('/api/ai/jobs', $this->job(['deadline_at' => '2027-01-10']), $this->api())
            ->assertStatus(201)->assertJson(['created' => true, 'status' => 'tapildi']);

        $job = JobApplication::first();
        $this->assertSame('PHP Developer', $job->title);
        $this->assertSame('2027-01-10', $job->deadline_at->format('Y-m-d'));
    }

    public function test_store_upsert_only_fills_empty_fields_and_keeps_status(): void
    {
        $this->postJson('/api/ai/jobs', $this->job(), $this->api())->assertStatus(201);
        $job = JobApplication::first();
        $job->update(['status' => 'qaralama']);

        $this->postJson('/api/ai/jobs', $this->job([
            'url'           => 'https://jobsearch.az/vacancies/php-developer-123/',
            'title'         => 'Başqa başlıq',
            'company'       => 'Başqa MMC',
            'contact_email' => 'hr@test.az',
            'status'        => 'tapildi',
        ]), $this->api())->assertOk()->assertJson(['created' => false, 'status' => 'qaralama', 'filled' => ['contact_email']]);

        $job->refresh();
        $this->assertSame(1, JobApplication::count());
        $this->assertSame('PHP Developer', $job->title);
        $this->assertSame('Test MMC', $job->company);
        $this->assertSame('hr@test.az', $job->contact_email);
        $this->assertSame('qaralama', $job->status);

        // göndərilmiş/atlanmış yazıya toxunulmur
        $job->update(['status' => 'gonderildi']);
        $this->postJson('/api/ai/jobs', $this->job(['salary' => '2000 AZN']), $this->api())
            ->assertOk()->assertJson(['created' => false, 'status' => 'gonderildi', 'filled' => []]);
        $this->assertNull($job->fresh()->salary);
    }

    public function test_get_by_url(): void
    {
        $this->getJson('/api/ai/jobs?url=' . urlencode('https://jobsearch.az/vacancies/php-developer-123'), $this->api())
            ->assertOk()->assertJson(['exists' => false]);

        $this->postJson('/api/ai/jobs', $this->job(), $this->api());

        $this->getJson('/api/ai/jobs?url=' . urlencode('https://jobsearch.az/vacancies/php-developer-123'), $this->api())
            ->assertOk()->assertJson(['exists' => true, 'job' => ['title' => 'PHP Developer']]);

        // tarix sahələri saat qurşağı sürüşməsi olmadan Y-m-d
        $this->postJson('/api/ai/jobs', $this->job(['url' => 'https://a.az/dl', 'deadline_at' => '2027-01-31']), $this->api());
        $this->getJson('/api/ai/jobs?url=' . urlencode('https://a.az/dl'), $this->api())
            ->assertJsonPath('job.deadline_at', '2027-01-31');
    }

    public function test_patch_updates_status_and_stamps_applied_at(): void
    {
        $id = $this->postJson('/api/ai/jobs', $this->job(), $this->api())->json('id');

        $this->patchJson("/api/ai/jobs/{$id}", ['status' => 'gonderildi', 'letter' => 'Salam', 'notes' => 'qeyd'], $this->api())
            ->assertOk()->assertJson(['status' => 'gonderildi']);

        $job = JobApplication::find($id);
        $this->assertNotNull($job->applied_at);
        $this->assertSame('Salam', $job->letter);

        // köhnə yazılış uyğunluğu
        $this->patchJson("/api/ai/jobs/{$id}", ['status' => 'cavab_gəldi'], $this->api())->assertOk()->assertJson(['status' => 'cavab_geldi']);
        $this->assertNotNull($job->fresh()->response_at);

        $this->patchJson("/api/ai/jobs/{$id}", ['status' => 'yoxdur'], $this->api())->assertStatus(422);
        $this->patchJson("/api/ai/jobs/{$id}", ['url' => 'https://x.az'], $this->api())->assertStatus(422);
    }

    public function test_admin_guest_redirected(): void
    {
        $this->get('/admin/jobs')->assertRedirect('/admin/login');
    }

    public function test_admin_list_hides_expired_and_shows_them_in_tab(): void
    {
        JobApplication::create($this->job(['title' => 'Aktiv Laravel', 'url' => 'https://a.az/1', 'deadline_at' => now()->addDays(5)]));
        JobApplication::create($this->job(['title' => 'Kohne Backend', 'url' => 'https://a.az/2', 'deadline_at' => now()->subDays(2)]));
        JobApplication::create($this->job(['title' => 'Gonderilmis Full Stack', 'url' => 'https://a.az/3', 'deadline_at' => now()->subDays(2), 'status' => 'musahibe']));

        $admin = Admin::create(['name' => 'Rahim', 'email' => 'admin@rs-code.az', 'password' => bcrypt('x')]);

        $this->actingAs($admin)->get('/admin/jobs')
            ->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Aktiv Laravel')->assertSee('Gonderilmis Full Stack')->assertDontSee('Kohne Backend')
            ->assertSee('https://a.az/1', false);

        $this->actingAs($admin)->get('/admin/jobs?expired=1')
            ->assertOk()->assertSee('Kohne Backend')->assertDontSee('Aktiv Laravel');

        $this->actingAs($admin)->get('/admin/jobs?status=musahibe')
            ->assertOk()->assertSee('Gonderilmis Full Stack')->assertDontSee('Aktiv Laravel');
    }

    public function test_admin_update_status(): void
    {
        $job = JobApplication::create($this->job());
        $admin = Admin::create(['name' => 'Rahim', 'email' => 'admin@rs-code.az', 'password' => bcrypt('x')]);

        $this->actingAs($admin)->post("/admin/jobs/{$job->id}", [
            'status' => 'cavab_geldi', 'notes' => 'zəng etdilər', 'response_at' => '2026-12-09T10:00',
        ])->assertRedirect();

        $job->refresh();
        $this->assertSame('cavab_geldi', $job->status);
        $this->assertSame('zəng etdilər', $job->notes);
        $this->assertSame('2026-12-09 10:00', $job->response_at->format('Y-m-d H:i'));
        $this->assertNotNull($job->applied_at);

        $this->actingAs($admin)->post("/admin/jobs/{$job->id}/delete")->assertRedirect();
        $this->assertSame(0, JobApplication::count());
    }
}
