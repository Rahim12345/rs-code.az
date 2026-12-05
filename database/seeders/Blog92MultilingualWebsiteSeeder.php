<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

/**
 * #92 — Çoxdilli (iki və üç dilli) sayt hazırlanması 2027: dil seçimi, URL quruluşu, hreflang, tərcümə, qiymət.
 * GSC (2026-09 → 12): "iki dilli sayt hazırlanması" və "çoxdilli sayt hazırlanması" sorğuları /veb-saytlarin-hazirlanmasi-da mövqe ~45–50 → bu yazı həmin niyyət üçün.
 * Qiymətlər YALNIZ resources/lang/*\/development.php x_prices + x_prices_note (hər əlavə dil təxminən +15–25%) — bazar təxmini kimi.
 * Google tövsiyələri: Search Central "Managing multi-regional and multilingual sites" (ayrı URL, hreflang qarşılıqlı, x-default,
 * dil üçün avtomatik IP/cookie yönləndirməsindən qaçmaq, Google dili görünən məzmundan təyin edir, lang atributundan yox),
 * spam siyasəti: insan yoxlaması olmadan avtomatik tərcümə edilmiş kütləvi məzmun.
 * Seeder #17 və #19-un "Bunları da oxuyun" siyahısına bu yazını idempotent əlavə edir.
 */
