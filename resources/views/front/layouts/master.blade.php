@php
    $logotips      = \App\Models\LogoTip::all();
    $vizit_karts   = \App\Models\VizitKart::all();
    $konverts      = \App\Models\Konvert::all();
    $styles        = \App\Models\FirmaStili::all();
    $veb_dasiyicis = \App\Models\VebDasiyici::with('numunes')->get();
    $veb_vesaits   = \App\Models\VebVesait::all();
    $lang          = session('lang', 'az');
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    {{-- Tema: seçim yadda saxlanır, səhifə açılmazdan əvvəl tətbiq olunur (yanıb-sönmə olmasın) --}}
    <script>try{var q=new URLSearchParams(location.search).get('theme');if(q)localStorage.setItem('theme',q);if(localStorage.getItem('theme')==='light')document.documentElement.classList.add('light')}catch(e){}</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="VUYowyHre6ewr9gpY1xcdfhkeZS4_JMKO52DzOTko1w">
    @php
        $pathNoindex = in_array(strtok(request()->getRequestUri(), '?'), config('seo.noindex_paths', []), true);
    @endphp
    <meta name="robots" content="@yield('robots', $pathNoindex ? 'noindex, follow' : 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1')">
    @php
        $siteBase  = 'https://rs-code.az';
        $curPath   = strtok(request()->getRequestUri(), '?');
        $ogLocale  = $lang === 'ru' ? 'ru_RU' : ($lang === 'en' ? 'en_US' : 'az_AZ');

        // Hreflang map — every AZ / EN / RU path triple
        $hreflangMap = [
            '/'                                 => ['az'=>'/',                                 'en'=>'/en',                           'ru'=>'/ru'],
            '/en'                               => ['az'=>'/',                                 'en'=>'/en',                           'ru'=>'/ru'],
            '/ru'                               => ['az'=>'/',                                 'en'=>'/en',                           'ru'=>'/ru'],
            '/haqqimizda'                       => ['az'=>'/haqqimizda',                       'en'=>'/about',                        'ru'=>'/o-nas'],
            '/about'                            => ['az'=>'/haqqimizda',                       'en'=>'/about',                        'ru'=>'/o-nas'],
            '/o-nas'                            => ['az'=>'/haqqimizda',                       'en'=>'/about',                        'ru'=>'/o-nas'],
            '/elaqe'                            => ['az'=>'/elaqe',                            'en'=>'/contact',                      'ru'=>'/kontakty'],
            '/contact'                          => ['az'=>'/elaqe',                            'en'=>'/contact',                      'ru'=>'/kontakty'],
            '/kontakty'                         => ['az'=>'/elaqe',                            'en'=>'/contact',                      'ru'=>'/kontakty'],
            '/xidmetler'                        => ['az'=>'/xidmetler',                        'en'=>'/services',                     'ru'=>'/uslugi'],
            '/services'                         => ['az'=>'/xidmetler',                        'en'=>'/services',                     'ru'=>'/uslugi'],
            '/uslugi'                           => ['az'=>'/xidmetler',                        'en'=>'/services',                     'ru'=>'/uslugi'],
            '/isler'                            => ['az'=>'/isler',                            'en'=>'/portfolio',                    'ru'=>'/portfolio-ru'],
            '/portfolio'                        => ['az'=>'/isler',                            'en'=>'/portfolio',                    'ru'=>'/portfolio-ru'],
            '/portfolio-ru'                     => ['az'=>'/isler',                            'en'=>'/portfolio',                    'ru'=>'/portfolio-ru'],
            '/bloqlar'                          => ['az'=>'/bloqlar',                          'en'=>'/blogs',                        'ru'=>'/blogi'],
            '/blogs'                            => ['az'=>'/bloqlar',                          'en'=>'/blogs',                        'ru'=>'/blogi'],
            '/blogi'                            => ['az'=>'/bloqlar',                          'en'=>'/blogs',                        'ru'=>'/blogi'],
            '/suallar'                          => ['az'=>'/suallar',                          'en'=>'/faq',                          'ru'=>'/chasto-zadavaemye-voprosy'],
            '/faq'                              => ['az'=>'/suallar',                          'en'=>'/faq',                          'ru'=>'/chasto-zadavaemye-voprosy'],
            '/chasto-zadavaemye-voprosy'        => ['az'=>'/suallar',                          'en'=>'/faq',                          'ru'=>'/chasto-zadavaemye-voprosy'],
            '/veb-saytlarin-hazirlanmasi'       => ['az'=>'/veb-saytlarin-hazirlanmasi',       'en'=>'/website-development',          'ru'=>'/razrabotka-sajtov'],
            '/website-development'              => ['az'=>'/veb-saytlarin-hazirlanmasi',       'en'=>'/website-development',          'ru'=>'/razrabotka-sajtov'],
            '/razrabotka-sajtov'                => ['az'=>'/veb-saytlarin-hazirlanmasi',       'en'=>'/website-development',          'ru'=>'/razrabotka-sajtov'],
            '/seo-xidmeti'                      => ['az'=>'/seo-xidmeti',                      'en'=>'/seo-services',                 'ru'=>'/seo-uslugi'],
            '/seo-services'                     => ['az'=>'/seo-xidmeti',                      'en'=>'/seo-services',                 'ru'=>'/seo-uslugi'],
            '/seo-uslugi'                       => ['az'=>'/seo-xidmeti',                      'en'=>'/seo-services',                 'ru'=>'/seo-uslugi'],
            '/domen-nedir'                      => ['az'=>'/domen-nedir',                      'en'=>'/what-is-domain',               'ru'=>'/chto-takoe-domen'],
            '/what-is-domain'                   => ['az'=>'/domen-nedir',                      'en'=>'/what-is-domain',               'ru'=>'/chto-takoe-domen'],
            '/chto-takoe-domen'                 => ['az'=>'/domen-nedir',                      'en'=>'/what-is-domain',               'ru'=>'/chto-takoe-domen'],
            '/ssl-sertifikati-nedir'            => ['az'=>'/ssl-sertifikati-nedir',            'en'=>'/what-is-ssl-certificate',      'ru'=>'/chto-takoe-ssl-sertifikat'],
            '/what-is-ssl-certificate'          => ['az'=>'/ssl-sertifikati-nedir',            'en'=>'/what-is-ssl-certificate',      'ru'=>'/chto-takoe-ssl-sertifikat'],
            '/chto-takoe-ssl-sertifikat'        => ['az'=>'/ssl-sertifikati-nedir',            'en'=>'/what-is-ssl-certificate',      'ru'=>'/chto-takoe-ssl-sertifikat'],
            '/smm-xidmeti'                      => ['az'=>'/smm-xidmeti',                      'en'=>'/smm-services',                 'ru'=>'/smm-uslugi'],
            '/smm-services'                     => ['az'=>'/smm-xidmeti',                      'en'=>'/smm-services',                 'ru'=>'/smm-uslugi'],
            '/smm-uslugi'                       => ['az'=>'/smm-xidmeti',                      'en'=>'/smm-services',                 'ru'=>'/smm-uslugi'],
            '/google-reklamlari'                => ['az'=>'/google-reklamlari',                'en'=>'/google-ads',                   'ru'=>'/reklama-google'],
            '/google-ads'                       => ['az'=>'/google-reklamlari',                'en'=>'/google-ads',                   'ru'=>'/reklama-google'],
            '/reklama-google'                   => ['az'=>'/google-reklamlari',                'en'=>'/google-ads',                   'ru'=>'/reklama-google'],
            '/loqo-hazirlanmasi'                => ['az'=>'/loqo-hazirlanmasi',                'en'=>'/logo-design',                  'ru'=>'/razrabotka-logo'],
            '/logo-design'                      => ['az'=>'/loqo-hazirlanmasi',                'en'=>'/logo-design',                  'ru'=>'/razrabotka-logo'],
            '/razrabotka-logo'                  => ['az'=>'/loqo-hazirlanmasi',                'en'=>'/logo-design',                  'ru'=>'/razrabotka-logo'],
            '/facebook-ve-instagram-reklamlari' => ['az'=>'/facebook-ve-instagram-reklamlari', 'en'=>'/facebook-instagram-ads',       'ru'=>'/reklama-facebook-instagram'],
            '/facebook-instagram-ads'           => ['az'=>'/facebook-ve-instagram-reklamlari', 'en'=>'/facebook-instagram-ads',       'ru'=>'/reklama-facebook-instagram'],
            '/reklama-facebook-instagram'       => ['az'=>'/facebook-ve-instagram-reklamlari', 'en'=>'/facebook-instagram-ads',       'ru'=>'/reklama-facebook-instagram'],
            '/backlink-nedir'                   => ['az'=>'/backlink-nedir',                   'en'=>'/what-is-backlink',             'ru'=>'/chto-takoe-backlink'],
            '/what-is-backlink'                 => ['az'=>'/backlink-nedir',                   'en'=>'/what-is-backlink',             'ru'=>'/chto-takoe-backlink'],
            '/chto-takoe-backlink'              => ['az'=>'/backlink-nedir',                   'en'=>'/what-is-backlink',             'ru'=>'/chto-takoe-backlink'],
            '/kontent-marketinq'                => ['az'=>'/kontent-marketinq',                'en'=>'/content-marketing',            'ru'=>'/kontent-marketing'],
            '/content-marketing'                => ['az'=>'/kontent-marketinq',                'en'=>'/content-marketing',            'ru'=>'/kontent-marketing'],
            '/kontent-marketing'                => ['az'=>'/kontent-marketinq',                'en'=>'/content-marketing',            'ru'=>'/kontent-marketing'],
            '/texniki-destek'                   => ['az'=>'/texniki-destek',                   'en'=>'/technical-support',            'ru'=>'/tekhnicheskaya-podderzhka'],
            '/technical-support'                => ['az'=>'/texniki-destek',                   'en'=>'/technical-support',            'ru'=>'/tekhnicheskaya-podderzhka'],
            '/tekhnicheskaya-podderzhka'        => ['az'=>'/texniki-destek',                   'en'=>'/technical-support',            'ru'=>'/tekhnicheskaya-podderzhka'],
            '/korporativ-email'                 => ['az'=>'/korporativ-email',                 'en'=>'/corporate-email',              'ru'=>'/korporativnaya-pochta'],
            '/corporate-email'                  => ['az'=>'/korporativ-email',                 'en'=>'/corporate-email',              'ru'=>'/korporativnaya-pochta'],
            '/korporativnaya-pochta'            => ['az'=>'/korporativ-email',                 'en'=>'/corporate-email',              'ru'=>'/korporativnaya-pochta'],
        ];
        $lookupPath   = rtrim($curPath, '/') ?: '/';
        $hreflangAlts = $hreflangMap[$lookupPath] ?? null;
        // noindex dil versiyası hreflang qrupuna daxil edilmir; header dil keçidi üçün tam xəritə qalır
        $hreflangShow = $pathNoindex ? [] : array_filter($hreflangAlts ?? [], fn ($p) => !in_array($p, config('seo.noindex_paths', []), true));
    @endphp
    <title>@yield('title', 'RS Code')</title>
    <meta name="description"         content="@yield('description', 'RS Code — Bakıda proqram yazılması, veb sayt, mobil tətbiq, CRM/ERP, loqo dizaynı, SMM və SEO xidmətləri. Biznesinizi rəqəmsal dünyaya daşıyırıq.')">
    @if($__env->yieldContent('keywords'))<meta name="keywords" content="@yield('keywords')">@endif
    @if($__env->yieldContent('author'))<meta name="author"   content="@yield('author')">@endif
    <link rel="canonical"            href="@yield('canonical', $siteBase . $curPath)">
    @hasSection('hreflang')
        @yield('hreflang')
    @elseif(count($hreflangShow) > 1)
    @foreach($hreflangShow as $hl => $hp)
    <link rel="alternate" hreflang="{{ $hl }}"        href="{{ $siteBase . $hp }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $siteBase . $hreflangAlts['az'] }}">
    @endif
    <meta property="og:type"         content="@yield('og_type', 'website')">
    <meta property="og:url"          content="@yield('canonical', $siteBase . $curPath)">
    <meta property="og:title"        content="{!! $__env->yieldContent('og_title') ?: $__env->yieldContent('title', 'RS Code') !!}">
    <meta property="og:description"  content="{!! $__env->yieldContent('og_desc') ?: $__env->yieldContent('description', 'RS Code — Bakıda proqram yazılması, veb sayt, mobil tətbiq, CRM/ERP, loqo dizaynı, SMM və SEO xidmətləri.') !!}">
    <meta property="og:image"        content="@yield('og_image', $siteBase . '/img/og-default.jpg')">
    <meta property="og:image:width"  content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name"    content="RS Code">
    <meta property="og:locale"       content="{{ $ogLocale }}">
    @if($__env->yieldContent('og_published'))
    <meta property="article:published_time" content="{{ $__env->yieldContent('og_published') }}">
    <meta property="article:modified_time"  content="{{ $__env->yieldContent('og_modified') }}">
    <meta property="article:author"         content="@yield('article_author', 'RS Code')">
    <meta property="article:section"        content="@yield('article_section', 'Blog')">
    @if($__env->yieldContent('article_tag'))<meta property="article:tag" content="@yield('article_tag')">@endif
    @endif
    @stack('head_extra')
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:site"        content="@rscodeaz">
    <meta name="twitter:title"       content="{!! $__env->yieldContent('og_title') ?: $__env->yieldContent('title', 'RS Code') !!}">
    <meta name="twitter:description" content="{!! $__env->yieldContent('og_desc') ?: $__env->yieldContent('description', 'RS Code — Bakıda proqram yazılması, veb sayt, mobil tətbiq, CRM/ERP, loqo dizaynı, SMM və SEO xidmətləri.') !!}">
    <meta name="twitter:image"       content="@yield('og_image', $siteBase . '/img/og-default.jpg')">

    {{-- PWA --}}
    <link rel="manifest"             href="/manifest.json">
    <meta name="theme-color"         content="#0B3B2E">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="RS Code">
    <link rel="apple-touch-icon"     href="{{ asset('img/apple-touch-icon.png') }}?v=3">
    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('img/132.png') }}?v=3">
    <script type="application/ld+json">
    @verbatim
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "ProfessionalService",
          "@id": "https://rs-code.az/#organization",
          "name": "RS Code",
          "url": "https://rs-code.az",
          "logo": "https://rs-code.az/img/rs-code.png",
          "image": "https://rs-code.az/img/og-default.jpg",
          "description": "RS Code — Bakıda veb sayt, mobil tətbiq, POS və LMS sistemləri, sifarişlə proqram təminatı, SEO, Google reklamı və brendinq xidmətləri göstərən IT şirkəti.",
          "telephone": "+994775829989",
          "email": "info@rs-code.az",
          "address": {
            "@type": "PostalAddress",
            "addressLocality": "Bakı",
            "addressCountry": "AZ"
          },
          "areaServed": { "@type": "Country", "name": "Azerbaijan" },
          "priceRange": "$$",
          "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+994775829989",
            "email": "info@rs-code.az",
            "contactType": "customer service",
            "availableLanguage": ["az", "ru", "en"]
          },
          "sameAs": [
            "https://www.instagram.com/rs_code.az",
            "https://www.facebook.com/rscode.az",
            "https://www.linkedin.com/company/rs-code-az"
          ],
          "knowsAbout": [
            "Veb sayt hazırlanması",
            "Landing page",
            "Mobil tətbiq hazırlanması",
            "POS sistemi",
            "LMS və onlayn kurs platforması",
            "Laravel",
            "SEO",
            "Google Ads",
            "SMM",
            "Loqo dizaynı",
            "Korporativ üslub"
          ],
          "serviceType": [
            "Proqram yazılması",
            "Veb sayt hazırlanması",
            "Mobil tətbiq hazırlanması",
            "CRM sistemi",
            "ERP sistemi",
            "Loqo dizaynı",
            "SMM xidməti",
            "SEO xidməti",
            "Google reklamları"
          ]
        },
        {
          "@type": "WebSite",
          "@id": "https://rs-code.az/#website",
          "url": "https://rs-code.az",
          "name": "RS Code",
          "inLanguage": ["az", "en", "ru"],
          "publisher": { "@id": "https://rs-code.az/#organization" }
        }
      ]
    }
    @endverbatim
    </script>
    {{-- Google Fonts — non-blocking (eliminates render-blocking penalty) --}}
    {{-- preconnect to gstatic early so woff2 TLS handshake is already done when font CSS arrives --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link rel="preload" as="style"
          href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Inter:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" media="print" onload="this.media='all'"
          href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Inter:wght@300;400;500;600;700&display=swap">
    <noscript>
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Inter:wght@300;400;500;600;700&display=swap">
    </noscript>
    {{-- Inline critical font-family so text renders immediately with system fallback --}}
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif }
        .font-display, [style*="Bricolage"] { font-family: 'Bricolage Grotesque', 'Inter', system-ui, sans-serif }
        /* Inline toast — replaces Toastr CDN */
        .rs-toast{position:fixed;bottom:24px;right:24px;z-index:9999;padding:14px 20px;border-radius:12px;font-size:14px;font-weight:500;color:#fff;background:#3f3f46;box-shadow:0 8px 32px rgba(0,0,0,.45);opacity:0;transform:translateY(10px);transition:opacity .3s,transform .3s;max-width:360px;pointer-events:none}
        .rs-toast.rs-show{opacity:1;transform:translateY(0)}
        .rs-toast.rs-success{background:#16a34a}
        .rs-toast.rs-error{background:#dc2626}
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-K9JNJ6R0KS"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-K9JNJ6R0KS');
    </script>
</head>
<body class="bg-[#09090b] text-zinc-100 antialiased overflow-x-hidden" x-data="{ orderModal: false, activeModal: '' }">

    @include('front.layouts.header')

    <main>@yield('content')</main>

    @include('front.layouts.footer')

    {{-- Brif / Sifaris Modal --}}
    @include('front.includes.sifaris')

    {{-- Brif modals — vanilla JS, no jQuery / Toastr CDN dependency --}}
    <script>
    (function(){
        var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Lightweight toast — replaces Toastr
        function showToast(msg, type) {
            var t = document.createElement('div');
            t.className = 'rs-toast rs-' + (type || 'success');
            t.textContent = msg;
            document.body.appendChild(t);
            requestAnimationFrame(function(){ t.classList.add('rs-show'); });
            setTimeout(function(){
                t.classList.remove('rs-show');
                setTimeout(function(){ t.remove(); }, 350);
            }, 4000);
        }

        function submitBrif(btnSel, formId, route) {
            var btn = document.querySelector(btnSel);
            if (!btn) return;
            btn.addEventListener('click', function(){
                var form = document.getElementById(formId);

                // Clear previous errors (Phase 1 — reads before writes)
                var invalids = form.querySelectorAll('.is-invalid');
                var errEls   = form.querySelectorAll('[class$="-error"]');

                // Phase 2 — batch writes
                invalids.forEach(function(el){ el.classList.remove('is-invalid'); });
                errEls.forEach(function(el){ el.innerHTML = ''; });

                fetch(route, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                    body: new FormData(form)
                })
                .then(function(res){
                    return res.json().then(function(json){ return { ok: res.ok, json: json }; });
                })
                .then(function(r){
                    if (r.ok) {
                        var mc = document.querySelector('.modal-close');
                        if (mc) mc.click();
                        form.reset();
                        showToast(r.json.message, 'success');
                    } else {
                        var errors = r.json.errors || {};
                        // Phase 1: collect all field refs (reads only)
                        var fieldMap = Object.keys(errors).map(function(fieldName){
                            var messages = errors[fieldName];
                            var msg   = Array.isArray(messages) ? messages[0] : messages;
                            var field = form.querySelector('[name="' + fieldName + '"]')
                                     || form.querySelector('[name="' + fieldName + '[]"]');
                            return { fieldName: fieldName, msg: msg, field: field };
                        });
                        // Phase 2: batch DOM writes
                        var firstField = null;
                        fieldMap.forEach(function(item){
                            var errEl = form.querySelector('.' + item.fieldName + '-error');
                            if (errEl) errEl.innerHTML = item.msg;
                            if (item.field) {
                                item.field.classList.add('is-invalid');
                                if (!firstField) firstField = item.field;
                            }
                        });
                        // Phase 3: single layout read after all writes
                        if (firstField) {
                            requestAnimationFrame(function(){
                                firstField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                setTimeout(function(){ firstField.focus(); }, 350);
                            });
                        }
                    }
                })
                .catch(function(){});
            });
        }

        document.addEventListener('DOMContentLoaded', function(){
            submitBrif('#modalOneBtn',   'brifModalOne',   '{{ route("front.brif.modal.one") }}');
            submitBrif('#modalTwoBtn',   'brifModalTwo',   '{{ route("front.brif.modal.two") }}');
            submitBrif('#modalThreeBtn', 'brifModalThree', '{{ route("front.brif.modal.three") }}');
            submitBrif('#modalFourBtn',  'brifModalFour',  '{{ route("front.brif.modal.four") }}');
            submitBrif('#brifModalFivez','brifModalFive',  '{{ route("front.brif.modal.five") }}');
        });
    })();
    </script>
    @stack('scripts')
    <script>
    (function(){
        var TRACK_URL = '{{ route("track.click") }}';
        var CSRF     = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        var HOST     = window.location.hostname;

        document.addEventListener('click', function(e){
            var a = e.target.closest('a');
            if (!a) return;
            var href = a.getAttribute('href');
            if (!href || href === '#' || href.startsWith('javascript')) return;

            // Absolute href
            var abs = href;
            if (href.startsWith('/') || (!href.startsWith('http') && !href.startsWith('tel:') && !href.startsWith('mailto:'))) {
                abs = window.location.origin + (href.startsWith('/') ? href : '/' + href);
            }

            // textContent instead of innerText — no layout recalculation (avoids forced reflow)
            var text = (a.textContent || a.getAttribute('aria-label') || '').trim().replace(/\s+/g,' ').slice(0, 200);

            // Fire-and-forget beacon
            if (navigator.sendBeacon) {
                var fd = new FormData();
                fd.append('href', abs);
                fd.append('page', window.location.href);
                fd.append('text', text);
                fd.append('_token', CSRF);
                navigator.sendBeacon(TRACK_URL, fd);
            } else {
                fetch(TRACK_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                    body: JSON.stringify({ href: abs, page: window.location.href, text: text }),
                    keepalive: true
                }).catch(function(){});
            }
        }, true);
    })();
    </script>
    {{-- PWA Service Worker --}}
    <script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register('/sw.js', { scope: '/' })
                .catch(function(){});
        });
    }
    </script>
</body>
</html>
