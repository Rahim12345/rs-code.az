<?php

namespace Tests\Feature;

use App\Mail\ClientCredentialsMail;
use App\Models\Admin;
use App\Models\CredentialMailDraft;
use App\Models\CredentialMailLog;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * /admin/tools/send-credentials — gizli admin aləti.
 * Lokal MySQL-ə toxunmamaq üçün sqlite :memory: istifadə olunur.
 */
class SendCredentialsToolTest extends TestCase
{
    private const SECRET = 'S3cret-Parol-XYZ!987';

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::create('admins', function ($t) {
            $t->id();
            $t->string('name')->nullable();
            $t->string('email');
            $t->string('password');
            $t->rememberToken();
            $t->timestamps();
        });
        (require database_path('migrations/2026_12_08_000000_create_credential_mail_logs_table.php'))->up();
        (require database_path('migrations/2026_12_08_100000_create_credential_mail_drafts_table.php'))->up();
    }

    private function admin(): Admin
    {
        return Admin::create(['name' => 'Rahim', 'email' => 'admin@rs-code.az', 'password' => bcrypt('x')]);
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'recipient_email'     => 'client@example.com',
            'recipient_name'      => 'Müştəri',
            'project_name'        => 'Basic Academy ERP',
            'login_url'           => 'https://erp.example.com/login',
            'username'            => 'client@example.com',
            'credential_password' => self::SECRET,
            'note'                => 'Test qeyd',
        ], $override);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        Mail::fake();

        $this->get('/admin/tools/send-credentials')->assertRedirect('/admin/login');
        $this->post('/admin/tools/send-credentials', $this->payload())->assertRedirect('/admin/login');

        Mail::assertNothingSent();
        $this->assertSame(0, CredentialMailLog::count());
    }

    public function test_form_is_noindex_for_admin(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/tools/send-credentials')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('name="credential_password"', false)
            ->assertSee('noindex, nofollow', false);
    }

    public function test_mail_is_sent_and_password_is_not_stored(): void
    {
        Mail::fake();
        Log::spy();

        $this->actingAs($this->admin())
            ->post('/admin/tools/send-credentials', $this->payload())
            ->assertRedirect(route('admin.tools.send-credentials'))
            ->assertSessionHas('success');

        Mail::assertSent(ClientCredentialsMail::class, function (ClientCredentialsMail $mail) {
            $html = $mail->render();

            return $mail->hasTo('client@example.com')
                && $mail->hasReplyTo('info@rs-code.az')
                && $mail->hasFrom(config('mail.from.address'), 'RS Code')
                && $mail->hasSubject('Basic Academy ERP — giriş məlumatlarınız')
                && str_contains($html, self::SECRET)
                && str_contains($html, 'https://erp.example.com/login')
                && str_contains($html, 'parolu dəyişməyiniz tövsiyə olunur');
        });

        // Jurnal: parolsuz
        $this->assertSame(1, CredentialMailLog::count());
        $row = (array) DB::table('credential_mail_logs')->first();
        $this->assertSame('client@example.com', $row['recipient_email']);
        $this->assertSame('Basic Academy ERP', $row['project_name']);
        $this->assertSame('admin@rs-code.az', $row['admin_email']);
        $this->assertSame('sent', $row['status']);
        $this->assertStringNotContainsString(self::SECRET, json_encode($row, JSON_UNESCAPED_UNICODE));

        // Bütün DB-də parol yoxdur
        foreach (['admins', 'credential_mail_logs'] as $table) {
            $this->assertStringNotContainsString(self::SECRET, json_encode(DB::table($table)->get()));
        }

        // Session-da parol yoxdur
        $this->assertStringNotContainsString(self::SECRET, serialize(session()->all()));

        // Log-a heç nə yazılmadı
        Log::shouldNotHaveReceived('info');
        Log::shouldNotHaveReceived('warning');
        Log::shouldNotHaveReceived('error');
    }

    public function test_validation_error_does_not_flash_password(): void
    {
        Mail::fake();

        $this->actingAs($this->admin())
            ->from('/admin/tools/send-credentials')
            ->post('/admin/tools/send-credentials', $this->payload(['recipient_email' => 'yanlis']))
            ->assertRedirect('/admin/tools/send-credentials')
            ->assertSessionHasErrors('recipient_email');

        Mail::assertNothingSent();
        $this->assertNull(session()->getOldInput('credential_password'));
        $this->assertSame('Basic Academy ERP', session()->getOldInput('project_name'));
        $this->assertStringNotContainsString(self::SECRET, serialize(session()->all()));
    }

    public function test_send_failure_shows_error_and_keeps_password_out(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('smtp down ' . 'x'));
        $logFile = storage_path('logs/laravel.log');
        $before = File::exists($logFile) ? File::size($logFile) : 0;

        $this->actingAs($this->admin())
            ->from('/admin/tools/send-credentials')
            ->post('/admin/tools/send-credentials', $this->payload())
            ->assertRedirect('/admin/tools/send-credentials')
            ->assertSessionHas('error');

        $this->assertNull(session()->getOldInput('credential_password'));
        $this->assertStringNotContainsString(self::SECRET, serialize(session()->all()));
        $this->assertSame('failed', CredentialMailLog::first()->status);

        if (File::exists($logFile)) {
            $tail = substr(File::get($logFile), $before);
            $this->assertStringNotContainsString(self::SECRET, $tail);
        }
    }

    public function test_drafts_table_has_no_password_column(): void
    {
        $columns = Schema::getColumnListing('credential_mail_drafts');
        $this->assertNotEmpty($columns);
        foreach ($columns as $c) {
            $this->assertStringNotContainsString('pass', strtolower($c));
        }
    }

    public function test_save_draft_does_not_store_password_and_send_deletes_it(): void
    {
        Mail::fake();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/tools/send-credentials/drafts', $this->payload())
            ->assertRedirect(route('admin.tools.send-credentials'))
            ->assertSessionHas('success');

        Mail::assertNothingSent();
        $draft = CredentialMailDraft::firstOrFail();
        $this->assertSame('Basic Academy ERP', $draft->project_name);
        $this->assertSame('https://erp.example.com/login', $draft->login_url);
        $this->assertSame($admin->id, $draft->created_by);
        $this->assertStringNotContainsString(self::SECRET, json_encode(DB::table('credential_mail_drafts')->get()));
        $this->assertStringNotContainsString(self::SECRET, serialize(session()->all()));

        // «Doldur» — sahələr dolur, parol boş
        $this->actingAs($admin)
            ->get('/admin/tools/send-credentials?draft=' . $draft->id)
            ->assertOk()
            ->assertSee('value="https://erp.example.com/login"', false)
            ->assertSee('x-model="f.draft_id" value="' . $draft->id . '"', false)
            ->assertDontSee(self::SECRET);

        // Göndər — qaralama silinir
        $this->actingAs($admin)
            ->post('/admin/tools/send-credentials', $this->payload(['draft_id' => $draft->id]))
            ->assertSessionHas('success');

        Mail::assertSent(ClientCredentialsMail::class);
        $this->assertSame(0, CredentialMailDraft::count());
    }

    public function test_draft_can_be_updated_and_deleted(): void
    {
        $admin = $this->admin();
        $draft = CredentialMailDraft::create(['recipient_email' => 'a@b.az', 'project_name' => 'X']);

        $this->actingAs($admin)
            ->post('/admin/tools/send-credentials/drafts', $this->payload(['draft_id' => $draft->id, 'project_name' => 'Y']))
            ->assertRedirect();
        $this->assertSame(1, CredentialMailDraft::count());
        $this->assertSame('Y', $draft->fresh()->project_name);

        $this->actingAs($admin)
            ->delete('/admin/tools/send-credentials/drafts/' . $draft->id)
            ->assertRedirect(route('admin.tools.send-credentials'));
        $this->assertSame(0, CredentialMailDraft::count());
    }

    public function test_guest_cannot_touch_drafts(): void
    {
        $draft = CredentialMailDraft::create(['recipient_email' => 'a@b.az', 'project_name' => 'X']);

        $this->post('/admin/tools/send-credentials/drafts', $this->payload())->assertRedirect('/admin/login');
        $this->delete('/admin/tools/send-credentials/drafts/' . $draft->id)->assertRedirect('/admin/login');
        $this->assertSame(1, CredentialMailDraft::count());
    }

    public function test_offcanvas_reopens_after_validation_error_without_password(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->from('/admin/tools/send-credentials')
            ->post('/admin/tools/send-credentials', $this->payload(['login_url' => 'yanlis-link']))
            ->assertSessionHasErrors('login_url');

        $html = $this->actingAs($admin)->get('/admin/tools/send-credentials')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/credTool\(.*,\s*true\)/s', html_entity_decode($html));
        $this->assertStringContainsString('Basic Academy ERP', $html);
        $this->assertStringNotContainsString(self::SECRET, $html);
    }

    public function test_offcanvas_closed_on_plain_visit(): void
    {
        $html = $this->actingAs($this->admin())->get('/admin/tools/send-credentials')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/credTool\(.*,\s*false\)/s', html_entity_decode($html));
    }
}
