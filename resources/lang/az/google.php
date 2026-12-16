<?php

return [
    'googleTitle' => 'Google Reklamları',

    // 2026-12-17 SEO: mövcud bloq yazısından köçürülən praktik bölmələr (partial: service-sections)
    'x_short' => '<strong>Qısa cavab:</strong> Google Ads axtarış nəticələrində, YouTube-da və digər saytlarda ödənişli reklamdır; axtarış reklamında klikə görə ödəyirsiniz. Kiçik biznes üçün reklam büdcəsi təxminən <strong>ayda 300–1 500 AZN</strong>-dir və birbaşa Google-a ödənilir, kampaniyanın qurulması və idarəsi isə ayrıca haqdır. Ödənişli reklam saytın təbii (SEO) mövqeyini qaldırmır: bunlar iki ayrı işdir.',
    'x_sections' => [
        [
            'type' => 'table',
            'title' => 'Kampaniya Növləri: Hansı Sizə Lazımdır?',
            'head' => ['Növ', 'Harada görünür', 'Kim üçün uyğundur'],
            'rows' => [
                ['Axtarış (Search)', 'Google axtarış nəticələrində', 'Xidmət və satış: ən yüksək niyyətli müştərilər'],
                ['Performance Max', 'Axtarış, YouTube, Gmail, xəritə, saytlar', 'Onlayn mağaza, çoxlu konversiya datası olan hesablar'],
                ['Display', 'Xəbər saytları və digər saytlarda banner', 'Brend tanınması, remarketinq'],
                ['Video (YouTube)', 'YouTube videolarından əvvəl və arasında', 'Tanınma, məhsul təqdimatı'],
            ],
        ],
        [
            'type' => 'table',
            'title' => 'Google Ads Neçəyə Başa Gəlir?',
            'head' => ['Xərc', 'Təxmini (AZN)', 'Kimə ödənilir'],
            'rows' => [
                ['Reklam büdcəsi (kiçik biznes)', 'ayda 300 – 1 500', 'Birbaşa Google-a'],
                ['Kampaniyanın qurulması', 'birdəfəlik 150 – 500', 'Mütəxəssis və ya agentliyə'],
                ['Aylıq idarəetmə', 'ayda 150 – 600 və ya büdcənin 10–20%-i', 'Mütəxəssis və ya agentliyə'],
            ],
            'note' => 'Təxmini bazar aralıqlarıdır. Ətraflı: <a href="/blog-details/google-ads-azerbaycan-2027" class="text-violet-300 underline">Google Ads qiyməti və büdcəsi</a>.',
        ],
        [
            'type' => 'ol',
            'title' => 'Kampaniyada nəyi yoxlayırıq',
            'items' => [
                '<strong>Konversiya izləmə qurulub:</strong> zəng, WhatsApp kliki, forma göndərmə Google Ads-də ölçülür. Bunsuz hansı açar sözün işlədiyini bilmək mümkün deyil.',
                '<strong>Mənfi açar sözlər əlavə olunub:</strong> "pulsuz", "vakansiya", "kurs", "yükle" kimi sizə müştəri gətirməyən axtarışlar istisna edilib.',
                '<strong>Uyğunluq növləri düşünülüb:</strong> geniş uyğunluq (broad match) zəif hesabda büdcəni əlaqəsiz axtarışlara xərcləyə bilər; başlanğıcda ifadə və dəqiq uyğunluq daha nəzarətlidir.',
                '<strong>Coğrafiya düzgündür:</strong> yalnız xidmət göstərdiyiniz şəhər və rayonlar seçilib.',
                '<strong>Reklam cədvəli:</strong> zənglərə cavab verə bilmədiyiniz saatlarda reklam dayandırılıb və ya azaldılıb.',
                '<strong>Dil və mətn:</strong> reklam Azərbaycan və rus dilində ayrıca qurulub, mətn axtarışa uyğundur.',
                '<strong>Reklam əlavələri (assets):</strong> zəng düyməsi, ünvan, əlavə linklər, qısa üstünlüklər.',
                '<strong>Açılış səhifəsi:</strong> reklamdakı təklif səhifədə dərhal görünür, telefonda rahat açılır və müraciət düyməsi var.',
                '<strong>Axtarış sorğuları hesabatı:</strong> həftədə bir dəfə real axtarışlara baxılır və lazımsızları mənfi siyahıya əlavə olunur.',
                '<strong>Hesab sizin adınızdadır:</strong> Google Ads hesabının sahibi biznesdir, agentliyə yalnız giriş verilir.',
            ],
        ],
    ],
    'x_faq_title' => 'Tez-tez verilən suallar',
    'x_faq' => [
        [
            'Azərbaycanda Google Ads üçün ayda nə qədər büdcə lazımdır?',
            'Kiçik biznes üçün təxminən ayda 300–1 500 AZN reklam büdcəsi ilə başlamaq olar. Dəqiq məbləğ sahədəki klik qiymətindən və rəqabətdən asılıdır. İdarəetmə xidməti ayrıca ödənilir.',
        ],
        ['Google gündəlik büdcədən çox xərcləyə bilərmi?', 'Bəli, bir gündə orta gündəlik büdcənin 2 qatına qədər. Amma Google-un qaydasına görə ay ərzində ümumi xərc orta gündəlik büdcənin 30,4 qatından çox olmur.'],
        ['Google Ads-in nəticəsi nə vaxt görünür?', 'Reklamlar təsdiqləndikdən sonra trafik dərhal başlaya bilər. Amma kampaniyanın optimallaşdırılması və bir müraciətin qiymətinin sabitləşməsi üçün adətən 2–4 həftə məlumat toplamaq lazımdır.'],
        ['Saytsız Google Ads vermək olarmı?', 'Zəng reklamları ilə qismən mümkündür, amma açılış səhifəsi olmadan Keyfiyyət Balı və nəticələr adətən zəif olur. Kiçik büdcə ilə belə, sadə landing page daha yaxşı nəticə verir.'],
    ],
];
