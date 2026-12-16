{{-- Xidmət səhifələrinin praktik bölmələri (2026-12-17): lang faylındakı x_sections — table | list | ol | text | cards.
     Mətn bizim lang fayllarındandır (istifadəçi girişi yoxdur), ona görə HTML kimi çıxır. Parametr: $key --}}
@php
    $sections = __($key . '.x_sections');
@endphp
@if(is_array($sections))
@foreach($sections as $s)
<div>
    <h2 class="text-2xl font-bold text-white mb-5" style="font-family:'Bricolage Grotesque',sans-serif">{{ $s['title'] }}</h2>

    @if($s['type'] === 'table')
    <div class="overflow-x-auto rounded-2xl border border-zinc-800/60">
        <table class="w-full text-sm">
            <thead class="bg-zinc-900/80 text-zinc-300">
                <tr>
                    @foreach($s['head'] as $h)
                    <th class="text-left font-semibold px-4 py-3">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800/60">
                @foreach($s['rows'] as $row)
                <tr class="text-zinc-400">
                    @foreach($row as $i => $cell)
                    <td class="px-4 py-3 {{ $i === 0 ? 'text-zinc-200 font-medium' : '' }}">{{ $cell }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if(!empty($s['note']))
    <p class="text-zinc-500 text-xs mt-3 leading-relaxed">{!! $s['note'] !!}</p>
    @endif

    @elseif($s['type'] === 'cards')
    <div class="space-y-4">
        @foreach($s['items'] as [$cardTitle, $points])
        <div class="bg-zinc-900/40 border border-zinc-800/50 rounded-2xl p-6">
            <h3 class="font-semibold text-violet-300 mb-3 text-base">{{ $cardTitle }}</h3>
            <ul class="space-y-2 text-zinc-400 text-sm leading-relaxed">
                @foreach($points as $point)
                <li>{!! $point !!}</li>
                @endforeach
            </ul>
        </div>
        @endforeach
    </div>

    @else
    <div class="bg-zinc-900/40 border border-zinc-800/50 rounded-2xl p-6 space-y-4">
        @foreach($s['paras'] ?? [] as $para)
        <p class="text-zinc-400 text-sm leading-relaxed">{!! $para !!}</p>
        @endforeach
        @if(!empty($s['items']))
        <ul class="space-y-3">
            @foreach($s['items'] as $n => $item)
            <li class="flex items-start gap-3 text-zinc-300 text-sm leading-relaxed">
                <span class="w-5 h-5 rounded-full bg-violet-600/20 text-violet-300 text-xs font-semibold flex items-center justify-center shrink-0 mt-0.5">@if($s['type'] === 'ol'){{ $n + 1 }}@else<span class="w-1.5 h-1.5 rounded-full bg-violet-400"></span>@endif</span>
                <span>{!! $item !!}</span>
            </li>
            @endforeach
        </ul>
        @endif
    </div>
    @endif
</div>
@endforeach
@endif
