<header
    x-data="{ open: false, scrolled: false }"
    @scroll.window="scrolled = window.scrollY > 40"
    :class="open ? '' : (scrolled ? 'bg-[#09090b]/90 backdrop-blur-xl border-b border-zinc-800/60 shadow-xl shadow-black/20' : 'bg-transparent')"
    class="fixed top-0 inset-x-0 z-50 transition-all duration-500">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">

            {{-- Logo --}}
            <a href="{{ lurl('home') }}" class="flex items-center gap-2 shrink-0">
                <img src="{{ asset('img/rs-code.png') }}?v=3" alt="RS Code" class="logo-dark h-8 lg:h-9 w-auto" width="827" height="192"><img src="{{ asset('img/rs-code-light.png') }}?v=3" alt="RS Code" class="logo-light h-8 lg:h-9 w-auto" width="827" height="192">
            </a>

            {{-- Desktop Nav --}}
            <nav class="hidden lg:flex items-center gap-1">
                @php
                    $navUrls = [
                        'az' => ['about' => '/haqqimizda', 'portfolio' => '/isler',        'blogs' => '/bloqlar', 'faq' => '/suallar',                     'contact' => '/elaqe'],
                        'en' => ['about' => '/about',      'portfolio' => '/portfolio',     'blogs' => '/blogs',   'faq' => '/faq',                         'contact' => '/contact'],
                        'ru' => ['about' => '/o-nas',      'portfolio' => '/portfolio-ru',  'blogs' => '/blogi',   'faq' => '/chasto-zadavaemye-voprosy',    'contact' => '/kontakty'],
                    ];
                    $nu = $navUrls[$lang] ?? $navUrls['az'];
                    $navItems = [
                        ['url' => '/',             'label' => __('index.main'),     'seg' => ''],
                        // Xidmətlər dropdown comes here (rendered separately below)
                        ['url' => $nu['portfolio'],'label' => __('index.projects'), 'seg' => 'portfolio'],
                        ['url' => $nu['blogs'],    'label' => __('index.blog'),      'seg' => 'blogs'],
                        ['url' => $nu['about'],    'label' => __('index.about'),     'seg' => 'about'],
                        ['url' => $nu['contact'],  'label' => __('index.contact'),   'seg' => 'contact'],
                    ];
                @endphp

                @php $seg1 = Request::segment(1); @endphp


@php
    $products = [
        ['/mehsullar/rspos', 'RS POS', ['az' => 'Bulud əsaslı POS və kassa proqramı', 'en' => 'Cloud POS and cash register software', 'ru' => 'Облачная POS и кассовая программа'][$lang] ?? 'Bulud əsaslı POS və kassa proqramı'],
        ['/mehsullar/kursometr', 'Kursometr', ['az' => 'Müəllimlər üçün dərs idarəetmə platforması', 'en' => 'Class management platform for teachers', 'ru' => 'Платформа управления уроками для учителей'][$lang] ?? 'Müəllimlər üçün dərs idarəetmə platforması'],
        ['/mehsullar/dovrun', 'Dovrun', ['az' => 'WhatsApp, Instagram və Facebook üçün omnichannel CRM', 'en' => 'Omnichannel CRM for WhatsApp, Instagram and Facebook', 'ru' => 'Омниканальная CRM для WhatsApp, Instagram и Facebook'][$lang] ?? 'WhatsApp, Instagram və Facebook üçün omnichannel CRM'],
    ];
    $productsLabel = ['az' => 'Məhsullar', 'en' => 'Products', 'ru' => 'Продукты'][$lang] ?? 'Məhsullar';
