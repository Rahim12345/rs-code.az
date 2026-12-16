@extends('front.layouts.master')
@section('title', __('meta.ssl.title'))
@section('description', __('meta.ssl.desc'))
@include('front.partials.page-schema', ['key' => 'ssl', 'service' => false])
@section('content')

{{-- Hero --}}
<section class="relative pt-32 pb-16 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-violet-950/20 via-transparent to-transparent pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
        <div class="inline-flex items-center gap-2 bg-violet-500/10 border border-violet-500/20 text-violet-400 text-xs font-semibold uppercase tracking-widest px-4 py-2 rounded-full mb-6">
            <span class="w-1.5 h-1.5 rounded-full bg-violet-400 animate-pulse"></span>
            {{ __('index.services') }}
        </div>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight" style="font-family:'Bricolage Grotesque',sans-serif">
            {{ __('ssl.veb') }}
        </h1>
    </div>
</section>

{{-- Content --}}
<section class="py-12 pb-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        {{-- What is SSL --}}
        <div class="bg-zinc-900/50 border border-zinc-800/60 rounded-2xl p-8">
            <h2 class="text-xl font-bold text-white mb-3" style="font-family:'Bricolage Grotesque',sans-serif">{{ __('ssl.whyssl') }}</h2>
            <p class="text-zinc-400 text-sm leading-relaxed mb-4">{{ __('ssl.socket') }}</p>
            <p class="text-zinc-400 text-sm leading-relaxed mb-4">{{ __('ssl.certf') }}</p>
            <ul class="space-y-2 mb-4">
                @foreach([__('ssl.domen'), __('ssl.mekan')] as $item)
                <li class="flex items-start gap-3 text-zinc-300 text-sm">
                    <span class="w-5 h-5 rounded-full bg-violet-600/20 flex items-center justify-center shrink-0 mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-violet-400"></span>
                    </span>
                    {{ $item }}
                </li>
                @endforeach
            </ul>
            <p class="text-zinc-400 text-sm leading-relaxed">{{ __('ssl.certflong') }}</p>
        </div>

        {{-- How SSL works --}}
        <div class="bg-zinc-900/40 border border-zinc-800/50 rounded-2xl p-8">
            <h2 class="text-xl font-bold text-white mb-3" style="font-family:'Bricolage Grotesque',sans-serif">{{ __('ssl.sslnece') }}</h2>
            <p class="text-zinc-400 text-sm leading-relaxed mb-3">{{ __('ssl.sslkripto') }}</p>
            <p class="text-zinc-400 text-sm leading-relaxed">{{ __('ssl.sslkriptop') }}</p>
        </div>

        {{-- Why SSL is needed --}}
        <div class="bg-zinc-900/50 border border-zinc-800/60 rounded-2xl p-8">
            <h2 class="text-xl font-bold text-white mb-5" style="font-family:'Bricolage Grotesque',sans-serif">{{ __('ssl.sslniye') }}</h2>
            <ul class="space-y-3">
                @foreach([
                    __('ssl.sslkredit'), __('ssl.sslserver'), __('ssl.sslgoogle'),
                    __('ssl.sslinam'), __('ssl.sslreates'),
                ] as $item)
                <li class="flex items-start gap-3 text-zinc-300 text-sm leading-relaxed">
                    <span class="w-5 h-5 rounded-full bg-violet-600/20 flex items-center justify-center shrink-0 mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-violet-400"></span>
                    </span>
                    {{ $item }}
                </li>
                @endforeach
            </ul>
        </div>

        {{-- CTA --}}
        <div class="bg-gradient-to-br from-violet-900/30 to-violet-800/10 border border-violet-500/20 rounded-2xl p-8 text-center">
            <h3 class="text-xl font-bold text-white mb-3" style="font-family:'Bricolage Grotesque',sans-serif">{{ __('index.cta_h1_line1') }}</h3>
            <p class="text-zinc-400 text-sm mb-6">{{ __('index.cta_text') }}</p>
            <a href="{{ lurl('contact') }}" class="inline-flex items-center gap-2 bg-violet-700 hover:bg-violet-600 text-white font-semibold px-6 py-3 rounded-xl transition-all hover:shadow-lg hover:shadow-violet-700/30">
                {{ __('index.contact') }}
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

    </div>
</section>

@include('front.partials.related-posts', ['slugs' => ['sayt-tehlukesizliyi-yoxlama-siyahisi-2026', 'sayt-sifarisinden-evvel-15-sual-2027', 'veb-sayt-qiymeti-azerbaycan-2027']])

@endsection
