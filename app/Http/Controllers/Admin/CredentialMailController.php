<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ClientCredentialsMail;
use App\Models\CredentialMailDraft;
use App\Models\CredentialMailLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Gizli admin aləti: müştəriyə layihə giriş məlumatını rs-code-un mail
 * konfiqurasiyası ilə göndərir. Parol heç yerdə saxlanmır (DB, log, session).
 */
class CredentialMailController extends Controller
{
    /** Formadakı parol sahəsinin adı — bootstrap/app.php-də dontFlash-dadır. */
    public const PASSWORD_FIELD = 'credential_password';

    public function index(Request $request)
    {
        $logs   = CredentialMailLog::latest()->limit(20)->get();
        $drafts = CredentialMailDraft::latest()->get();
        // «Doldur» — ?draft=ID formanı qaralama sahələri ilə doldurur (parol boş qalır)
        $draft  = $request->filled('draft') ? CredentialMailDraft::find((int) $request->query('draft')) : null;

        return response()
            ->view('back.tools.send-credentials', compact('logs', 'drafts', 'draft'))
            ->header('X-Robots-Tag', 'noindex, nofollow')
            ->header('Cache-Control', 'no-store, private');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'recipient_email'     => ['required', 'email', 'max:255'],
            'recipient_name'      => ['nullable', 'string', 'max:255'],
            'project_name'        => ['required', 'string', 'max:255'],
            'login_url'           => ['required', 'url', 'max:500'],
            'username'            => ['required', 'string', 'max:255'],
            self::PASSWORD_FIELD  => ['required', 'string', 'max:255'],
            'note'                => ['nullable', 'string', 'max:2000'],
            'draft_id'            => ['nullable', 'integer'],
        ]);

        $safeInput = $request->except(self::PASSWORD_FIELD, '_token');

        // log/array mailer məktubu (parolla birlikdə) fayla/yaddaşa yazardı — real göndərmə deyil
        $mailer = (string) config('mail.default');
        if (in_array($mailer, ['log', 'array'], true) && ! app()->runningUnitTests()) {
            return back()->withInput($safeInput)
                ->with('error', "Mail konfiqurasiyası «{$mailer}» — real göndərmə mümkün deyil, məktub göndərilmədi.");
        }

        $admin = Auth::user();
        $log = [
            'admin_id'        => $admin?->id,
            'admin_email'     => $admin?->email,
            'recipient_email' => $data['recipient_email'],
            'recipient_name'  => $data['recipient_name'] ?? null,
            'project_name'    => $data['project_name'],
        ];

        try {
            Mail::to($data['recipient_email'], $data['recipient_name'] ?? null)->send(new ClientCredentialsMail(
                projectName: $data['project_name'],
                loginUrl: $data['login_url'],
                username: $data['username'],
                password: $data[self::PASSWORD_FIELD],
                recipientName: $data['recipient_name'] ?? null,
                note: $data['note'] ?? null,
            ));
        } catch (Throwable $e) {
            CredentialMailLog::create($log + ['status' => 'failed']);
            // Yalnız xəta sinfi — məktub məzmunu/parol log-a düşməsin
            Log::warning('Credential mail failed', ['error' => get_class($e), 'to' => $data['recipient_email']]);

            return back()->withInput($safeInput)
                ->with('error', 'Məktub göndərilmədi: mail serveri xəta qaytardı (' . class_basename($e) . '). Bir az sonra yenidən yoxlayın.');
        }

        CredentialMailLog::create($log + ['status' => 'sent']);

        // Uğurla göndərilən qaralama avtomatik silinir
        if (! empty($data['draft_id'])) {
            CredentialMailDraft::whereKey($data['draft_id'])->delete();
        }

        return redirect()->route('admin.tools.send-credentials')
            ->with('success', "Giriş məlumatı göndərildi: {$data['recipient_email']} ({$data['project_name']}).");
    }

    /**
     * Qaralama kimi saxla — parol sahəsi QƏSDƏN oxunmur və saxlanmır.
     */
    public function saveDraft(Request $request)
    {
        $data = $request->validate([
            'recipient_email' => ['required', 'email', 'max:255'],
            'recipient_name'  => ['nullable', 'string', 'max:255'],
            'project_name'    => ['required', 'string', 'max:255'],
            'login_url'       => ['nullable', 'url', 'max:500'],
            'username'        => ['nullable', 'string', 'max:255'],
            'note'            => ['nullable', 'string', 'max:2000'],
            'draft_id'        => ['nullable', 'integer'],
        ]);

        $fields = collect($data)->only([
            'recipient_email', 'recipient_name', 'project_name', 'login_url', 'username', 'note',
        ])->all();

        $draft = ! empty($data['draft_id']) ? CredentialMailDraft::find($data['draft_id']) : null;
        if ($draft) {
            $draft->update($fields);
        } else {
            $draft = CredentialMailDraft::create($fields + ['created_by' => Auth::id()]);
        }

        return redirect()->route('admin.tools.send-credentials')
            ->with('success', "Qaralama saxlanıldı: {$draft->recipient_email} ({$draft->project_name}). Parol saxlanmadı.");
    }

    public function destroyDraft(int $id)
    {
        CredentialMailDraft::whereKey($id)->delete();

        return redirect()->route('admin.tools.send-credentials')->with('success', 'Qaralama silindi.');
    }
}
