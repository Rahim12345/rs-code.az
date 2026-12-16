<?php

return [
    'seoTitle' => 'SEO Xidməti Bakıda',

    // Xidmət səhifəsi əlavələri (service-extras partial)
    'x_short' => '<strong>Qısa cavab:</strong> SEO saytınızın Google-da reklamsız, təbii nəticələrdə yuxarı çıxması üçün texniki, məzmun və lokal işlərdir. Nəticə adətən <strong>3–6 aya</strong> görünür. SEO auditi <strong>150–500 AZN</strong> (birdəfəlik), aylıq SEO <strong>300–1 000 AZN</strong>, rəqabətli sahələrdə daha çox.',
    'x_prices_title' => 'SEO qiymətləri',
    'x_prices_head' => ['Xidmət', 'Qiymət (AZN)', 'Nə daxildir'],
    'x_prices' => [['SEO auditi', '150 – 500, birdəfəlik', 'Texniki yoxlama, sürət, indeksləmə, prioritetli tapşırıq siyahısı'], ['Aylıq SEO', '300 – 1 000 / ay', 'Açar söz araşdırması, səhifə optimizasiyası, kontent, lokal SEO'], ['Rəqabətli sahələr', '1 000 – 3 000+ / ay', 'Geniş kontent planı, link qazanma, bir neçə dil və bölgə']],
    'x_prices_note' => 'Qiymətlər təxminidir və sahənin rəqabətindən, saytın vəziyyətindən asılıdır.',
    'x_faq_title' => 'Tez-tez verilən suallar',
    'x_faq' => [['SEO nə vaxt nəticə verir?', 'Adətən 3–6 ay ərzində. Texniki düzəlişlər tez təsir edə bilər, rəqabətli açar sözlərdə isə daha uzun vaxt lazımdır.'], ['Google-da birinci yerə zəmanət verirsinizmi?', 'Xeyr. Google özü də bildirir ki, heç kim konkret mövqeyə zəmanət verə bilməz. Biz ölçülə bilən işə — texniki vəziyyətə, trafikə və müraciətlərə — cavabdehik.'], ['SEO qiyməti nədən asılıdır?', 'Sahənin rəqabətindən, saytın texniki vəziyyətindən, səhifə və dil sayından, hədəf bölgələrdən və nə qədər yeni məzmun lazım olduğundan.'], ['SEO, yoxsa Google reklamı?', 'Reklam dərhal trafik verir, amma ödəniş dayananda dayanır. SEO yavaş başlayır, amma uzunmüddətli pulsuz trafik gətirir. Çox vaxt ikisini birlikdə işlədirik: <a href="/google-reklamlari" class="text-violet-300 underline">Google reklamları</a>.'], ['Lokal SEO nədir?', 'Xəritədə və "yaxınlıqda" axtarışlarda görünmək üçün Google Business Profile, ünvan və əlaqə məlumatlarının ardıcıllığı və rəylər üzərində iş. Bax: <a href="/blog-details/google-business-profile-nece-yaradilir-2026" class="text-violet-300 underline">Google Business Profile necə yaradılır</a>.'], ['Google AI cavablarında görünmək üçün ayrıca nəsə lazımdır?', 'Google-un rəsmi izahına görə AI Overviews və AI Mode üçün xüsusi tələb yoxdur: səhifə indekslənməli və axtarış nəticəsində göstərilməyə uyğun olmalıdır. Yəni keyfiyyətli SEO elə bu işdir.']],

    // 2026-12-17 SEO: mövcud bloq yazısından köçürülən praktik bölmələr (partial: service-sections)
    'x_sections' => [
        [
            'type' => 'cards',
            'title' => 'SEO Xidmətinə Nə Daxildir?',
            'items' => [
                [
                    'Texniki SEO',
                    [
                        '<strong>Tarama və indeksləmə:</strong> robots.txt, XML sitemap, canonical teqləri, səhv səhifələr (404), yönləndirmələr (301), təkrarlanan səhifələr. Google səhifəni görməsə, onu heç bir sorğuda göstərməyəcək.',
                        '<strong>Sürət və mobil uyğunluq:</strong> Google-un Core Web Vitals göstəriciləri (LCP, INP, CLS), şəkillərin ölçüsü, keşləmə. Ətraflı: <a href="/blog-details/sayt-sureti-core-web-vitals-2026" class="text-violet-300 underline">sayt sürəti və Core Web Vitals</a>.',
                        '<strong>Çoxdilli saytlarda hreflang:</strong> Azərbaycan, rus və ingilis versiyalarının bir-birinə düzgün bağlanması. Azərbaycanda müştərilərin bir hissəsi rus dilində axtarır, ona görə rus versiyası ayrıca trafik mənbəyidir.',
                        '<strong>Structured data (schema.org):</strong> şirkət, məqalə, xidmət, sual-cavab məlumatlarının Google üçün işarələnməsi. Markup səhifədəki görünən mətnə uyğun olmalıdır.',
                    ],
                ],
                [
                    'Səhifədaxili (on-page) SEO',
                    [
                        'Hər səhifənin title və meta təsvirinin sorğuya uyğun yazılması.',
                        'Başlıq strukturu (H1, H2), daxili keçidlər, şəkillərin alt mətni.',
                        'Hər xidmət üçün ayrıca səhifə. Ana səhifə bütün açar sözlərdə eyni anda yuxarı çıxa bilməz.',
                        'URL-lərin qısa və aydın olması, köhnə URL-lərdən yenisinə 301 yönləndirmə.',
                    ],
                ],
                [
                    'Açar söz araşdırması və məzmun',
                    [
                        'Müştərilərin real axtardığı sözlərin tapılması: Azərbaycan və rus dilində ayrıca, çünki sorğular eyni deyil.',
                        'Sorğunun niyyətinin müəyyən edilməsi: "SEO nədir" oxumaq istəyən adamdır, "SEO xidməti qiyməti" isə sifarişə yaxın müştəri.',
                        'Müştərinin suallarına cavab verən yazılar: qiymət, müqayisə, "necə seçmək olar", sahəyə xas bələdçilər.',
                        'Köhnə və zəif səhifələrin yenilənməsi. Çox vaxt yeni yazı yazmaqdan daha tez nəticə verir.',
                    ],
                ],
                [
                    'Lokal SEO və Google Business Profile',
                    [
                        'Google Business Profile: xəritədə və "yaxınlıqda" axtarışlarda görünmək üçün ən vacib addım. Addım-addım: <a href="/blog-details/google-business-profile-nece-yaradilir-2026" class="text-violet-300 underline">Google Business Profile necə yaradılır</a>.',
                        'Ad, ünvan, telefon və iş saatlarının saytda, profildə və kataloqlarda eyni olması.',
                        'Müştəri rəyləri və onlara vaxtında cavab.',
                        'Filial varsa, hər filial üçün ayrıca profil və ayrıca səhifə.',
                    ],
                ],
                [
                    'Keçidlər (backlink)',
                    [
                        'Etibarlı saytlardan təbii keçidlər: tərəfdaşlar, xəbər saytları, sahə kataloqları, assosiasiyalar.',
                        'Spam və alınmış keçid paketlərindən uzaq durmaq. Google-un spam qaydaları sıralamaya təsir etmək üçün keçid alqı-satqısını pozuntu sayır. Ətraflı: <a href="/backlink-nedir" class="text-violet-300 underline">backlink nədir</a>.',
                    ],
                ],
            ],
        ],
        [
            'type' => 'table',
            'title' => 'Nəticə Nə Vaxt Gəlir?',
            'head' => ['Dövr', 'Nə baş verir'],
            'rows' => [
                ['1-ci ay', 'Audit, texniki düzəlişlər, Search Console və analitikanın qurulması'],
                ['2–3-cü ay', 'Yeni və yenilənmiş səhifələr indekslənir, az rəqabətli sözlərdə ilk mövqelər görünür'],
                ['4–6-cı ay', 'Əsas açar sözlərdə hərəkət, kliklərin və müraciətlərin artması'],
                ['6+ ay', 'Daha sabit trafik; məzmun və keçid işi davam etdikcə mövqelər möhkəmlənir'],
            ],
        ],
        [
            'type' => 'list',
            'title' => 'Nəticəni Necə Ölçmək Olar?',
            'items' => [
                '<strong>Google Search Console:</strong> göstərilmə (impressions), klik, CTR və orta mövqe. Bu, Google-un öz məlumatıdır və pulsuzdur.',
                '<strong>İndekslənmiş səhifələr:</strong> vacib səhifələrin hamısı indeksdədirmi, yeni səhv varmı.',
                '<strong>Açar söz qrupları üzrə hərəkət:</strong> bir sözə yox, xidmət üzrə söz qruplarına baxın.',
                '<strong>Organik trafik:</strong> Google Analytics 4-də "Organic Search" kanalından gələn ziyarətlər.',
                '<strong>Müraciətlər:</strong> zəng, WhatsApp, forma, sifariş. SEO-nun son məqsədi budur.',
            ],
        ],
        [
            'type' => 'list',
            'title' => 'Qiyməti nə dəyişir?',
            'items' => [
                '<strong>Sahənin rəqabəti:</strong> "kafe Gəncə" ilə "kredit Bakı" sorğusu üçün tələb olunan iş həcmi tamam fərqlidir.',
                '<strong>Saytın texniki vəziyyəti:</strong> köhnə, yavaş və ya səhv qurulmuş saytda ilk aylar düzəlişlərə gedir.',
                '<strong>Səhifə və dil sayı:</strong> üç dilli sayt üç ayrı açar söz siyahısı və üç dəfə çox məzmun deməkdir.',
                '<strong>Hədəf bölgələr:</strong> yalnız Bakı, bütün Azərbaycan və ya xarici bazar.',
                '<strong>Yeni məzmunun həcmi:</strong> ayda neçə yazı və ya yeni xidmət səhifəsi hazırlanacaq.',
            ],
        ],
        [
            'type' => 'list',
            'title' => 'SEO xidmətindən əvvəl özünüz edə biləcəyiniz pulsuz addımlar',
            'items' => [
                'Google Search Console-da saytı təsdiqləyin və sitemap göndərin. "Səhifələr" hesabatında hansı səhifələrin indeksdə olmadığını görəcəksiniz.',
                'Google Business Profile yaradın, kateqoriyanı, iş saatlarını və şəkilləri doldurun, müştərilərdən rəy istəyin.',
                'Hər əsas xidmət üçün ayrıca səhifə olduğunu və onun başlığında xidmətin adı ilə şəhərin yazıldığını yoxlayın.',
                'Saytı telefonda açın: yavaş açılırsa və ya düymələr kiçikdirsə, bunu siyahıya yazın.',
                'Müştərilərin ən çox verdiyi 5 sualı yazın. Onların hər biri gələcək bir məqalənin mövzusudur.',
            ],
        ],
        [
            'type' => 'list',
            'title' => 'Qırmızı Bayraqlar: Bu Təkliflərdən Uzaq Durun',
            'items' => [
                '<strong>"Google-da 1-ci yerə zəmanət":</strong> Google özü bildirir ki, heç kim konkret mövqeyə zəmanət verə bilməz. Belə vəd ya yalan, ya da heç kimin axtarmadığı söz üzrə "zəmanətdir".',
                '<strong>"100 backlink 50 manata" kimi paketlər:</strong> ucuz keçid paketləri adətən spam saytlardandır və sayta zərər verə bilər.',
                '<strong>Gizli iş:</strong> nə edildiyi göstərilmir, hesabatda yalnız bir neçə sözün mövqeyi var.',
                '<strong>Hesablar agentliyin adına:</strong> Search Console, Analytics və ya Google Business Profile sizə verilmir.',
                '<strong>Avtomatik və ya kopyalanmış məzmun:</strong> yüzlərlə eyni tipli səhifə, maşın tərcüməsi, başqa saytdan götürülmüş mətn.',
                '<strong>"Bir həftəyə nəticə":</strong> təbii axtarışda bu qədər tez sabit nəticə real gözlənti deyil.',
                '<strong>Müqaviləsiz və ya uzun məcburi müqavilə:</strong> həm iş həcmi yazılmır, həm də çıxmaq çətindir.',
            ],
        ],
        [
            'type' => 'table',
            'title' => 'Daxili Mütəxəssis, Agentlik, yoxsa Frilanser?',
            'head' => ['Variant', 'Üstünlüyü', 'Riski', 'Kimə uyğundur'],
            'rows' => [
                ['Daxili SEO mütəxəssisi', 'Biznesi yaxşı tanıyır, tam vaxt sizin layihədədir', 'Maaş və vergi xərci; bir nəfər texniki, məzmun və keçid işinin hamısını bilmir', 'Böyük sayt, onlayn mağaza, davamlı çox məzmun'],
                ['Agentlik', 'Texniki, məzmun və analitika bir yerdə; proses və hesabat', 'Aylıq ödəniş; kiçik layihə arxa plana düşə bilər', 'Kiçik və orta biznes, xidmət şirkətləri, çoxdilli saytlar'],
                ['Frilanser', 'Adətən daha ucuz, çevik', 'Bir nəfərdən asılılıq; xəstəlik və ya məşğulluqda iş dayanır', 'Kiçik sayt, birdəfəlik audit və ya dar tapşırıq'],
            ],
        ],
        [
            'type' => 'list',
            'title' => 'SEO Xidməti Sifarişindən Əvvəl Yoxlama Siyahısı',
            'items' => [
                'Hansı xidmətlər və hansı bölgə üçün müştəri axtarırsınız? Bunu bir siyahıda yazın.',
                'Search Console və Analytics qurulubmu və sizin adınızadırmı?',
                'Hər əsas xidmət üçün saytda ayrıca səhifə varmı?',
                'Sayt mobil telefonda tez açılırmı?',
                'Google Business Profile yaradılıb və təsdiqlənibmi?',
                'Təklifdə audit, aylıq iş həcmi və hesabat formatı yazılıbmı?',
                'Keçidlərin haradan alınacağı izah olunubmu?',
                'Məzmunu kim yazacaq və Azərbaycan dilində keyfiyyəti kim yoxlayacaq?',
                'Müqavilədə çıxış şərtləri və hesabların təhvili varmı?',
                'Ən azı 6 aylıq büdcəniz varmı? SEO-nu 1–2 aydan sonra dayandırmaq adətən pulu boşa xərcləmək deməkdir.',
            ],
        ],
    ],
    'x_cases' => ['affidacons', 'basicdemy'],
];
