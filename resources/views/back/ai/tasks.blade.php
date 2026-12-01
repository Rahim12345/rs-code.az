@extends('back.layouts.master')
@section('title', 'AI Tapşırıqlar')

@php
    use App\Models\AiTask;
    $statusColors = [
        'yeni'     => 'bg-sky-50 text-sky-700 border-sky-200',
        'icrada'   => 'bg-amber-50 text-amber-700 border-amber-200',
        'gozleyir' => 'bg-gray-100 text-gray-600 border-gray-200',
        'bitdi'    => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'legv'     => 'bg-red-50 text-red-600 border-red-200',
    ];
    $prioColors = ['tecili' => 'text-red-600', 'yuksek' => 'text-amber-600', 'normal' => 'text-gray-400', 'asagi' => 'text-gray-300'];
@endphp

@section('content')
<div x-data="{ addOpen: false, open: null }">

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-xl font-bold text-gray-900">AI komanda — tapşırıqlar</h1>
        <p class="text-sm text-gray-500 mt-0.5">Hansı şirkətdən, kimdən, nə tapşırıq gəlib, kim icra edib və nə qədər çəkib</p>
    </div>
    <div class="flex gap-2">
        <a href="/admin/ai-office" class="btn-outline"><i class="fa-solid fa-cube"></i> 3D Ofis</a>
        <button @click="addOpen = true" class="btn-primary"><i class="fa-solid fa-plus"></i> Yeni tapşırıq</button>
    </div>
</div>

