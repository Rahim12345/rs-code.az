@extends('back.layouts.master')
@section('title', 'Müştəriyə giriş məlumatı')
@section('breadcrumb', 'Alətlər — parol yalnız məktubla gedir, heç yerdə saxlanmır')

@php
    // Forma ilkin dəyərləri: old input (xəta sonrası) > ?draft=ID > boş. Parol HEÇ VAXT burada deyil.
    $initial = [
        'draft_id'        => (string) old('draft_id', $draft?->id ?? ''),
        'recipient_email' => (string) old('recipient_email', $draft?->recipient_email ?? ''),
        'recipient_name'  => (string) old('recipient_name', $draft?->recipient_name ?? ''),
        'project_name'    => (string) old('project_name', $draft?->project_name ?? ''),
        'login_url'       => (string) old('login_url', $draft?->login_url ?? ''),
        'username'        => (string) old('username', $draft?->username ?? ''),
        'note'            => (string) old('note', $draft?->note ?? ''),
    ];
    // Validasiya/göndərmə xətasından sonra və ya ?draft=ID ilə panel açıq gəlir
    $openOnLoad = $errors->any() || $draft || old('recipient_email') !== null;
    $draftPayload = $drafts->mapWithKeys(fn ($d) => [$d->id => [
        'draft_id'        => (string) $d->id,
        'recipient_email' => (string) $d->recipient_email,
        'recipient_name'  => (string) ($d->recipient_name ?? ''),
        'project_name'    => (string) $d->project_name,
        'login_url'       => (string) ($d->login_url ?? ''),
        'username'        => (string) ($d->username ?? ''),
        'note'            => (string) ($d->note ?? ''),
    ]]);
@endphp

