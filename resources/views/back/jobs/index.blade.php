@extends('back.layouts.master')
@section('title', 'Vakansiyalar')
@section('breadcrumb', 'Şəxsi iş axtarışı — tapılan vakansiyalar və müraciətlər')

@php
    $statusLabels = \App\Models\JobApplication::STATUSES;
    $payload = $jobs->getCollection()->mapWithKeys(fn ($j) => [$j->id => [
        'id'            => $j->id,
        'title'         => $j->title,
        'company'       => (string) $j->company,
        'url'           => $j->url,
        'source'        => $j->source,
        'salary'        => (string) $j->salary,
        'location'      => (string) $j->location,
        'published_at'  => $j->published_at?->format('d.m.Y') ?? '',
        'deadline_at'   => $j->deadline_at?->format('Y-m-d') ?? '',
        'contact_email' => (string) $j->contact_email,
        'apply_method'  => (string) $j->apply_method,
        'status'        => $j->status,
        'applied_at'    => $j->applied_at?->format('Y-m-d\TH:i') ?? '',
        'response_at'   => $j->response_at?->format('Y-m-d\TH:i') ?? '',
        'letter'        => (string) $j->letter,
        'notes'         => (string) $j->notes,
        'action'        => route('admin.jobs.update', $j->id),
        'delete'        => route('admin.jobs.delete', $j->id),
    ]]);
    $filterUrl = fn (array $over) => route('admin.jobs', array_filter(array_merge(
        ['status' => $status, 'source' => $source, 'q' => $search, 'expired' => $expired ? 1 : null], $over
    ), fn ($v) => $v !== null && $v !== ''));
@endphp

