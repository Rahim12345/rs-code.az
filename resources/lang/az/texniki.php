<?php

return [
    'title' => 'Texniki Dəstək',
    'tex1' => 'Dəstək üçün bizə yazanlar ən çox bu problemləri danışır:',
    'tex2' => 'Saytı hazırlayan şəxs düzəlişləri çox gec edir',
    'tex3' => 'Saytı hazırlayan şəxslə əlaqə kəsilib',
    'tex4' => 'O artıq başqa işdə çalışır və kömək edə bilmir',
    'tex5' => 'Sayta lazım olan funksiyanı əlavə edə bilmir',
    'tex6' => 'Kiçik dəyişiklik üçün real olmayan məbləğ istəyir',
    'tex7' => 'Saytınız üzrə gördüyümüz işlər',
    'tex8' => 'Saytın açılış sürətinin optimizasiyası',
    'tex9' => 'Saytda texniki qüsurların aradan qaldırılması',
    'tex10' => 'Yeni funksiya və səhifələrin yazılması',
    'tex11' => 'Dizaynın dəyişdirilməsi',
    'tex12' => 'Saytın mobil versiyasının hazırlanması (bütün ekranlara adaptivlik)',
    'tex13' => 'Onlayn ödəmə, SMS ödəmə sistemlərinin inteqrasiyası',
    'tex14' => 'Hosting, domain məsələlərində yardım',
    'tex15' => 'Saytın stabil işləməsinə 24 saat nəzarət',
    'tex16' => 'Şirkət emaillərinin açılması və işləməsinə nəzarət',
    'tex17' => 'Digər texniki məsələlər',

    // 2026-12-17 SEO: mövcud bloq yazısından köçürülən praktik bölmələr (partial: service-sections)
    'x_short' => '<strong>Qısa cavab:</strong> Texniki dəstək saytın stabil, təhlükəsiz və aktual işləməsi üçün mütəmadi görülən işlərdir: monitorinq, ehtiyat nüsxə, yeniləmələr, xətaların düzəldilməsi və kiçik məzmun dəyişiklikləri. Ödəniş <strong>saatlıq</strong>, <strong>aylıq paket</strong> və ya <strong>tapşırıq üzrə</strong> ola bilər; dəqiq məbləği saytın ilkin auditindən sonra deyirik. Başqasının hazırladığı saytları da təhvil alırıq.',
    'x_sections' => [
        [
            'type' => 'table',
            'title' => 'Texniki Dəstəyə Nələr Daxildir: Aylıq Yoxlama Siyahısı',
            'head' => ['İş', 'Tezlik', 'Nə üçün'],
            'rows' => [
                ['Saytın əlçatanlığına nəzarət (uptime monitorinqi)', 'Daimi, avtomatik', 'Sayt dayananda bunu müştəridən əvvəl bilmək'],
                ['Ehtiyat nüsxə (fayllar + verilənlər bazası)', 'Gündəlik və ya həftəlik', 'Sınma, səhv və ya hücumdan sonra saytı bərpa etmək'],
                ['Ehtiyat nüsxədən bərpanın sınanması', 'Rübdə bir', 'Nüsxənin həqiqətən işlədiyinə əmin olmaq'],
                ['Təhlükəsizlik yeniləmələri (CMS, plaginlər, kitabxanalar)', 'Ayda bir və kritik yeniləmə çıxanda dərhal', 'Məlum zəifliklərdən qorunmaq'],
                ['Əlaqə formaları, sifariş və ödəniş axınının yoxlanması', 'Ayda bir', 'Müraciətlərin itmədiyinə əmin olmaq'],
                ['Sürət və Core Web Vitals yoxlaması', 'Ayda bir', 'Google-da və istifadəçi təcrübəsində geri qalmamaq'],
                ['Search Console xətaları (indeks, mobil, təhlükəsizlik)', 'Ayda bir', 'İndeksdən çıxan səhifələri və xəbərdarlıqları vaxtında görmək'],
                ['Domen, hostinq və SSL müddətlərinə nəzarət', 'Ayda bir', 'Saytın "unudulmuş ödəniş" səbəbindən dayanmasının qarşısını almaq'],
                ['Korporativ e-poçtun işləməsi', 'Ayda bir', 'Məktubların spama düşməməsi və çatdırılması'],
                ['Kiçik məzmun dəyişiklikləri', 'Lazım olduqca', 'Qiymət, əlaqə, şəkil və mətnlərin aktual qalması'],
            ],
        ],
        [
            'type' => 'table',
            'title' => 'Sayta Texniki Dəstək Qiyməti: Necə Hesablanır',
            'head' => ['Model', 'Necə işləyir', 'Kimə uyğundur', 'Risk'],
            'rows' => [
                ['Saatlıq ödəniş', 'Görülən iş saatla ölçülür və ay sonunda hesablanır', 'Dəyişikliyi nadir olan vizit kart saytlar', 'Profilaktika çox vaxt unudulur, yalnız problem olanda müraciət edilir'],
                ['Aylıq paket', 'Sabit aylıq məbləğ: monitorinq, ehtiyat nüsxə, yeniləmələr + müəyyən saat limiti', 'Korporativ saytlar, onlayn mağazalar, mütəmadi məzmun dəyişikliyi olanlar', 'Limit aşılanda əlavə saatın qiyməti əvvəlcədən yazılmalıdır'],
                ['Tapşırıq üzrə', 'Hər iş üçün ayrıca qiymət təklifi', 'Birdəfəlik düzəliş, yeni funksiya, dizayn dəyişikliyi', 'Mütəmadi nəzarət yoxdur'],
            ],
        ],
        [
            'type' => 'list',
            'title' => 'Qiymətə təsir edən amillər',
            'items' => [
                '<strong>Sayt növü:</strong> vizit kart saytla ödənişli onlayn mağazanın riski və iş həcmi müqayisə olunmur.',
                '<strong>Texnologiya:</strong> çoxlu plaginli WordPress, fərdi Laravel saytı və ya köhnə, sənədləşdirilməmiş kod fərqli vaxt tələb edir.',
                '<strong>Kodun vəziyyəti:</strong> başqası tərəfindən yazılmış, sənədi olmayan saytda ilk audit və "öyrənmə" vaxtı lazımdır.',
                '<strong>Reaksiya müddəti:</strong> "eyni iş günü" ilə "48 saat ərzində" arasında fərq qiymətdə əks olunur.',
                '<strong>Məzmun dəyişikliklərinin həcmi:</strong> ayda bir qiymət dəyişikliyi ilə həftədə on yeni məhsul fərqli işdir.',
                '<strong>İnteqrasiyalar:</strong> ödəniş sistemi, SMS, kassa və ya CRM ilə əlaqə yoxlama və yeniləmə işini artırır.',
            ],
        ],
        [
            'type' => 'list',
            'title' => 'Saytı hazırlayanla əlaqə kəsilib: hansı girişlər lazımdır',
            'items' => [
                '<strong>Domen qeydiyyatçısı:</strong> hesab, parol və domenin kimin adına olduğu.',
                '<strong>Hostinq paneli:</strong> giriş, FTP/SSH məlumatları, verilənlər bazası girişi.',
                '<strong>Saytın admin paneli:</strong> administrator hesabı.',
                '<strong>Kod:</strong> Git deposu (GitHub, GitLab və s.) varsa ona çıxış.',
                '<strong>DNS:</strong> Cloudflare və ya başqa DNS xidmətinə giriş.',
                '<strong>Google xidmətləri:</strong> Search Console, Analytics, Google Business Profile, reklam hesabları.',
                '<strong>E-poçt:</strong> korporativ e-poçtun idarəetmə paneli.',
            ],
        ],
        [
            'type' => 'text',
            'title' => 'Saytı necə təhvil alırıq',
            'paras' => [
                '<strong>Ehtiyat nüsxə və audit.</strong> Yeni komanda heç bir dəyişiklikdən əvvəl tam ehtiyat nüsxə çıxarmalıdır. Sonra audit aparılır: texnologiya və versiyalar, təhlükəsizlik vəziyyəti, sürət, Search Console xətaları, işləməyən formalar və funksiyalar. Auditin nəticəsi prioritetə görə siyahıdır: nə dərhal düzəldilməlidir, nə gözləyə bilər, nə yenidən yazılmalıdır.',
                '<strong>Parolları dəyişin.</strong> Təhvil başa çatandan sonra bütün parollar dəyişdirilməli, köhnə istifadəçi hesabları silinməli və iki mərhələli giriş aktiv edilməlidir.',
            ],
        ],
        [
            'type' => 'table',
            'title' => 'Dəstək müqaviləsində nələr yazılmalıdır',
            'head' => ['Bənd', 'Nə yazılmalıdır'],
            'rows' => [
                ['İşlərin siyahısı', 'Aylıq paketə nə daxildir və nə daxil deyil (yeni funksiya, dizayn)'],
                ['Reaksiya müddəti', 'Kritik problem (sayt açılmır) və adi sorğu üçün ayrı-ayrı müddətlər'],
                ['Saat limiti və əlavə saat', 'Limit aşılanda əlavə saatın qiyməti və əvvəlcədən razılaşma qaydası'],
                ['Ehtiyat nüsxə', 'Tezlik, harada saxlanıldığı, neçə gün saxlanıldığı'],
                ['Hesabat', 'Ay sonunda görülən işlərin qısa siyahısı'],
                ['Girişlər və sahiblik', 'Domen, hostinq və kod müştərinin adına; müqavilə bitəndə girişlərin təhvili'],
            ],
        ],
        [
            'type' => 'text',
            'title' => 'Nəyə xüsusi diqqət edirik',
            'paras' => [
                '<strong>PHP versiyası və server proqramları.</strong> Azərbaycanda saytların böyük hissəsi PHP üzərində işləyir: WordPress, Laravel və bir çox hazır idarəetmə paneli. PHP-nin hər versiyasının rəsmi dəstək müddəti var. php.net-in rəsmi cədvəlinə görə <strong>PHP 8.2-nin təhlükəsizlik dəstəyi 31 dekabr 2026-da bitir</strong>, PHP 8.3 üçün isə bu tarix 31 dekabr 2027-dir. Bu o deməkdir ki, 2027-ci ildə PHP 8.2 və daha köhnə versiyalarda işləyən saytlar üçün yeni təhlükəsizlik düzəlişləri çıxmayacaq. Versiyanı dəyişmək sadəcə hostinq panelində düymə basmaq deyil. Köhnə kod yeni versiyada xəta verə bilər, köhnə plaginlər işləməyə bilər. Ona görə düzgün ardıcıllıq belədir: ehtiyat nüsxə çıxarılır, sayt test mühitində yeni versiyada yoxlanılır, xətalar düzəldilir və yalnız bundan sonra əsas sayt keçirilir.',
                '<strong>CMS, plaginlər və kitabxanalar.</strong> WordPress saytlarında risklərin çoxu nüvədən deyil, plaginlərdən və mövzulardan gəlir. Nə qədər çox plagin varsa, yeniləmə və uyğunluq işi də o qədər çoxdur. Texniki dəstəyin vacib hissəsi istifadə olunmayan plaginləri silmək, yeniləmələri əvvəlcə yoxlamaq və "nulled" (sındırılmış pulsuz versiya) plaginlərdən tamamilə imtina etməkdir. Laravel kimi fərdi saytlarda isə Composer və npm asılılıqlarının vaxtaşırı yenilənməsi eyni rolu oynayır.',
            ],
        ],
    ],
    'x_faq_title' => 'Tez-tez verilən suallar',
    'x_faq' => [
        [
            'Sayta texniki dəstək xidmətinə nələr daxildir?',
            'Adətən saytın işləməsinə daimi nəzarət, ehtiyat nüsxə, proqram təminatı və təhlükəsizlik yeniləmələri, xətaların düzəldilməsi, sürət yoxlaması, domen, hostinq və SSL müddətlərinə nəzarət və kiçik məzmun dəyişiklikləri. Yeni funksiya və dizayn dəyişikliyi çox vaxt ayrıca iş kimi hesablanır.',
        ],
        [
            'Sayta texniki dəstək nə qədər başa gəlir?',
            'Vahid qiymət yoxdur: sayt növündən, texnologiyadan, reaksiya müddətindən və ayda gözlənilən iş həcmindən asılıdır. Ödəniş saatlıq, aylıq paket və ya tapşırıq üzrə ola bilər. Dəqiq məbləğ saytın ilkin auditindən sonra müəyyən edilir.',
        ],
        ['Domen və hostinq ödənişi texniki dəstəyə daxildirmi?', 'Adətən yox. Domen və hostinqin yenilənməsi ayrıca illik xərcdir. Texniki dəstək bu xidmətlərin vaxtında yenilənməsinə və düzgün işləməsinə nəzarəti əhatə edir.'],
        ['Başqasının hazırladığı sayta dəstək vermək olarmı?', 'Bəli. Bunun üçün domen, hostinq, admin panel və mümkünsə kod girişləri lazımdır. İlk addım tam ehtiyat nüsxə və auditdir, sonra prioritetə görə düzəliş planı hazırlanır.'],
        [
            'Saytın ehtiyat nüsxəsi nə qədər tez-tez çıxarılmalıdır?',
            'Məzmunu tez-tez dəyişən saytlar və onlayn mağazalar üçün gündəlik, nadir dəyişən saytlar üçün həftəlik. Ən azı bir nüsxə saytın serverindən kənarda saxlanmalı və rübdə bir dəfə ondan test bərpası edilməlidir.',
        ],
        [
            'Saytım köhnə PHP versiyasında işləyirsə nə etməliyəm?',
            'PHP 8.2-nin rəsmi təhlükəsizlik dəstəyi 31 dekabr 2026-da bitir. Ehtiyat nüsxə çıxarıb saytı test mühitində yeni versiyada yoxlamaq, xətaları düzəltmək və yalnız sonra əsas saytı keçirmək lazımdır. Versiyanı yoxlamadan dəyişmək saytı sındıra bilər.',
        ],
    ],
    'x_by' => true,
];
