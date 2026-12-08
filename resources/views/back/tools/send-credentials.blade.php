@extends('back.layouts.master')
@section('title', 'Müştəriyə giriş məlumatı')
@section('breadcrumb', 'Alətlər — parol yalnız məktubla gedir, heç yerdə saxlanmır')

@push('styles')
    <meta name="robots" content="noindex, nofollow">
    <style>
        /* Yalnız bu səhifəyə aid (sc-) — admin layout-a toxunmur */
        .sc-wrap { max-width: 48rem; min-width: 0; display: flex; flex-direction: column; gap: 2rem; }
        .sc-wrap * { min-width: 0; }
        .sc-card { background: #fff; border: 1px solid #e5e7eb; border-radius: .75rem; padding: 1.5rem; }
        .sc-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .sc-break { overflow-wrap: anywhere; word-break: break-word; }
        .sc-btn { min-height: 44px; justify-content: center; }
        .sc-pass { position: relative; }
        .sc-pass input { padding-right: 3.25rem; }
        .sc-eye { position: absolute; right: 2px; top: 50%; transform: translateY(-50%);
                  width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;
                  color: #9ca3af; border-radius: .5rem; background: transparent; border: 0; cursor: pointer; }
        .sc-eye:hover, .sc-eye:focus-visible { color: #374151; background: #f3f4f6; outline: none; }
        .sc-actions { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding-top: .5rem; }
        .sc-actions-btns { display: flex; gap: .5rem; flex-shrink: 0; }
        .sc-draft { display: flex; align-items: center; justify-content: space-between; gap: .75rem;
                    border: 1px solid #e5e7eb; border-radius: .5rem; padding: .75rem 1rem; }
        .sc-draft.is-active { background: #eef2ff; border-color: #c7d2fe; }
        .sc-draft-btns { display: flex; gap: .5rem; flex-shrink: 0; }
        .sc-list { display: flex; flex-direction: column; gap: .5rem; }
        .sc-log { display: grid; grid-template-columns: 7.5rem 1fr auto; gap: .25rem 1rem; align-items: baseline;
                  padding: .6rem 0; border-bottom: 1px solid #f3f4f6; font-size: .875rem; }
        .sc-log-meta { grid-column: 2 / 3; font-size: .75rem; color: #6b7280; }
        .sc-badge { font-size: .75rem; font-weight: 600; padding: .125rem .5rem; border-radius: 9999px; white-space: nowrap; }
        .sc-badge.ok { background: #dcfce7; color: #15803d; }
        .sc-badge.fail { background: #fee2e2; color: #b91c1c; }

        @media (max-width: 640px) {
            .sc-wrap { gap: 1rem; }
            .sc-card { padding: 1rem; border-radius: .625rem; }
            .sc-row { grid-template-columns: 1fr; }
            .sc-wrap .admin-input { font-size: 16px; min-height: 46px; } /* iOS zoom olmasın */
            .sc-wrap .admin-label { font-size: .9rem; }
            .sc-hint { font-size: .8rem !important; line-height: 1.4; }
            .sc-actions { flex-direction: column; align-items: stretch; }
            .sc-actions-btns { flex-direction: column-reverse; width: 100%; }
            .sc-actions-btns .sc-btn, .sc-draft-btns .sc-btn { width: 100%; font-size: .95rem; }
            .sc-draft { flex-direction: column; align-items: stretch; padding: .875rem; }
            .sc-draft-btns { display: grid; grid-template-columns: 1fr 1fr; }
            .sc-draft-btns form { display: contents; }
            .sc-log { grid-template-columns: 1fr auto; padding: .75rem 0; }
            .sc-log-time { grid-column: 1 / 2; grid-row: 1; font-size: .75rem; color: #6b7280; }
            .sc-log-who { grid-column: 1 / -1; grid-row: 2; }
            .sc-log .sc-badge { grid-column: 2 / 3; grid-row: 1; justify-self: end; }
            .sc-log-meta { grid-column: 1 / -1; }
        }
    </style>
@endpush

@section('content')
<div class="sc-wrap">

    <div class="sc-card">
        <h2 class="text-base font-semibold text-gray-900 mb-1">Qaralamalar</h2>
        <p class="sc-hint text-xs text-gray-400 mb-4">Parolsuz saxlanır. «Doldur» formanı doldurur — parolu özünüz yazırsınız.</p>
        @if($drafts->isEmpty())
            <p class="text-sm text-gray-500">Qaralama yoxdur.</p>
        @else
            <div class="sc-list">
                @foreach($drafts as $d)
                    <div class="sc-draft {{ $draft && $draft->id === $d->id ? 'is-active' : '' }}">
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
                            <a href="{{ route('admin.tools.send-credentials', ['draft' => $d->id]) }}" class="btn-primary btn-sm sc-btn">Doldur</a>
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

    <div class="sc-card">
        <div class="mb-5">
            <h2 class="text-base font-semibold text-gray-900">Müştəriyə giriş məlumatı göndər</h2>
            <p class="sc-hint text-xs text-gray-400 mt-0.5">rs-code.az mail konfiqurasiyası ilə göndərilir. Göndərən: «RS Code», cavab ünvanı: info@rs-code.az. Parol DB-yə, log-a və sessiyaya yazılmır.</p>
        </div>

        @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <p class="mt-2 text-xs">Təhlükəsizlik üçün parol sahəsi təmizləndi — yenidən yazın.</p>
            </div>
        @endif

        <form action="{{ route('admin.tools.send-credentials.send') }}" method="POST" autocomplete="off" class="space-y-4">
            @csrf
            <input type="hidden" name="draft_id" value="{{ old('draft_id', $draft?->id) }}">

            @if($draft)
                <div class="bg-indigo-50 border border-indigo-200 text-indigo-700 px-4 py-2 rounded-lg text-xs sc-hint">
                    Qaralama #{{ $draft->id }} yükləndi — parolu yazıb «Göndər» basın. Uğurla göndəriləndə qaralama avtomatik silinir.
                    <a href="{{ route('admin.tools.send-credentials') }}" class="underline ml-1">Təmizlə</a>
                </div>
            @endif

            <div class="sc-row">
                <div>
                    <label class="admin-label" for="recipient_email">Alıcının e-poçtu <span class="text-red-500">*</span></label>
                    <input type="email" id="recipient_email" name="recipient_email" required maxlength="255" inputmode="email"
                           value="{{ old('recipient_email', $draft?->recipient_email) }}" class="admin-input" placeholder="musteri@example.com">
                </div>
                <div>
                    <label class="admin-label" for="recipient_name">Alıcının adı</label>
                    <input type="text" id="recipient_name" name="recipient_name" maxlength="255"
                           value="{{ old('recipient_name', $draft?->recipient_name) }}" class="admin-input" placeholder="Ad Soyad">
                </div>
            </div>

            <div>
                <label class="admin-label" for="project_name">Layihə adı <span class="text-red-500">*</span></label>
                <input type="text" id="project_name" name="project_name" required maxlength="255"
                       value="{{ old('project_name', $draft?->project_name) }}" class="admin-input" placeholder="Basic Academy ERP">
            </div>

            <div>
                <label class="admin-label" for="login_url">Giriş linki <span class="text-red-500">*</span></label>
                <input type="url" id="login_url" name="login_url" required maxlength="500" inputmode="url"
                       value="{{ old('login_url', $draft?->login_url) }}" class="admin-input" placeholder="https://erp.example.com/login">
            </div>

            <div class="sc-row">
                <div>
                    <label class="admin-label" for="username">İstifadəçi adı / e-poçt <span class="text-red-500">*</span></label>
                    <input type="text" id="username" name="username" required maxlength="255" autocapitalize="none"
                           value="{{ old('username', $draft?->username) }}" class="admin-input" autocomplete="off">
                </div>
                <div x-data="{ show: false }">
                    <label class="admin-label" for="credential_password">Yeni parol <span class="text-red-500">*</span></label>
                    <div class="sc-pass">
                        <input :type="show ? 'text' : 'password'" type="password" id="credential_password"
                               name="credential_password" required maxlength="255" autocapitalize="none"
                               class="admin-input font-mono" autocomplete="new-password">
                        <button type="button" @click="show = !show" class="sc-eye"
                                :aria-label="show ? 'Parolu gizlət' : 'Parolu göstər'" aria-label="Parolu göstər">
                            <i class="fa" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div>
                <label class="admin-label" for="note">Əlavə qeyd</label>
                <textarea id="note" name="note" rows="3" maxlength="2000" class="admin-input"
                          placeholder="İstəyə görə — məktubda parolun altında göstərilir">{{ old('note', $draft?->note) }}</textarea>
            </div>

            <div class="sc-actions">
                <p class="sc-hint text-xs text-gray-400">Məktubda «ilk girişdən sonra parolu dəyişməyiniz tövsiyə olunur» qeydi avtomatik olur.</p>
                <div class="sc-actions-btns">
                    <button type="submit" class="btn-outline sc-btn" formnovalidate
                            formaction="{{ route('admin.tools.send-credentials.draft') }}"
                            title="Parol saxlanmır">
                        <i class="fa fa-save"></i> Qaralama kimi saxla
                    </button>
                    <button type="submit" class="btn-primary sc-btn"
                            onclick="return confirm('Giriş məlumatı ' + (document.getElementById('recipient_email').value || 'alıcıya') + ' ünvanına göndərilsin?')">
                        <i class="fa fa-paper-plane"></i> Göndər
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="sc-card">
        <h2 class="text-base font-semibold text-gray-900 mb-1">Jurnal (son 20)</h2>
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
</div>
@endsection
