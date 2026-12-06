<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

/**
 * #93 — Sayta texniki dəstək xidməti 2027: nələr daxildir, yeniləmə/ehtiyat nüsxə/təhlükəsizlik, illik xərclər,
 * qiymət modelləri (saatlıq, aylıq paket, tapşırıq üzrə), saytı başqa komandaya təhvil almaq və dəstək müqaviləsi.
 * GSC (2026-09 → 12): "sayta texniki dəstək" sorğusu /texniki-destek səhifəsində mövqe ~13,5 — bu yazı həmin niyyətin bloqudur.
 * RS Code xidmət siyahısı YALNIZ resources/lang/*\/texniki.php (tex8–tex17) və development.php x_faq (domen/hostinq yenilənməsi
 * növbəti illərdə ayrıca illik xərcdir). RS Code adından konkret qiymət YAZILMIR (konfiqdə yoxdur) — yalnız hesablama modeli.
 * Xarici faktlar: php.net "Supported Versions" (PHP 8.2 təhlükəsizlik dəstəyi 31.12.2026-da bitir, 8.3 — 31.12.2027),
 * web.dev Core Web Vitals hədləri (LCP ≤ 2,5 s, INP ≤ 200 ms, CLS ≤ 0,1), Let's Encrypt pulsuz 90 günlük sertifikat.
 * Seeder #50 (təhlükəsizlik) və #37 (yeniləmə) yazılarının "Nəticə" bölməsindən əvvəl bu yazıya idempotent keçid qoyur.
 */
class Blog93WebsiteMaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        $textAz = <<<'HTML'
<p>Sayt hazır olub istifadəyə veriləndə çox sahibkar işin bitdiyini düşünür. Əslində iş yalnız başlayır. Proqram təminatı köhnəlir, hostinq şirkəti serverdə PHP versiyasını dəyişir, SSL sertifikatının müddəti bitir, əlaqə forması səssizcə işləməyi dayandırır, kimsə admin panelə parol seçməyə çalışır, Google isə yavaş açılan səhifələri axtarışda geri salır. Bunların heç biri bir gündə baş vermir, amma bir neçə ay nəzarətsiz qalan sayt adətən ya sınır, ya da müştəri gətirməyi dayandırır.</p>
<p>Bu yazıda 2027-ci il üçün <strong>sayta texniki dəstək xidmətini</strong> praktik dillə izah edirik: dəstəyə nələr daxildir, hansı işlər hansı tezliklə görülməlidir, ehtiyat nüsxə və yeniləmələr niyə vacibdir, domen və hostinq üçün hansı illik xərclər var, texniki dəstəyin qiyməti necə hesablanır və saytı hazırlayan şəxslə əlaqə kəsiləndə saytı başqa komandaya necə təhvil almaq olar.</p>

<h3>Qısa cavab</h3>
<table>
  <thead>
    <tr><th>Sual</th><th>Cavab</th></tr>
  </thead>
  <tbody>
    <tr><td>Sayta texniki dəstək nədir?</td><td>Saytın stabil, təhlükəsiz, sürətli və aktual işləməsi üçün mütəmadi görülən texniki işlər və lazım olanda operativ düzəlişlər</td></tr>
    <tr><td>Hansı işlər daxildir?</td><td>Monitorinq, ehtiyat nüsxə, yeniləmələr, xətaların düzəldilməsi, sürət, domen/hostinq/SSL nəzarəti, kiçik məzmun dəyişiklikləri</td></tr>
    <tr><td>Qiymət necə hesablanır?</td><td>Üç model var: saatlıq ödəniş, aylıq paket (saat limiti ilə) və hər tapşırıq üzrə ayrıca qiymət</td></tr>
    <tr><td>Domen və hostinq dəstəyə daxildirmi?</td><td>Adətən yox: domen, hostinq və ödənişli xidmətlərin yenilənməsi ayrıca illik xərcdir, dəstək isə onlara nəzarəti əhatə edir</td></tr>
    <tr><td>2027-də nəyə xüsusi diqqət etmək lazımdır?</td><td>PHP 8.2-nin rəsmi təhlükəsizlik dəstəyi 31 dekabr 2026-da bitir; köhnə versiyada işləyən saytlar yenilənməlidir</td></tr>
    <tr><td>Saytı hazırlayan şəxs yoxdursa nə etməli?</td><td>Bütün girişləri (domen, hostinq, admin, kod, e-poçt) toplayıb yeni komandaya təhvil vermək, əvvəlcə ehtiyat nüsxə çıxarmaq</td></tr>
  </tbody>
</table>

<h2>1. Sayta Texniki Dəstək Nədir və Niyə "Bir Dəfəlik İş" Deyil</h2>
<p><strong>Texniki dəstək</strong> saytın istifadəyə verildikdən sonrakı həyatına qulluqdur. Bunu avtomobilin texniki baxışı ilə müqayisə etmək olar: avtomobil zavoddan qüsursuz çıxsa da, yağı dəyişmədən, əyləcləri yoxlamadan illərlə sürmək olmur. Sayt da belədir. Onu təşkil edən hissələrin hər biri — server, proqramlaşdırma dili, verilənlər bazası, idarəetmə paneli, plaginlər, kitabxanalar, SSL sertifikatı — öz yeniləmə dövrünə malikdir və vaxt keçdikcə köhnəlir.</p>
<p>Texniki dəstək iki hissədən ibarətdir:</p>
<ul>
  <li><strong>Profilaktik işlər:</strong> heç kim şikayət etməsə də görülən mütəmadi işlər. Ehtiyat nüsxələrin yoxlanması, yeniləmələr, monitorinq, sürət və təhlükəsizlik yoxlaması.</li>
  <li><strong>Operativ işlər:</strong> problem yarananda və ya yeni ehtiyac çıxanda görülən işlər. Səhifənin açılmaması, formanın işləməməsi, yeni səhifə və ya funksiya əlavə edilməsi, dizaynda dəyişiklik.</li>
</ul>
<p>Bizə müraciət edən sahibkarlardan ən çox eşitdiyimiz problemlər də məhz dəstəyin olmamasından yaranır: saytı hazırlayan şəxs düzəlişləri çox gec edir, onunla əlaqə kəsilib, o artıq başqa işdə çalışır və kömək edə bilmir, sayta lazım olan funksiyanı əlavə edə bilmir və ya kiçik dəyişiklik üçün real olmayan məbləğ istəyir. Bu halların hamısında problem sayt deyil, saytın arxasında məsul şəxsin və ya razılaşmanın olmamasıdır.</p>
<p>Dəstəyin olmamasının qiyməti adətən gec görünür. Sındırılmış sayt Google-da "bu sayt sındırılmış ola bilər" xəbərdarlığı ilə göstərilə bilər, işləməyən əlaqə forması həftələrlə müraciət itirir, SSL sertifikatı bitəndə brauzer ziyarətçiyə "bağlantı təhlükəsiz deyil" yazır. Bu itkilər çox vaxt illik dəstək xərcindən dəfələrlə böyük olur.</p>

<h2>2. Texniki Dəstəyə Nələr Daxildir: Aylıq Yoxlama Siyahısı</h2>
<p>Yaxşı texniki dəstəyin əsas əlaməti nizamdır: hansı işin hansı tezliklə görüldüyü əvvəlcədən məlumdur. Aşağıdakı cədvəl kiçik və orta biznes saytı üçün tipik bölgüdür:</p>
<table>
  <thead>
    <tr><th>İş</th><th>Tezlik</th><th>Nə üçün</th></tr>
  </thead>
  <tbody>
    <tr><td>Saytın əlçatanlığına nəzarət (uptime monitorinqi)</td><td>Daimi, avtomatik</td><td>Sayt dayananda bunu müştəridən əvvəl bilmək</td></tr>
    <tr><td>Ehtiyat nüsxə (fayllar + verilənlər bazası)</td><td>Gündəlik və ya həftəlik</td><td>Sınma, səhv və ya hücumdan sonra saytı bərpa etmək</td></tr>
    <tr><td>Ehtiyat nüsxədən bərpanın sınanması</td><td>Rübdə bir</td><td>Nüsxənin həqiqətən işlədiyinə əmin olmaq</td></tr>
    <tr><td>Təhlükəsizlik yeniləmələri (CMS, plaginlər, kitabxanalar)</td><td>Ayda bir və kritik yeniləmə çıxanda dərhal</td><td>Məlum zəifliklərdən qorunmaq</td></tr>
    <tr><td>Əlaqə formaları, sifariş və ödəniş axınının yoxlanması</td><td>Ayda bir</td><td>Müraciətlərin itmədiyinə əmin olmaq</td></tr>
    <tr><td>Sürət və Core Web Vitals yoxlaması</td><td>Ayda bir</td><td>Google-da və istifadəçi təcrübəsində geri qalmamaq</td></tr>
    <tr><td>Search Console xətaları (indeks, mobil, təhlükəsizlik)</td><td>Ayda bir</td><td>İndeksdən çıxan səhifələri və xəbərdarlıqları vaxtında görmək</td></tr>
    <tr><td>Domen, hostinq və SSL müddətlərinə nəzarət</td><td>Ayda bir</td><td>Saytın "unudulmuş ödəniş" səbəbindən dayanmasının qarşısını almaq</td></tr>
    <tr><td>Korporativ e-poçtun işləməsi</td><td>Ayda bir</td><td>Məktubların spama düşməməsi və çatdırılması</td></tr>
    <tr><td>Kiçik məzmun dəyişiklikləri</td><td>Lazım olduqca</td><td>Qiymət, əlaqə, şəkil və mətnlərin aktual qalması</td></tr>
  </tbody>