class Blog92MultilingualWebsiteSeeder extends Seeder
{
    public function run(): void
    {
        $textAz = <<<'HTML'
<p>Azərbaycanda bir saytın yalnız Azərbaycan dilində olması çox vaxt kifayət etmir. Otelə Rusiyadan və Körfəz ölkələrindən qonaq gəlir, ixracatçı şirkət xarici alıcı axtarır, klinikaya rusdilli pasiyent yazır, hüquq firması xarici investora xidmət göstərir. Belə hallarda sual yaranır: sayta ikinci və üçüncü dil necə əlavə olunur, nəyə başa gəlir və Google hər dildəki səhifəni ayrıca necə tapır?</p>
<p>Bu yazıda 2027-ci il üçün çoxdilli sayt hazırlanmasını addım-addım izah edirik: hansı dilləri seçmək lazımdır, URL quruluşu necə olmalıdır, hreflang nədir, tərcüməni kim etməlidir, iki dilli və üç dilli sayt qiyməti necə hesablanır və istifadəyə verməzdən əvvəl nələri yoxlamaq lazımdır. Nümunə kimi Azərbaycan, ingilis və rus dillərində işləyən rs-code.az-ın öz təcrübəsindən istifadə edirik.</p>

<h3>Qısa cavab</h3>
<table>
  <thead>
    <tr><th>Sual</th><th>Cavab</th></tr>
  </thead>
  <tbody>
    <tr><td>Çoxdilli sayt nədir?</td><td>Eyni məzmunun iki və ya daha çox dildə, hər dil üçün ayrıca URL ilə təqdim olunduğu sayt</td></tr>
    <tr><td>Azərbaycanda ən çox hansı dillər seçilir?</td><td>Azərbaycan dili ilə yanaşı adətən ingilis və rus dili</td></tr>
    <tr><td>Hər əlavə dil qiyməti nə qədər artırır?</td><td>RS Code-un təxmini hesabına görə təxminən 15–25%; tərcümə xərci ayrıca hesablanır</td></tr>
    <tr><td>Ən yaxşı URL quruluşu hansıdır?</td><td>Əksər bizneslər üçün eyni domendə alt qovluqlar: /en/, /ru/ və ya tərcümə edilmiş slug-lar</td></tr>
    <tr><td>hreflang nə üçündür?</td><td>Google-a eyni səhifənin digər dil versiyalarını göstərir ki, istifadəçiyə uyğun dildəki səhifə çıxsın</td></tr>
    <tr><td>Google Translate kifayətdirmi?</td><td>Qaralama üçün bəli, yayım üçün yox: mətn insan tərəfindən yoxlanmalıdır</td></tr>
  </tbody>
</table>

<h2>1. Çoxdilli Sayt Nədir və Azərbaycanda Kimə Lazımdır</h2>
<p><strong>Çoxdilli sayt</strong> eyni biznesin məlumatını bir neçə dildə təqdim edən saytdır. Burada vacib olan "tərcümə düyməsi" deyil, hər dilin tam hüquqlu versiyasıdır: öz menyusu, öz başlıqları, öz meta təsvirləri və Google-da ayrıca indekslənən öz səhifələri. Brauzerin avtomatik tərcüməsinə güvənən sayt əslində bir dilli qalır: axtarışda yalnız bir dildə tapılır, digər dillərdə isə görünmür.</p>
<p>Azərbaycanda çoxdilli sayt adətən bu bizneslərə lazım olur:</p>
<ul>
  <li><strong>Turizm və qonaqpərvərlik:</strong> otellər, turizm agentlikləri, restoranlar. Xarici qonaq Google-da öz dilində axtarır.</li>
  <li><strong>İxracatçı və istehsalçı şirkətlər:</strong> xarici alıcı kataloqu ingilis və ya rus dilində görmək istəyir.</li>
  <li><strong>Hüquq, mühasibat və konsaltinq firmaları:</strong> xarici investorlara və şirkətlərə xidmət göstərənlər. Bu sahə üçün ayrıca bələdçimiz var: <a href="/blog-details/huquq-firmasi-vekil-ucun-sayt-2027">hüquq firması və vəkil üçün sayt</a>.</li>
  <li><strong>Klinikalar və tibb mərkəzləri:</strong> rusdilli və xarici pasiyentlər üçün.</li>
  <li><strong>Təhsil mərkəzləri və universitetlər:</strong> xarici tələbə qəbulu və beynəlxalq proqramlar üçün.</li>
  <li><strong>Dövlət və beynəlxalq layihələrlə işləyən təşkilatlar:</strong> hesabat və tenderlərdə ingilis dili tez-tez tələb olunur.</li>
</ul>
<p>Əgər müştərilərinizin hamısı Azərbaycan dilində axtarış edirsə, ikinci dil hələ prioritet olmaya bilər. Pulu əvvəlcə bir dilli saytın keyfiyyətinə, sürətinə və SEO-suna xərcləmək daha sərfəli ola bilər. Çoxdilli sayt bir "prestij" əlaməti kimi yox, real auditoriyaya cavab kimi planlaşdırılmalıdır.</p>

<h2>2. Hansı Dilləri Seçmək Lazımdır: İki Dilli, Yoxsa Üç Dilli Sayt</h2>
<p>Dil seçimi təxminə yox, məlumata əsaslanmalıdır. Bunun üçün bir neçə sadə mənbə var:</p>
<ul>
  <li><strong>Mövcud müraciətlər:</strong> son 3–6 ayda sizə hansı dildə zəng edilib, WhatsApp və e-poçt hansı dildə gəlib?</li>
  <li><strong>Google Search Console və Analytics:</strong> mövcud saytınız varsa, ziyarətçilərin ölkəsi və brauzer dili orada görünür.</li>
  <li><strong>Satış planı:</strong> növbəti ildə hansı bazara çıxmağı planlaşdırırsınız? Xarici alıcı, turist, yoxsa yerli rusdilli auditoriya?</li>
  <li><strong>Rəqiblər:</strong> sizin sahədə güclü rəqiblərin saytları hansı dillərdədir?</li>
</ul>
<p>Praktikada üç ssenari daha çox rast gəlinir:</p>
<table>
  <thead>
    <tr><th>Ssenari</th><th>Dillər</th><th>Kimə uyğundur</th></tr>
  </thead>
  <tbody>
    <tr><td>Yerli + rusdilli auditoriya</td><td>AZ + RU</td><td>Bakıda xidmət göstərən klinika, salon, kurs mərkəzi, mağaza</td></tr>
    <tr><td>Yerli + beynəlxalq auditoriya</td><td>AZ + EN</td><td>İxracatçı, hüquq firması, İT şirkəti, beynəlxalq layihələr</td></tr>
    <tr><td>Geniş auditoriya</td><td>AZ + EN + RU</td><td>Otel, turizm, böyük korporativ sayt, universitet</td></tr>
  </tbody>
</table>
<p>Bir məsləhət: dördüncü və beşinci dili (türk, ərəb, fars, alman) yalnız həmin bazarda real satış planı olanda əlavə edin. Hər yeni dil təkcə tərcümə deyil, həm də davamlı məzmun yeniləməsi deməkdir. Yarımçıq, köhnəlmiş və ya səhv tərcümə edilmiş dil versiyası saytın etibarını artırmaq əvəzinə azaldır. Ərəb və fars kimi sağdan sola yazılan dillər isə dizaynın güzgü şəklində ayrıca uyğunlaşdırılmasını tələb edir və bu, işin həcmini nəzərəçarpacaq dərəcədə artırır.</p>

<h2>3. URL Quruluşu: Alt Qovluq, Subdomen, Yoxsa Ayrı Domen</h2>
<p>Çoxdilli saytın ən vacib texniki qərarı hər dilin hansı ünvanda yerləşəcəyidir. Google-un rəsmi tövsiyəsi sadədir: hər dil versiyası öz ayrıca URL-inə malik olmalıdır. Dili yalnız cookie və ya brauzer parametri ilə dəyişən, amma ünvanı eyni qalan saytda Google adətən yalnız bir dili görür.</p>
<table>
  <thead>
    <tr><th>Variant</th><th>Nümunə</th><th>Üstünlük</th><th>Çatışmazlıq</th></tr>
  </thead>
  <tbody>
    <tr><td>Alt qovluq</td><td>site.az/en/</td><td>Bir domen, bir hostinq, SEO gücü paylaşılır, idarəsi asandır</td><td>Bütün dillər bir serverdədir</td></tr>
    <tr><td>Tərcümə edilmiş slug</td><td>site.az/xidmetler, site.az/services</td><td>Hər dildə açar söz URL-də olur</td><td>Marşrutların planlaşdırılması daha diqqət tələb edir</td></tr>
    <tr><td>Subdomen</td><td>en.site.az</td><td>Dil versiyalarını texniki cəhətdən ayırmaq olur</td><td>Daha çox texniki iş, SEO baxımından bir qədər ayrı saytlar kimi qəbul oluna bilər</td></tr>
    <tr><td>Ayrı ölkə domeni</td><td>site.az, site.ru, site.com</td><td>Ölkə hədəfləməsi çox aydındır</td><td>Bir neçə domen, ayrı-ayrı SEO işi, ən baha variant</td></tr>
    <tr><td>Parametr</td><td>site.az/?lang=en</td><td>Texniki cəhətdən ən sadəsi</td><td>Google tövsiyə etmir, istifadəçi üçün aydın deyil</td></tr>
  </tbody>
</table>
<p>Azərbaycandakı bizneslərin böyük əksəriyyəti üçün ən balanslı seçim eyni domendə alt qovluq və ya tərcümə edilmiş slug-lardır. rs-code.az da bu yanaşma ilə işləyir: məsələn, sayt hazırlanması səhifəsi Azərbaycan dilində <a href="/veb-saytlarin-hazirlanmasi">/veb-saytlarin-hazirlanmasi</a>, ingilis dilində /website-development, rus dilində isə /razrabotka-sajtov ünvanındadır. Domenin özü haqqında ətraflı: <a href="/domen-nedir">domen nədir və necə seçilir</a>.</p>
<p>Ünvan quruluşu saytın əvvəlində seçilməlidir. Sonradan dəyişmək mümkündür, amma hər köhnə URL-dən yenisinə 301 yönləndirmə qurmaq, daxili linkləri yeniləmək və Google-un yeni ünvanları yenidən qiymətləndirməsini gözləmək lazım gəlir.</p>

<h2>4. Çoxdilli SEO: hreflang, x-default və Ən Çox Edilən Səhvlər</h2>
<p>Çoxdilli saytın Google-da düzgün görünməsi üçün bir neçə texniki qayda vacibdir. Bunlar Google Search Central-ın çoxdilli saytlar üzrə rəsmi tövsiyələrinə əsaslanır.</p>
<h3>hreflang teqləri</h3>
<p><strong>hreflang</strong> Google-a "bu səhifənin ingilis və rus versiyaları bu ünvanlardadır" deyən işarədir. Hər səhifənin başlıq hissəsində bütün dil versiyaları sadalanır, o cümlədən səhifənin özü. Vacib qayda: əlaqə qarşılıqlı olmalıdır. Azərbaycan versiyası ingilis versiyasını göstərirsə, ingilis versiyası da Azərbaycan versiyasını göstərməlidir. Qarşılıqlı olmayan hreflang Google tərəfindən nəzərə alınmaya bilər.</p>
<h3>x-default</h3>
<p><strong>x-default</strong> istifadəçinin dili saytdakı dillərin heç birinə uyğun gəlmədikdə göstəriləcək versiyanı bildirir. Adətən əsas dil və ya dil seçimi səhifəsi göstərilir.</p>
<h3>Ən çox edilən səhvlər</h3>
<ul>
  <li><strong>IP və ya brauzer dilinə görə məcburi yönləndirmə.</strong> Google robotu əsasən ABŞ-dan gəlir. Sayt onu avtomatik ingilis versiyasına yönləndirirsə, digər dillər indekslənməyə bilər. Dil təklifini banner kimi göstərin, məcbur etməyin.</li>
  <li><strong>Yalnız menyunun tərcümə olunması.</strong> Menyu ingiliscə, mətn isə Azərbaycan dilindədirsə, səhifə hər iki dildə zəif görünür. Google səhifənin dilini görünən məzmuna görə təyin edir, kodda yazılan lang atributuna görə yox.</li>
  <li><strong>Bütün dillərin bir dilə canonical verməsi.</strong> İngilis səhifəsində canonical Azərbaycan versiyasını göstərirsə, Google ingilis səhifəsini indeksdən çıxara bilər. Hər dil öz özünə canonical olmalıdır.</li>
  <li><strong>Meta title və description-un tərcümə edilməməsi.</strong> Axtarış nəticəsində görünən mətn məhz bunlardır.</li>
  <li><strong>Sitemap-da yalnız bir dilin olması.</strong> Bütün dil versiyaları sitemap-a daxil edilməlidir.</li>
  <li><strong>Şəkillərdə mətn.</strong> Banner üzərindəki yazı şəkil kimi qalırsa, hər dil üçün ayrıca şəkil lazımdır. Bu bloqun cover şəkilləri də buna görə üç dildə ayrıca hazırlanıb.</li>
</ul>
<p>Hər dil üçün açar söz araşdırması da ayrıca aparılmalıdır. İnsanlar eyni xidməti müxtəlif dillərdə fərqli sözlərlə axtarır: Azərbaycan dilində "sayt hazırlanması", rus dilində "разработка сайтов", ingilis dilində "website development". Hərfi tərcümə həmişə ən çox axtarılan ifadəni vermir. SEO işinin ümumi strukturu haqqında: <a href="/blog-details/seo-xidmeti-azerbaycan-2027">SEO xidməti Azərbaycanda 2027</a>.</p>

<h2>5. Tərcümə və Lokalizasiya: Kim Tərcümə Etməlidir</h2>
<p>Çoxdilli saytın keyfiyyəti son nəticədə tərcümənin keyfiyyətindən asılıdır. Burada üç yanaşma var:</p>
<ul>
  <li><strong>Maşın tərcüməsi (Google Translate, süni intellekt alətləri):</strong> sürətli və ucuzdur, qaralama üçün faydalıdır. Amma yoxlanmadan yayımlanan mətn səhvlər, qəribə ifadələr və yanlış terminlər daşıyır. Google-un spam siyasəti insan yoxlaması olmadan avtomatik yaradılmış və ya tərcümə edilmiş kütləvi məzmunu problem kimi qiymətləndirir.</li>
  <li><strong>Maşın tərcüməsi + redaktor:</strong> əksər bizneslər üçün optimal variantdır. Mətn əvvəlcə alətlə tərcümə edilir, sonra dili bilən insan onu yoxlayır və təbii hala gətirir.</li>
  <li><strong>Peşəkar tərcüməçi:</strong> hüquqi, tibbi və texniki mətnlər üçün zəruridir. Səhv termin burada reputasiya və hətta hüquqi risk yarada bilər.</li>
</ul>
<p>Tərcümədən əlavə <strong>lokalizasiya</strong> da vacibdir, yəni məzmunun həmin auditoriyanın vərdişlərinə uyğunlaşdırılması:</p>
<ul>
  <li>valyuta (AZN, USD, EUR) və qiymətlərin göstərilməsi;</li>
  <li>tarix və telefon formatı;</li>
  <li>xarici müştəri üçün ölkə kodu ilə telefon nömrəsi və WhatsApp linki;</li>
  <li>şriftin bütün hərfləri dəstəkləməsi: bəzi şriftlərdə Azərbaycan dilinin "ə" hərfi və ya kiril hərfləri düzgün göstərilmir;</li>
  <li>nümunələrin və keyslərin həmin bazar üçün aydın olması.</li>
</ul>
<p>Unutmayın: tərcümə bir dəfəlik iş deyil. Saytda yeni xidmət, yeni qiymət və ya yeni bloq yazısı əlavə olunanda bütün dillər yenilənməlidir. Buna görə idarəetmə paneli hər məzmun üçün bütün dillərin sahələrini yan-yana göstərməli, boş qalan tərcümələri isə xəbərdar etməlidir. Kimin hansı dili yeniləyəcəyini də əvvəlcədən müəyyən etmək lazımdır.</p>

<h2>6. Çoxdilli Sayt Qiyməti 2027: Necə Hesablanır</h2>
<p>Çoxdilli sayt qiyməti əsas saytın qiymətindən və dil sayından asılıdır. RS Code-un sayt hazırlanması səhifəsində göstərilən təxmini qiymətlər belədir:</p>
<table>
  <thead>
    <tr><th>Sayt növü</th><th>Qiymət (AZN)</th><th>Müddət</th></tr>
  </thead>
  <tbody>
    <tr><td>Landing page</td><td>300 – 700</td><td>5–10 gün</td></tr>
    <tr><td>Vizit kart sayt</td><td>500 – 1 200</td><td>1–2 həftə</td></tr>
    <tr><td>Korporativ sayt</td><td>1 200 – 3 500</td><td>2–4 həftə</td></tr>
    <tr><td>Onlayn mağaza</td><td>2 000 – 6 000</td><td>3–6 həftə</td></tr>
    <tr><td>Fərdi platforma</td><td>5 000+</td><td>Layihəyə görə</td></tr>
  </tbody>
</table>
<p>Bu qiymətlər təxminidir. Hər əlavə dil təxminən <strong>15–25%</strong> əlavə edir. Bu artım çoxdilli strukturun qurulmasını, idarəetmə panelində dil sahələrini, hreflang və sitemap ayarlarını, dil keçidini və hər dildə testləri əhatə edir. Mətnlərin tərcüməsi isə həcmdən və mətnin növündən asılı olaraq ayrıca hesablanır.</p>
<h3>Nümunə hesablama</h3>
<p>Fərz edək ki, korporativ saytın bir dilli versiyası 2 000 AZN-dir. İkinci dil əlavə edildikdə təxminən 300–500 AZN, üçüncü dil üçün daha 300–500 AZN əlavə olunur. Beləliklə, üç dilli korporativ sayt təxminən 2 600–3 000 AZN, üstəgəl tərcümə xərci olar. Bu rəqəmlər yalnız hesablama məntiqini göstərmək üçündür. Dəqiq məbləğ səhifə sayından, dizayndan və funksiyalardan asılıdır. Saytın ümumi qiymətini nəyin müəyyən etdiyi haqqında: <a href="/blog-details/veb-sayt-qiymeti-azerbaycan-2027">veb sayt qiyməti Azərbaycanda 2027</a>.</p>
<p>Qiyməti artıran əlavə amillər:</p>
<ul>
  <li>onlayn mağazada hər məhsulun bütün dillərdə təsviri;</li>
  <li>sağdan sola yazılan dil (ərəb, fars);</li>
  <li>hər dil üçün ayrıca dizayn elementləri və şəkillər;</li>
  <li>ayrı domenlər və hər dil üçün ayrıca SEO işi;</li>
  <li>xarici sistemlərlə (ödəniş, CRM, rezervasiya) çoxdilli inteqrasiya.</li>
</ul>
<p>Əvvəlcə bir dildə başlayıb sonra digər dilləri əlavə etmək də mümkündür. Amma bu halda sayt ilk gündən çoxdilli quruluşa hazır hazırlanmalıdır. Əks halda sonradan dil əlavə etmək saytın böyük hissəsini yenidən yazmaq deməkdir.</p>

<h2>7. Texnologiya Seçimi və İstifadəyə Vermə Yoxlama Siyahısı</h2>
<p>Çoxdilli sayt həm hazır CMS-lərdə, həm də fərdi hazırlanan saytlarda qurula bilər. WordPress-də bu iş adətən çoxdilli plaginlərlə (məsələn, WPML və ya Polylang) görülür. Plaginlər tez nəticə verir, amma əlavə yük, lisenziya və uyğunluq məsələləri yaradır. Laravel kimi framework-lərdə hazırlanan fərdi saytda isə dil strukturu, URL-lər və idarəetmə paneli layihəyə uyğun qurulur. İki yanaşmanın müqayisəsi: <a href="/blog-details/laravel-yoxsa-wordpress-2026">Laravel yoxsa WordPress</a>.</p>
<p>Saytı istifadəyə verməzdən əvvəl bu siyahını yoxlayın:</p>
<ul>
  <li>Hər dilin hər səhifəsi öz URL-ində açılır və 200 kodu qaytarır.</li>
  <li>hreflang hər səhifədə bütün dilləri, o cümlədən səhifənin özünü və x-default-u göstərir.</li>
  <li>Canonical hər dildə səhifənin özünə işarə edir.</li>
  <li>Title, meta description, başlıqlar və şəkil alt mətnləri bütün dillərdə doldurulub.</li>
  <li>Dil keçidi hər səhifədə eyni səhifənin digər dil versiyasına aparır, ana səhifəyə yox.</li>
  <li>Sitemap bütün dil versiyalarını əhatə edir və Search Console-a göndərilib.</li>
  <li>Məcburi IP yönləndirməsi yoxdur.</li>
  <li>Formalar, xəta mesajları və e-poçt bildirişləri də tərcümə olunub.</li>
  <li>Şrift bütün dillərin hərflərini düzgün göstərir.</li>
  <li>Mobil versiyada uzun ingilis və ya rus sözləri dizaynı pozmur.</li>
</ul>
<p>Sayt sifarişi verməzdən əvvəl studiyaya hansı sualları vermək lazım olduğunu ayrıca yazmışıq: <a href="/blog-details/sayt-sifarisinden-evvel-15-sual-2027">sayt sifarişindən əvvəl soruşulmalı 15 sual</a>. Çoxdilli layihədə bunlara əlavə edin: "hreflang və sitemap avtomatik qurulurmu?", "idarəetmə panelində hansı dildə tərcümənin boş qaldığını görəcəyəmmi?", "yeni dil əlavə etmək üçün kod dəyişikliyi lazımdırmı?".</p>

<h2>Tez-tez verilən suallar</h2>
<div itemscope itemtype="https://schema.org/FAQPage">
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">İki dilli sayt hazırlanması nə qədər başa gəlir?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Əsas saytın qiymətinin üzərinə təxminən 15–25% əlavə olunur, tərcümə isə ayrıca hesablanır. Məsələn, bir dilli versiyası 2 000 AZN olan korporativ sayt iki dildə təxminən 2 300–2 500 AZN olar. Bu, hesablama nümunəsidir; dəqiq qiymət səhifə sayından və funksiyalardan asılıdır.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Çoxdilli sayt üçün ayrıca domen lazımdırmı?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Əksər hallarda yox. Eyni domendə alt qovluqlar (/en/, /ru/) və ya tərcümə edilmiş slug-lar idarə etmək üçün ən asan və SEO baxımından balanslı variantdır. Ayrı ölkə domenləri yalnız hər ölkədə ayrıca güclü fəaliyyət planlaşdırılanda məntiqlidir.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">hreflang nədir və mütləqdirmi?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">hreflang Google-a eyni səhifənin digər dil versiyalarını göstərən teqdir. Mütləq deyil, amma onsuz Google istifadəçiyə səhv dildəki səhifəni göstərə bilər. hreflang qarşılıqlı olmalı və hər səhifə özünü də sadalamalıdır.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Saytı Google Translate ilə tərcümə etmək olarmı?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Qaralama üçün olar, amma yayımlamazdan əvvəl mətni dili bilən insan yoxlamalıdır. Yoxlanmamış avtomatik tərcümə səhvlər daşıyır, müştəri etibarını azaldır və Google-un spam siyasətinə görə problem yarada bilər.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Mövcud bir dilli sayta sonradan dil əlavə etmək olarmı?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Olar, amma bu, saytın necə qurulmasından asılıdır. Sayt ilk gündən çoxdilli quruluşa hazırdırsa, yeni dil əsasən tərcümə işidir. Hazır deyilsə, idarəetmə panelini, marşrutları və şablonları yenidən işləmək lazım gəlir və xərc artır.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Ziyarətçini avtomatik onun dilinə yönləndirmək lazımdırmı?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Məcburi yönləndirmə tövsiyə olunmur: həm istifadəçi istədiyi dili seçə bilmir, həm də Google robotu bəzi dil versiyalarını görməyə bilər. Daha yaxşı yol dil təklifini banner kimi göstərmək və hər səhifədə aydın dil keçidi saxlamaqdır.</p>
    </div>
  </div>
</div>

<h3>Bunları da oxuyun</h3>
<ul>
  <li><a href="/blog-details/veb-sayt-qiymeti-azerbaycan-2027">Veb sayt qiyməti Azərbaycanda 2027</a></li>
  <li><a href="/blog-details/seo-xidmeti-azerbaycan-2027">SEO xidməti Azərbaycanda 2027</a></li>
  <li><a href="/blog-details/laravel-yoxsa-wordpress-2026">Laravel yoxsa WordPress</a></li>
  <li><a href="/blog-details/huquq-firmasi-vekil-ucun-sayt-2027">Hüquq firması və vəkil üçün sayt</a></li>
  <li><a href="/blog-details/sayt-sifarisinden-evvel-15-sual-2027">Sayt sifarişindən əvvəl 15 sual</a></li>
</ul>

<h2>Nəticə</h2>
<p>Çoxdilli sayt real auditoriyaya cavab olanda dəyər yaradır: xarici qonaq, alıcı və ya rusdilli müştəri sizi öz dilində tapır və anlayır. Bunun üçün dilləri məlumata əsasən seçmək, hər dilə ayrıca URL vermək, hreflang və canonical-ı düzgün qurmaq, tərcüməni insan yoxlamasından keçirmək və bütün dilləri vaxtında yeniləmək lazımdır. Qiymət baxımından hər əlavə dil təxminən 15–25% əlavə edir, tərcümə isə ayrıca planlaşdırılmalıdır.</p>
<p><strong>İki və ya üç dilli sayt planlaşdırırsınız?</strong> <a href="/veb-saytlarin-hazirlanmasi">Sayt hazırlanması xidmətimizlə</a> tanış olun və ya <a href="/elaqe">bizimlə əlaqə saxlayın</a>: dil seçimi, URL quruluşu və büdcəni birlikdə müəyyən edək.</p>
<p><small><em>Bu yazı ümumi məlumat xarakteri daşıyır. Qiymətlər dekabr 2026 vəziyyətinə görə təxminidir; Google-un tövsiyələri dəyişə bilər.</em></small></p>
HTML;

        $textEn = <<<'HTML'
<p>In Azerbaijan, a website in Azerbaijani alone is often not enough. Hotels receive guests from Russia and the Gulf, exporters look for foreign buyers, clinics get messages from Russian-speaking patients, and law firms serve foreign investors. That raises practical questions: how do you add a second or third language to a website, what does it cost, and how does Google find each language version separately?</p>
<p>This guide walks through multilingual website development for 2027 step by step: which languages to choose, how to structure URLs, what hreflang is, who should translate, how the price of a two- or three-language website is calculated, and what to check before launch. As an example we use the experience of rs-code.az itself, which runs in Azerbaijani, English and Russian.</p>

<h3>Quick answer</h3>
<table>
  <thead>
    <tr><th>Question</th><th>Answer</th></tr>
  </thead>
  <tbody>
    <tr><td>What is a multilingual website?</td><td>A site that presents the same content in two or more languages, with a separate URL for each language</td></tr>
    <tr><td>Which languages are most common in Azerbaijan?</td><td>Azerbaijani, usually together with English and Russian</td></tr>
    <tr><td>How much does each extra language add?</td><td>According to RS Code's estimate, about 15–25%; translation is priced separately</td></tr>
    <tr><td>What is the best URL structure?</td><td>For most businesses, subfolders on the same domain (/en/, /ru/) or translated slugs</td></tr>
    <tr><td>What is hreflang for?</td><td>It tells Google about the other language versions of a page, so users see the page in their language</td></tr>
    <tr><td>Is Google Translate enough?</td><td>For a draft, yes; for publishing, no: a human should review the text</td></tr>
  </tbody>
</table>

<h2>1. What a Multilingual Website Is and Who Needs One in Azerbaijan</h2>
<p>A <strong>multilingual website</strong> presents a business's information in several languages. What matters is not a "translate button" but a complete version for each language: its own menu, its own headings, its own meta descriptions and its own pages that Google indexes separately. A site that relies on the browser's automatic translation is effectively still monolingual: it can be found in search in one language only and stays invisible in the others.</p>
<p>In Azerbaijan, multilingual websites are most often needed by:</p>
<ul>
  <li><strong>Tourism and hospitality:</strong> hotels, travel agencies and restaurants. Foreign guests search Google in their own language.</li>
  <li><strong>Exporters and manufacturers:</strong> foreign buyers want to see the catalogue in English or Russian.</li>
  <li><strong>Law, accounting and consulting firms:</strong> those serving foreign investors and companies. We have a separate guide for this sector: <a href="/blog-details/law-firm-lawyer-website-azerbaijan-2027">a website for a law firm or lawyer</a>.</li>
  <li><strong>Clinics and medical centres:</strong> for Russian-speaking and international patients.</li>
  <li><strong>Training centres and universities:</strong> for international admissions and programmes.</li>
  <li><strong>Organisations working with government and international projects:</strong> English is often required in reports and tenders.</li>
</ul>
<p>If all your customers search in Azerbaijani, a second language may not be a priority yet. It can be smarter to spend the budget on the quality, speed and SEO of a single-language site first. A multilingual site should be planned as an answer to a real audience, not as a badge of prestige.</p>

<h2>2. Which Languages to Choose: Two or Three Languages</h2>
<p>Choosing languages should be based on data, not guesswork. A few simple sources help:</p>
<ul>
  <li><strong>Existing enquiries:</strong> in which language did people call, message on WhatsApp or email you over the last 3–6 months?</li>
  <li><strong>Google Search Console and Analytics:</strong> if you already have a site, visitors' countries and browser languages are visible there.</li>
  <li><strong>Sales plan:</strong> which market do you plan to enter next year? Foreign buyers, tourists, or the local Russian-speaking audience?</li>
  <li><strong>Competitors:</strong> which languages do strong competitors in your sector use?</li>
</ul>
<p>In practice, three scenarios come up most often:</p>
<table>
  <thead>
    <tr><th>Scenario</th><th>Languages</th><th>Best for</th></tr>
  </thead>
  <tbody>
    <tr><td>Local + Russian-speaking audience</td><td>AZ + RU</td><td>Clinics, salons, training centres and shops serving Baku</td></tr>
    <tr><td>Local + international audience</td><td>AZ + EN</td><td>Exporters, law firms, IT companies, international projects</td></tr>
    <tr><td>Broad audience</td><td>AZ + EN + RU</td><td>Hotels, tourism, large corporate sites, universities</td></tr>
  </tbody>
</table>
<p>One piece of advice: add a fourth or fifth language (Turkish, Arabic, Persian, German) only when you have a real sales plan for that market. Every new language means not only translation but also ongoing content updates. An incomplete, outdated or poorly translated language version reduces trust instead of building it. Right-to-left languages such as Arabic and Persian also require a mirrored layout, which noticeably increases the amount of work.</p>

<h2>3. URL Structure: Subfolder, Subdomain or Separate Domain</h2>
<p>The most important technical decision for a multilingual site is where each language will live. Google's official recommendation is simple: each language version should have its own URL. On a site where the language changes only through a cookie or a browser setting while the address stays the same, Google usually sees just one language.</p>
<table>
  <thead>
    <tr><th>Option</th><th>Example</th><th>Advantage</th><th>Drawback</th></tr>
  </thead>
  <tbody>
    <tr><td>Subfolder</td><td>site.az/en/</td><td>One domain, one hosting plan, shared SEO strength, easy to manage</td><td>All languages on one server</td></tr>
    <tr><td>Translated slug</td><td>site.az/xidmetler, site.az/services</td><td>Keywords in the URL for each language</td><td>Routes need more careful planning</td></tr>
    <tr><td>Subdomain</td><td>en.site.az</td><td>Language versions can be separated technically</td><td>More technical work; may be treated somewhat like separate sites</td></tr>
    <tr><td>Separate country domain</td><td>site.az, site.ru, site.com</td><td>Very clear country targeting</td><td>Several domains, separate SEO work, the most expensive option</td></tr>
    <tr><td>Parameter</td><td>site.az/?lang=en</td><td>Technically the simplest</td><td>Not recommended by Google, unclear for users</td></tr>
  </tbody>
</table>
<p>For the vast majority of businesses in Azerbaijan, the most balanced choice is subfolders or translated slugs on the same domain. rs-code.az uses this approach too: for example, the website development page is at <a href="/website-development">/website-development</a> in English, /veb-saytlarin-hazirlanmasi in Azerbaijani and /razrabotka-sajtov in Russian. More about the domain itself: <a href="/what-is-domain">what a domain is and how to choose one</a>.</p>
<p>The URL structure should be chosen at the start. It can be changed later, but then you need a 301 redirect from every old URL to the new one, updated internal links and time for Google to re-evaluate the new addresses.</p>

<h2>4. Multilingual SEO: hreflang, x-default and the Most Common Mistakes</h2>
<p>A few technical rules matter for a multilingual site to appear correctly in Google. They are based on Google Search Central's official guidance for multilingual sites.</p>
<h3>hreflang tags</h3>
<p><strong>hreflang</strong> is a signal that tells Google "the English and Russian versions of this page live at these addresses". Every page lists all its language versions in the head section, including itself. The key rule: the relationship must be reciprocal. If the Azerbaijani version points to the English one, the English version must point back to the Azerbaijani one. Non-reciprocal hreflang may be ignored by Google.</p>
<h3>x-default</h3>
<p><strong>x-default</strong> indicates which version to show when the user's language matches none of the site's languages. Usually it is the main language or a language selection page.</p>
<h3>The most common mistakes</h3>
<ul>
  <li><strong>Forced redirects based on IP or browser language.</strong> Googlebot mostly crawls from the United States. If the site automatically redirects it to the English version, other languages may not get indexed. Show a language suggestion as a banner instead of forcing it.</li>
  <li><strong>Translating only the menu.</strong> If the menu is in English and the body text in Azerbaijani, the page looks weak in both languages. Google determines a page's language from its visible content, not from the lang attribute in the code.</li>
  <li><strong>All languages using a canonical to one language.</strong> If the English page's canonical points to the Azerbaijani version, Google may drop the English page from the index. Each language should be self-canonical.</li>
  <li><strong>Untranslated meta titles and descriptions.</strong> These are exactly what appears in search results.</li>
  <li><strong>Only one language in the sitemap.</strong> All language versions should be included in the sitemap.</li>
  <li><strong>Text inside images.</strong> If text on a banner is part of the image, each language needs its own image. That is why the cover images of this blog are made separately in three languages.</li>
</ul>
<p>Keyword research also has to be done separately for each language. People search for the same service with different words in different languages: "sayt hazırlanması" in Azerbaijani, "разработка сайтов" in Russian, "website development" in English. A literal translation does not always give the most searched phrase. On the overall structure of SEO work: <a href="/blog-details/seo-services-azerbaijan-2027">SEO services in Azerbaijan 2027</a>.</p>

<h2>5. Translation and Localisation: Who Should Translate</h2>
<p>In the end, the quality of a multilingual site depends on the quality of its translation. There are three approaches:</p>
<ul>
  <li><strong>Machine translation (Google Translate, AI tools):</strong> fast and cheap, useful for drafts. But text published without review carries mistakes, awkward phrasing and wrong terms. Google's spam policies treat mass content that is automatically generated or translated without human review as a problem.</li>
  <li><strong>Machine translation plus an editor:</strong> the best option for most businesses. The text is first translated with a tool, then a person who knows the language checks it and makes it sound natural.</li>
  <li><strong>Professional translator:</strong> essential for legal, medical and technical texts. A wrong term here can create reputational and even legal risk.</li>
</ul>
<p>Beyond translation, <strong>localisation</strong> matters too, meaning adapting the content to the habits of the audience:</p>
<ul>
  <li>currency (AZN, USD, EUR) and how prices are shown;</li>
  <li>date and phone number formats;</li>
  <li>phone numbers with the country code and a WhatsApp link for foreign customers;</li>
  <li>a font that supports every letter: some fonts do not display the Azerbaijani letter "ə" or Cyrillic characters correctly;</li>
  <li>examples and case studies that make sense for that market.</li>
</ul>
<p>Remember that translation is not a one-off job. When a new service, a new price or a new blog post is added, every language has to be updated. That is why the admin panel should show the fields for all languages side by side for every piece of content and warn about empty translations. It also helps to decide in advance who will update which language.</p>

<h2>6. Multilingual Website Cost in 2027: How It Is Calculated</h2>
<p>The cost of a multilingual website depends on the price of the base site and the number of languages. The estimated prices shown on RS Code's website development page are:</p>
<table>
  <thead>
    <tr><th>Site type</th><th>Price (AZN)</th><th>Timeline</th></tr>
  </thead>
  <tbody>
    <tr><td>Landing page</td><td>300 – 700</td><td>5–10 days</td></tr>
    <tr><td>Business card site</td><td>500 – 1,200</td><td>1–2 weeks</td></tr>
    <tr><td>Corporate website</td><td>1,200 – 3,500</td><td>2–4 weeks</td></tr>
    <tr><td>Online store</td><td>2,000 – 6,000</td><td>3–6 weeks</td></tr>
    <tr><td>Custom platform</td><td>5,000+</td><td>Per project</td></tr>
  </tbody>
</table>
<p>These prices are estimates. Each extra language adds about <strong>15–25%</strong>. This covers building the multilingual structure, language fields in the admin panel, hreflang and sitemap settings, the language switcher and testing in every language. Translating the texts is priced separately, depending on volume and type of text.</p>
<h3>Example calculation</h3>
<p>Suppose the single-language version of a corporate website costs 2,000 AZN. Adding a second language adds roughly 300–500 AZN, and a third language another 300–500 AZN. So a three-language corporate website would cost roughly 2,600–3,000 AZN, plus translation. These figures only illustrate the logic of the calculation. The exact amount depends on the number of pages, design and features. On what determines the overall price of a website: <a href="/blog-details/website-cost-azerbaijan-2027">website cost in Azerbaijan 2027</a>.</p>
<p>Other factors that raise the price:</p>
<ul>
  <li>descriptions of every product in all languages in an online store;</li>
  <li>a right-to-left language (Arabic, Persian);</li>
  <li>separate design elements and images for each language;</li>
  <li>separate domains and separate SEO work for each language;</li>
  <li>multilingual integrations with external systems (payments, CRM, booking).</li>
</ul>
<p>You can also start in one language and add others later. In that case, though, the site must be built ready for a multilingual structure from day one. Otherwise adding a language later means rewriting a large part of the site.</p>

<h2>7. Choosing the Technology and a Pre-Launch Checklist</h2>
<p>A multilingual site can be built on a ready-made CMS or as a custom website. In WordPress this is usually done with multilingual plugins (for example WPML or Polylang). Plugins deliver results quickly but add overhead, licensing and compatibility issues. On a custom site built with a framework such as Laravel, the language structure, URLs and admin panel are designed around the project. A comparison of the two approaches: <a href="/blog-details/laravel-vs-wordpress-for-business-2026">Laravel vs WordPress</a>.</p>
<p>Before launch, go through this checklist:</p>
<ul>
  <li>Every page in every language opens at its own URL and returns a 200 status code.</li>
  <li>hreflang on every page lists all languages, including the page itself and x-default.</li>
  <li>The canonical in each language points to the page itself.</li>
  <li>Titles, meta descriptions, headings and image alt texts are filled in for all languages.</li>
  <li>The language switcher on each page leads to the same page in the other language, not to the home page.</li>
  <li>The sitemap covers all language versions and has been submitted to Search Console.</li>
  <li>There are no forced IP redirects.</li>
  <li>Forms, error messages and email notifications are translated too.</li>
  <li>The font displays the letters of all languages correctly.</li>
  <li>Long English or Russian words do not break the design on mobile.</li>
</ul>
<p>We have written separately about the questions to ask a studio before ordering a website: <a href="/blog-details/questions-to-ask-before-hiring-web-developer-2027">15 questions to ask before ordering a website</a>. For a multilingual project, add these: "Are hreflang and the sitemap generated automatically?", "Will I see in the admin panel which translations are empty?", "Does adding a new language require code changes?".</p>

<h2>Frequently asked questions</h2>
<div itemscope itemtype="https://schema.org/FAQPage">
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">How much does a two-language website cost?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Roughly 15–25% is added on top of the base site price, and translation is priced separately. For example, a corporate site costing 2,000 AZN in one language would cost roughly 2,300–2,500 AZN in two languages. This is an illustrative calculation; the exact price depends on the number of pages and features.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Do I need a separate domain for a multilingual website?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">In most cases, no. Subfolders (/en/, /ru/) or translated slugs on the same domain are the easiest to manage and balanced for SEO. Separate country domains only make sense when you plan strong, separate activity in each country.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">What is hreflang and is it required?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">hreflang is a tag that tells Google about the other language versions of a page. It is not mandatory, but without it Google may show users the page in the wrong language. hreflang must be reciprocal and every page should also list itself.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Can I translate my website with Google Translate?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">For a draft, yes, but a person who knows the language should review the text before publishing. Unreviewed machine translation contains mistakes, reduces customer trust and can cause problems under Google's spam policies.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Can I add a language to an existing single-language site later?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Yes, but it depends on how the site was built. If it was ready for a multilingual structure from day one, a new language is mostly translation work. If not, the admin panel, routes and templates need rework and the cost goes up.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Should visitors be redirected to their language automatically?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Forced redirects are not recommended: users cannot choose the language they want, and Googlebot may not see some language versions. A better approach is to show a language suggestion as a banner and keep a clear language switcher on every page.</p>
    </div>
  </div>
</div>

<h3>Read also</h3>
<ul>
  <li><a href="/blog-details/website-cost-azerbaijan-2027">Website cost in Azerbaijan 2027</a></li>
  <li><a href="/blog-details/seo-services-azerbaijan-2027">SEO services in Azerbaijan 2027</a></li>
  <li><a href="/blog-details/laravel-vs-wordpress-for-business-2026">Laravel vs WordPress</a></li>
  <li><a href="/blog-details/law-firm-lawyer-website-azerbaijan-2027">A website for a law firm or lawyer</a></li>
  <li><a href="/blog-details/questions-to-ask-before-hiring-web-developer-2027">15 questions before ordering a website</a></li>
</ul>

<h2>Conclusion</h2>
<p>A multilingual website creates value when it answers a real audience: foreign guests, buyers or Russian-speaking customers find you and understand you in their own language. To get there, choose languages based on data, give every language its own URL, set up hreflang and canonicals correctly, have translations reviewed by a human and keep all languages up to date. In terms of cost, each extra language adds about 15–25%, and translation should be budgeted separately.</p>
<p><strong>Planning a two- or three-language website?</strong> Take a look at our <a href="/website-development">website development service</a> or <a href="/contact">get in touch</a>: let's define the languages, URL structure and budget together.</p>
<p><small><em>This article is for general information. Prices are estimates as of December 2026; Google's guidance may change.</em></small></p>
HTML;

        $textRu = <<<'HTML'
<p>В Азербайджане сайта только на азербайджанском языке часто недостаточно. В отели приезжают гости из России и стран Персидского залива, экспортёры ищут зарубежных покупателей, в клиники пишут русскоязычные пациенты, юридические фирмы работают с иностранными инвесторами. Возникают практические вопросы: как добавить на сайт второй и третий язык, сколько это стоит и как Google находит каждую языковую версию отдельно?</p>
<p>В этой статье мы пошагово разбираем разработку многоязычного сайта в 2027 году: какие языки выбрать, какой должна быть структура URL, что такое hreflang, кто должен переводить, как считается цена сайта на двух и трёх языках и что проверить перед запуском. В качестве примера используем опыт самого rs-code.az, который работает на азербайджанском, английском и русском языках.</p>

<h3>Коротко</h3>
<table>
  <thead>
    <tr><th>Вопрос</th><th>Ответ</th></tr>
  </thead>
  <tbody>
    <tr><td>Что такое многоязычный сайт?</td><td>Сайт, где один и тот же контент представлен на двух и более языках, с отдельным URL для каждого языка</td></tr>
    <tr><td>Какие языки чаще всего выбирают в Азербайджане?</td><td>Азербайджанский, обычно вместе с английским и русским</td></tr>
    <tr><td>На сколько дороже каждый дополнительный язык?</td><td>По ориентировочной оценке RS Code — примерно на 15–25%; перевод считается отдельно</td></tr>
    <tr><td>Какая структура URL лучше?</td><td>Для большинства компаний — папки на том же домене (/en/, /ru/) или переведённые slug-и</td></tr>
    <tr><td>Зачем нужен hreflang?</td><td>Он сообщает Google о других языковых версиях страницы, чтобы пользователь видел страницу на своём языке</td></tr>
    <tr><td>Достаточно ли Google Translate?</td><td>Для черновика — да, для публикации — нет: текст должен проверить человек</td></tr>
  </tbody>
</table>

<h2>1. Что такое многоязычный сайт и кому он нужен в Азербайджане</h2>
<p><strong>Многоязычный сайт</strong> представляет информацию о компании на нескольких языках. Важна не «кнопка перевода», а полноценная версия для каждого языка: своё меню, свои заголовки, свои мета-описания и свои страницы, которые Google индексирует отдельно. Сайт, который полагается на автоматический перевод браузера, по сути остаётся одноязычным: в поиске он находится только на одном языке, а на других его не видно.</p>
<p>В Азербайджане многоязычный сайт чаще всего нужен:</p>
<ul>
  <li><strong>Туризму и гостеприимству:</strong> отелям, турагентствам, ресторанам. Иностранный гость ищет в Google на своём языке.</li>
  <li><strong>Экспортёрам и производителям:</strong> зарубежный покупатель хочет видеть каталог на английском или русском.</li>
  <li><strong>Юридическим, бухгалтерским и консалтинговым фирмам:</strong> тем, кто работает с иностранными инвесторами и компаниями. Для этой сферы есть отдельное руководство: <a href="/blog-details/sajt-dlya-yuridicheskoj-firmy-advokata-2027">сайт для юридической фирмы и адвоката</a>.</li>
  <li><strong>Клиникам и медицинским центрам:</strong> для русскоязычных и иностранных пациентов.</li>
  <li><strong>Учебным центрам и университетам:</strong> для приёма иностранных студентов и международных программ.</li>
  <li><strong>Организациям, работающим с государственными и международными проектами:</strong> в отчётах и тендерах часто требуется английский.</li>
</ul>
<p>Если все ваши клиенты ищут на азербайджанском, второй язык пока может быть не в приоритете. Разумнее сначала вложить бюджет в качество, скорость и SEO одноязычного сайта. Многоязычный сайт нужно планировать как ответ на реальную аудиторию, а не как знак престижа.</p>

<h2>2. Какие языки выбрать: сайт на двух или трёх языках</h2>
<p>Выбор языков должен опираться на данные, а не на догадки. Помогут несколько простых источников:</p>
<ul>
  <li><strong>Существующие обращения:</strong> на каком языке вам звонили, писали в WhatsApp и на почту за последние 3–6 месяцев?</li>
  <li><strong>Google Search Console и Analytics:</strong> если сайт уже есть, там видны страны посетителей и языки браузера.</li>
  <li><strong>План продаж:</strong> на какой рынок вы планируете выйти в следующем году? Иностранные покупатели, туристы или местная русскоязычная аудитория?</li>
  <li><strong>Конкуренты:</strong> на каких языках сайты сильных конкурентов в вашей сфере?</li>
</ul>
<p>На практике чаще всего встречаются три сценария:</p>
<table>
  <thead>
    <tr><th>Сценарий</th><th>Языки</th><th>Кому подходит</th></tr>
  </thead>
  <tbody>
    <tr><td>Местная + русскоязычная аудитория</td><td>AZ + RU</td><td>Клиники, салоны, учебные центры и магазины в Баку</td></tr>
    <tr><td>Местная + международная аудитория</td><td>AZ + EN</td><td>Экспортёры, юридические фирмы, ИТ-компании, международные проекты</td></tr>
    <tr><td>Широкая аудитория</td><td>AZ + EN + RU</td><td>Отели, туризм, крупные корпоративные сайты, университеты</td></tr>
  </tbody>
</table>
<p>Совет: добавляйте четвёртый и пятый язык (турецкий, арабский, персидский, немецкий) только тогда, когда есть реальный план продаж на этом рынке. Каждый новый язык — это не только перевод, но и постоянное обновление контента. Незаконченная, устаревшая или плохо переведённая версия снижает доверие вместо того, чтобы его повышать. Языки с письмом справа налево, такие как арабский и персидский, к тому же требуют зеркальной адаптации дизайна, что заметно увеличивает объём работы.</p>

<h2>3. Структура URL: папка, поддомен или отдельный домен</h2>
<p>Самое важное техническое решение для многоязычного сайта — где будет находиться каждый язык. Официальная рекомендация Google проста: у каждой языковой версии должен быть свой URL. На сайте, где язык меняется только через cookie или настройку браузера, а адрес остаётся тем же, Google обычно видит только один язык.</p>
<table>
  <thead>
    <tr><th>Вариант</th><th>Пример</th><th>Плюс</th><th>Минус</th></tr>
  </thead>
  <tbody>
    <tr><td>Папка</td><td>site.az/en/</td><td>Один домен, один хостинг, общая SEO-сила, просто управлять</td><td>Все языки на одном сервере</td></tr>
    <tr><td>Переведённый slug</td><td>site.az/xidmetler, site.az/services</td><td>Ключевое слово в URL на каждом языке</td><td>Маршруты требуют более тщательного планирования</td></tr>
    <tr><td>Поддомен</td><td>en.site.az</td><td>Языковые версии можно разделить технически</td><td>Больше технической работы; может восприниматься как отдельные сайты</td></tr>
    <tr><td>Отдельный домен страны</td><td>site.az, site.ru, site.com</td><td>Очень чёткий таргетинг на страну</td><td>Несколько доменов, отдельное SEO, самый дорогой вариант</td></tr>
    <tr><td>Параметр</td><td>site.az/?lang=en</td><td>Технически самый простой</td><td>Google не рекомендует, непонятно пользователю</td></tr>
  </tbody>
</table>
<p>Для подавляющего большинства компаний в Азербайджане самый сбалансированный выбор — папки или переведённые slug-и на одном домене. Так работает и rs-code.az: например, страница разработки сайтов на русском находится по адресу <a href="/razrabotka-sajtov">/razrabotka-sajtov</a>, на азербайджанском — /veb-saytlarin-hazirlanmasi, на английском — /website-development. Подробнее о самом домене: <a href="/chto-takoe-domen">что такое домен и как его выбрать</a>.</p>
<p>Структуру URL нужно выбрать в самом начале. Изменить её потом можно, но придётся настроить 301-редирект с каждого старого URL на новый, обновить внутренние ссылки и подождать, пока Google переоценит новые адреса.</p>

<h2>4. Многоязычное SEO: hreflang, x-default и частые ошибки</h2>
<p>Чтобы многоязычный сайт правильно отображался в Google, важны несколько технических правил. Они основаны на официальных рекомендациях Google Search Central для многоязычных сайтов.</p>
<h3>Теги hreflang</h3>
<p><strong>hreflang</strong> — это сигнал, который сообщает Google: «английская и русская версии этой страницы находятся по этим адресам». На каждой странице в разделе head перечисляются все языковые версии, включая саму страницу. Главное правило: связь должна быть взаимной. Если азербайджанская версия ссылается на английскую, английская должна ссылаться обратно на азербайджанскую. Невзаимный hreflang Google может проигнорировать.</p>
<h3>x-default</h3>
<p><strong>x-default</strong> указывает, какую версию показывать, если язык пользователя не совпадает ни с одним из языков сайта. Обычно это основной язык или страница выбора языка.</p>
<h3>Частые ошибки</h3>
<ul>
  <li><strong>Принудительный редирект по IP или языку браузера.</strong> Googlebot в основном сканирует из США. Если сайт автоматически перенаправляет его на английскую версию, другие языки могут не попасть в индекс. Показывайте предложение сменить язык баннером, а не принудительно.</li>
  <li><strong>Перевод только меню.</strong> Если меню на английском, а текст на азербайджанском, страница выглядит слабо на обоих языках. Google определяет язык страницы по видимому контенту, а не по атрибуту lang в коде.</li>
  <li><strong>Canonical всех языков на один язык.</strong> Если canonical английской страницы указывает на азербайджанскую версию, Google может исключить английскую страницу из индекса. Каждая языковая версия должна указывать canonical на саму себя.</li>
  <li><strong>Непереведённые meta title и description.</strong> Именно они видны в результатах поиска.</li>
  <li><strong>Только один язык в sitemap.</strong> В sitemap нужно включить все языковые версии.</li>
  <li><strong>Текст на картинках.</strong> Если надпись на баннере — часть изображения, для каждого языка нужна своя картинка. Поэтому обложки этого блога сделаны отдельно на трёх языках.</li>
</ul>
<p>Подбор ключевых слов тоже нужно делать отдельно для каждого языка. Одну и ту же услугу на разных языках ищут разными словами: «sayt hazırlanması» на азербайджанском, «разработка сайтов» на русском, «website development» на английском. Дословный перевод не всегда даёт самую частую фразу. Об общей структуре SEO-работ: <a href="/blog-details/seo-uslugi-azerbajdzhan-2027">SEO-услуги в Азербайджане 2027</a>.</p>

<h2>5. Перевод и локализация: кто должен переводить</h2>
<p>В конечном счёте качество многоязычного сайта зависит от качества перевода. Есть три подхода:</p>
<ul>
  <li><strong>Машинный перевод (Google Translate, инструменты ИИ):</strong> быстро и дёшево, полезно для черновика. Но текст, опубликованный без проверки, содержит ошибки, неестественные фразы и неверные термины. Правила Google о спаме считают проблемой массовый контент, автоматически созданный или переведённый без проверки человеком.</li>
  <li><strong>Машинный перевод + редактор:</strong> оптимальный вариант для большинства компаний. Текст сначала переводится инструментом, затем человек, знающий язык, проверяет его и делает естественным.</li>
  <li><strong>Профессиональный переводчик:</strong> обязателен для юридических, медицинских и технических текстов. Неверный термин здесь может создать репутационный и даже юридический риск.</li>
</ul>
<p>Помимо перевода важна <strong>локализация</strong> — адаптация контента к привычкам аудитории:</p>
<ul>
  <li>валюта (AZN, USD, EUR) и отображение цен;</li>
  <li>формат даты и телефона;</li>
  <li>номер телефона с кодом страны и ссылка на WhatsApp для иностранных клиентов;</li>
  <li>шрифт, поддерживающий все буквы: некоторые шрифты неправильно отображают азербайджанскую букву «ə» или кириллицу;</li>
  <li>примеры и кейсы, понятные для этого рынка.</li>
</ul>
<p>Помните: перевод — не разовая работа. Когда на сайте появляется новая услуга, новая цена или новая статья в блоге, обновить нужно все языки. Поэтому панель управления должна показывать поля всех языков рядом для каждого материала и предупреждать о пустых переводах. Также стоит заранее определить, кто отвечает за обновление каждого языка.</p>

<h2>6. Стоимость многоязычного сайта в 2027 году: как считается</h2>
<p>Цена многоязычного сайта зависит от стоимости базового сайта и количества языков. Ориентировочные цены на странице разработки сайтов RS Code:</p>
<table>
  <thead>
    <tr><th>Тип сайта</th><th>Цена (AZN)</th><th>Срок</th></tr>
  </thead>
  <tbody>
    <tr><td>Лендинг</td><td>300 – 700</td><td>5–10 дней</td></tr>
    <tr><td>Сайт-визитка</td><td>500 – 1 200</td><td>1–2 недели</td></tr>
    <tr><td>Корпоративный сайт</td><td>1 200 – 3 500</td><td>2–4 недели</td></tr>
    <tr><td>Интернет-магазин</td><td>2 000 – 6 000</td><td>3–6 недель</td></tr>
    <tr><td>Индивидуальная платформа</td><td>от 5 000</td><td>По проекту</td></tr>
  </tbody>
</table>
<p>Цены ориентировочные. Каждый дополнительный язык добавляет примерно <strong>15–25%</strong>. Сюда входит построение многоязычной структуры, языковые поля в панели управления, настройка hreflang и sitemap, переключатель языков и тестирование на каждом языке. Перевод текстов считается отдельно, в зависимости от объёма и типа текста.</p>
<h3>Пример расчёта</h3>
<p>Предположим, одноязычная версия корпоративного сайта стоит 2 000 AZN. Второй язык добавит примерно 300–500 AZN, третий — ещё 300–500 AZN. Итого корпоративный сайт на трёх языках обойдётся примерно в 2 600–3 000 AZN плюс перевод. Эти цифры лишь показывают логику расчёта. Точная сумма зависит от количества страниц, дизайна и функций. О том, из чего складывается цена сайта: <a href="/blog-details/stoimost-veb-sayta-azerbaydzhan-2027">стоимость сайта в Азербайджане 2027</a>.</p>
<p>Что ещё увеличивает цену:</p>
<ul>
  <li>описания каждого товара на всех языках в интернет-магазине;</li>
  <li>язык с письмом справа налево (арабский, персидский);</li>
  <li>отдельные элементы дизайна и изображения для каждого языка;</li>
  <li>отдельные домены и отдельное SEO для каждого языка;</li>
  <li>многоязычные интеграции с внешними системами (оплата, CRM, бронирование).</li>
</ul>
<p>Можно начать с одного языка и добавить остальные позже. Но тогда сайт с первого дня должен быть готов к многоязычной структуре. Иначе добавление языка потом означает переписывание значительной части сайта.</p>

<h2>7. Выбор технологии и чек-лист перед запуском</h2>
<p>Многоязычный сайт можно построить и на готовой CMS, и как индивидуальную разработку. В WordPress это обычно делают с помощью плагинов мультиязычности (например, WPML или Polylang). Плагины дают быстрый результат, но добавляют нагрузку, вопросы лицензий и совместимости. На индивидуальном сайте, сделанном на фреймворке вроде Laravel, языковая структура, URL и панель управления проектируются под задачу. Сравнение двух подходов: <a href="/blog-details/laravel-ili-wordpress-2026">Laravel или WordPress</a>.</p>
<p>Перед запуском пройдитесь по этому списку:</p>
<ul>
  <li>Каждая страница на каждом языке открывается по своему URL и отдаёт код 200.</li>
  <li>hreflang на каждой странице перечисляет все языки, включая саму страницу и x-default.</li>
  <li>Canonical на каждом языке указывает на саму страницу.</li>
  <li>Title, meta description, заголовки и alt-тексты изображений заполнены на всех языках.</li>
  <li>Переключатель языков на каждой странице ведёт на ту же страницу на другом языке, а не на главную.</li>
  <li>Sitemap охватывает все языковые версии и отправлен в Search Console.</li>
  <li>Принудительных редиректов по IP нет.</li>
  <li>Формы, сообщения об ошибках и уведомления по почте тоже переведены.</li>
  <li>Шрифт правильно отображает буквы всех языков.</li>
  <li>Длинные английские и русские слова не ломают дизайн на мобильных.</li>
</ul>
<p>О том, какие вопросы задать студии перед заказом сайта, мы писали отдельно: <a href="/blog-details/voprosy-pered-zakazom-sajta-2027">15 вопросов перед заказом сайта</a>. Для многоязычного проекта добавьте: «hreflang и sitemap формируются автоматически?», «увижу ли я в панели управления, какие переводы пустые?», «нужны ли изменения в коде, чтобы добавить новый язык?».</p>

<h2>Часто задаваемые вопросы</h2>
<div itemscope itemtype="https://schema.org/FAQPage">
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Сколько стоит сайт на двух языках?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">К цене базового сайта добавляется примерно 15–25%, перевод считается отдельно. Например, корпоративный сайт, который на одном языке стоит 2 000 AZN, на двух языках обойдётся примерно в 2 300–2 500 AZN. Это пример расчёта; точная цена зависит от количества страниц и функций.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Нужен ли отдельный домен для многоязычного сайта?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">В большинстве случаев нет. Папки (/en/, /ru/) или переведённые slug-и на одном домене проще всего в управлении и сбалансированы с точки зрения SEO. Отдельные домены стран имеют смысл только при планировании сильной отдельной активности в каждой стране.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Что такое hreflang и обязателен ли он?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">hreflang — это тег, который сообщает Google о других языковых версиях страницы. Он не обязателен, но без него Google может показать пользователю страницу не на том языке. hreflang должен быть взаимным, и каждая страница должна указывать также саму себя.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Можно ли перевести сайт через Google Translate?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Для черновика можно, но перед публикацией текст должен проверить человек, знающий язык. Непроверенный машинный перевод содержит ошибки, снижает доверие клиентов и может создать проблемы с точки зрения правил Google о спаме.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Можно ли позже добавить язык на существующий одноязычный сайт?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Можно, но это зависит от того, как сделан сайт. Если он с первого дня готов к многоязычной структуре, новый язык — это в основном работа по переводу. Если нет, придётся переделывать панель управления, маршруты и шаблоны, и стоимость вырастет.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Нужно ли автоматически перенаправлять посетителя на его язык?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Принудительный редирект не рекомендуется: пользователь не может выбрать нужный язык, а Googlebot может не увидеть некоторые языковые версии. Лучше показывать предложение сменить язык баннером и держать понятный переключатель языков на каждой странице.</p>
    </div>
  </div>
</div>

<h3>Читайте также</h3>
<ul>
  <li><a href="/blog-details/stoimost-veb-sayta-azerbaydzhan-2027">Стоимость сайта в Азербайджане 2027</a></li>
  <li><a href="/blog-details/seo-uslugi-azerbajdzhan-2027">SEO-услуги в Азербайджане 2027</a></li>
  <li><a href="/blog-details/laravel-ili-wordpress-2026">Laravel или WordPress</a></li>
  <li><a href="/blog-details/sajt-dlya-yuridicheskoj-firmy-advokata-2027">Сайт для юридической фирмы и адвоката</a></li>
  <li><a href="/blog-details/voprosy-pered-zakazom-sajta-2027">15 вопросов перед заказом сайта</a></li>
</ul>

<h2>Итог</h2>
<p>Многоязычный сайт приносит пользу, когда отвечает реальной аудитории: иностранные гости, покупатели или русскоязычные клиенты находят и понимают вас на своём языке. Для этого выбирайте языки на основе данных, давайте каждому языку отдельный URL, правильно настраивайте hreflang и canonical, проверяйте перевод силами человека и вовремя обновляйте все языки. По цене каждый дополнительный язык добавляет примерно 15–25%, а перевод нужно закладывать в бюджет отдельно.</p>
<p><strong>Планируете сайт на двух или трёх языках?</strong> Познакомьтесь с нашей <a href="/razrabotka-sajtov">услугой разработки сайтов</a> или <a href="/kontakty">свяжитесь с нами</a>: вместе определим языки, структуру URL и бюджет.</p>
<p><small><em>Эта статья носит общий информационный характер. Цены ориентировочные по состоянию на декабрь 2026 года; рекомендации Google могут меняться.</em></small></p>
HTML;

        DB::table('blogs')->updateOrInsert(
            ['slug_az' => 'coxdilli-sayt-hazirlanmasi-2027'],
            [
                'slug_en' => 'multilingual-website-development-azerbaijan-2027',
                'slug_ru' => 'mnogoyazychnyj-sajt-azerbajdzhan-2027',
                'title_az' => 'Çoxdilli Sayt Hazırlanması 2027: İki və Üç Dilli Sayt (AZ, EN, RU) — Qiymət, hreflang və SEO',
                'title_en' => 'Multilingual Website Development in Azerbaijan 2027: Two- and Three-Language Sites (AZ, EN, RU), Cost, hreflang and SEO',
                'title_ru' => 'Многоязычный сайт в Азербайджане 2027: сайт на двух и трёх языках (AZ, EN, RU) — цена, hreflang и SEO',
                'review_az' => 'Çoxdilli sayt hazırlanması: iki dilli və üç dilli sayt (Azərbaycan, ingilis, rus) kimə lazımdır, dilləri necə seçmək, URL quruluşu (alt qovluq, subdomen, ayrı domen), hreflang və x-default, çoxdilli SEO səhvləri, tərcümə və lokalizasiya, hər əlavə dilin qiymətə təsiri (+15–25%) və istifadəyə vermə yoxlama siyahısı.',
                'review_en' => 'Multilingual website development: who needs a two- or three-language site (Azerbaijani, English, Russian), how to choose languages, URL structure (subfolder, subdomain, separate domain), hreflang and x-default, multilingual SEO mistakes, translation and localisation, how each extra language affects cost (+15–25%) and a pre-launch checklist.',
                'review_ru' => 'Разработка многоязычного сайта: кому нужен сайт на двух и трёх языках (азербайджанский, английский, русский), как выбрать языки, структура URL (папка, поддомен, отдельный домен), hreflang и x-default, ошибки многоязычного SEO, перевод и локализация, как каждый дополнительный язык влияет на цену (+15–25%) и чек-лист перед запуском.',
                'date_az' => '5 Dekabr 2026',
                'date_en' => 'December 5, 2026',
                'date_ru' => '5 Декабря 2026',
                'photo' => 'cover-multilingual-website-az.png',
                'photo_en' => 'cover-multilingual-website-en.png',
                'photo_ru' => 'cover-multilingual-website-ru.png',
                'meta_title_az' => 'Çoxdilli Sayt Hazırlanması 2027: İki və Üç Dilli Sayt | RS Code',
                'meta_title_en' => 'Multilingual Website Development Azerbaijan 2027 | RS Code',
                'meta_title_ru' => 'Многоязычный сайт в Азербайджане 2027: цена и SEO | RS Code',
                'meta_description_az' => 'İki dilli və üç dilli sayt hazırlanması: dil seçimi, URL quruluşu, hreflang, tərcümə və qiymət — hər əlavə dil təxminən +15–25%. Çoxdilli SEO yoxlama siyahısı.',
                'meta_description_en' => 'Two- and three-language website development: choosing languages, URL structure, hreflang, translation and cost — each extra language adds about 15–25%. Checklist.',
                'meta_description_ru' => 'Сайт на двух и трёх языках: выбор языков, структура URL, hreflang, перевод и цена — каждый язык добавляет примерно 15–25%. Чек-лист многоязычного SEO.',
                'meta_keywords_az' => 'çoxdilli sayt hazırlanması, iki dilli sayt hazırlanması, üç dilli sayt, çoxdilli sayt qiyməti, hreflang, çoxdilli seo, ingilis və rus dilində sayt, 2027',
                'meta_keywords_en' => 'multilingual website development, two-language website, three-language website, multilingual website cost, hreflang, multilingual seo, azerbaijan, 2027',
                'meta_keywords_ru' => 'многоязычный сайт, сайт на двух языках, сайт на трёх языках, стоимость многоязычного сайта, hreflang, многоязычное seo, азербайджан, 2027',
                'text_az' => $textAz,
                'text_en' => $textEn,
                'text_ru' => $textRu,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // #17 (sayt qiyməti) və #19 (SEO) "Bunları da oxuyun" siyahısının başına bu yazıya keçid (idempotent)
        $items = [
            'text_az' => ['/(<h3>Bunları da oxuyun<\/h3>\s*<ul>)/u', '<li><a href="/blog-details/coxdilli-sayt-hazirlanmasi-2027">Çoxdilli sayt hazırlanması 2027: iki və üç dilli sayt</a></li>', 'coxdilli-sayt-hazirlanmasi-2027'],
            'text_en' => ['/(<h3>Read (?:also|next)<\/h3>\s*<ul>)/u', '<li><a href="/blog-details/multilingual-website-development-azerbaijan-2027">Multilingual website development 2027: two- and three-language sites</a></li>', 'multilingual-website-development-azerbaijan-2027'],
            'text_ru' => ['/(<h3>Читайте также<\/h3>\s*<ul>)/u', '<li><a href="/blog-details/mnogoyazychnyj-sajt-azerbajdzhan-2027">Многоязычный сайт 2027: сайт на двух и трёх языках</a></li>', 'mnogoyazychnyj-sajt-azerbajdzhan-2027'],
        ];
        foreach (DB::table('blogs')->whereIn('slug_az', ['veb-sayt-qiymeti-azerbaycan-2027', 'seo-xidmeti-azerbaycan-2027'])->get() as $post) {
            $upd = [];
            foreach ($items as $col => [$re, $li, $slug]) {
                $html = (string) $post->$col;
                if ($html === '' || str_contains($html, $slug)) {
                    continue;
                }
                $new = preg_replace($re, "$1\n  " . $li, $html, 1, $count);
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
