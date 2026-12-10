<?php

if (!function_exists('lurl')) {
    /**
     * Cari dilə uyğun səhifə URL-i: lurl('contact') → /elaqe | /contact | /kontakty
     */
    function lurl(string $page): string
    {
        static $map = [
            'az' => ['home' => '/',   'about' => '/haqqimizda', 'services' => '/xidmetler', 'portfolio' => '/isler',        'blogs' => '/bloqlar', 'faq' => '/suallar',                  'contact' => '/elaqe'],
            'en' => ['home' => '/en', 'about' => '/about',      'services' => '/services',  'portfolio' => '/portfolio',     'blogs' => '/blogs',   'faq' => '/faq',                      'contact' => '/contact'],
            'ru' => ['home' => '/ru', 'about' => '/o-nas',      'services' => '/uslugi',    'portfolio' => '/portfolio-ru',  'blogs' => '/blogi',   'faq' => '/chasto-zadavaemye-voprosy', 'contact' => '/kontakty'],
        ];

        $lang = $map[app()->getLocale()] ?? $map['az'];

        return $lang[$page] ?? '/';
    }
}

if (!function_exists('pimg')) {
    /**
     * Layihə şəklinin URL-i + dəyişmə vaxtı versiyası (şəkil yenilənəndə CDN keşi köhnəni göstərməsin)
     */
    function pimg(?string $file): string
    {
        $path = public_path('images/projects/' . $file);

        return asset('images/projects/' . $file) . (is_file($path) ? '?v=' . filemtime($path) : '');
    }
}

if (!function_exists('bimg')) {
    /**
     * Bloq şəklinin URL-i + dəyişmə vaxtı versiyası (CDN köhnə və ya xətalı keşi göstərməsin)
     */
    function bimg(?string $file): string
    {
        $path = public_path('images/blog/' . $file);

        return asset('images/blog/' . $file) . (is_file($path) ? '?v=' . filemtime($path) : '');
    }
}


if (!function_exists('rs_author_person')) {
    /**
     * Bloq müəllifi üçün schema.org Person (E-E-A-T, 2026-12-10). Yalnız doğru məlumat:
     * ad/rol Team cədvəlindən (Backend Developer) və qurucu kimi; məhsullar /mehsullar səhifələrindən.
     */
    function rs_author_person(?string $lang = null): array
    {
        $lang = $lang ?: app()->getLocale();
        $name = ['az' => 'Rahim Süleymanov', 'en' => 'Rahim Suleymanov', 'ru' => 'Рахим Сулейманов'][$lang] ?? 'Rahim Süleymanov';
        $job  = ['az' => 'Qurucu, backend developer', 'en' => 'Founder, backend developer', 'ru' => 'Основатель, backend-разработчик'][$lang] ?? 'Founder, backend developer';
        $about = ['az' => '/haqqimizda', 'en' => '/about', 'ru' => '/o-nas'][$lang] ?? '/haqqimizda';

        return [
            '@type'      => 'Person',
            '@id'        => 'https://rs-code.az/haqqimizda#rahim-suleymanov',
            'name'       => $name,
            'alternateName' => 'Rahim Süleymanov',
            'jobTitle'   => $job,
            'url'        => 'https://rs-code.az' . $about . '#rahim-suleymanov',
            'image'      => 'https://rs-code.az/files/teams/rahim-suleymanov.jpg',
            'worksFor'   => ['@id' => 'https://rs-code.az/#organization'],
            'knowsAbout' => ['Laravel', 'PHP', 'POS', 'LMS', 'SEO'],
        ];
    }
}