</table>
<p>Bunlardan əlavə, texniki dəstək çərçivəsində tez-tez bu işlər də görülür: saytın açılış sürətinin optimallaşdırılması, texniki qüsurların aradan qaldırılması, yeni səhifə və funksiyaların yazılması, dizaynın yenilənməsi, köhnə saytın bütün ekranlara uyğunlaşdırılması (mobil versiya), onlayn ödəniş və SMS sistemlərinin inteqrasiyası, hostinq və domen məsələlərində kömək. RS Code-un <a href="/texniki-destek">texniki dəstək xidməti</a> də məhz bu işləri və saytın stabil işləməsinə 24 saat nəzarəti əhatə edir.</p>
<p>Diqqət edin: "yeni funksiya yazmaq" və "dizaynı dəyişmək" profilaktik dəstək deyil, ayrıca inkişaf işidir. Müqavilədə bu iki növ işi ayırmaq sonradan mübahisələrin qarşısını alır. Sayt bütövlükdə köhnəlibsə, kiçik düzəlişlər əvəzinə yenilənmə daha sərfəli ola bilər — bunun əlamətlərini ayrıca yazmışıq: <a href="/blog-details/sayti-yenileme-vaxti-7-elamet-2026">saytı yeniləmə vaxtı çatdığını göstərən 7 əlamət</a>.</p>

<h2>3. Yeniləmələr, Ehtiyat Nüsxə və Təhlükəsizlik: 2027-də Diqqət Edilməli Məqamlar</h2>
<h3>PHP versiyası və server proqramları</h3>
<p>Azərbaycanda saytların böyük hissəsi PHP üzərində işləyir: WordPress, Laravel və bir çox hazır idarəetmə paneli. PHP-nin hər versiyasının rəsmi dəstək müddəti var. php.net-in rəsmi cədvəlinə görə <strong>PHP 8.2-nin təhlükəsizlik dəstəyi 31 dekabr 2026-da bitir</strong>, PHP 8.3 üçün isə bu tarix 31 dekabr 2027-dir. Bu o deməkdir ki, 2027-ci ildə PHP 8.2 və daha köhnə versiyalarda işləyən saytlar üçün yeni təhlükəsizlik düzəlişləri çıxmayacaq.</p>
<p>Versiyanı dəyişmək sadəcə hostinq panelində düymə basmaq deyil. Köhnə kod yeni versiyada xəta verə bilər, köhnə plaginlər işləməyə bilər. Ona görə düzgün ardıcıllıq belədir: ehtiyat nüsxə çıxarılır, sayt test mühitində yeni versiyada yoxlanılır, xətalar düzəldilir və yalnız bundan sonra əsas sayt keçirilir.</p>
<h3>CMS, plaginlər və kitabxanalar</h3>
<p>WordPress saytlarında risklərin çoxu nüvədən deyil, plaginlərdən və mövzulardan gəlir. Nə qədər çox plagin varsa, yeniləmə və uyğunluq işi də o qədər çoxdur. Texniki dəstəyin vacib hissəsi istifadə olunmayan plaginləri silmək, yeniləmələri əvvəlcə yoxlamaq və "nulled" (sındırılmış pulsuz versiya) plaginlərdən tamamilə imtina etməkdir. Laravel kimi fərdi saytlarda isə Composer və npm asılılıqlarının vaxtaşırı yenilənməsi eyni rolu oynayır.</p>
<h3>Ehtiyat nüsxə: "var" ilə "işləyir" fərqlidir</h3>
<p>Ehtiyat nüsxənin olması kifayət deyil, ondan bərpa etmək mümkün olmalıdır. Praktik qayda belədir:</p>
<ul>
  <li>Nüsxədə həm fayllar, həm də verilənlər bazası olmalıdır.</li>
  <li>Ən azı bir nüsxə saytın yerləşdiyi serverdən kənarda saxlanmalıdır: server sıradan çıxanda onun üzərindəki nüsxə də itir.</li>
  <li>Bir neçə günün nüsxəsi saxlanmalıdır, çünki problem bəzən bir neçə gün sonra aşkarlanır.</li>
  <li>Rübdə bir dəfə nüsxədən test bərpası edilməlidir.</li>
</ul>
<h3>Təhlükəsizlik</h3>
<p>Güclü parol və iki mərhələli giriş, admin panelə girişlərin məhdudlaşdırılması, istifadə olunmayan hesabların silinməsi, faylların icazələri və Search Console-un "Təhlükəsizlik problemləri" hesabatına baxmaq dəstəyin daimi hissəsidir. Bu mövzunu ətraflı yoxlama siyahısı kimi yazmışıq: <a href="/blog-details/sayt-tehlukesizliyi-yoxlama-siyahisi-2026">sayt təhlükəsizliyi üçün 12 addımlıq yoxlama siyahısı</a>.</p>
<h3>Sürət</h3>
<p>Google-un Core Web Vitals göstəriciləri üçün "yaxşı" hədlər belədir: LCP (əsas məzmunun yüklənməsi) 2,5 saniyəyə qədər, INP (kliklərə reaksiya) 200 millisaniyəyə qədər, CLS (səhifənin "tullanması") 0,1-ə qədər. Sayt istifadəyə veriləndə bu göstəricilər yaxşı olsa da, sonradan əlavə olunan böyük şəkillər, yeni skriptlər və reklam kodları onları pisləşdirir. Sürəti necə ölçmək və yaxşılaşdırmaq barədə: <a href="/blog-details/sayt-sureti-core-web-vitals-2026">saytın sürəti və Core Web Vitals</a>.</p>