@endphp
                {{-- Xidmətlər dropdown — ikinci sırada --}}
                <div class="relative" x-data="{ open: false }" @mouseenter="open=true" @mouseleave="open=false">
                    <button class="whitespace-nowrap px-4 py-2 text-sm font-medium text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/60 rounded-lg transition-all flex items-center gap-1">
                        {{ __('index.services') }}
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                         class="absolute top-full left-0 w-64 pt-2 z-50">
                        <div class="bg-zinc-900 border border-zinc-800 rounded-xl shadow-2xl shadow-black/50 p-2">
                        @php
                        $serviceSlugs = [
                            'az' => [
                                '/veb-saytlarin-hazirlanmasi',
                                '/loqo-hazirlanmasi',
                                '/korporativ-email',
                                '/seo-xidmeti',
                                '/google-reklamlari',
                                '/smm-xidmeti',
                                '/texniki-destek',
                            ],
                            'en' => [
                                '/website-development',
                                '/logo-design',
                                '/corporate-email',
                                '/seo-services',
                                '/google-ads',
                                '/smm-services',
                                '/technical-support',
                            ],
                            'ru' => [
                                '/razrabotka-sajtov',
                                '/razrabotka-logo',
                                '/korporativnaya-pochta',
                                '/seo-uslugi',
                                '/reklama-google',
                                '/smm-uslugi',
                                '/tekhnicheskaya-podderzhka',
                            ],
                        ];
                        $slugs = $serviceSlugs[$lang] ?? $serviceSlugs['az'];
                        $services = [
                            [$slugs[0], __('index.header1')],
                            [$slugs[1], __('index.header3')],
                            [$slugs[2], __('index.header4')],
                            [$slugs[3], __('index.header5')],
                            [$slugs[4], __('index.header6')],
                            [$slugs[5], __('index.header9')],
                            [$slugs[6], __('index.header7')],
                        ]; @endphp
                        @foreach($services as [$href, $label])
                        <a href="{{ $href }}" class="flex items-center gap-3 px-3 py-2.5 text-sm text-zinc-400 hover:text-violet-400 hover:bg-violet-500/10 rounded-lg transition-all">
                            <span class="w-1.5 h-1.5 rounded-full bg-violet-500 shrink-0"></span>
                            {{ $label }}
                        </a>
                        @endforeach
                        </div>
                    </div>
                </div>

                {{-- Məhsullar dropdown --}}
                <div class="relative" x-data="{ open: false }" @mouseenter="open=true" @mouseleave="open=false">
                    <a href="/mehsullar" class="whitespace-nowrap px-4 py-2 text-sm font-medium text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/60 rounded-lg transition-all flex items-center gap-1">
                        {{ $productsLabel }}
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div x-show="open" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                         class="absolute top-full left-0 w-72 pt-2 z-50">
                        <div class="bg-zinc-900 border border-zinc-800 rounded-xl shadow-2xl shadow-black/50 p-2">
                        @foreach($products as [$href, $title, $sub])
                        <a href="{{ $href }}" class="flex items-start gap-3 px-3 py-2.5 rounded-lg hover:bg-violet-500/10 transition-all group">
                            <span class="w-1.5 h-1.5 mt-2 rounded-full bg-violet-500 shrink-0"></span>
                            <span>
                                <span class="block text-sm font-medium text-zinc-200 group-hover:text-violet-400">{{ $title }}</span>
                                <span class="block text-xs text-zinc-500">{{ $sub }}</span>
                            </span>
                        </a>
                        @endforeach
                        </div>
                    </div>
                </div>

                {{-- Portfolio, Blog, Haqqımızda, Əlaqə --}}
                @foreach($navItems as $item)
                    @if($item['seg'] !== '')
                        @php
                            $active = ($item['seg'] === 'about'     && in_array($seg1, ['about','haqqimizda','o-nas']))
                                   || ($item['seg'] === 'portfolio' && in_array($seg1, ['portfolio','isler','portfolio-ru']))
                                   || ($item['seg'] === 'blogs'     && in_array($seg1, ['blogs','bloqlar','blogi']))
                                   || ($item['seg'] === 'contact'   && in_array($seg1, ['contact','elaqe','kontakty']));
                        @endphp
                        <a href="{{ $item['url'] }}"
                           class="whitespace-nowrap px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200
                                  {{ $active ? 'text-violet-400 bg-violet-500/10' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/60' }}">
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach
            </nav>

            {{-- Right: Lang + CTA --}}
            <div class="hidden lg:flex items-center gap-4">
                {{-- Tema --}}
                <button type="button" onclick="(function(){var r=document.documentElement;r.classList.toggle('light');try{localStorage.setItem('theme',r.classList.contains('light')?'light':'dark')}catch(e){}})()"
                        aria-label="Açıq / tünd rejim" title="Açıq / tünd rejim"
                        class="p-2 rounded-lg text-zinc-400 hover:text-violet-400 hover:bg-zinc-800/60 transition-all">
                    <svg class="theme-moon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg class="theme-sun w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
                {{-- Language --}}
                <div class="flex items-center gap-1 bg-zinc-800/40 rounded-lg p-1">
                    @foreach(['az','ru','en'] as $l)
                    @php
                        // SEO: dil keçidi birbaşa son URL-ə (302 /language/ yönləndirməsi yox); alternativi olmayan səhifədə nofollow
                        $langHref = isset($blogLangLinks) ? $blogLangLinks[$l] : (!empty($hreflangAlts[$l]) ? $hreflangAlts[$l] : null);
                    @endphp
                    <a href="{{ $langHref ?? route('front.lang', ['lang' => $l, 'from' => request()->path()]) }}" @if(!$langHref) rel="nofollow" @endif
                       class="px-2.5 py-1 text-xs font-semibold rounded-md transition-all
                              {{ $lang === $l ? 'bg-violet-600 text-white' : 'text-zinc-500 hover:text-zinc-200' }}">
                        {{ strtoupper($l) }}
                    </a>
                    @endforeach
                </div>

                {{-- CTA --}}
                <button @click="orderModal = true"
                        class="whitespace-nowrap bg-violet-700 hover:bg-violet-600 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-all hover:scale-105 hover:shadow-lg hover:shadow-violet-700/30">
                    {{ __('index.order') }}
                </button>
            </div>

            {{-- Tema (mobil) --}}
            <button type="button" onclick="(function(){var r=document.documentElement;r.classList.toggle('light');try{localStorage.setItem('theme',r.classList.contains('light')?'light':'dark')}catch(e){}})()"
                        aria-label="Açıq / tünd rejim" title="Açıq / tünd rejim"
                        class="lg:hidden ml-auto mr-1 p-2 rounded-lg text-zinc-400 hover:text-violet-400 hover:bg-zinc-800/60 transition-all">
                    <svg class="theme-moon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg class="theme-sun w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
            {{-- Mobile burger --}}
            <button @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-menu" aria-label="Menyunu aç/bağla" class="lg:hidden text-zinc-400 hover:text-white p-2">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open"  class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu — full-screen overlay --}}
    <div id="mobile-menu" x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display:none"
         class="lg:hidden fixed inset-0 z-[60] bg-[#09090b] flex flex-col">

        {{-- Top bar --}}
        <div class="flex items-center justify-between h-16 px-4 border-b border-zinc-800/60 shrink-0">
            <a href="{{ lurl('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('img/rs-code.png') }}?v=3" alt="RS Code" class="logo-dark h-8 w-auto" width="827" height="192"><img src="{{ asset('img/rs-code-light.png') }}?v=3" alt="RS Code" class="logo-light h-8 w-auto" width="827" height="192">
            </a>
            <button @click="open = false" class="text-zinc-400 hover:text-white p-2 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Nav links --}}
        <nav class="flex flex-col gap-0.5 px-3 py-4 flex-1 overflow-y-auto">
            <div x-data="{ sub: false }">
                <button @click="sub = !sub" class="w-full flex items-center justify-between px-4 py-3.5 text-sm font-medium text-zinc-300 hover:text-violet-400 hover:bg-violet-500/10 rounded-xl transition-all">{{ __('index.services') }} <svg class="w-4 h-4 transition-transform" :class="sub ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></button>
                <div x-show="sub" x-transition class="pl-4 flex flex-col gap-0.5 pb-1">
                    @foreach($services as [$href, $label])
                    <a href="{{ $href }}" @click="open=false" class="px-4 py-2.5 text-sm text-zinc-400 hover:text-violet-400 hover:bg-violet-500/10 rounded-lg transition-all">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
            <div x-data="{ sub: false }">
                <button @click="sub = !sub" class="w-full flex items-center justify-between px-4 py-3.5 text-sm font-medium text-zinc-300 hover:text-violet-400 hover:bg-violet-500/10 rounded-xl transition-all">{{ $productsLabel }} <svg class="w-4 h-4 transition-transform" :class="sub ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></button>
                <div x-show="sub" x-transition class="pl-4 flex flex-col gap-0.5 pb-1">
                    <a href="/mehsullar" @click="open=false" class="px-4 py-2.5 text-sm text-violet-400 hover:bg-violet-500/10 rounded-lg transition-all">{{ ['az' => 'Bütün məhsullar', 'en' => 'All products', 'ru' => 'Все продукты'][$lang] ?? 'Bütün məhsullar' }} →</a>
                    @foreach($products as [$href, $title, $sub])
                    <a href="{{ $href }}" @click="open=false" class="px-4 py-2.5 rounded-lg hover:bg-violet-500/10 transition-all"><span class="block text-sm text-zinc-300">{{ $title }}</span><span class="block text-xs text-zinc-500">{{ $sub }}</span></a>
                    @endforeach
                </div>
            </div>
            <a href="{{ $nu['portfolio'] }}" @click="open=false" class="px-4 py-3.5 text-sm font-medium text-zinc-300 hover:text-violet-400 hover:bg-violet-500/10 rounded-xl transition-all">{{ __('index.projects') }}</a>
            <a href="{{ $nu['about'] }}"    @click="open=false" class="px-4 py-3.5 text-sm font-medium text-zinc-300 hover:text-violet-400 hover:bg-violet-500/10 rounded-xl transition-all">{{ __('index.about') }}</a>
            <a href="{{ $nu['blogs'] }}"    @click="open=false" class="px-4 py-3.5 text-sm font-medium text-zinc-300 hover:text-violet-400 hover:bg-violet-500/10 rounded-xl transition-all">{{ __('index.blog') }}</a>
            <a href="{{ $nu['faq'] }}"      @click="open=false" class="px-4 py-3.5 text-sm font-medium text-zinc-300 hover:text-violet-400 hover:bg-violet-500/10 rounded-xl transition-all">{{ __('index.faq') }}</a>
            <a href="{{ $nu['contact'] }}"  @click="open=false" class="px-4 py-3.5 text-sm font-medium text-zinc-300 hover:text-violet-400 hover:bg-violet-500/10 rounded-xl transition-all">{{ __('index.contact') }}</a>
        </nav>

        {{-- Bottom: lang + CTA --}}
        <div class="flex items-center justify-between px-4 py-5 border-t border-zinc-800/60 shrink-0">
            <div class="flex items-center gap-1 bg-zinc-800/60 rounded-lg p-1">
                @foreach(['az','ru','en'] as $l)
                @php
                        // SEO: dil keçidi birbaşa son URL-ə (302 /language/ yönləndirməsi yox); alternativi olmayan səhifədə nofollow
                        $langHref = isset($blogLangLinks) ? $blogLangLinks[$l] : (!empty($hreflangAlts[$l]) ? $hreflangAlts[$l] : null);
                    @endphp
                    <a href="{{ $langHref ?? route('front.lang', ['lang' => $l, 'from' => request()->path()]) }}" @if(!$langHref) rel="nofollow" @endif
                   class="px-2.5 py-1 text-xs font-semibold rounded-md transition-all
                          {{ $lang === $l ? 'bg-violet-600 text-white' : 'text-zinc-500 hover:text-zinc-200' }}">
                    {{ strtoupper($l) }}
                </a>
                @endforeach
            </div>
            <button @click="orderModal = true; open = false"
                    class="whitespace-nowrap bg-violet-700 hover:bg-violet-600 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-all">
                {{ __('index.order') }}
            </button>
        </div>
    </div>
</header>
