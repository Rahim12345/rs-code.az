<?php

return [
    'facebookTitle' => 'Facebook və İnstagram Reklamları',

    // 2026-12-17 SEO: mövcud bloq yazısından köçürülən praktik bölmələr (partial: service-sections)
    'x_short' => '<strong>Qısa cavab:</strong> Facebook və Instagram reklamı Meta Ads Manager vasitəsilə seçilmiş auditoriyaya göstərilən ödənişli elanlardır. Kiçik biznes üçün real başlanğıc təxminən <strong>ayda 150–500 AZN</strong> reklam büdcəsidir, qurulma və idarəetmə ayrıca ödənilir. Nəticə bəyənmə ilə yox, <strong>müraciət sayı və bir müraciətin qiyməti</strong> ilə ölçülür.',
    'x_sections' => [
        [
            'type' => 'ol',
            'title' => 'Kampaniyanı necə qururuq',
            'items' => [
                '<strong>Məqsəd:</strong> mesaj, forma müraciəti, satış, yoxsa tanınma — kampaniyanın növü buna görə seçilir.',
                '<strong>Auditoriya:</strong> şəhər, yaş, maraq və mövcud müştərilərə oxşar auditoriyalar qurulur.',
                '<strong>Kreativ:</strong> şəkil, video və mətnin bir neçə variantı hazırlanır.',
                '<strong>İzləmə:</strong> saytda Meta Pixel və müraciət hadisələri qurulur.',
                '<strong>Test:</strong> büdcə daha ucuz müraciət gətirən reklama yönəldilir.',
                '<strong>Hesabat:</strong> müraciət sayı və bir müraciətin qiyməti göstərilir.',
            ],
        ],
        [
            'type' => 'table',
            'title' => 'Reklam neçəyə başa gəlir',
            'head' => ['Sual', 'Cavab'],
            'rows' => [
                ['Meta-nın minimum büdcəsi', 'Göstəriş üzrə ödənişdə adətən gündə 1 USD (reklam qrupu üzrə). Meta başlanğıc üçün gündə ən azı 5 USD və 6 gündən uzun müddət tövsiyə edir'],
                ['Kiçik biznes üçün real başlanğıc', 'Ayda təxminən 150 – 500 AZN reklam büdcəsi (bazar təxmini)'],
                ['ƏDV', '2026-09-01-dən Azərbaycan ünvanlı reklamçılar üçün 18%. VÖEN göstərilərsə, Meta ƏDV-ni fakturaya əlavə etmir, ƏDV-ni reklamçı özü bəyan edir'],
                ['Mütəxəssis haqqı', 'Reklamın qurulması və idarəsi ayda təxminən 150 – 600 AZN, büdcədən ayrıca (bazar təxmini)'],
                ['Nəticə nə vaxt sabitləşir?', 'Meta-ya görə reklam qrupu 7 gündə təxminən 50 nəticə topladıqda "öyrənmə mərhələsi" bitir'],
            ],
            'note' => 'Meta qaydaları və bazar təxminləri üzrə. Ətraflı: <a href="/blog-details/instagram-facebook-reklami-qiymeti-2027" class="text-violet-300 underline">Instagram və Facebook reklamı qiyməti</a>.',
        ],
        [
            'type' => 'list',
            'title' => 'Reklam Pulunu Boşa Xərcləyən 7 Səhv',
            'items' => [
                '<strong>Yanlış hədəf:</strong> müraciət lazımdır, reklam isə "izləyici" və ya "əhatə" üçün qurulub.',
                '<strong>Büdcəni çox hissəyə bölmək:</strong> 5 reklam qrupunun hər biri gündə 2 AZN alır və heç biri öyrənmə mərhələsindən çıxmır.',
                '<strong>Hər gün dəyişiklik:</strong> auditoriyanı, kreativi və ya hədəfi dəyişmək öyrənməni yenidən başladır. Reklama ən azı bir həftə verin.',
                '<strong>Mesajlara gec cavab:</strong> reklam WhatsApp-a mesaj gətirir, cavab isə 3 saat sonra yazılır. Bu müraciət artıq rəqibdədir.',
                '<strong>Zəif enmə səhifəsi:</strong> reklam sayta yönəlir, sayt isə mobildə yavaş açılır və formada 10 xana var. Bax: <a href="/blog-details/sayt-niye-muraciet-getirmir-ux-audit-2026" class="text-violet-300 underline">sayt niyə müraciət gətirmir</a>.',
                '<strong>Pixel və ya Conversions API yoxdur:</strong> Meta kimin müraciət etdiyini bilmir və alqoritm öyrənə bilmir.',
                '<strong>Eyni kreativ aylarla:</strong> auditoriya yorulur, nəticə başına xərc artır. 2–4 həftədən bir yeni variant hazırlayın.',
            ],
        ],
        [
            'type' => 'text',
            'title' => 'Reklamdan gələn mesajlar itməsin',
            'paras' => [
                'Reklam kliklərinin çoxu Direct və ya WhatsApp mesajı ilə bitir. Öz məhsulumuz <a href="/mehsullar/dovrun" class="text-violet-300 underline">Dovrun</a> Instagram, WhatsApp və Facebook yazışmalarını bir paneldə toplayır və operatorlar arasında bölüşdürür.',
            ],
        ],
    ],
    'x_faq_title' => 'Tez-tez verilən suallar',
    'x_faq' => [
        ['Meta reklamına ƏDV tutulurmu?', 'Bəli. 2026-cı il 1 sentyabrdan ödəniş ünvanı Azərbaycan olan reklamçılardan 18% ƏDV tutulur. Etibarlı VÖEN göstərilərsə, Meta ƏDV-ni fakturaya əlavə etmir və reklamçı ƏDV-ni özü bəyan edir.'],
        [
            'Reklam nə vaxt nəticə verməyə başlayır?',
            'Meta reklamı adətən 24 saat ərzində yoxlayır. İlk müraciətlər bir neçə gündə gələ bilər, amma nəticə reklam qrupu öyrənmə mərhələsini (7 gündə təxminən 50 nəticə) keçəndən sonra sabitləşir. Ona görə ilk 1–2 həftəni test dövrü sayın.',
        ],
        ['Boost etmək, yoxsa Ads Manager-dən reklam vermək?', 'Tanınma və tədbir elanı üçün Boost kifayət edir. Müraciət və satış lazımdırsa, Ads Manager-də "Potensial müştərilər" və ya "Mesajlar" hədəfi ilə qurulan reklam daha səmərəlidir.'],
        ['Reklam büdcəsini kim ödəyir — mən, yoxsa agentlik?', 'Ən şəffaf variant: büdcəni öz kartınızla, öz reklam hesabınızdan ödəyirsiniz, agentlik yalnız xidmət haqqı alır. Belə olanda hesab, auditoriya və statistika sizdə qalır.'],
    ],
];