<h2>4. Domen, Hostinq, SSL və Korporativ E-poçt: İllik Xərclər və Kimin Adına</h2>
<p>Texniki dəstək haqqı ilə saytın illik "kommunal" xərclərini qarışdırmaq olmaz. Sayt işləmək üçün bir neçə ödənişli xidmətdən asılıdır:</p>
<table>
  <thead>
    <tr><th>Xidmət</th><th>Ödəniş</th><th>Nəzarət edilməlidir</th></tr>
  </thead>
  <tbody>
    <tr><td><a href="/domen-nedir">Domen</a></td><td>İllik yenilənmə</td><td>Bitmə tarixi, kimin adına qeydiyyatda olduğu, DNS girişi</td></tr>
    <tr><td>Hostinq (server)</td><td>Aylıq və ya illik</td><td>Disk və resurs limiti, PHP versiyası, ehtiyat nüsxə imkanı</td></tr>
    <tr><td><a href="/ssl-sertifikati-nedir">SSL sertifikatı</a></td><td>Çox vaxt pulsuz (Let's Encrypt), bəzən ödənişli</td><td>Avtomatik yenilənmənin işləməsi</td></tr>
    <tr><td><a href="/korporativ-email">Korporativ e-poçt</a></td><td>Hostinqə daxil və ya ayrıca abunə</td><td>SPF, DKIM, DMARC qeydləri, qutuların həcmi</td></tr>
    <tr><td>Ödənişli plagin, mövzu və API-lər</td><td>İllik lisenziya və ya istifadəyə görə</td><td>Lisenziyanın aktivliyi, yeniləmə hüququ</td></tr>
  </tbody>
</table>
<p>RS Code-da yeni sayt hazırlananda domenin alınması, hostinq, SSL və domenə bağlı korporativ e-poçtun qurulması xidmətə daxildir; növbəti illərdə domen və hostinqin yenilənməsi isə ayrıca illik xərcdir. Bu, bazarda geniş yayılmış yanaşmadır, amma hər studiyada fərqli ola bilər — müqavilədə yazılı şəkildə dəqiqləşdirin.</p>
<p>Ən vacib sual isə xərcin özü deyil, <strong>kimin adına</strong> qeydiyyatdır. Domen və hostinq hesabının sahibi bilinməyəndə saytı hazırlayan şəxslə əlaqə kəsilən gün biznes öz saytına çıxışı itirə bilər. Let's Encrypt sertifikatları 90 gün etibarlıdır və avtomatik yenilənir; avtomatik yenilənmə pozulanda sayt bir gün birdən "təhlükəli" kimi görünməyə başlayır. Bu tip "səssiz" problemləri tutmaq dəstəyin işidir.</p>

<h2>5. Sayta Texniki Dəstək Qiyməti 2027: Necə Hesablanır</h2>
<p>Texniki dəstəyin vahid bazar qiyməti yoxdur, çünki sayt növü, texnologiya və tələb olunan reaksiya sürəti çox fərqlidir. Lakin qiymət hansı modeldə hesablansa da, eyni amillərdən asılıdır. Əvvəlcə modelləri müqayisə edək:</p>
<table>
  <thead>
    <tr><th>Model</th><th>Necə işləyir</th><th>Kimə uyğundur</th><th>Risk</th></tr>
  </thead>
  <tbody>
    <tr><td>Saatlıq ödəniş</td><td>Görülən iş saatla ölçülür və ay sonunda hesablanır</td><td>Dəyişikliyi nadir olan vizit kart saytlar</td><td>Profilaktika çox vaxt unudulur, yalnız problem olanda müraciət edilir</td></tr>
    <tr><td>Aylıq paket</td><td>Sabit aylıq məbləğ: monitorinq, ehtiyat nüsxə, yeniləmələr + müəyyən saat limiti</td><td>Korporativ saytlar, onlayn mağazalar, mütəmadi məzmun dəyişikliyi olanlar</td><td>Limit aşılanda əlavə saatın qiyməti əvvəlcədən yazılmalıdır</td></tr>
    <tr><td>Tapşırıq üzrə</td><td>Hər iş üçün ayrıca qiymət təklifi</td><td>Birdəfəlik düzəliş, yeni funksiya, dizayn dəyişikliyi</td><td>Mütəmadi nəzarət yoxdur</td></tr>
  </tbody>
</table>
<h3>Qiymətə təsir edən amillər</h3>
<ul>
  <li><strong>Sayt növü:</strong> vizit kart saytla ödənişli onlayn mağazanın riski və iş həcmi müqayisə olunmur.</li>
  <li><strong>Texnologiya:</strong> çoxlu plaginli WordPress, fərdi Laravel saytı və ya köhnə, sənədləşdirilməmiş kod fərqli vaxt tələb edir.</li>
  <li><strong>Kodun vəziyyəti:</strong> başqası tərəfindən yazılmış, sənədi olmayan saytda ilk audit və "öyrənmə" vaxtı lazımdır.</li>
  <li><strong>Reaksiya müddəti:</strong> "eyni iş günü" ilə "48 saat ərzində" arasında fərq qiymətdə əks olunur.</li>
  <li><strong>Məzmun dəyişikliklərinin həcmi:</strong> ayda bir qiymət dəyişikliyi ilə həftədə on yeni məhsul fərqli işdir.</li>
  <li><strong>İnteqrasiyalar:</strong> ödəniş sistemi, SMS, kassa və ya CRM ilə əlaqə yoxlama və yeniləmə işini artırır.</li>
</ul>
<h3>Sadə hesablama düsturu</h3>
<p>Aylıq paketi qiymətləndirmək üçün bu düsturdan istifadə edin:</p>
<p><strong>Aylıq dəstək = sabit hissə (monitorinq + ehtiyat nüsxə + yeniləmələr) + (ayda gözlənilən iş saatı × saatlıq dərəcə)</strong></p>
<p>Gözlənilən saatı tapmaq üçün son 6–12 ayda sayta hansı dəyişikliklərin edildiyini yazın. Məsələn, ayda orta hesabla 2 saat məzmun dəyişikliyi və 1 saat yoxlama işi varsa, paketin saat limiti 3–4 saat olmalıdır. Bu hesablama nümunəsidir; dəqiq məbləğ saytın ilkin auditindən sonra müəyyən olunur.</p>
<p>Bir məsləhət: çox ucuz "hər şey daxil" paketlərə ehtiyatla yanaşın. Əgər aylıq məbləğ bir saatlıq iş haqqından da azdırsa, çox güman ki, həmin paketdə real profilaktika yoxdur və problem yarananda hər iş ayrıca hesablanacaq. Saytın ümumi xərc strukturunu ayrıca yazmışıq: <a href="/blog-details/veb-sayt-qiymeti-azerbaycan-2027">veb sayt qiyməti Azərbaycanda 2027</a>.</p>

<h2>6. Saytı Hazırlayan Şəxslə Əlaqə Kəsilib: Saytı Yeni Komandaya Necə Təhvil Almaq</h2>
<p>Bu, bizə ən çox müraciət edilən vəziyyətdir: freelancer başqa ölkəyə köçüb, studiya bağlanıb və ya sadəcə zənglərə cavab vermir. Panika etməyə ehtiyac yoxdur, amma ardıcıllıq vacibdir.</p>
<h3>Addım 1: Girişləri toplayın</h3>
<ul>
  <li><strong>Domen qeydiyyatçısı:</strong> hesab, parol və domenin kimin adına olduğu.</li>
  <li><strong>Hostinq paneli:</strong> giriş, FTP/SSH məlumatları, verilənlər bazası girişi.</li>
  <li><strong>Saytın admin paneli:</strong> administrator hesabı.</li>
  <li><strong>Kod:</strong> Git deposu (GitHub, GitLab və s.) varsa ona çıxış.</li>
  <li><strong>DNS:</strong> Cloudflare və ya başqa DNS xidmətinə giriş.</li>
  <li><strong>Google xidmətləri:</strong> Search Console, Analytics, Google Business Profile, reklam hesabları.</li>
  <li><strong>E-poçt:</strong> korporativ e-poçtun idarəetmə paneli.</li>
</ul>
<p>Girişlərin heç biri sizdə yoxdursa, əvvəlcə domenin sahibliyini bərpa etmək lazımdır: domen sizindirsə, qalan hər şeyi yenidən qurmaq olar.</p>
<h3>Addım 2: Ehtiyat nüsxə və audit</h3>
<p>Yeni komanda heç bir dəyişiklikdən əvvəl tam ehtiyat nüsxə çıxarmalıdır. Sonra audit aparılır: texnologiya və versiyalar, təhlükəsizlik vəziyyəti, sürət, Search Console xətaları, işləməyən formalar və funksiyalar. Auditin nəticəsi prioritetə görə siyahıdır: nə dərhal düzəldilməlidir, nə gözləyə bilər, nə yenidən yazılmalıdır.</p>
<h3>Addım 3: Parolları dəyişin</h3>
<p>Təhvil başa çatandan sonra bütün parollar dəyişdirilməli, köhnə istifadəçi hesabları silinməli və iki mərhələli giriş aktiv edilməlidir.</p>
<h3>Dəstək müqaviləsində nələr yazılmalıdır</h3>
<table>
  <thead>
    <tr><th>Bənd</th><th>Nə yazılmalıdır</th></tr>
  </thead>
  <tbody>
    <tr><td>İşlərin siyahısı</td><td>Aylıq paketə nə daxildir və nə daxil deyil (yeni funksiya, dizayn)</td></tr>
    <tr><td>Reaksiya müddəti</td><td>Kritik problem (sayt açılmır) və adi sorğu üçün ayrı-ayrı müddətlər</td></tr>
    <tr><td>Saat limiti və əlavə saat</td><td>Limit aşılanda əlavə saatın qiyməti və əvvəlcədən razılaşma qaydası</td></tr>
    <tr><td>Ehtiyat nüsxə</td><td>Tezlik, harada saxlanıldığı, neçə gün saxlanıldığı</td></tr>
    <tr><td>Hesabat</td><td>Ay sonunda görülən işlərin qısa siyahısı</td></tr>
    <tr><td>Girişlər və sahiblik</td><td>Domen, hostinq və kod müştərinin adına; müqavilə bitəndə girişlərin təhvili</td></tr>
  </tbody>
</table>
<p>Yeni sayt sifariş edərkən bu sualları əvvəlcədən vermək daha asandır: <a href="/blog-details/sayt-sifarisinden-evvel-15-sual-2027">sayt sifarişindən əvvəl veb studiyaya verilməli 15 sual</a>.</p>

<h2>7. Daxili Əməkdaş, Freelancer, Yoxsa Studiya: Kim Saxlamalı</h2>
<p>Dəstəyi kimin görəcəyi biznesin ölçüsündən və saytın biznes üçün nə qədər kritik olduğundan asılıdır:</p>
<table>
  <thead>
    <tr><th>Variant</th><th>Üstünlük</th><th>Çatışmazlıq</th></tr>
  </thead>
  <tbody>
    <tr><td>Daxili proqramçı</td><td>Həmişə yerindədir, biznesi yaxşı tanıyır</td><td>Kiçik sayt üçün tam ştat baha başa gəlir; o gedəndə bilik də gedir</td></tr>
    <tr><td>Freelancer</td><td>Çevik və çox vaxt sərfəli</td><td>Bir nəfərdən asılılıq; xəstəlik, məzuniyyət və ya başqa iş zamanı reaksiya gecikir</td></tr>
    <tr><td>Studiya / şirkət</td><td>Komanda, müqavilə, hesabat, davamlılıq</td><td>Kiçik işlər üçün formal proses bir qədər ləng görünə bilər</td></tr>
  </tbody>
</table>
<p>Kiçik və orta biznes üçün praktik yanaşma budur: məzmun dəyişikliklərini (mətn, şəkil, qiymət) idarəetmə panelindən özünüz və ya əməkdaşınız edir, texniki işləri — yeniləmələr, ehtiyat nüsxə, təhlükəsizlik, xətalar — müqavilə ilə studiyaya həvalə edirsiniz. Bu halda bilik bir nəfərdə qalmır, sayt isə daimi nəzarət altında olur.</p>

<h2>Tez-tez verilən suallar</h2>
<div itemscope itemtype="https://schema.org/FAQPage">
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Sayta texniki dəstək xidmətinə nələr daxildir?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Adətən saytın işləməsinə daimi nəzarət, ehtiyat nüsxə, proqram təminatı və təhlükəsizlik yeniləmələri, xətaların düzəldilməsi, sürət yoxlaması, domen, hostinq və SSL müddətlərinə nəzarət və kiçik məzmun dəyişiklikləri. Yeni funksiya və dizayn dəyişikliyi çox vaxt ayrıca iş kimi hesablanır.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Sayta texniki dəstək nə qədər başa gəlir?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Vahid qiymət yoxdur: sayt növündən, texnologiyadan, reaksiya müddətindən və ayda gözlənilən iş həcmindən asılıdır. Ödəniş saatlıq, aylıq paket və ya tapşırıq üzrə ola bilər. Dəqiq məbləğ saytın ilkin auditindən sonra müəyyən edilir.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Domen və hostinq ödənişi texniki dəstəyə daxildirmi?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Adətən yox. Domen və hostinqin yenilənməsi ayrıca illik xərcdir. Texniki dəstək bu xidmətlərin vaxtında yenilənməsinə və düzgün işləməsinə nəzarəti əhatə edir.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Başqasının hazırladığı sayta dəstək vermək olarmı?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Bəli. Bunun üçün domen, hostinq, admin panel və mümkünsə kod girişləri lazımdır. İlk addım tam ehtiyat nüsxə və auditdir, sonra prioritetə görə düzəliş planı hazırlanır.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Saytın ehtiyat nüsxəsi nə qədər tez-tez çıxarılmalıdır?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Məzmunu tez-tez dəyişən saytlar və onlayn mağazalar üçün gündəlik, nadir dəyişən saytlar üçün həftəlik. Ən azı bir nüsxə saytın serverindən kənarda saxlanmalı və rübdə bir dəfə ondan test bərpası edilməlidir.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Saytım köhnə PHP versiyasında işləyirsə nə etməliyəm?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">PHP 8.2-nin rəsmi təhlükəsizlik dəstəyi 31 dekabr 2026-da bitir. Ehtiyat nüsxə çıxarıb saytı test mühitində yeni versiyada yoxlamaq, xətaları düzəltmək və yalnız sonra əsas saytı keçirmək lazımdır. Versiyanı yoxlamadan dəyişmək saytı sındıra bilər.</p>
    </div>
  </div>
</div>

<h3>Bunları da oxuyun</h3>
<ul>
  <li><a href="/blog-details/sayt-tehlukesizliyi-yoxlama-siyahisi-2026">Sayt təhlükəsizliyi: 12 addımlıq yoxlama siyahısı</a></li>
  <li><a href="/blog-details/sayt-sureti-core-web-vitals-2026">Saytın sürəti və Core Web Vitals</a></li>
  <li><a href="/blog-details/sayti-yenileme-vaxti-7-elamet-2026">Saytınızı yeniləmə vaxtıdır: 7 əlamət</a></li>
  <li><a href="/blog-details/veb-sayt-qiymeti-azerbaycan-2027">Veb sayt qiyməti Azərbaycanda 2027</a></li>
  <li><a href="/blog-details/sayt-sifarisinden-evvel-15-sual-2027">Sayt sifarişindən əvvəl 15 sual</a></li>
</ul>

<h2>Nəticə</h2>
<p>Sayt bir dəfə hazırlanan, sonra unudulan əşya deyil. Onun stabil, təhlükəsiz və sürətli qalması üçün mütəmadi yeniləmə, işləyən ehtiyat nüsxə, monitorinq və domen-hostinq müddətlərinə nəzarət lazımdır. 2027-də buna PHP 8.2-nin dəstəyinin bitməsi kimi konkret səbəb də əlavə olunur. Qiymət modelini (saatlıq, aylıq paket, tapşırıq üzrə) saytınızın real iş həcminə görə seçin, bütün girişlərin sizin adınıza olduğuna əmin olun və işlərin siyahısını müqavilədə yazın.</p>
<p><strong>Saytınız nəzarətsiz qalıb və ya onu hazırlayan şəxslə əlaqə kəsilib?</strong> <a href="/texniki-destek">Texniki dəstək xidmətimizlə</a> tanış olun və ya <a href="/elaqe">bizə yazın</a>: əvvəlcə saytın vəziyyətini yoxlayaq, sonra prioritetə görə plan təklif edək.</p>
<p><small><em>Bu yazı ümumi məlumat xarakteri daşıyır. PHP dəstək tarixləri və Google göstəriciləri dekabr 2026 vəziyyətinə görədir və dəyişə bilər.</em></small></p>
HTML;

        $textEn = <<<'HTML'
<p>When a website goes live, many business owners assume the job is done. In reality, that is when the work starts. Software ages, the hosting provider changes the PHP version on the server, the SSL certificate expires, the contact form quietly stops working, someone tries to guess the admin password, and Google pushes slow pages down in search results. None of this happens in a day, but a site left unattended for a few months usually either breaks or stops bringing in customers.</p>
<p>In this article we explain <strong>website maintenance and technical support</strong> for 2027 in practical terms: what support includes, which tasks should be done and how often, why backups and updates matter, what yearly costs come with a domain and hosting, how support pricing is calculated, and how to take over your site when you lose contact with the person who built it.</p>

<h3>Quick answer</h3>
<table>
  <thead>
    <tr><th>Question</th><th>Answer</th></tr>
  </thead>
  <tbody>
    <tr><td>What is website technical support?</td><td>Regular technical work that keeps a site stable, secure, fast and up to date, plus quick fixes when something goes wrong</td></tr>
    <tr><td>What does it include?</td><td>Monitoring, backups, updates, bug fixes, speed, domain/hosting/SSL oversight and small content changes</td></tr>
    <tr><td>How is it priced?</td><td>Three models: hourly billing, a monthly plan (with an hours allowance) and a separate price per task</td></tr>
    <tr><td>Are domain and hosting included?</td><td>Usually not: renewing the domain, hosting and paid services is a separate yearly cost; support covers keeping an eye on them</td></tr>
    <tr><td>What needs special attention in 2027?</td><td>Official security support for PHP 8.2 ends on 31 December 2026; sites running older versions should be upgraded</td></tr>
    <tr><td>What if the original developer is gone?</td><td>Collect every access (domain, hosting, admin, code, email), make a full backup first and hand the site over to a new team</td></tr>
  </tbody>
</table>

<h2>1. What Website Technical Support Is and Why It Is Not a One-Off Job</h2>
<p><strong>Technical support</strong> is the care a website needs after launch. Think of a car service: even a car that leaves the factory in perfect condition cannot be driven for years without changing the oil or checking the brakes. A website is the same. Each of its parts — the server, the programming language, the database, the admin panel, plugins, libraries, the SSL certificate — has its own update cycle and ages over time.</p>
<p>Technical support has two parts:</p>
<ul>
  <li><strong>Preventive work:</strong> regular tasks done even when nobody complains. Checking backups, applying updates, monitoring, speed and security checks.</li>
  <li><strong>Reactive work:</strong> tasks done when a problem appears or a new need comes up. A page that will not open, a broken form, a new page or feature, a design change.</li>
</ul>
<p>The problems we hear about most often from business owners come precisely from the lack of support: the person who built the site makes changes far too slowly, contact with them has been lost, they now work elsewhere and cannot help, they cannot add the feature the business needs, or they ask an unrealistic amount for a small change. In every one of these cases the problem is not the website itself but the lack of a responsible person or agreement behind it.</p>
<p>The cost of having no support usually shows up late. A hacked site may be shown in Google with a "This site may be hacked" warning, a broken contact form loses enquiries for weeks, and when the SSL certificate expires the browser tells visitors the connection is not secure. These losses are often many times larger than a year of support.</p>

<h2>2. What Technical Support Includes: A Monthly Checklist</h2>
<p>The main sign of good technical support is routine: you know in advance which task is done and how often. The table below is a typical split for a small or medium business website:</p>
<table>
  <thead>
    <tr><th>Task</th><th>Frequency</th><th>Why</th></tr>
  </thead>
  <tbody>
    <tr><td>Availability monitoring (uptime)</td><td>Continuous, automatic</td><td>Know the site is down before customers tell you</td></tr>
    <tr><td>Backups (files + database)</td><td>Daily or weekly</td><td>Restore the site after a failure, a mistake or an attack</td></tr>
    <tr><td>Test restore from a backup</td><td>Once a quarter</td><td>Make sure the backup actually works</td></tr>
    <tr><td>Security updates (CMS, plugins, libraries)</td><td>Monthly, and immediately for critical updates</td><td>Protection against known vulnerabilities</td></tr>
    <tr><td>Checking contact forms, order and payment flows</td><td>Monthly</td><td>Make sure enquiries are not being lost</td></tr>
    <tr><td>Speed and Core Web Vitals check</td><td>Monthly</td><td>Do not fall behind in Google or in user experience</td></tr>
    <tr><td>Search Console errors (indexing, mobile, security)</td><td>Monthly</td><td>Spot pages dropping out of the index and warnings in time</td></tr>
    <tr><td>Domain, hosting and SSL expiry dates</td><td>Monthly</td><td>Prevent the site going down because of a "forgotten payment"</td></tr>
    <tr><td>Business email working properly</td><td>Monthly</td><td>Make sure messages are delivered and do not land in spam</td></tr>
    <tr><td>Small content changes</td><td>As needed</td><td>Keep prices, contacts, images and texts current</td></tr>
  </tbody>
</table>
<p>On top of this, technical support often covers: optimising page load speed, fixing technical defects, building new pages and features, refreshing the design, adapting an older site to all screen sizes (a mobile version), integrating online payment and SMS payment systems, and help with hosting and domain issues. RS Code's <a href="/technical-support">technical support service</a> covers exactly these tasks plus round-the-clock monitoring of site stability.</p>
<p>Note that "building a new feature" and "changing the design" are not preventive support but separate development work. Separating the two in the contract prevents disputes later. If the whole site has become outdated, a redesign may be better value than small fixes — we wrote about the signs separately: <a href="/blog-details/signs-you-need-website-redesign-2026">7 signs your website needs a redesign</a>.</p>

<h2>3. Updates, Backups and Security: What to Watch in 2027</h2>
<h3>PHP version and server software</h3>
<p>A large share of websites in Azerbaijan run on PHP: WordPress, Laravel and many ready-made admin panels. Every PHP version has an official support period. According to the official php.net table, <strong>security support for PHP 8.2 ends on 31 December 2026</strong>, while for PHP 8.3 the date is 31 December 2027. This means that in 2027 no new security fixes will be released for sites running PHP 8.2 or older.</p>
<p>Changing the version is not just a button in the hosting panel. Old code may throw errors on a new version, and old plugins may stop working. The correct sequence is: take a backup, test the site on the new version in a staging environment, fix the errors, and only then switch the live site.</p>
<h3>CMS, plugins and libraries</h3>
<p>On WordPress sites most of the risk comes not from the core but from plugins and themes. The more plugins there are, the more update and compatibility work there is. An important part of support is removing unused plugins, testing updates first and refusing "nulled" (cracked free copies of paid) plugins entirely. On custom sites such as Laravel, regularly updating Composer and npm dependencies plays the same role.</p>
<h3>Backups: "we have one" is not the same as "it works"</h3>
<p>Having a backup is not enough; you must be able to restore from it. The practical rules are:</p>
<ul>
  <li>The backup must contain both the files and the database.</li>
  <li>At least one copy must be stored outside the server that hosts the site: when the server fails, the copy on it is lost too.</li>
  <li>Several days of backups should be kept, because a problem is sometimes noticed days later.</li>
  <li>Once a quarter, do a test restore from a backup.</li>
</ul>
<h3>Security</h3>
<p>Strong passwords and two-factor login, restricting access to the admin panel, removing unused accounts, file permissions and checking Search Console's "Security issues" report are a permanent part of support. We covered this topic in detail as a checklist: <a href="/blog-details/website-security-checklist-small-business-2026">a 12-step website security checklist for small businesses</a>.</p>
<h3>Speed</h3>
<p>Google's "good" thresholds for Core Web Vitals are: LCP (loading of the main content) up to 2.5 seconds, INP (response to clicks) up to 200 milliseconds, CLS (layout "jumping") up to 0.1. Even if these are good at launch, large images, new scripts and ad tags added later tend to make them worse. How to measure and improve speed: <a href="/blog-details/website-speed-core-web-vitals-2026">website speed and Core Web Vitals</a>.</p>

<h2>4. Domain, Hosting, SSL and Business Email: Yearly Costs and Whose Name They Are In</h2>
<p>The support fee should not be confused with the site's yearly "utility bills". A website depends on several paid services to work:</p>
<table>
  <thead>
    <tr><th>Service</th><th>Payment</th><th>What to monitor</th></tr>
  </thead>
  <tbody>
    <tr><td><a href="/what-is-domain">Domain</a></td><td>Yearly renewal</td><td>Expiry date, whose name it is registered in, DNS access</td></tr>
    <tr><td>Hosting (server)</td><td>Monthly or yearly</td><td>Disk and resource limits, PHP version, backup options</td></tr>
    <tr><td><a href="/what-is-ssl-certificate">SSL certificate</a></td><td>Often free (Let's Encrypt), sometimes paid</td><td>That automatic renewal is working</td></tr>
    <tr><td><a href="/corporate-email">Business email</a></td><td>Included in hosting or a separate subscription</td><td>SPF, DKIM and DMARC records, mailbox size</td></tr>
    <tr><td>Paid plugins, themes and APIs</td><td>Yearly licence or usage-based</td><td>Licence active, right to updates</td></tr>
  </tbody>
</table>
<p>When RS Code builds a new site, buying the domain, hosting, SSL and setting up business email on the domain are included in the service; renewing the domain and hosting in the following years is a separate yearly cost. This is a common approach in the market, but it varies between studios — confirm it in writing in the contract.</p>
<p>The most important question, however, is not the cost but <strong>whose name</strong> things are registered in. If nobody knows who owns the domain and hosting account, the business can lose access to its own website on the day contact with the developer is lost. Let's Encrypt certificates are valid for 90 days and renew automatically; when automatic renewal breaks, the site suddenly starts showing as "not secure" one day. Catching these "silent" problems is the job of support.</p>

<h2>5. Website Support Pricing in 2027: How It Is Calculated</h2>
<p>There is no single market price for technical support, because site types, technologies and the required response time vary widely. But whichever model is used, the price depends on the same factors. First, let us compare the models:</p>
<table>
  <thead>
    <tr><th>Model</th><th>How it works</th><th>Best for</th><th>Risk</th></tr>
  </thead>
  <tbody>
    <tr><td>Hourly billing</td><td>Work is measured in hours and billed at the end of the month</td><td>Business card sites that rarely change</td><td>Preventive work is often forgotten; people only call when something breaks</td></tr>
    <tr><td>Monthly plan</td><td>A fixed monthly fee: monitoring, backups, updates plus a set number of hours</td><td>Corporate sites, online stores, sites with regular content changes</td><td>The price of extra hours above the allowance must be agreed in advance</td></tr>
    <tr><td>Per task</td><td>A separate quote for each job</td><td>One-off fixes, new features, design changes</td><td>No regular oversight</td></tr>
  </tbody>
</table>
<h3>Factors that affect the price</h3>
<ul>
  <li><strong>Site type:</strong> the risk and workload of a business card site and an online store taking payments are not comparable.</li>
  <li><strong>Technology:</strong> WordPress with many plugins, a custom Laravel site or old undocumented code all take different amounts of time.</li>
  <li><strong>State of the code:</strong> a site written by someone else without documentation needs an initial audit and "learning" time.</li>
  <li><strong>Response time:</strong> the difference between "same business day" and "within 48 hours" is reflected in the price.</li>
  <li><strong>Volume of content changes:</strong> one price change a month and ten new products a week are different jobs.</li>
  <li><strong>Integrations:</strong> payment systems, SMS, a POS or a CRM add testing and update work.</li>
</ul>
<h3>A simple formula</h3>
<p>Use this formula to estimate a monthly plan:</p>
<p><strong>Monthly support = fixed part (monitoring + backups + updates) + (expected hours per month × hourly rate)</strong></p>
<p>To estimate the hours, list the changes made to the site over the last 6–12 months. For example, if there are on average 2 hours of content changes and 1 hour of checks per month, the plan should include 3–4 hours. This is an illustrative calculation; the exact amount is set after an initial audit of the site.</p>
<p>A word of caution: be careful with very cheap "all-inclusive" plans. If the monthly fee is less than one hour of work, the plan most likely includes no real preventive work, and every job will be billed separately when a problem appears. We covered the overall cost structure of a website separately: <a href="/blog-details/website-cost-azerbaijan-2027">website cost in Azerbaijan 2027</a>.</p>

<h2>6. Lost Contact with Your Developer: How to Hand the Site Over to a New Team</h2>
<p>This is the situation we are asked about most: the freelancer has moved abroad, the studio has closed or simply does not answer the phone. There is no need to panic, but the order of steps matters.</p>
<h3>Step 1: Collect the access details</h3>
<ul>
  <li><strong>Domain registrar:</strong> account, password and whose name the domain is in.</li>
  <li><strong>Hosting panel:</strong> login, FTP/SSH details, database access.</li>
  <li><strong>Site admin panel:</strong> an administrator account.</li>
  <li><strong>Code:</strong> access to the Git repository (GitHub, GitLab, etc.) if there is one.</li>
  <li><strong>DNS:</strong> access to Cloudflare or another DNS service.</li>
  <li><strong>Google services:</strong> Search Console, Analytics, Google Business Profile, ad accounts.</li>
  <li><strong>Email:</strong> the business email admin panel.</li>
</ul>
<p>If you have none of these, start by recovering ownership of the domain: if the domain is yours, everything else can be rebuilt.</p>
<h3>Step 2: Backup and audit</h3>
<p>Before making any change, the new team should take a full backup. Then comes an audit: technology and versions, security, speed, Search Console errors, broken forms and features. The result is a prioritised list: what must be fixed now, what can wait and what should be rewritten.</p>
<h3>Step 3: Change the passwords</h3>
<p>Once the handover is complete, all passwords should be changed, old user accounts removed and two-factor login switched on.</p>
<h3>What a support contract should say</h3>
<table>
  <thead>
    <tr><th>Clause</th><th>What to include</th></tr>
  </thead>
  <tbody>
    <tr><td>Scope of work</td><td>What the monthly plan includes and what it does not (new features, design)</td></tr>
    <tr><td>Response time</td><td>Separate times for a critical problem (site down) and a normal request</td></tr>
    <tr><td>Hours allowance and extra hours</td><td>Price of extra hours above the allowance and how they are approved in advance</td></tr>
    <tr><td>Backups</td><td>Frequency, where they are stored and for how many days</td></tr>
    <tr><td>Reporting</td><td>A short list of work done at the end of each month</td></tr>
    <tr><td>Access and ownership</td><td>Domain, hosting and code in the client's name; handover of access when the contract ends</td></tr>
  </tbody>
</table>
<p>It is easier to ask these questions up front when ordering a new site: <a href="/blog-details/questions-to-ask-before-hiring-web-developer-2027">15 questions to ask a web studio before ordering a website</a>.</p>

<h2>7. In-House Developer, Freelancer or Studio: Who Should Look After the Site</h2>
<p>Who handles support depends on the size of the business and how critical the website is to it:</p>
<table>
  <thead>
    <tr><th>Option</th><th>Advantage</th><th>Drawback</th></tr>
  </thead>
  <tbody>
    <tr><td>In-house developer</td><td>Always available, knows the business well</td><td>A full-time salary is expensive for a small site; when they leave, the knowledge leaves too</td></tr>
    <tr><td>Freelancer</td><td>Flexible and often cost-effective</td><td>Dependence on one person; response slows during illness, holidays or other work</td></tr>
    <tr><td>Studio / company</td><td>A team, a contract, reports, continuity</td><td>The formal process can feel a little slow for tiny tasks</td></tr>
  </tbody>
</table>
<p>A practical approach for small and medium businesses: you or a member of staff make content changes (text, images, prices) through the admin panel, while technical work — updates, backups, security, bug fixes — is delegated to a studio under contract. That way knowledge does not sit with one person and the site is constantly looked after.</p>

<h2>Frequently asked questions</h2>
<div itemscope itemtype="https://schema.org/FAQPage">
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">What does website technical support include?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Usually continuous monitoring, backups, software and security updates, bug fixes, speed checks, oversight of domain, hosting and SSL expiry dates, and small content changes. New features and design changes are often billed as separate work.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">How much does website support cost?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">There is no single price: it depends on the site type, technology, response time and the expected amount of work per month. Billing can be hourly, a monthly plan or per task. The exact amount is set after an initial audit of the site.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Are domain and hosting fees included in support?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Usually not. Renewing the domain and hosting is a separate yearly cost. Technical support covers making sure these services are renewed on time and work properly.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Can you support a site built by someone else?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Yes. This requires access to the domain, hosting, admin panel and, ideally, the code. The first step is a full backup and an audit, followed by a prioritised plan of fixes.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">How often should a website be backed up?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Daily for online stores and sites whose content changes often, weekly for sites that rarely change. At least one copy should be kept off the site's server, with a test restore once a quarter.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">What should I do if my site runs on an old PHP version?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Official security support for PHP 8.2 ends on 31 December 2026. Take a backup, test the site on a newer version in a staging environment, fix the errors and only then switch the live site. Changing the version without testing can break the site.</p>
    </div>
  </div>
</div>

<h3>Read also</h3>
<ul>
  <li><a href="/blog-details/website-security-checklist-small-business-2026">Website security: a 12-step checklist</a></li>
  <li><a href="/blog-details/website-speed-core-web-vitals-2026">Website speed and Core Web Vitals</a></li>
  <li><a href="/blog-details/signs-you-need-website-redesign-2026">Signs you need a website redesign</a></li>
  <li><a href="/blog-details/website-cost-azerbaijan-2027">Website cost in Azerbaijan 2027</a></li>
  <li><a href="/blog-details/questions-to-ask-before-hiring-web-developer-2027">15 questions to ask before ordering a website</a></li>
</ul>

<h2>Conclusion</h2>
<p>A website is not something you build once and forget. To stay stable, secure and fast it needs regular updates, working backups, monitoring and an eye on domain and hosting renewals. In 2027 there is also a concrete reason: the end of PHP 8.2 support. Choose a pricing model (hourly, monthly plan or per task) that fits the real workload of your site, make sure every access is in your name and write the scope of work into the contract.</p>
<p><strong>Has your site been left unattended, or have you lost contact with the person who built it?</strong> Take a look at our <a href="/technical-support">technical support service</a> or <a href="/contact">get in touch</a>: we will check the state of the site first and then propose a prioritised plan.</p>
<p><small><em>This article is for general information. PHP support dates and Google metrics are as of December 2026 and may change.</em></small></p>
HTML;

        $textRu = <<<'HTML'
<p>Когда сайт запущен, многие владельцы бизнеса считают, что работа закончена. На самом деле она только начинается. Программное обеспечение устаревает, хостинг меняет версию PHP на сервере, истекает срок SSL-сертификата, форма обратной связи незаметно перестаёт работать, кто-то пытается подобрать пароль к админке, а Google опускает медленные страницы в поиске. Ничего из этого не происходит за один день, но сайт, оставленный без присмотра на несколько месяцев, обычно либо ломается, либо перестаёт приводить клиентов.</p>
<p>В этой статье мы простым языком разбираем <strong>техническую поддержку сайта</strong> в 2027 году: что в неё входит, какие работы и с какой частотой нужно выполнять, почему важны резервные копии и обновления, какие ежегодные расходы связаны с доменом и хостингом, как считается стоимость поддержки и как забрать сайт, если связь с его разработчиком потеряна.</p>

<h3>Коротко</h3>
<table>
  <thead>
    <tr><th>Вопрос</th><th>Ответ</th></tr>
  </thead>
  <tbody>
    <tr><td>Что такое техподдержка сайта?</td><td>Регулярные технические работы, которые сохраняют сайт стабильным, безопасным, быстрым и актуальным, плюс оперативные исправления при сбоях</td></tr>
    <tr><td>Что в неё входит?</td><td>Мониторинг, резервные копии, обновления, исправление ошибок, скорость, контроль домена/хостинга/SSL, небольшие правки контента</td></tr>
    <tr><td>Как считается цена?</td><td>Три модели: почасовая оплата, ежемесячный пакет (с лимитом часов) и отдельная цена за каждую задачу</td></tr>
    <tr><td>Входят ли домен и хостинг?</td><td>Обычно нет: продление домена, хостинга и платных сервисов — отдельный ежегодный расход, а поддержка следит за ними</td></tr>
    <tr><td>На что обратить внимание в 2027 году?</td><td>Официальная поддержка безопасности PHP 8.2 заканчивается 31 декабря 2026 года; сайты на старых версиях нужно обновить</td></tr>
    <tr><td>Что делать, если разработчика больше нет?</td><td>Собрать все доступы (домен, хостинг, админка, код, почта), сначала сделать полную резервную копию и передать сайт новой команде</td></tr>
  </tbody>
</table>

<h2>1. Что такое техническая поддержка сайта и почему это не разовая работа</h2>
<p><strong>Техническая поддержка</strong> — это уход за сайтом после запуска. Её можно сравнить с техобслуживанием автомобиля: даже идеальную машину с завода нельзя годами водить без замены масла и проверки тормозов. С сайтом то же самое. Каждая его часть — сервер, язык программирования, база данных, админ-панель, плагины, библиотеки, SSL-сертификат — имеет свой цикл обновлений и со временем устаревает.</p>
<p>Техподдержка состоит из двух частей:</p>
<ul>
  <li><strong>Профилактические работы:</strong> регулярные задачи, которые выполняются, даже если никто не жалуется. Проверка резервных копий, обновления, мониторинг, проверка скорости и безопасности.</li>
  <li><strong>Оперативные работы:</strong> задачи, которые возникают при проблеме или новой потребности. Страница не открывается, форма не работает, нужна новая страница или функция, изменение дизайна.</li>
</ul>
<p>Проблемы, о которых нам чаще всего рассказывают владельцы бизнеса, возникают именно из-за отсутствия поддержки: разработчик сайта вносит правки слишком медленно, связь с ним потеряна, он уже работает в другом месте и не может помочь, не может добавить нужную функцию или просит нереальную сумму за небольшое изменение. Во всех этих случаях проблема не в самом сайте, а в отсутствии ответственного человека или договорённости.</p>
<p>Цена отсутствия поддержки обычно проявляется поздно. Взломанный сайт может показываться в Google с предупреждением «Возможно, этот сайт взломан», неработающая форма неделями теряет заявки, а после истечения SSL-сертификата браузер сообщает посетителю, что подключение не защищено. Такие потери часто в разы больше годовой стоимости поддержки.</p>

<h2>2. Что входит в техподдержку: ежемесячный чек-лист</h2>
<p>Главный признак хорошей техподдержки — регулярность: заранее известно, какая работа и с какой частотой выполняется. Ниже типичное распределение для сайта малого и среднего бизнеса:</p>
<table>
  <thead>
    <tr><th>Работа</th><th>Частота</th><th>Зачем</th></tr>
  </thead>
  <tbody>
    <tr><td>Мониторинг доступности (uptime)</td><td>Постоянно, автоматически</td><td>Узнать о падении сайта раньше клиентов</td></tr>
    <tr><td>Резервная копия (файлы + база данных)</td><td>Ежедневно или еженедельно</td><td>Восстановить сайт после сбоя, ошибки или атаки</td></tr>
    <tr><td>Тестовое восстановление из копии</td><td>Раз в квартал</td><td>Убедиться, что копия действительно работает</td></tr>
    <tr><td>Обновления безопасности (CMS, плагины, библиотеки)</td><td>Ежемесячно и сразу при критических обновлениях</td><td>Защита от известных уязвимостей</td></tr>
    <tr><td>Проверка форм, заказов и оплаты</td><td>Ежемесячно</td><td>Убедиться, что заявки не теряются</td></tr>
    <tr><td>Проверка скорости и Core Web Vitals</td><td>Ежемесячно</td><td>Не отставать в Google и в удобстве для пользователей</td></tr>
    <tr><td>Ошибки в Search Console (индекс, мобильная версия, безопасность)</td><td>Ежемесячно</td><td>Вовремя замечать выпавшие из индекса страницы и предупреждения</td></tr>
    <tr><td>Сроки домена, хостинга и SSL</td><td>Ежемесячно</td><td>Не допустить остановки сайта из-за «забытого платежа»</td></tr>
    <tr><td>Работа корпоративной почты</td><td>Ежемесячно</td><td>Письма доставляются и не попадают в спам</td></tr>
    <tr><td>Небольшие правки контента</td><td>По необходимости</td><td>Актуальные цены, контакты, фото и тексты</td></tr>
  </tbody>
</table>
<p>Кроме этого, в рамках техподдержки часто выполняются: оптимизация скорости загрузки, устранение технических неисправностей, разработка новых страниц и функций, обновление дизайна, адаптация старого сайта под все экраны (мобильная версия), интеграция онлайн-оплаты и SMS-платежей, помощь с хостингом и доменом. <a href="/tekhnicheskaya-podderzhka">Техническая поддержка RS Code</a> охватывает именно эти работы и круглосуточный контроль стабильной работы сайта.</p>
<p>Обратите внимание: «разработать новую функцию» и «изменить дизайн» — это не профилактическая поддержка, а отдельная разработка. Разделение этих двух видов работ в договоре предотвращает споры. Если сайт устарел целиком, обновление может оказаться выгоднее мелких правок — признаки мы описали отдельно: <a href="/blog-details/priznaki-chto-sajtu-nuzhen-redizajn-2026">7 признаков, что сайту нужен редизайн</a>.</p>

<h2>3. Обновления, резервные копии и безопасность: на что смотреть в 2027 году</h2>
<h3>Версия PHP и серверное ПО</h3>
<p>Большая часть сайтов в Азербайджане работает на PHP: WordPress, Laravel и многие готовые админ-панели. У каждой версии PHP есть официальный срок поддержки. Согласно официальной таблице php.net, <strong>поддержка безопасности PHP 8.2 заканчивается 31 декабря 2026 года</strong>, а для PHP 8.3 эта дата — 31 декабря 2027 года. Это значит, что в 2027 году для сайтов на PHP 8.2 и более старых версиях новые исправления безопасности выходить не будут.</p>
<p>Смена версии — это не просто кнопка в панели хостинга. Старый код может выдавать ошибки на новой версии, старые плагины могут перестать работать. Правильный порядок такой: сделать резервную копию, проверить сайт на новой версии в тестовой среде, исправить ошибки и только после этого переключить рабочий сайт.</p>
<h3>CMS, плагины и библиотеки</h3>
<p>На сайтах WordPress основная часть рисков исходит не от ядра, а от плагинов и тем. Чем больше плагинов, тем больше работы по обновлению и совместимости. Важная часть поддержки — удаление неиспользуемых плагинов, предварительная проверка обновлений и полный отказ от «nulled» (взломанных бесплатных копий платных) плагинов. На индивидуальных сайтах, например на Laravel, ту же роль играет регулярное обновление зависимостей Composer и npm.</p>
<h3>Резервная копия: «есть» не значит «работает»</h3>
<p>Недостаточно просто иметь резервную копию — из неё должно быть возможно восстановиться. Практические правила:</p>
<ul>
  <li>Копия должна содержать и файлы, и базу данных.</li>
  <li>Хотя бы одна копия должна храниться вне сервера, на котором работает сайт: при отказе сервера копия на нём тоже теряется.</li>
  <li>Нужно хранить копии за несколько дней, потому что проблему иногда замечают спустя несколько дней.</li>
  <li>Раз в квартал нужно делать тестовое восстановление.</li>
</ul>
<h3>Безопасность</h3>
<p>Сильные пароли и двухфакторный вход, ограничение доступа к админке, удаление неиспользуемых аккаунтов, права на файлы и проверка отчёта «Проблемы безопасности» в Search Console — постоянная часть поддержки. Эту тему мы подробно разобрали в виде чек-листа: <a href="/blog-details/bezopasnost-sajta-chek-list-2026">безопасность сайта: чек-лист из 12 шагов</a>.</p>
<h3>Скорость</h3>
<p>«Хорошие» пороги Google для Core Web Vitals: LCP (загрузка основного контента) до 2,5 секунды, INP (реакция на клики) до 200 миллисекунд, CLS («прыжки» макета) до 0,1. Даже если при запуске показатели хорошие, добавленные позже большие изображения, новые скрипты и рекламные коды их ухудшают. Как измерить и улучшить скорость: <a href="/blog-details/skorost-sajta-core-web-vitals-2026">скорость сайта и Core Web Vitals</a>.</p>

<h2>4. Домен, хостинг, SSL и корпоративная почта: ежегодные расходы и на чьё имя</h2>
<p>Стоимость поддержки не стоит путать с ежегодными «коммунальными» расходами сайта. Для работы сайт зависит от нескольких платных сервисов:</p>
<table>
  <thead>
    <tr><th>Сервис</th><th>Оплата</th><th>Что контролировать</th></tr>
  </thead>
  <tbody>
    <tr><td><a href="/chto-takoe-domen">Домен</a></td><td>Ежегодное продление</td><td>Срок окончания, на чьё имя зарегистрирован, доступ к DNS</td></tr>
    <tr><td>Хостинг (сервер)</td><td>Ежемесячно или ежегодно</td><td>Лимиты диска и ресурсов, версия PHP, возможность резервного копирования</td></tr>
    <tr><td><a href="/chto-takoe-ssl-sertifikat">SSL-сертификат</a></td><td>Часто бесплатно (Let's Encrypt), иногда платно</td><td>Работает ли автоматическое продление</td></tr>
    <tr><td><a href="/korporativnaya-pochta">Корпоративная почта</a></td><td>Входит в хостинг или отдельная подписка</td><td>Записи SPF, DKIM, DMARC, объём ящиков</td></tr>
    <tr><td>Платные плагины, темы и API</td><td>Годовая лицензия или оплата по использованию</td><td>Активность лицензии, право на обновления</td></tr>
  </tbody>
</table>
<p>Когда RS Code разрабатывает новый сайт, покупка домена, хостинг, SSL и настройка корпоративной почты на домене входят в услугу; продление домена и хостинга в последующие годы — отдельный ежегодный расход. Это распространённый на рынке подход, но в разных студиях он отличается — уточните его письменно в договоре.</p>
<p>Но самый важный вопрос — не стоимость, а <strong>на чьё имя</strong> всё оформлено. Если неизвестно, кому принадлежат домен и аккаунт хостинга, в день, когда связь с разработчиком потеряна, бизнес может лишиться доступа к собственному сайту. Сертификаты Let's Encrypt действуют 90 дней и продлеваются автоматически; когда автопродление ломается, сайт в один день начинает отображаться как «небезопасный». Отлавливать такие «тихие» проблемы — задача поддержки.</p>

<h2>5. Стоимость техподдержки сайта в 2027 году: как считается</h2>
<p>Единой рыночной цены на техподдержку нет, потому что типы сайтов, технологии и требуемая скорость реакции сильно различаются. Но в какой бы модели ни считалась цена, она зависит от одних и тех же факторов. Сначала сравним модели:</p>
<table>
  <thead>
    <tr><th>Модель</th><th>Как работает</th><th>Кому подходит</th><th>Риск</th></tr>
  </thead>
  <tbody>
    <tr><td>Почасовая оплата</td><td>Работа измеряется в часах и оплачивается в конце месяца</td><td>Сайты-визитки, которые редко меняются</td><td>Профилактику часто забывают, обращаются только при поломке</td></tr>
    <tr><td>Ежемесячный пакет</td><td>Фиксированная сумма в месяц: мониторинг, резервные копии, обновления + лимит часов</td><td>Корпоративные сайты, интернет-магазины, сайты с регулярными правками</td><td>Цену часов сверх лимита нужно согласовать заранее</td></tr>
    <tr><td>По задачам</td><td>Отдельное предложение по цене на каждую работу</td><td>Разовые исправления, новые функции, изменение дизайна</td><td>Нет регулярного контроля</td></tr>
  </tbody>
</table>
<h3>Что влияет на цену</h3>
<ul>
  <li><strong>Тип сайта:</strong> риски и объём работ у сайта-визитки и интернет-магазина с онлайн-оплатой несравнимы.</li>
  <li><strong>Технология:</strong> WordPress с множеством плагинов, индивидуальный сайт на Laravel или старый недокументированный код требуют разного времени.</li>
  <li><strong>Состояние кода:</strong> для сайта, написанного кем-то другим без документации, нужен первичный аудит и время на «изучение».</li>
  <li><strong>Время реакции:</strong> разница между «в тот же рабочий день» и «в течение 48 часов» отражается в цене.</li>
  <li><strong>Объём правок контента:</strong> одно изменение цены в месяц и десять новых товаров в неделю — разная работа.</li>
  <li><strong>Интеграции:</strong> платёжные системы, SMS, касса или CRM добавляют работы по проверке и обновлению.</li>
</ul>
<h3>Простая формула</h3>
<p>Для оценки ежемесячного пакета используйте формулу:</p>
<p><strong>Ежемесячная поддержка = фиксированная часть (мониторинг + резервные копии + обновления) + (ожидаемые часы в месяц × почасовая ставка)</strong></p>
<p>Чтобы оценить часы, выпишите, какие изменения вносились в сайт за последние 6–12 месяцев. Например, если в среднем в месяц уходит 2 часа на правки контента и 1 час на проверки, лимит пакета должен составлять 3–4 часа. Это пример расчёта; точная сумма определяется после первичного аудита сайта.</p>
<p>Совет: осторожно относитесь к очень дешёвым пакетам «всё включено». Если месячная сумма меньше стоимости одного часа работы, скорее всего, реальной профилактики в пакете нет, а при проблеме каждая работа будет оплачиваться отдельно. Общую структуру расходов на сайт мы описали отдельно: <a href="/blog-details/stoimost-veb-sayta-azerbaydzhan-2027">стоимость веб-сайта в Азербайджане 2027</a>.</p>

<h2>6. Связь с разработчиком потеряна: как передать сайт новой команде</h2>
<p>Это ситуация, с которой к нам обращаются чаще всего: фрилансер переехал в другую страну, студия закрылась или просто не отвечает на звонки. Паниковать не нужно, но важен порядок действий.</p>
<h3>Шаг 1: соберите доступы</h3>
<ul>
  <li><strong>Регистратор домена:</strong> аккаунт, пароль и на чьё имя оформлен домен.</li>
  <li><strong>Панель хостинга:</strong> логин, данные FTP/SSH, доступ к базе данных.</li>
  <li><strong>Админка сайта:</strong> учётная запись администратора.</li>
  <li><strong>Код:</strong> доступ к Git-репозиторию (GitHub, GitLab и т. д.), если он есть.</li>
  <li><strong>DNS:</strong> доступ к Cloudflare или другому DNS-сервису.</li>
  <li><strong>Сервисы Google:</strong> Search Console, Analytics, Google Business Profile, рекламные аккаунты.</li>
  <li><strong>Почта:</strong> панель управления корпоративной почтой.</li>
</ul>
<p>Если у вас нет ни одного из этих доступов, начните с восстановления прав на домен: если домен ваш, всё остальное можно построить заново.</p>
<h3>Шаг 2: резервная копия и аудит</h3>
<p>Прежде чем что-либо менять, новая команда должна сделать полную резервную копию. Затем проводится аудит: технологии и версии, состояние безопасности, скорость, ошибки в Search Console, неработающие формы и функции. Результат — список по приоритетам: что исправить сразу, что может подождать, что нужно переписать.</p>
<h3>Шаг 3: смените пароли</h3>
<p>После завершения передачи все пароли нужно сменить, старые учётные записи удалить и включить двухфакторный вход.</p>
<h3>Что прописать в договоре поддержки</h3>
<table>
  <thead>
    <tr><th>Пункт</th><th>Что указать</th></tr>
  </thead>
  <tbody>
    <tr><td>Перечень работ</td><td>Что входит в ежемесячный пакет, а что нет (новые функции, дизайн)</td></tr>
    <tr><td>Время реакции</td><td>Отдельные сроки для критической проблемы (сайт не открывается) и обычного запроса</td></tr>
    <tr><td>Лимит часов и дополнительные часы</td><td>Цена часов сверх лимита и порядок предварительного согласования</td></tr>
    <tr><td>Резервные копии</td><td>Частота, где хранятся, сколько дней хранятся</td></tr>
    <tr><td>Отчётность</td><td>Краткий список выполненных работ в конце месяца</td></tr>
    <tr><td>Доступы и права</td><td>Домен, хостинг и код на имя клиента; передача доступов при окончании договора</td></tr>
  </tbody>
</table>
<p>При заказе нового сайта эти вопросы проще задать заранее: <a href="/blog-details/voprosy-pered-zakazom-sajta-2027">15 вопросов веб-студии перед заказом сайта</a>.</p>

<h2>7. Штатный программист, фрилансер или студия: кто должен обслуживать сайт</h2>
<p>Кто будет заниматься поддержкой, зависит от размера бизнеса и от того, насколько сайт для него критичен:</p>
<table>
  <thead>
    <tr><th>Вариант</th><th>Плюс</th><th>Минус</th></tr>
  </thead>
  <tbody>
    <tr><td>Штатный программист</td><td>Всегда на месте, хорошо знает бизнес</td><td>Полная ставка дорога для небольшого сайта; уходит он — уходят и знания</td></tr>
    <tr><td>Фрилансер</td><td>Гибко и часто выгодно</td><td>Зависимость от одного человека; при болезни, отпуске или другой работе реакция замедляется</td></tr>
    <tr><td>Студия / компания</td><td>Команда, договор, отчёты, преемственность</td><td>Формальный процесс может казаться медленным для мелких задач</td></tr>
  </tbody>
</table>
<p>Практичный подход для малого и среднего бизнеса: правки контента (тексты, фото, цены) вы или ваш сотрудник вносите через админ-панель, а технические работы — обновления, резервные копии, безопасность, ошибки — по договору передаёте студии. Тогда знания не остаются у одного человека, а сайт находится под постоянным контролем.</p>

<h2>Частые вопросы</h2>
<div itemscope itemtype="https://schema.org/FAQPage">
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Что входит в техническую поддержку сайта?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Обычно постоянный мониторинг, резервные копии, обновления ПО и безопасности, исправление ошибок, проверка скорости, контроль сроков домена, хостинга и SSL, а также небольшие правки контента. Новые функции и изменение дизайна чаще оплачиваются как отдельная работа.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Сколько стоит техподдержка сайта?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Единой цены нет: она зависит от типа сайта, технологии, времени реакции и ожидаемого объёма работ в месяц. Оплата может быть почасовой, ежемесячным пакетом или по задачам. Точная сумма определяется после первичного аудита сайта.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Входит ли оплата домена и хостинга в поддержку?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Обычно нет. Продление домена и хостинга — отдельный ежегодный расход. Техподдержка следит за тем, чтобы эти сервисы продлевались вовремя и работали правильно.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Можно ли поддерживать сайт, сделанный другим разработчиком?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Да. Для этого нужны доступы к домену, хостингу, админке и, по возможности, к коду. Первый шаг — полная резервная копия и аудит, затем составляется план исправлений по приоритетам.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Как часто нужно делать резервную копию сайта?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Для интернет-магазинов и часто обновляемых сайтов — ежедневно, для редко меняющихся — еженедельно. Хотя бы одна копия должна храниться вне сервера сайта, а раз в квартал нужно проводить тестовое восстановление.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Что делать, если сайт работает на старой версии PHP?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Официальная поддержка безопасности PHP 8.2 заканчивается 31 декабря 2026 года. Сделайте резервную копию, проверьте сайт на новой версии в тестовой среде, исправьте ошибки и только потом переключите рабочий сайт. Смена версии без проверки может сломать сайт.</p>
    </div>
  </div>
</div>

<h3>Читайте также</h3>
<ul>
  <li><a href="/blog-details/bezopasnost-sajta-chek-list-2026">Безопасность сайта: чек-лист из 12 шагов</a></li>
  <li><a href="/blog-details/skorost-sajta-core-web-vitals-2026">Скорость сайта и Core Web Vitals</a></li>
  <li><a href="/blog-details/priznaki-chto-sajtu-nuzhen-redizajn-2026">Признаки, что сайту нужен редизайн</a></li>
  <li><a href="/blog-details/stoimost-veb-sayta-azerbaydzhan-2027">Стоимость веб-сайта в Азербайджане 2027</a></li>
  <li><a href="/blog-details/voprosy-pered-zakazom-sajta-2027">15 вопросов перед заказом сайта</a></li>
</ul>

<h2>Итог</h2>
<p>Сайт — это не вещь, которую сделали один раз и забыли. Чтобы он оставался стабильным, безопасным и быстрым, нужны регулярные обновления, работающие резервные копии, мониторинг и контроль продления домена и хостинга. В 2027 году к этому добавляется конкретная причина — окончание поддержки PHP 8.2. Выберите модель оплаты (почасовая, ежемесячный пакет или по задачам) под реальный объём работ вашего сайта, убедитесь, что все доступы оформлены на вас, и пропишите перечень работ в договоре.</p>
<p><strong>Сайт остался без присмотра или связь с разработчиком потеряна?</strong> Познакомьтесь с нашей <a href="/tekhnicheskaya-podderzhka">технической поддержкой</a> или <a href="/kontakty">напишите нам</a>: сначала проверим состояние сайта, затем предложим план по приоритетам.</p>
<p><small><em>Статья носит общий информационный характер. Сроки поддержки PHP и показатели Google указаны по состоянию на декабрь 2026 года и могут измениться.</em></small></p>
HTML;

        DB::table('blogs')->updateOrInsert(
            ['slug_az' => 'sayta-texniki-destek-xidmeti-2027'],
            [
                'slug_en' => 'website-maintenance-support-azerbaijan-2027',
                'slug_ru' => 'tekhpodderzhka-sajta-azerbajdzhan-2027',
                'title_az' => 'Sayta Texniki Dəstək Xidməti 2027: Nələr Daxildir, Qiymət Necə Hesablanır və Saytı Kim Saxlamalı',
                'title_en' => 'Website Maintenance and Technical Support in Azerbaijan 2027: What It Includes, How Pricing Works and Who Should Look After Your Site',
                'title_ru' => 'Техническая поддержка сайта в Азербайджане 2027: что входит, как считается цена и кто должен обслуживать сайт',
                'review_az' => 'Sayta texniki dəstək xidməti 2027: aylıq yoxlama siyahısı, yeniləmələr, ehtiyat nüsxə və təhlükəsizlik, PHP 8.2 dəstəyinin bitməsi, domen-hostinq-SSL illik xərcləri, qiymət modelləri (saatlıq, aylıq paket, tapşırıq üzrə), saytı başqa komandaya təhvil almaq və dəstək müqaviləsində yazılmalı bəndlər.',
                'review_en' => 'Website maintenance and technical support in 2027: a monthly checklist, updates, backups and security, the end of PHP 8.2 support, yearly domain, hosting and SSL costs, pricing models (hourly, monthly plan, per task), taking over a site from another developer and what a support contract should say.',
                'review_ru' => 'Техническая поддержка сайта в 2027 году: ежемесячный чек-лист, обновления, резервные копии и безопасность, окончание поддержки PHP 8.2, ежегодные расходы на домен, хостинг и SSL, модели оплаты (почасовая, ежемесячный пакет, по задачам), передача сайта от другого разработчика и что прописать в договоре поддержки.',
                'date_az' => '6 Dekabr 2026',
                'date_en' => 'December 6, 2026',
                'date_ru' => '6 Декабря 2026',
                'photo' => 'cover-website-maintenance-az.png',
                'photo_en' => 'cover-website-maintenance-en.png',
                'photo_ru' => 'cover-website-maintenance-ru.png',
                'meta_title_az' => 'Sayta Texniki Dəstək Xidməti 2027: Qiymət və Nələr Daxildir | RS Code',
                'meta_title_en' => 'Website Maintenance & Support Azerbaijan 2027 | RS Code',
                'meta_title_ru' => 'Техподдержка сайта в Азербайджане 2027: цена и состав | RS Code',
                'meta_description_az' => 'Sayta texniki dəstək: aylıq yoxlama siyahısı, ehtiyat nüsxə, yeniləmələr, PHP 8.2, domen-hostinq xərcləri, qiymət modelləri və saytı başqa komandaya təhvil almaq.',
                'meta_description_en' => 'Website maintenance: monthly checklist, backups, updates, PHP 8.2 end of support, domain and hosting costs, pricing models and taking over a site from another developer.',
                'meta_description_ru' => 'Техподдержка сайта: ежемесячный чек-лист, бэкапы, обновления, конец поддержки PHP 8.2, расходы на домен и хостинг, модели оплаты и передача сайта новой команде.',
                'meta_keywords_az' => 'sayta texniki dəstək, texniki dəstək xidməti, saytın texniki dəstəyi qiyməti, sayt xidməti, saytın ehtiyat nüsxəsi, sayt yeniləmələri, php 8.2, 2027',
                'meta_keywords_en' => 'website maintenance, website technical support, website support cost, website backups, website updates, php 8.2 end of life, azerbaijan, 2027',
                'meta_keywords_ru' => 'техподдержка сайта, техническая поддержка сайта, стоимость поддержки сайта, обслуживание сайта, резервное копирование сайта, php 8.2, азербайджан, 2027',
                'text_az' => $textAz,
                'text_en' => $textEn,
                'text_ru' => $textRu,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // #50 (təhlükəsizlik) və #37 (yeniləmə) yazılarında "Nəticə" bölməsindən əvvəl bu yazıya keçid (idempotent)
        $items = [
            'text_az' => ['/(<h2>Nəticə<\/h2>)/u', '<p>Saytın təhlükəsizliyi və aktuallığı mütəmadi nəzarət tələb edir: nələrin, hansı tezliklə yoxlanmalı olduğunu ayrıca yazmışıq — <a href="/blog-details/sayta-texniki-destek-xidmeti-2027">sayta texniki dəstək xidməti 2027: nələr daxildir və qiymət necə hesablanır</a>.</p>', 'sayta-texniki-destek-xidmeti-2027'],
            'text_en' => ['/(<h2>Conclusion<\/h2>)/u', '<p>Keeping a site secure and up to date takes regular care. We have a separate guide on what to check and how often: <a href="/blog-details/website-maintenance-support-azerbaijan-2027">website maintenance and technical support 2027: what it includes and how pricing works</a>.</p>', 'website-maintenance-support-azerbaijan-2027'],
            'text_ru' => ['/(<h2>Итог<\/h2>)/u', '<p>Безопасность и актуальность сайта требуют регулярного обслуживания. Что и как часто проверять, мы описали отдельно: <a href="/blog-details/tekhpodderzhka-sajta-azerbajdzhan-2027">техническая поддержка сайта 2027: что входит и как считается цена</a>.</p>', 'tekhpodderzhka-sajta-azerbajdzhan-2027'],
        ];
        foreach (DB::table('blogs')->whereIn('slug_az', ['sayt-tehlukesizliyi-yoxlama-siyahisi-2026', 'sayti-yenileme-vaxti-7-elamet-2026'])->get() as $post) {
            $upd = [];
            foreach ($items as $col => [$re, $p, $slug]) {
                $html = (string) $post->$col;
                if ($html === '' || str_contains($html, $slug)) {
                    continue;
                }
                $new = preg_replace($re, $p . "\n\n$1", $html, 1, $count);
                if ($count) {
                    $upd[$col] = $new;
                }
            }
            if ($upd) {
                DB::table('blogs')->where('id', $post->id)->update($upd);
            }
        }
    }
}
