@extends('front.layouts.master')
@section('title', $product['title'])
@section('description', $product['desc'])
@section('canonical', 'https://rs-code.az/mehsullar/' . $slug)
@php
    $productSchema = json_encode([
        '@context'            => 'https://schema.org',
        '@type'               => 'SoftwareApplication',
        'name'                => $product['name'],
        'description'         => $product['desc'],
        'url'                 => $product['url'],
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem'     => 'Web',
        'publisher'           => ['@type' => 'Organization', 'name' => 'RS Code', 'url' => 'https://rs-code.az'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $crumbSchema = json_encode([
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'RS Code', 'item' => 'https://rs-code.az/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => __('products.label'), 'item' => 'https://rs-code.az/mehsullar'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $product['name'], 'item' => 'https://rs-code.az/mehsullar/' . $slug],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    // İstəyə görə: məhsulun 'faq' => [[sual, cavab], ...] və 'guides' => [[url, başlıq], ...] açarları
    $faqItems   = $product['faq'] ?? [];
    $guideItems = $product['guides'] ?? [];
    $sectorItems = $product['sectors'] ?? [];
    $faqSchema  = $faqItems ? json_encode([
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => array_map(fn ($qa) => [
            '@type'          => 'Question',
            'name'           => $qa[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]],
        ], $faqItems),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
@endphp
@push('head_extra')
<script type="application/ld+json">{!! $productSchema !!}</script>
<script type="application/ld+json">{!! $crumbSchema !!}</script>
@if($faqSchema)
<script type="application/ld+json">{!! $faqSchema !!}</script>
@endif
@endpush
@section('content')

<section class="relative pt-32 pb-16 overflow-hidden">
    <div class="absolute inset-0 pointer-events-none" style="background:radial-gradient(600px circle at 85% -10%, rgb(109 40 217 / .22), transparent 70%);-webkit-mask-image:linear-gradient(to bottom,#000 55%,transparent);mask-image:linear-gradient(to bottom,#000 55%,transparent)"></div>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <nav class="flex items-center gap-2 text-xs text-zinc-500 mb-8">
            <a href="{{ lurl('home') }}" class="hover:text-violet-400 transition-colors">RS Code</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="/mehsullar" class="hover:text-violet-400 transition-colors">{{ __('products.label') }}</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-zinc-300">{{ $product['name'] }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-violet-500/10 border border-violet-500/20 text-violet-400 mb-4">{{ $product['badge'] }}</span>
                <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4" style="font-family:'Bricolage Grotesque',sans-serif">{{ $product['name'] }}</h1>
                <p class="text-xl text-violet-300 mb-5">{{ $product['tagline'] }}</p>
                <p class="text-zinc-400 leading-relaxed mb-8">{{ $product['intro'] }}</p>
                <a href="{{ $product['url'] }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 bg-violet-700 hover:bg-violet-600 text-white font-semibold px-7 py-3.5 rounded-xl transition-all hover:scale-105 hover:shadow-lg hover:shadow-violet-700/30">
                    {{ __('products.visit') }}: {{ parse_url($product['url'], PHP_URL_HOST) }}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>

            <div class="rounded-2xl overflow-hidden border border-zinc-800 shadow-2xl shadow-black/60 bg-zinc-900">
                <div class="flex items-center gap-2 px-4 h-9 bg-zinc-800/80">
                    <span class="w-3 h-3 rounded-full bg-red-400"></span><span class="w-3 h-3 rounded-full bg-yellow-400"></span><span class="w-3 h-3 rounded-full bg-green-400"></span>
                    <span class="ml-3 text-xs text-zinc-400 font-mono">{{ parse_url($product['url'], PHP_URL_HOST) }}</span>
                </div>
                <img src="{{ asset('images/products/' . $slug . '.jpg') }}" alt="{{ $product['name'] }} — {{ $product['tagline'] }}" width="1440" height="900" class="w-full h-auto block">
            </div>
        </div>
    </div>
</section>

<section class="pb-4">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-white mb-8" style="font-family:'Bricolage Grotesque',sans-serif">{{ __('products.features') }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($product['features'] as [$ft, $fd])
            <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-2xl p-6 hover:border-violet-500/30 transition-colors">
                <div class="w-9 h-9 rounded-lg bg-violet-500/15 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h3 class="text-white font-semibold mb-2">{{ $ft }}</h3>
                <p class="text-zinc-400 text-sm leading-relaxed">{{ $fd }}</p>
            </div>
            @endforeach
        </div>

        @if($faqItems)
        <h2 class="text-2xl font-bold text-white mt-16 mb-6" style="font-family:'Bricolage Grotesque',sans-serif">{{ __('products.faq_title') }}</h2>
        <div class="space-y-3">
            @foreach($faqItems as [$q, $a])
            <details class="group bg-zinc-900/40 border border-zinc-800/50 rounded-2xl p-5 open:border-violet-500/30">
                <summary class="cursor-pointer list-none flex items-center justify-between gap-4 font-semibold text-zinc-200 text-sm">
                    {{ $q }}
                    <span class="text-violet-400 transition-transform group-open:rotate-45 text-lg leading-none">+</span>
                </summary>
                <p class="text-zinc-400 text-sm leading-relaxed mt-3">{{ $a }}</p>
            </details>
            @endforeach
        </div>
        @endif

        @if($sectorItems)
        <h2 class="text-2xl font-bold text-white mt-16 mb-6" style="font-family:'Bricolage Grotesque',sans-serif">{{ __('products.sectors_title') }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($sectorItems as [$sUrl, $sTitle])
            <a href="{{ $sUrl }}" class="group flex items-center justify-between gap-3 bg-zinc-900/40 border border-zinc-800/50 rounded-2xl p-5 hover:border-violet-500/40 transition-colors">
                <span class="text-zinc-200 text-sm font-medium group-hover:text-violet-300 transition-colors">{{ $sTitle }}</span>
                <svg class="w-4 h-4 text-violet-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            @endforeach
        </div>
        @endif

        @if($guideItems)
        <h2 class="text-2xl font-bold text-white mt-16 mb-6" style="font-family:'Bricolage Grotesque',sans-serif">{{ __('products.guides_title') }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($guideItems as [$gUrl, $gTitle])
            <a href="{{ $gUrl }}" class="group flex items-center justify-between gap-3 bg-zinc-900/40 border border-zinc-800/50 rounded-2xl p-5 hover:border-violet-500/40 transition-colors">
                <span class="text-zinc-200 text-sm font-medium group-hover:text-violet-300 transition-colors">{{ $gTitle }}</span>
                <svg class="w-4 h-4 text-violet-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            @endforeach
        </div>
        @endif

        <div class="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-br from-violet-700 via-violet-600 to-indigo-700 p-8 sm:p-10 shadow-xl shadow-violet-900/30">
            <div class="absolute -top-24 -right-16 w-80 h-80 bg-fuchsia-400/30 rounded-full blur-[90px] pointer-events-none"></div>
            <div class="absolute -bottom-28 -left-20 w-80 h-80 bg-indigo-400/25 rounded-full blur-[90px] pointer-events-none"></div>
            <div class="absolute inset-0 pointer-events-none opacity-[0.08]" style="background-image:radial-gradient(#fff 1px,transparent 1px);background-size:22px 22px"></div>
            <div class="relative grid grid-cols-1 md:grid-cols-[1fr_auto] gap-8 items-center">
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/15 border border-white/25 text-white mb-4">{{ $product['badge'] }}</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-white mb-2" style="font-family:'Bricolage Grotesque',sans-serif">{{ __('products.cta_title', ['name' => $product['name']]) }}</h2>
                    <p class="text-violet-100 leading-relaxed max-w-xl">{{ $product['tagline'] }}</p>
                </div>
                <div class="flex flex-col sm:flex-row md:flex-col lg:flex-row gap-3">
                    <a href="{{ $product['url'] }}" target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center gap-2 bg-white text-violet-700 hover:bg-violet-50 font-semibold px-7 py-3.5 rounded-xl transition-all hover:scale-105 shadow-lg shadow-black/10 whitespace-nowrap">
                        {{ __('products.visit') }}: {{ parse_url($product['url'], PHP_URL_HOST) }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                    <a href="{{ lurl('contact') }}"
                       class="inline-flex items-center justify-center gap-2 border border-white/40 hover:bg-white/10 text-white font-semibold px-7 py-3.5 rounded-xl transition-all whitespace-nowrap">
                        {{ __('products.cta_contact') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
