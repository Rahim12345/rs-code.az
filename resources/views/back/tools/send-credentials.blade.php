@extends('back.layouts.master')
@section('title', 'Müştəriyə giriş məlumatı')
@section('breadcrumb', 'Alətlər — parol yalnız məktubla gedir, heç yerdə saxlanmır')

@push('styles')
    <meta name="robots" content="noindex, nofollow">
@endpush

@section('content')
<div class="max-w-3xl space-y-8">

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-base font-semibold text-gray-900 mb-1">Qaralamalar</h2>
        <p class="text-xs text-gray-400 mb-4">Parolsuz saxlanır. «Doldur» formanı doldurur — parolu özünüz yazırsınız.</p>
        @if($drafts->isEmpty())
            <p class="text-sm text-gray-500">Qaralama yoxdur.</p>
        @else
            <div class="space-y-2">
                @foreach($drafts as $d)
                    <div class="flex items-center justify-between gap-3 border border-gray-200 rounded-lg px-4 py-3 {{ $draft && $draft->id === $d->id ? 'bg-indigo-50' : '' }}">
                        <div class="text-sm min-w-0">
                            <div class="font-semibold text-gray-900">{{ $d->project_name }}</div>
                            <div class="text-gray-500 text-xs" style="word-break:break-all">
                                {{ $d->recipient_email }}@if($d->recipient_name) ({{ $d->recipient_name }})@endif
                                @if($d->username) · istifadəçi: {{ $d->username }}@endif
                                @if($d->login_url) · {{ $d->login_url }}@endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('admin.tools.send-credentials', ['draft' => $d->id]) }}" class="btn-primary btn-sm">Doldur</a>
                            <form action="{{ route('admin.tools.send-credentials.draft.delete', $d->id) }}" method="POST"
                                  onsubmit="return confirm('Qaralama silinsin?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-outline btn-sm text-red-600">Sil</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="mb-5">
            <h2 class="text-base font-semibold text-gray-900">Müştəriyə giriş məlumatı göndər</h2>
            <p class="text-xs text-gray-400 mt-0.5">rs-code.az mail konfiqurasiyası ilə göndərilir. Göndərən: «RS Code», cavab ünvanı: info@rs-code.az. Parol DB-yə, log-a və sessiyaya yazılmır.</p>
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
                <div class="bg-indigo-50 border border-indigo-200 text-indigo-700 px-4 py-2 rounded-lg text-xs">
                    Qaralama #{{ $draft->id }} yükləndi — parolu yazıb «Göndər» basın. Uğurla göndəriləndə qaralama avtomatik silinir.
                    <a href="{{ route('admin.tools.send-credentials') }}" class="underline ml-1">Təmizlə</a>
                </div>
            @endif

            <div class="grid gap-4" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr))">
                <div>
                    <label class="admin-label" for="recipient_email">Alıcının e-poçtu <span class="text-red-500">*</span></label>
                    <input type="email" id="recipient_email" name="recipient_email" required maxlength="255"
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
                <input type="url" id="login_url" name="login_url" required maxlength="500"
                       value="{{ old('login_url', $draft?->login_url) }}" class="admin-input" placeholder="https://erp.example.com/login">
            </div>

            <div class="grid gap-4" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr))">
                <div>
                    <label class="admin-label" for="username">İstifadəçi adı / e-poçt <span class="text-red-500">*</span></label>
                    <input type="text" id="username" name="username" required maxlength="255"
                           value="{{ old('username', $draft?->username) }}" class="admin-input" autocomplete="off">
                </div>
                <div x-data="{ show: false }">
                    <label class="admin-label" for="credential_password">Yeni parol <span class="text-red-500">*</span></label>
                    <div style="position:relative">
                        <input :type="show ? 'text' : 'password'" type="password" id="credential_password"
                               name="credential_password" required maxlength="255"
                               class="admin-input pr-10 font-mono" autocomplete="new-password">
                        <button type="button" @click="show = !show" title="Göstər / gizlət"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%)"
                                class="text-gray-400 hover:text-gray-700">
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

            <div class="flex items-center justify-between pt-2">
                <p class="text-xs text-gray-400">Məktubda «ilk girişdən sonra parolu dəyişməyiniz tövsiyə olunur» qeydi avtomatik olur.</p>
                <div class="flex items-center gap-2">
                <button type="submit" class="btn-outline" formnovalidate
                        formaction="{{ route('admin.tools.send-credentials.draft') }}"
                        title="Parol saxlanmır">
                    <i class="fa fa-save"></i> Qaralama kimi saxla
                </button>
                <button type="submit" class="btn-primary"
                        onclick="return confirm('Giriş məlumatı ' + (document.getElementById('recipient_email').value || 'alıcıya') + ' ünvanına göndərilsin?')">
                    <i class="fa fa-paper-plane"></i> Göndər
                </button>
                </div>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-base font-semibold text-gray-900 mb-1">Jurnal (son 20)</h2>
        <p class="text-xs text-gray-400 mb-4">Yalnız kimə, layihə, vaxt və göndərən admin saxlanır — parol, istifadəçi adı və link yox.</p>

        @if($logs->isEmpty())
            <p class="text-sm text-gray-500">Hələ göndərmə olmayıb.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-500 border-b border-gray-200">
                            <th class="py-2 pr-3">Vaxt</th>
                            <th class="py-2 pr-3">Kimə</th>
                            <th class="py-2 pr-3">Layihə</th>
                            <th class="py-2 pr-3">Admin</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr class="border-b border-gray-100">
                                <td class="py-2 pr-3 whitespace-nowrap text-gray-500">{{ $log->created_at?->format('d.m.Y H:i') }}</td>
                                <td class="py-2 pr-3">{{ $log->recipient_email }}@if($log->recipient_name) <span class="text-gray-400">({{ $log->recipient_name }})</span>@endif</td>
                                <td class="py-2 pr-3">{{ $log->project_name }}</td>
                                <td class="py-2 pr-3 text-gray-500">{{ $log->admin_email }}</td>
                                <td class="py-2">
                                    @if($log->status === 'sent')
                                        <span class="text-green-700">göndərildi</span>
                                    @else
                                        <span class="text-red-600">xəta</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