{{-- Statistika --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    @foreach([
        ['Cəmi', $stats['total'], 'fa-list-check', 'text-indigo-600 bg-indigo-50'],
        ['Açıq', $stats['open'], 'fa-hourglass-half', 'text-amber-600 bg-amber-50'],
        ['Bu gün gələn', $stats['today'], 'fa-inbox', 'text-sky-600 bg-sky-50'],
        ['7 gündə bitən', $stats['done7'], 'fa-circle-check', 'text-emerald-600 bg-emerald-50'],
        ['Orta müddət', $stats['avg'], 'fa-stopwatch', 'text-pink-600 bg-pink-50'],
    ] as [$label, $val, $icon, $cls])
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 rounded-lg flex items-center justify-center {{ $cls }}"><i class="fa-solid {{ $icon }}"></i></div>
        <div>
            <div class="text-xs text-gray-500">{{ $label }}</div>
            <div class="text-lg font-bold text-gray-900 leading-tight">{{ $val }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Şirkətlər üzrə --}}
@if($byCompany->count())
<div class="flex flex-wrap gap-2 mb-5">
    @foreach($byCompany as $bc)
    <a href="?company={{ urlencode($bc->company) }}"
       class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-xs font-medium {{ request('company') === $bc->company ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 border-gray-200 hover:border-indigo-300' }}">
        {{ $bc->company }} <span class="opacity-70">{{ (int) $bc->d }}/{{ $bc->c }}</span>
    </a>
    @endforeach
</div>
@endif

{{-- Filtr --}}
<form method="get" class="bg-white rounded-xl border border-gray-200 p-4 mb-5 grid grid-cols-2 md:grid-cols-6 gap-3 items-end">
    <div class="col-span-2">
        <label class="admin-label">Axtarış</label>
        <input name="q" value="{{ request('q') }}" class="admin-input" placeholder="Tapşırıq, mətn, müştəri...">
    </div>
    <div>
        <label class="admin-label">Status</label>
        <select name="status" class="admin-select">
            <option value="">Hamısı</option>
            @foreach(AiTask::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach
        </select>
    </div>
    <div>
        <label class="admin-label">Şirkət</label>
        <select name="company" class="admin-select">
            <option value="">Hamısı</option>
            @foreach($companies as $c)<option @selected(request('company') === $c)>{{ $c }}</option>@endforeach
        </select>
    </div>
    <div>
        <label class="admin-label">Agent</label>
        <select name="agent" class="admin-select">
            <option value="">Hamısı</option>
            @foreach($agents as $a)<option value="{{ $a->id }}" @selected((string) request('agent') === (string) $a->id)>{{ $a->name }} — {{ $a->role }}</option>@endforeach
        </select>
    </div>
    <div class="flex gap-2">
        <button class="btn-primary flex-1 justify-center">Filtr</button>
        <a href="/admin/ai-tasks" class="btn-outline" title="Sıfırla"><i class="fa-solid fa-xmark"></i></a>
    </div>
</form>

{{-- Cədvəl --}}
<div class="admin-card">
    <div class="overflow-x-auto">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Gəlib</th>
                <th>Şirkət</th>
                <th>Kimdən</th>
                <th>Tapşırıq</th>
                <th>Agent</th>
                <th>Status</th>
                <th>Müddət</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($tasks as $t)
            <tr class="cursor-pointer" @click="open = open === {{ $t->id }} ? null : {{ $t->id }}">
                <td class="whitespace-nowrap text-xs text-gray-500">
                    {{ optional($t->received_at)->format('d.m.Y') }}<br>{{ optional($t->received_at)->format('H:i') }}
                </td>
                <td class="font-medium text-gray-900 whitespace-nowrap">{{ $t->company }}</td>
                <td class="text-sm">
                    {{ $t->client_name ?: '—' }}
                    <div class="text-xs text-gray-400">{{ AiTask::CHANNELS[$t->channel] ?? $t->channel }}</div>
                </td>
                <td class="max-w-md">
                    <div class="font-medium text-gray-900">
                        @if($t->priority !== 'normal')<i class="fa-solid fa-flag text-xs {{ $prioColors[$t->priority] ?? '' }}" title="{{ AiTask::PRIORITIES[$t->priority] ?? '' }}"></i>@endif
                        {{ $t->title }}
                    </div>
                    @if($t->request)<div class="text-xs text-gray-500 truncate">{{ \Illuminate\Support\Str::limit($t->request, 90) }}</div>@endif
                </td>
                <td class="whitespace-nowrap">
                    @if($t->agent)
                        <span class="inline-flex items-center gap-1.5 text-sm">
                            <span class="w-2 h-2 rounded-full" style="background: {{ $t->agent->color }}"></span>{{ $t->agent->name }}
                        </span>
                        <div class="text-xs text-gray-400">{{ $t->agent->role }}</div>
                    @else — @endif
                </td>
                <td @click.stop>
                    <form method="post" action="/admin/ai-tasks/{{ $t->id }}">
                        @csrf
                        <select name="status" onchange="this.form.submit()"
                                class="text-xs font-semibold border rounded-full px-2.5 py-1 {{ $statusColors[$t->status] ?? '' }}">
                            @foreach(AiTask::STATUSES as $k => $v)<option value="{{ $k }}" @selected($t->status === $k)>{{ $v }}</option>@endforeach
                        </select>
                    </form>
                </td>
                <td class="whitespace-nowrap text-sm">
                    @if($t->completed_at)
                        <span class="font-semibold text-gray-900">{{ AiTask::humanMinutes($t->totalMinutes()) }}</span>
                        @if($t->workMinutes() !== null && $t->workMinutes() !== $t->totalMinutes())
                            <div class="text-xs text-gray-400">iş: {{ AiTask::humanMinutes($t->workMinutes()) }}</div>
                        @endif
                    @elseif($t->received_at)
                        <span class="text-xs text-gray-400">{{ $t->received_at->diffForHumans(null, true) }} keçib</span>
                    @endif
                </td>
                <td class="text-gray-300"><i class="fa-solid" :class="open === {{ $t->id }} ? 'fa-chevron-up' : 'fa-chevron-down'"></i></td>
            </tr>
            <tr x-show="open === {{ $t->id }}" x-cloak class="bg-gray-50/60">
                <td colspan="8" class="!py-5">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <div class="text-xs font-semibold text-gray-500 uppercase mb-1">Nə istənilib</div>
                            <div class="text-sm text-gray-800 whitespace-pre-line">{{ $t->request ?: '—' }}</div>
                            @if($t->client_contact)<div class="text-xs text-gray-500 mt-2"><i class="fa-solid fa-phone"></i> {{ $t->client_contact }}</div>@endif
                        </div>
                        <form method="post" action="/admin/ai-tasks/{{ $t->id }}" class="space-y-2">
                            @csrf
                            <div class="text-xs font-semibold text-gray-500 uppercase mb-1">Nə edildi</div>
                            <textarea name="result" rows="3" class="admin-input" placeholder="Nəticə...">{{ $t->result }}</textarea>
                            <div class="flex flex-wrap gap-2 items-center">
                                <select name="agent_id" class="admin-select !w-auto !py-1.5">
                                    <option value="">Agent yoxdur</option>
                                    @foreach($agents as $a)<option value="{{ $a->id }}" @selected($t->agent_id === $a->id)>{{ $a->name }} — {{ $a->role }}</option>@endforeach
                                </select>
                                <button class="btn-primary btn-sm">Yadda saxla</button>
                            </div>
                            <div class="text-xs text-gray-400">
                                Gəlib: {{ optional($t->received_at)->format('d.m.Y H:i') ?? '—' }} ·
                                Başlanıb: {{ optional($t->started_at)->format('d.m.Y H:i') ?? '—' }} ·
                                Bitib: {{ optional($t->completed_at)->format('d.m.Y H:i') ?? '—' }}
                            </div>
                        </form>
                    </div>
                    <form method="post" action="/admin/ai-tasks/{{ $t->id }}/delete" class="mt-3 text-right" onsubmit="return confirm('Tapşırıq silinsin?')">
                        @csrf
                        <button class="text-xs text-red-500 hover:underline">Sil</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-gray-400 !py-12">
                Hələ tapşırıq yoxdur. WhatsApp agenti tapşırıqları avtomatik buraya yazacaq, əl ilə də əlavə edə bilərsiniz.
            </td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    @if($tasks->hasPages())<div class="px-6 py-4 border-t border-gray-100">{{ $tasks->links() }}</div>@endif
</div>

{{-- Yeni tapşırıq --}}
<div x-show="addOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" @keydown.escape.window="addOpen=false">
    <form method="post" action="/admin/ai-tasks" @click.outside="addOpen=false" class="bg-white rounded-2xl shadow-xl w-full max-w-2xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
        @csrf
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-bold">Yeni tapşırıq</h2>
            <button type="button" @click="addOpen=false" class="text-gray-400"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div><label class="admin-label">Şirkət / layihə *</label><input name="company" required list="companyList" class="admin-input">
                <datalist id="companyList">@foreach($companies as $c)<option value="{{ $c }}">@endforeach @foreach(['ADPK','ADPU','Corn','TİS','AFFIDACONS','BasicDemy','RS POS','Kursometr','vuvaz','RS-CODE'] as $c)<option value="{{ $c }}">@endforeach</datalist></div>
            <div><label class="admin-label">Kanal</label><select name="channel" class="admin-select">@foreach(AiTask::CHANNELS as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
            <div><label class="admin-label">Kimdən</label><input name="client_name" class="admin-input"></div>
            <div><label class="admin-label">Əlaqə</label><input name="client_contact" class="admin-input"></div>
        </div>
        <div><label class="admin-label">Tapşırıq *</label><input name="title" required class="admin-input"></div>
        <div><label class="admin-label">Nə istənilib</label><textarea name="request" rows="3" class="admin-input"></textarea></div>
        <div class="grid md:grid-cols-3 gap-4">
            <div><label class="admin-label">Agent</label><select name="agent_id" class="admin-select"><option value="">—</option>@foreach($agents as $a)<option value="{{ $a->id }}">{{ $a->name }} — {{ $a->role }}</option>@endforeach</select></div>
            <div><label class="admin-label">Status</label><select name="status" class="admin-select">@foreach(AiTask::STATUSES as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
            <div><label class="admin-label">Prioritet</label><select name="priority" class="admin-select">@foreach(AiTask::PRIORITIES as $k => $v)<option value="{{ $k }}" @selected($k === 'normal')>{{ $v }}</option>@endforeach</select></div>
        </div>
        <div class="text-right"><button class="btn-primary">Əlavə et</button></div>
    </form>
</div>

</div>
@endsection
