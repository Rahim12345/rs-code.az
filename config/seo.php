<?php

// 2026-12-17 SEO bərpası. Tarixlər dəyişikliyin real tarixidir — məzmun dəyişmədən yeniləmə.
return [
    // Axtarış tələbi olmayan statik dil versiyaları: noindex, sitemap və hreflang-dan çıxır (səhifə açıq qalır)
    'noindex_paths' => [
        '/what-is-backlink',
        '/what-is-ssl-certificate',
        '/content-marketing',
        '/kontent-marketing',
    ],

    // Məzmunu həqiqətən dəyişən statik səhifələr → sitemap lastmod
    'page_lastmod' => array_fill_keys([
        '/veb-saytlarin-hazirlanmasi', '/website-development', '/razrabotka-sajtov',
        '/seo-xidmeti', '/seo-services', '/seo-uslugi',
        '/google-reklamlari', '/google-ads', '/reklama-google',
        '/facebook-ve-instagram-reklamlari', '/facebook-instagram-ads', '/reklama-facebook-instagram',
        '/loqo-hazirlanmasi', '/logo-design', '/razrabotka-logo',
        '/texniki-destek', '/technical-support', '/tekhnicheskaya-podderzhka',
        '/ssl-sertifikati-nedir', '/chto-takoe-ssl-sertifikat',
        '/backlink-nedir', '/chto-takoe-backlink',
    ], '2026-12-17') + [
        '/mehsullar/dovrun' => '2026-12-04',
    ],

    // /sitemap-cleanup.xml bu tarixdən sonra 404 verir və robots.txt-dən çıxır (GSC-dən də silinməlidir)
    'cleanup_until' => '2027-02-28',

    // blog id və ya "id:dil" → noindex/301 tarixi (yoxdursa 2026-12-17)
    'cleanup_dates' => array_fill_keys([27, 35, 70, 71, 78, 79, 80, 81, 82, 85, 86, 88, 89, 90], '2026-12-07')
        + array_fill_keys(array_map(fn ($id) => $id . ':en', [45, 61, 62, 64, 65, 67, 68, 69, 72, 73, 74, 75, 76, 77, 83, 84]), '2026-12-10')
        // 2026-12-30: kütləvi şablon yazılar noindex, saxlanan yazıların EN/RU versiyaları noindex
        + array_fill_keys([18, 34, 36, 37, 38, 39, 40, 41, 43, 44, 46, 48, 50, 51, 52, 58, 59, 61, 62, 67, 68, 69, 72, 73, 74, 75, 76, 77, 83, 84], '2026-12-30')
        + array_fill_keys(array_merge(...array_map(fn ($id) => [$id . ':en', $id . ':ru'], [17, 24, 25, 26, 28, 30, 32, 33, 42, 45, 47, 49, 53, 54, 55, 56, 57, 60, 63, 66, 87, 91, 92])), '2026-12-30'),
];