@push('styles')
    <meta name="robots" content="noindex, nofollow">
    <style>
        [x-cloak] { display: none !important; }
        /* Yalnız bu səhifəyə aid (sc-) — admin layout-a toxunmur */
        .sc-wrap { max-width: 56rem; min-width: 0; display: flex; flex-direction: column; gap: 1.5rem; }
        .sc-wrap * { min-width: 0; }
        .sc-card { background: #fff; border: 1px solid #e5e7eb; border-radius: .75rem; padding: 1.5rem; }
        .sc-head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .sc-break { overflow-wrap: anywhere; word-break: break-word; }
        .sc-btn { min-height: 44px; justify-content: center; }
        .sc-count { font-size: .75rem; font-weight: 600; color: #6b7280; background: #f3f4f6; border-radius: 9999px; padding: .1rem .5rem; margin-left: .35rem; }
        .sc-list { display: flex; flex-direction: column; gap: .5rem; }
        .sc-draft { display: flex; align-items: center; justify-content: space-between; gap: .75rem;
                    border: 1px solid #e5e7eb; border-radius: .5rem; padding: .75rem 1rem; }
        .sc-draft-btns { display: flex; gap: .5rem; flex-shrink: 0; }
        .sc-log { display: grid; grid-template-columns: 7.5rem 1fr auto; gap: .25rem 1rem; align-items: baseline;
                  padding: .6rem 0; border-bottom: 1px solid #f3f4f6; font-size: .875rem; }
        .sc-log:last-child { border-bottom: 0; }
        .sc-log-meta { grid-column: 2 / 3; font-size: .75rem; color: #6b7280; }
        .sc-badge { font-size: .75rem; font-weight: 600; padding: .125rem .5rem; border-radius: 9999px; white-space: nowrap; }
        .sc-badge.ok { background: #dcfce7; color: #15803d; }
        .sc-badge.fail { background: #fee2e2; color: #b91c1c; }

        /* Offcanvas */
        .sc-backdrop { position: fixed; inset: 0; background: rgba(17,24,39,.45); z-index: 60; }
        .sc-panel { position: fixed; top: 0; right: 0; bottom: 0; width: min(520px, 100vw); background: #fff; z-index: 61;
                    display: flex; flex-direction: column; box-shadow: -12px 0 32px rgba(0,0,0,.15);
                    transform: translateX(100%); transition: transform .22s ease; }
        .sc-panel.is-open { transform: translateX(0); }
        .sc-panel-head { display: flex; align-items: center; justify-content: space-between; gap: .75rem;
                         padding: 1rem 1.25rem; border-bottom: 1px solid #e5e7eb; }
        .sc-panel-body { flex: 1; overflow-y: auto; padding: 1.25rem; -webkit-overflow-scrolling: touch; }
        .sc-panel-foot { border-top: 1px solid #e5e7eb; padding: .875rem 1.25rem; display: flex; gap: .5rem; justify-content: flex-end;
                         padding-bottom: max(.875rem, env(safe-area-inset-bottom)); background: #fff; }
        .sc-x { width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border: 0; background: transparent;
                border-radius: .5rem; color: #6b7280; cursor: pointer; font-size: 1.1rem; }
        .sc-x:hover { background: #f3f4f6; color: #111827; }
        .sc-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .sc-pass { position: relative; }
        .sc-pass input { padding-right: 3.25rem; }
        .sc-eye { position: absolute; right: 2px; top: 50%; transform: translateY(-50%);
                  width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;
                  color: #9ca3af; border-radius: .5rem; background: transparent; border: 0; cursor: pointer; }
        .sc-eye:hover, .sc-eye:focus-visible { color: #374151; background: #f3f4f6; outline: none; }
        body.sc-lock { overflow: hidden; }

        @media (max-width: 640px) {
            .sc-wrap { gap: 1rem; }
            .sc-card { padding: 1rem; border-radius: .625rem; }
            .sc-hint { font-size: .8rem !important; line-height: 1.4; }
            .sc-head .sc-btn { padding-left: .9rem; padding-right: .9rem; }
            .sc-draft { flex-direction: column; align-items: stretch; padding: .875rem; }
            .sc-draft-btns { display: grid; grid-template-columns: 2fr 1fr; }
            .sc-draft-btns form { display: contents; }
            .sc-draft-btns .sc-btn { width: 100%; font-size: .95rem; }
            .sc-log { grid-template-columns: 1fr auto; padding: .75rem 0; }
            .sc-log-time { grid-column: 1 / 2; grid-row: 1; font-size: .75rem; color: #6b7280; }
            .sc-log-who { grid-column: 1 / -1; grid-row: 2; }
            .sc-log .sc-badge { grid-column: 2 / 3; grid-row: 1; justify-self: end; }
            .sc-log-meta { grid-column: 1 / -1; }
            /* Mobil: panel tam ekran */
            .sc-panel { width: 100vw; box-shadow: none; }
            .sc-row { grid-template-columns: 1fr; }
            .sc-panel .admin-input { font-size: 16px; min-height: 46px; } /* iOS zoom olmasın */
            .sc-panel .admin-label { font-size: .9rem; }
            .sc-panel-body { padding: 1rem; }
            .sc-panel-foot { flex-direction: column-reverse; padding-left: 1rem; padding-right: 1rem; }
            .sc-panel-foot .sc-btn { width: 100%; font-size: .95rem; }
        }
    </style>
@endpush

@section('content')
<div class="sc-wrap"
     x-data="credTool(@js($initial), @js($draftPayload), @js($openOnLoad))"
     @keydown.escape.window="close()">

    {{-- Qaralamalar --}}
    <div class="sc-card">
        <div class="sc-head mb-1">
            <h2 class="text-base font-semibold text-gray-900">Qaralamalar<span class="sc-count">{{ $drafts->count() }}</span></h2>
            <button type="button" class="btn-primary sc-btn" @click="openNew()">
                <i class="fa fa-plus"></i> Yeni
            </button>
        </div>
        <p class="sc-hint text-xs text-gray-400 mb-4">Parolsuz saxlanır. «Göndər» paneli açır — sahələr dolu gəlir, parolu özünüz yazırsınız.</p>

        @if($drafts->isEmpty())
            <p class="text-sm text-gray-500">Qaralama yoxdur. «Yeni» ilə başlayın.</p>
        @else
            <div class="sc-list">
                @foreach($drafts as $d)
                    <div class="sc-draft">
                        <div class="text-sm">
                            <div class="font-semibold text-gray-900 sc-break">{{ $d->project_name }}</div>
                            <div class="text-gray-500 text-xs sc-break mt-0.5">
                                {{ $d->recipient_email }}@if($d->recipient_name) ({{ $d->recipient_name }})@endif
                            </div>
                            @if($d->username || $d->login_url)
                                <div class="text-gray-400 text-xs sc-break mt-0.5">
                                    @if($d->username)istifadəçi: {{ $d->username }}@endif
                                    @if($d->username && $d->login_url) · @endif
                                    @if($d->login_url){{ $d->login_url }}@endif
                                </div>
                            @endif
                        </div>
                        <div class="sc-draft-btns">
                            <a href="{{ route('admin.tools.send-credentials', ['draft' => $d->id]) }}"
                               @click.prevent="openDraft({{ $d->id }})"
                               class="btn-primary btn-sm sc-btn"><i class="fa fa-paper-plane"></i> Göndər</a>
                            <form action="{{ route('admin.tools.send-credentials.draft.delete', $d->id) }}" method="POST"
                                  onsubmit="return confirm('Qaralama silinsin?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-outline btn-sm sc-btn text-red-600">Sil</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Göndərilmiş jurnal --}}
    <div class="sc-card">
        <h2 class="text-base font-semibold text-gray-900 mb-1">Göndərilənlər<span class="sc-count">{{ $logs->count() }}</span></h2>
        <p class="sc-hint text-xs text-gray-400 mb-3">Yalnız kimə, layihə, vaxt və göndərən admin saxlanır — parol, istifadəçi adı və link yox.</p>

        @if($logs->isEmpty())
            <p class="text-sm text-gray-500">Hələ göndərmə olmayıb.</p>
        @else
            <div>
                @foreach($logs as $log)
                    <div class="sc-log">
                        <span class="sc-log-time text-gray-500">{{ $log->created_at?->format('d.m.Y H:i') }}</span>
                        <span class="sc-log-who sc-break">
                            <span class="font-medium text-gray-900">{{ $log->project_name }}</span>
                            <span class="text-gray-500"> — {{ $log->recipient_email }}@if($log->recipient_name) ({{ $log->recipient_name }})@endif</span>
                        </span>
                        @if($log->status === 'sent')
                            <span class="sc-badge ok">göndərildi</span>
                        @else
                            <span class="sc-badge fail">xəta</span>
                        @endif
                        @if($log->admin_email)
                            <span class="sc-log-meta sc-break">admin: {{ $log->admin_email }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Offcanvas: forma --}}
    <div class="sc-backdrop" x-show="open" x-cloak x-transition.opacity @click="close()"></div>
    <aside class="sc-panel" :class="slid && 'is-open'" x-cloak x-show="open || closing"
           role="dialog" aria-modal="true" aria-labelledby="sc-panel-title">
        <form action="{{ route('admin.tools.send-credentials.send') }}" method="POST" autocomplete="off"
              style="display:flex;flex-direction:column;height:100%">
            @csrf
            <input type="hidden" name="draft_id" x-model="f.draft_id" value="{{ $initial['draft_id'] }}">

            <div class="sc-panel-head">
                <div>
                    <h2 id="sc-panel-title" class="text-base font-semibold text-gray-900"
                        x-text="f.draft_id ? 'Qaralamadan göndər' : 'Yeni giriş məlumatı'">Giriş məlumatı göndər</h2>
                    <p class="text-xs text-gray-400">Göndərən «RS Code», cavab ünvanı info@rs-code.az</p>
                </div>
                <button type="button" class="sc-x" @click="close()" aria-label="Bağla"><i class="fa fa-xmark"></i></button>
            </div>

            <div class="sc-panel-body space-y-4">
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <p class="mt-2 text-xs">Təhlükəsizlik üçün parol sahəsi təmizləndi — yenidən yazın.</p>
                    </div>
                @endif

                <div class="sc-row">
                    <div>
                        <label class="admin-label" for="recipient_email">Alıcının e-poçtu <span class="text-red-500">*</span></label>
                        <input type="email" id="recipient_email" name="recipient_email" required maxlength="255" inputmode="email"
                               x-model="f.recipient_email" value="{{ $initial['recipient_email'] }}" class="admin-input" placeholder="musteri@example.com">
                    </div>
                    <div>
                        <label class="admin-label" for="recipient_name">Alıcının adı</label>
                        <input type="text" id="recipient_name" name="recipient_name" maxlength="255"
                               x-model="f.recipient_name" value="{{ $initial['recipient_name'] }}" class="admin-input" placeholder="Ad Soyad">
                    </div>
                </div>

                <div>
                    <label class="admin-label" for="project_name">Layihə adı <span class="text-red-500">*</span></label>
                    <input type="text" id="project_name" name="project_name" required maxlength="255"
                           x-model="f.project_name" value="{{ $initial['project_name'] }}" class="admin-input" placeholder="Basic Academy ERP">
                </div>

                <div>
                    <label class="admin-label" for="login_url">Giriş linki <span class="text-red-500">*</span></label>
                    <input type="url" id="login_url" name="login_url" required maxlength="500" inputmode="url"
                           x-model="f.login_url" value="{{ $initial['login_url'] }}" class="admin-input" placeholder="https://erp.example.com/login">
                </div>

                <div class="sc-row">
                    <div>
                        <label class="admin-label" for="username">İstifadəçi adı / e-poçt <span class="text-red-500">*</span></label>
                        <input type="text" id="username" name="username" required maxlength="255" autocapitalize="none"
                               x-model="f.username" value="{{ $initial['username'] }}" class="admin-input" autocomplete="off">
                    </div>
                    <div>
                        <label class="admin-label" for="credential_password">Yeni parol <span class="text-red-500">*</span></label>
                        <div class="sc-pass">
                            {{-- Parol x-model-ə bağlı deyil və heç vaxt value ilə doldurulmur --}}
                            <input :type="showPass ? 'text' : 'password'" type="password" id="credential_password" x-ref="pass"
                                   name="credential_password" required maxlength="255" autocapitalize="none"
                                   class="admin-input font-mono" autocomplete="new-password">
                            <button type="button" @click="showPass = !showPass" class="sc-eye"
                                    :aria-label="showPass ? 'Parolu gizlət' : 'Parolu göstər'" aria-label="Parolu göstər">
                                <i class="fa" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="admin-label" for="note">Əlavə qeyd</label>
                    <textarea id="note" name="note" rows="3" maxlength="2000" class="admin-input" x-model="f.note"
                              placeholder="İstəyə görə — məktubda parolun altında göstərilir">{{ $initial['note'] }}</textarea>
                </div>

                <p class="sc-hint text-xs text-gray-400">Məktubda «ilk girişdən sonra parolu dəyişməyiniz tövsiyə olunur» qeydi avtomatik olur. Uğurla göndəriləndə qaralama silinir.</p>
            </div>

            <div class="sc-panel-foot">
                <button type="submit" class="btn-outline sc-btn" formnovalidate
                        formaction="{{ route('admin.tools.send-credentials.draft') }}" title="Parol saxlanmır">
                    <i class="fa fa-save"></i> Qaralama kimi saxla
                </button>
                <button type="submit" class="btn-primary sc-btn"
                        @click="if (!confirm('Giriş məlumatı ' + (f.recipient_email || 'alıcıya') + ' ünvanına göndərilsin?')) $event.preventDefault()">
                    <i class="fa fa-paper-plane"></i> Göndər
                </button>
            </div>
        </form>
    </aside>
</div>
@endsection

@push('scripts')
<script>
    function credTool(initial, drafts, openOnLoad) {
        const empty = { draft_id: '', recipient_email: '', recipient_name: '', project_name: '', login_url: '', username: '', note: '' };
        return {
            f: Object.assign({}, empty, initial),
            open: false,
            closing: false,
            slid: false,
            showPass: false,
            init() {
                if (openOnLoad) this.$nextTick(() => this.show());
                this.$watch('open', v => document.body.classList.toggle('sc-lock', v));
            },
            show() {
                this.closing = false;
                this.open = true;
                requestAnimationFrame(() => requestAnimationFrame(() => { this.slid = true; }));
                this.$nextTick(() => {
                    const target = this.f.recipient_email ? this.$refs.pass : document.getElementById('recipient_email');
                    target && target.focus({ preventScroll: true });
                });
            },
            resetPass() { if (this.$refs.pass) this.$refs.pass.value = ''; this.showPass = false; },
            openNew() { this.f = Object.assign({}, empty); this.resetPass(); this.show(); },
            openDraft(id) {
                if (!drafts[id]) return;
                this.f = Object.assign({}, empty, drafts[id]);
                this.resetPass();
                this.show();
            },
            close() {
                if (!this.open) return;
                this.open = false;
                this.slid = false;
                this.closing = true;
                this.resetPass();
                setTimeout(() => { this.closing = false; }, 230);
            },
        };
    }
</script>
@endpush