@push('styles')
    <meta name="robots" content="noindex, nofollow">
    <style>
        [x-cloak] { display: none !important; }
        .jb-wrap { display: flex; flex-direction: column; gap: 1.25rem; min-width: 0; }
        .jb-wrap * { min-width: 0; }
        .jb-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: .75rem; }
        .jb-stat { background: #fff; border: 1px solid #e5e7eb; border-radius: .75rem; padding: 1rem 1.25rem; }
        .jb-stat b { display: block; font-size: 1.6rem; line-height: 1.1; color: #111827; }
        .jb-stat span { font-size: .8rem; color: #6b7280; }
        .jb-card { background: #fff; border: 1px solid #e5e7eb; border-radius: .75rem; }
        .jb-filters { display: flex; flex-wrap: wrap; gap: .5rem; padding: 1rem; align-items: center; }
        .jb-filters .admin-input, .jb-filters .admin-select { width: auto; min-height: 42px; }
        .jb-filters .jb-q { flex: 1 1 14rem; }
        .jb-tabs { display: flex; gap: .25rem; padding: 0 1rem; border-bottom: 1px solid #e5e7eb; }
        .jb-tab { padding: .7rem .9rem; font-size: .875rem; font-weight: 600; color: #6b7280; border-bottom: 2px solid transparent; }
        .jb-tab.on { color: #4f46e5; border-color: #4f46e5; }
        .jb-table { width: 100%; border-collapse: collapse; font-size: .875rem; }
        .jb-table th { text-align: left; font-size: .72rem; text-transform: uppercase; letter-spacing: .03em; color: #6b7280;
                       padding: .6rem 1rem; border-bottom: 1px solid #e5e7eb; background: #f9fafb; }
        .jb-table td { padding: .7rem 1rem; border-bottom: 1px solid #f3f4f6; vertical-align: top; }
        .jb-table tr.jb-row { cursor: pointer; }
        .jb-table tr.jb-row:hover td { background: #f9fafb; }
        .jb-title { font-weight: 600; color: #111827; overflow-wrap: anywhere; }
        .jb-sub { font-size: .75rem; color: #6b7280; margin-top: .15rem; overflow-wrap: anywhere; }
        .jb-link { color: #4f46e5; display: inline-flex; align-items: center; gap: .3rem; }
        .jb-link:hover { text-decoration: underline; }
        .jb-badge { display: inline-block; font-size: .72rem; font-weight: 600; padding: .15rem .55rem; border-radius: 9999px; white-space: nowrap; }
        .jb-s-tapildi { background: #e0e7ff; color: #3730a3; }
        .jb-s-qaralama { background: #fef3c7; color: #92400e; }
        .jb-s-gonderildi { background: #dbeafe; color: #1d4ed8; }
        .jb-s-cavab_geldi { background: #cffafe; color: #0e7490; }
        .jb-s-musahibe { background: #dcfce7; color: #15803d; }
        .jb-s-teklif { background: #bbf7d0; color: #14532d; }
        .jb-s-imtina { background: #fee2e2; color: #b91c1c; }
        .jb-s-kecdi, .jb-s-atlandi { background: #f3f4f6; color: #6b7280; }
        .jb-late { color: #b91c1c; font-weight: 600; }
        .jb-soon { color: #b45309; font-weight: 600; }
        .jb-cards { display: none; }
        .jb-mcard { padding: .9rem 1rem; border-bottom: 1px solid #f3f4f6; cursor: pointer; }
        .jb-mcard:last-child { border-bottom: 0; }
        .jb-mcard-top { display: flex; justify-content: space-between; gap: .5rem; align-items: flex-start; }
        .jb-mcard-meta { display: flex; flex-wrap: wrap; gap: .35rem .9rem; font-size: .78rem; color: #6b7280; margin-top: .45rem; }
        .jb-empty { padding: 2rem 1rem; text-align: center; color: #6b7280; font-size: .9rem; }
        .jb-pager { display: flex; justify-content: space-between; align-items: center; gap: .5rem; padding: .8rem 1rem; font-size: .85rem; color: #6b7280; }

        /* Offcanvas */
        .jb-backdrop { position: fixed; inset: 0; background: rgba(17,24,39,.45); z-index: 60; }
        .jb-panel { position: fixed; top: 0; right: 0; bottom: 0; width: min(560px, 100vw); background: #fff; z-index: 61;
                    display: flex; flex-direction: column; box-shadow: -12px 0 32px rgba(0,0,0,.15);
                    transform: translateX(100%); transition: transform .22s ease; }
        .jb-panel.is-open { transform: translateX(0); }
        .jb-panel-head { display: flex; align-items: flex-start; justify-content: space-between; gap: .75rem;
                         padding: 1rem 1.25rem; border-bottom: 1px solid #e5e7eb; }
        .jb-panel-body { flex: 1; overflow-y: auto; padding: 1.25rem; display: flex; flex-direction: column; gap: 1rem; -webkit-overflow-scrolling: touch; }
        .jb-panel-foot { border-top: 1px solid #e5e7eb; padding: .875rem 1.25rem; display: flex; gap: .5rem; justify-content: space-between;
                         padding-bottom: max(.875rem, env(safe-area-inset-bottom)); }
        .jb-x { width: 44px; height: 44px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border: 0; background: transparent;
                border-radius: .5rem; color: #6b7280; cursor: pointer; font-size: 1.1rem; }
        .jb-x:hover { background: #f3f4f6; color: #111827; }
        .jb-row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .jb-info { display: grid; grid-template-columns: 7.5rem 1fr; gap: .35rem .75rem; font-size: .85rem; }
        .jb-info dt { color: #6b7280; }
        .jb-info dd { color: #111827; overflow-wrap: anywhere; }
        .jb-letter { min-height: 14rem; font-family: inherit; line-height: 1.5; }
        .jb-btn { min-height: 44px; justify-content: center; }
        .jb-del { color: #b91c1c; border-color: #fecaca; }
        body.jb-lock { overflow: hidden; }

        @media (max-width: 900px) {
            .jb-table-wrap { display: none; }
            .jb-cards { display: block; }
        }
        @media (max-width: 640px) {
            .jb-stats { grid-template-columns: repeat(2, 1fr); gap: .5rem; }
            .jb-stat { padding: .75rem .9rem; }
            .jb-stat b { font-size: 1.35rem; }
            .jb-filters .admin-input, .jb-filters .admin-select { width: 100%; font-size: 16px; }
            .jb-filters .jb-btn { width: 100%; }
            .jb-tabs { overflow-x: auto; }
            .jb-panel { width: 100vw; box-shadow: none; }
            .jb-row2 { grid-template-columns: 1fr; }
            .jb-panel .admin-input, .jb-panel .admin-select { font-size: 16px; min-height: 46px; }
            .jb-panel-body { padding: 1rem; }
            .jb-panel-foot { flex-direction: column-reverse; }
            .jb-panel-foot .jb-btn, .jb-panel-foot form { width: 100%; }
            .jb-info { grid-template-columns: 6.5rem 1fr; }
        }
    </style>
@endpush

@section('content')
<div class="jb-wrap" x-data="jobsPage(@js($payload))" @keydown.escape.window="close()">

    <div class="jb-stats">
        <div class="jb-stat"><b>{{ $stats['applied'] }}</b><span>Cəmi müraciət</span></div>
        <div class="jb-stat"><b>{{ $stats['responded'] }}</b><span>Cavab gələn</span></div>
        <div class="jb-stat"><b>{{ $stats['interview'] }}</b><span>Müsahibə / təklif</span></div>
        <div class="jb-stat"><b>{{ $stats['total'] }}</b><span>Cəmi vakansiya</span></div>
    </div>

    <div class="jb-card">
        <div class="jb-tabs">
            <a href="{{ $filterUrl(['expired' => null, 'page' => null]) }}" class="jb-tab {{ $expired ? '' : 'on' }}">Aktiv</a>
            <a href="{{ $filterUrl(['expired' => 1, 'page' => null]) }}" class="jb-tab {{ $expired ? 'on' : '' }}">Vaxtı keçənlər ({{ $stats['expired'] }})</a>
        </div>

        <form method="GET" action="{{ route('admin.jobs') }}" class="jb-filters">
            @if($expired)<input type="hidden" name="expired" value="1">@endif
            <input type="search" name="q" value="{{ $search }}" placeholder="Başlıq, şirkət, qeyd..." class="admin-input jb-q">
            <select name="status" class="admin-select" onchange="this.form.submit()">
                <option value="">Bütün statuslar</option>
                @foreach($statusLabels as $k => $label)
                    <option value="{{ $k }}" @selected($status === $k)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="source" class="admin-select" onchange="this.form.submit()">
                <option value="">Bütün mənbələr</option>
                @foreach($sources as $s)
                    <option value="{{ $s }}" @selected($source === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-outline jb-btn"><i class="fa fa-search"></i> Axtar</button>
        </form>

        @if($jobs->isEmpty())
            <div class="jb-empty">Vakansiya yoxdur.</div>
        @else
            {{-- Masaüstü: cədvəl --}}
            <div class="jb-table-wrap">
                <table class="jb-table">
                    <thead>
                    <tr>
                        <th>Vakansiya</th>
                        <th>Şirkət</th>
                        <th>Son tarix</th>
                        <th>Status</th>
                        <th>Müraciət</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($jobs as $j)
                        @php
                            $days = $j->deadline_at ? (int) today()->diffInDays($j->deadline_at, false) : null;
                            $dlClass = $days === null ? '' : ($days < 0 ? 'jb-late' : ($days <= 3 ? 'jb-soon' : ''));
                        @endphp
                        <tr class="jb-row" @click="openJob({{ $j->id }})">
                            <td>
                                <div class="jb-title">{{ $j->title }}</div>
                                <div class="jb-sub">
                                    <a href="{{ $j->url }}" target="_blank" rel="noopener noreferrer" class="jb-link" @click.stop>
                                        {{ $j->source }} <i class="fa fa-arrow-up-right-from-square text-xs"></i>
                                    </a>
                                    @if($j->salary) · {{ $j->salary }}@endif
                                </div>
                            </td>
                            <td>{{ $j->company ?: '—' }}</td>
                            <td class="{{ $dlClass }}">{{ $j->deadline_at?->format('d.m.Y') ?? '—' }}</td>
                            <td><span class="jb-badge jb-s-{{ $j->status }}">{{ $statusLabels[$j->status] ?? $j->status }}</span></td>
                            <td>{{ $j->applied_at?->format('d.m.Y') ?? '—' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobil: kartlar --}}
            <div class="jb-cards">
                @foreach($jobs as $j)
                    @php
                        $days = $j->deadline_at ? (int) today()->diffInDays($j->deadline_at, false) : null;
                        $dlClass = $days === null ? '' : ($days < 0 ? 'jb-late' : ($days <= 3 ? 'jb-soon' : ''));
                    @endphp
                    <div class="jb-mcard" @click="openJob({{ $j->id }})">
                        <div class="jb-mcard-top">
                            <div class="jb-title">{{ $j->title }}</div>
                            <span class="jb-badge jb-s-{{ $j->status }}">{{ $statusLabels[$j->status] ?? $j->status }}</span>
                        </div>
                        <div class="jb-sub">{{ $j->company ?: '—' }}@if($j->salary) · {{ $j->salary }}@endif</div>
                        <div class="jb-mcard-meta">
                            <a href="{{ $j->url }}" target="_blank" rel="noopener noreferrer" class="jb-link" @click.stop>
                                {{ $j->source }} <i class="fa fa-arrow-up-right-from-square text-xs"></i>
                            </a>
                            <span class="{{ $dlClass }}">Son: {{ $j->deadline_at?->format('d.m.Y') ?? '—' }}</span>
                            @if($j->applied_at)<span>Müraciət: {{ $j->applied_at->format('d.m.Y') }}</span>@endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if($jobs->hasPages())
                <div class="jb-pager">
                    <span>{{ $jobs->firstItem() }}–{{ $jobs->lastItem() }} / {{ $jobs->total() }}</span>
                    <span style="display:flex;gap:.5rem">
                        @if($jobs->previousPageUrl())<a href="{{ $jobs->previousPageUrl() }}" class="btn-outline">Əvvəlki</a>@endif
                        @if($jobs->nextPageUrl())<a href="{{ $jobs->nextPageUrl() }}" class="btn-outline">Növbəti</a>@endif
                    </span>
                </div>
            @endif
        @endif
    </div>

    {{-- Offcanvas: vakansiya təfərrüatı --}}
    <div class="jb-backdrop" x-show="open" x-cloak @click="close()"></div>
    <aside class="jb-panel" :class="{ 'is-open': slid }" x-show="open || closing" x-cloak
           role="dialog" aria-modal="true" aria-labelledby="jb-panel-title">
        <template x-if="j">
            <form :action="j.action" method="POST" style="display:contents">
                @csrf
                <div class="jb-panel-head">
                    <div>
                        <h2 id="jb-panel-title" class="text-base font-semibold text-gray-900" x-text="j.title"></h2>
                        <a :href="j.url" target="_blank" rel="noopener noreferrer" class="jb-link text-sm">
                            Vakansiyanı aç <i class="fa fa-arrow-up-right-from-square text-xs"></i>
                        </a>
                    </div>
                    <button type="button" class="jb-x" @click="close()" aria-label="Bağla"><i class="fa fa-xmark"></i></button>
                </div>

                <div class="jb-panel-body">
                    <dl class="jb-info">
                        <dt>Şirkət</dt><dd x-text="j.company || '—'"></dd>
                        <dt>Mənbə</dt><dd x-text="j.source"></dd>
                        <dt>Maaş</dt><dd x-text="j.salary || '—'"></dd>
                        <dt>Yer</dt><dd x-text="j.location || '—'"></dd>
                        <dt>Dərc</dt><dd x-text="j.published_at || '—'"></dd>
                        <dt>Müraciət üsulu</dt><dd x-text="j.apply_method || '—'"></dd>
                    </dl>

                    <div class="jb-row2">
                        <div>
                            <label class="admin-label" for="jb-status">Status</label>
                            <select id="jb-status" name="status" class="admin-select" x-model="j.status">
                                @foreach($statusLabels as $k => $label)
                                    <option value="{{ $k }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="admin-label" for="jb-deadline">Son tarix</label>
                            <input id="jb-deadline" type="date" name="deadline_at" class="admin-input" x-model="j.deadline_at">
                        </div>
                    </div>

                    <div class="jb-row2">
                        <div>
                            <label class="admin-label" for="jb-applied">Müraciət tarixi</label>
                            <input id="jb-applied" type="datetime-local" name="applied_at" class="admin-input" x-model="j.applied_at">
                        </div>
                        <div>
                            <label class="admin-label" for="jb-response">Geri dönüş oldu</label>
                            <input id="jb-response" type="datetime-local" name="response_at" class="admin-input" x-model="j.response_at">
                        </div>
                    </div>

                    <div>
                        <label class="admin-label" for="jb-email">Müraciət e-poçtu</label>
                        <input id="jb-email" type="email" name="contact_email" class="admin-input" x-model="j.contact_email" placeholder="hr@şirkət.az">
                    </div>

                    <div>
                        <label class="admin-label" for="jb-letter">Müraciət mətni</label>
                        <textarea id="jb-letter" name="letter" class="admin-input jb-letter" x-model="j.letter"></textarea>
                    </div>

                    <div>
                        <label class="admin-label" for="jb-notes">Qeyd</label>
                        <textarea id="jb-notes" name="notes" rows="3" class="admin-input" x-model="j.notes"></textarea>
                    </div>
                </div>

                <div class="jb-panel-foot">
                    <button type="submit" class="btn-outline jb-btn jb-del" :formaction="j.delete"
                            onclick="return confirm('Bu vakansiya silinsin?')"><i class="fa fa-trash"></i> Sil</button>
                    <span style="display:flex;gap:.5rem;flex-wrap:wrap">
                        <button type="button" class="btn-outline jb-btn" @click="close()">Bağla</button>
                        <button type="submit" class="btn-primary jb-btn"><i class="fa fa-check"></i> Yadda saxla</button>
                    </span>
                </div>
            </form>
        </template>
    </aside>
</div>
@endsection

@push('scripts')
<script>
    function jobsPage(jobs) {
        return {
            j: null,
            open: false,
            closing: false,
            slid: false,
            init() {
                this.$watch('open', v => document.body.classList.toggle('jb-lock', v));
            },
            openJob(id) {
                if (!jobs[id]) return;
                this.j = Object.assign({}, jobs[id]);
                this.closing = false;
                this.open = true;
                requestAnimationFrame(() => requestAnimationFrame(() => { this.slid = true; }));
            },
            close() {
                if (!this.open) return;
                this.open = false;
                this.slid = false;
                this.closing = true;
                setTimeout(() => { this.closing = false; }, 230);
            },
        };
    }
</script>
@endpush
