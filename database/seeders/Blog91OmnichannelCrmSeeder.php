<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * #91 — WhatsApp, Instagram və Facebook mesajlarını bir paneldə idarə etmək: omnichannel CRM (2027). Dovrun məhsul yazısı.
 * Faktlar YALNIZ resources/lang/*\/products.php (dovrun) + dovrun.com və dovrun.com/imkanlar (2026-12-04):
 * vahid Inbox (Messenger, IG Direct, WhatsApp), filtrlər, mətn/şəkil/video/səs/fayl/məkan, oxundu/çatdırıldı, göndərilməyən mesaj + yenidən cəhd,
 * klaviatura qısayolları; WhatsApp Cloud API, bir neçə nömrə + komanda, Coexistence, 24 saat pəncərəsi + şablonlar (dəyişənlərlə), keyfiyyət reytinqi;
 * şərhlər (cavabsız/cavablandırılıb/həll/spam, açıq cavab, gizlətmə, silmə — platforma icazə verdikdə, şərh yazana DM 7 gündə bir dəfə, post filtri);
 * müştəri profili (telefon, e-poçt, sosial, şirkət, məsul işçi, tag, qeyd, zaman xətti, dublikat təklifi, birləşdirmə/geri qaytarma/ayırma);
 * 8 hazır rol + öz rollar, komandalar, avtomatik təyinat (növbə ilə / ən az yüklənmiş), daxili qeyd + @ad, sürətli cavablar (/qısa-ad, dəyişənlər);
 * 2FA (adminlərə məcburi), AES-256 açarlar, maskalanmış loglar, audit jurnalı, məlumatın silinməsi; yalnız Professional IG hesabları.
 * NÖVBƏTİ MƏRHƏLƏ (hazır deyil, "var" deyilmir): post planlayıcı, satış pipeline-ı, avtomatlaşdırma/cavab müddəti nəzarəti, AI köməkçi, hesabatlar, TikTok.
 * Qiymət/tarif dovrun.com-da yoxdur → yazılmır. Sınaq müddəti iddia edilmir.
 * Seeder #44, #51, #55, #60-dakı Dovrun abzasının ardına bu yazıya idempotent keçid əlavə edir.
 */
class Blog91OmnichannelCrmSeeder extends Seeder
{
    public function run(): void
    {
        $textAz = <<<'HTML'
<p>Səhər Instagram Direct-də "qara rəngi var?" sualı gəlir, günorta eyni müştəri WhatsApp-dan "sifarişim nə vaxt çatacaq?" deyə yazır, axşam isə Facebook postunun altında "qiyməti neçəyədir?" şərhi cavabsız qalır. Mesajlar üç tətbiqə, bəzən də bir neçə telefona səpələnib. Operator dəyişəndə tarixçə itir, iki işçi eyni müştəriyə cavab yazır, bəzi müştərilərə isə heç kim yazmır. Satış elə burada, cavabsız qalan mesajda itir.</p>
<p>Bu yazı 2027-ci ildə müştəri mesajlarını bir paneldə idarə etmək istəyən bizneslər üçündür: onlayn mağazalar, klinikalar, gözəllik salonları, kurs mərkəzləri və bir neçə müştərinin səhifəsini aparan agentliklər. Omnichannel CRM-in nə olduğunu, WhatsApp CRM və Instagram mesajlarını idarə etmək üçün hansı Meta qaydalarını bilmək lazım olduğunu, komanda işinin necə qurulduğunu və seçim edərkən nəyə baxmaq lazım olduğunu izah edirik. Nümunə kimi RS Code-un hazırladığı <a href="/mehsullar/dovrun">Dovrun</a> omnichannel CRM-dən istifadə edirik.</p>

<h3>Qısa cavab</h3>
<table>
  <thead>
    <tr><th>Sual</th><th>Cavab</th></tr>
  </thead>
  <tbody>
    <tr><td>Omnichannel CRM nədir?</td><td>WhatsApp, Instagram Direct, Facebook Messenger mesajlarını və post şərhlərini bir paneldə toplayan, komandanın birlikdə cavab verdiyi sistem</td></tr>
    <tr><td>Telefondakı WhatsApp Business nömrəsi itirmi?</td><td>Xeyr. Meta-nın Coexistence imkanı ilə nömrə həm telefonda, həm paneldə işləyir</td></tr>
    <tr><td>Şəxsi Instagram hesabı qoşulurmu?</td><td>Xeyr, yalnız Professional (Business və ya Creator) hesab; çevirmək pulsuzdur</td></tr>
    <tr><td>24 saatdan sonra müştəriyə yazmaq olurmu?</td><td>WhatsApp-da yalnız Meta-nın təsdiqlədiyi şablon mesajla</td></tr>
    <tr><td>Hesab bloklanmasın deyə nəyə baxmalı?</td><td>Sistemin yalnız Meta-nın rəsmi API-lərindən istifadə etməsinə</td></tr>
    <tr><td>Kimə lazımdır?</td><td>Gündə onlarla mesaj alan və birdən çox işçinin cavab verdiyi bizneslərə</td></tr>
  </tbody>
</table>

<h2>1. Mesajlar Dağınıq Olanda Biznes Nə İtirir və Omnichannel CRM Nədir</h2>
<p>Kiçik biznes adətən belə başlayır: bir telefon, bir WhatsApp Business, bir Instagram hesabı. Mesaj azdırsa, sahibkar hamısına özü cavab verir. Reklam işə düşəndə, ikinci və üçüncü işçi gələndə isə problemlər başlayır:</p>
<ul>
  <li><strong>Telefon əldən-ələ keçir.</strong> Növbə dəyişəndə "bu müştəri ilə nə danışmışdıq?" sualına cavab yalnız telefonun yaddaşındadır.</li>
  <li><strong>Eyni müştəriyə iki nəfər yazır.</strong> Biri qiymət deyir, digəri başqa qiymət. Müştəri çaşır, etibar azalır.</li>
  <li><strong>Bəzi mesajlar ümumiyyətlə cavabsız qalır.</strong> Hər kəs elə bilir ki, başqası cavab verəcək.</li>
  <li><strong>Şərhlər unudulur.</strong> Post altındakı "qiyməti neçəyədir?" sualı digər izləyicilərə də görünür. Cavabsız qalanda həm satış, həm reputasiya itir.</li>
  <li><strong>Müştərinin tarixçəsi parçalanır.</strong> Instagram-dan yazan və sonra WhatsApp-dan yazan eyni şəxsdir, amma bunu heç kim bilmir.</li>
  <li><strong>Nəzarət yoxdur.</strong> Kim nəyə, nə vaxt cavab verib, sahibkar görə bilmir.</li>
</ul>
<p><strong>Omnichannel CRM</strong> bu problemləri bir yerdə həll edir: müştəri hansı kanaldan yazırsa yazsın, mesaj vahid siyahıya düşür, müştərinin profilinə bağlanır və konkret işçiyə təyin olunur. "Omnichannel" sözü "bütün kanallar" deməkdir. Bu, sadəcə bir neçə tətbiqin bir ekranda açılması deyil: söhbətlər, şərhlər, müştəri məlumatı və komanda qaydaları bir sistemdə birləşir.</p>
<p>CRM sözü bir çox biznesdə satış hunisi və ya ERP ilə qarışdırılır. Bunların fərqi haqqında ayrıca yazımız var: <a href="/blog-details/crm-erp-sistemleri-azerbaycanda-2026">CRM və ERP sistemləri: biznesiniz üçün hansı lazımdır?</a> Bu yazıda isə söhbət konkret olaraq mesajlaşma kanallarının idarə olunmasından gedir.</p>
<table>
  <thead>
    <tr><th>Meyar</th><th>Telefonda ayrı-ayrı tətbiqlər</th><th>Omnichannel CRM</th></tr>
  </thead>
  <tbody>
    <tr><td>Mesajlar harada?</td><td>WhatsApp, Instagram və Messenger ayrı-ayrı</td><td>Bir siyahıda, kanal üzrə filtr ilə</td></tr>
    <tr><td>Kim cavab verir?</td><td>Telefonu əlində tutan</td><td>Söhbət konkret operatora təyin olunur</td></tr>
    <tr><td>Müştəri tarixçəsi</td><td>Hər tətbiqdə ayrıca</td><td>Bütün kanallar bir profildə</td></tr>
    <tr><td>Post şərhləri</td><td>Bildirişlər arasında itir</td><td>Ayrıca siyahıda, statusla</td></tr>
    <tr><td>Daxili müzakirə</td><td>Ayrı çatda, kontekstsiz</td><td>Söhbətin içində daxili qeyd, müştəri görmür</td></tr>
    <tr><td>Nəzarət</td><td>Yoxdur</td><td>Kim nəyə cavab verib, tarixçədə görünür</td></tr>
  </tbody>
</table>

<h2>2. WhatsApp, Instagram və Facebook: Bilməli Olduğunuz Meta Qaydaları</h2>
<p>Hər üç kanal Meta-ya məxsusdur və biznes mesajlaşması üçün Meta-nın öz qaydaları var. Hansı sistemi seçsəniz də, bu qaydalar dəyişmir. Onları əvvəlcədən bilmək həm gözləntiləri düzgün qurmağa, həm də hesabları riskə atmamağa kömək edir.</p>
<h3>Rəsmi API və bloklanma riski</h3>
<p>Bazarda telefonun WhatsApp Web sessiyasını "oğurlayan" və ya Instagram-a parol ilə daxil olan qeyri-rəsmi alətlər var. Onlar ucuz görünür, amma nömrənin və ya hesabın bloklanması riski yaradır. Etibarlı omnichannel CRM yalnız Meta-nın rəsmi API-ləri ilə işləyir. Dovrun WhatsApp üçün rəsmi WhatsApp Cloud API-dən, Instagram və Facebook üçün də Meta-nın rəsmi API-lərindən istifadə edir, ona görə hesablar bloklanma riskinə atılmır.</p>
<h3>Instagram: yalnız Professional hesab</h3>
<p>Meta-nın qaydasına görə API ilə yalnız Professional (Business və ya Creator) Instagram hesabları qoşula bilir. Şəxsi hesabınız varsa, onu Professional-a çevirmək pulsuzdur və bir neçə dəqiqə çəkir.</p>
<h3>24 saatlıq cavab pəncərəsi</h3>
<p>Meta platformalarında müştərinin son mesajından sonra 24 saat ərzində sərbəst cavab yazmaq olur. WhatsApp-da bu müddət bitəndən sonra yalnız Meta-nın təsdiqlədiyi şablon mesajlar göndərilir. Messenger və Instagram-da 24 saatdan sonra yazmaq yalnız Meta-nın icazə verdiyi hallarda mümkündür. Söhbəti biznes tərəfdən başlatmaq da yalnız WhatsApp-da, şablon mesajla olur.</p>
<p>Praktik nəticə sadədir: <strong>cavab sürəti pul deməkdir</strong>. Müştəri axşam yazıb, siz isə ertəsi gün axşam cavab verirsinizsə, pəncərə artıq bağlanıb. Dovrun hər söhbətdə qalan vaxtı göstərir və qaydanı pozacaq mesajın göndərilməsinin qarşısını alır. Pəncərə bağlıdırsa, WhatsApp-da Meta-da təsdiqlənmiş şablonu dəyişənlərlə (məsələn, müştərinin adı) göndərmək olur.</p>
<h3>Telefondakı nömrə: Coexistence</h3>
<p>Ən çox verilən sual: "Panelə keçsəm, telefondakı WhatsApp Business-dən istifadə edə bilməyəcəyəm?" Meta-nın Coexistence imkanı ilə nömrə həm telefondakı WhatsApp Business tətbiqində, həm də Dovrun-da paralel işləyir. Müştərilər eyni nömrəyə yazmağa davam edir, istəsəniz yeni nömrə də qoşa bilərsiniz.</p>
<h3>Şərh yazana şəxsi mesaj</h3>
<p>Post şərhinə cavab olaraq müştəriyə şəxsi mesaj göndərmək mümkündür, amma Meta qaydası ilə məhduddur: Dovrun-da bu, eyni şərh yazana 7 gündə bir dəfə göndərilir. Şəxsi mesajdan sonra söhbət Inbox-a keçir və adi yazışma kimi davam edir.</p>

<h2>3. Komanda Necə İşləyir: Təyinat, Rollar və Sürətli Cavablar</h2>
<p>Omnichannel CRM-in əsas dəyəri bir ekranda hər şeyi görmək deyil, komandanın qarışıqlıq olmadan işləməsidir. Dovrun-da bir iş günü belə görünür:</p>
<ol>
  <li><strong>09:12.</strong> Instagram Direct-də "qara rəngi var?" sualı gəlir. Söhbət növbə ilə Leylaya təyin olunur, başqa operator eyni müştəriyə yazmır.</li>
  <li><strong>09:14.</strong> Leyla <code>/qiymet</code> yazır, hazır cavab şablonu müştərinin adı ilə avtomatik dolur.</li>
  <li><strong>11:40.</strong> Eyni müştəri WhatsApp-dan yazır. Bütün tarixçə onun profilindədir, Leyla əvvəlki yazışmanı görür və cavab kanalını seçir.</li>
  <li><strong>18:00.</strong> "Cavabsız" siyahısı boşdur. Kim nəyə cavab verib, tarixçədə görünür.</li>
</ol>
<h3>Avtomatik təyinat</h3>
<p>Yeni söhbət ya növbə ilə, ya da ən az yüklənmiş operatora avtomatik təyin olunur. Bir neçə WhatsApp nömrəniz varsa (məsələn, "Satış" və "Dəstək"), hər nömrəyə öz komandası təyin edilir. Komandalar və şöbələr ayrıca qurulur.</p>
<h3>Rollar və icazələr</h3>
<p>Dovrun-da 8 hazır rol var, öz rollarınızı da yarada bilərsiniz, icazələr ayrı-ayrı verilir. Operator yalnız öz müraciətlərini görür. Bu, həm məxfilik, həm də diqqət üçün vacibdir: yeni işçi bütün müştəri bazasını deyil, yalnız ona təyin olunan söhbətləri görür.</p>
<h3>Sürətli cavablar və daxili qeydlər</h3>
<p>Tez-tez verilən suallar (qiymət, çatdırılma, iş saatları, ünvan) üçün hazır cavablar qısa adla çağırılır və müştəri adı kimi dəyişənlərlə dolur. Söhbətin içində daxili qeyd yazmaq və <code>@ad</code> ilə həmkarı çağırmaq olur, məsələn: "@Rauf, kuryer bu gün çıxır?". Müştəri bu qeydi görmür.</p>
<h3>Operatorun ekranı</h3>
<p>Solda müraciətlər, ortada yazışma, sağda müştəri məlumatı. Siyahı "mənim", "təyinatsız", "oxunmamış", status, kanal, komanda və tag üzrə filtrlənir. Mətn, şəkil, video, səs, fayl və məkan mesajları dəstəklənir, konkret mesaja cavab vermək, oxundu və çatdırıldı statuslarını görmək olur. Mesaj göndərilməyibsə, səbəbi göstərilir və "yenidən cəhd et" düyməsi var. Gündə yüzlərlə söhbət aparan operator üçün klaviatura qısayolları da var: J/K ilə söhbətlər arasında keçid, A ilə özünə təyin etmək, E ilə həll edildi qeyd etmək, Ctrl+Enter ilə göndərmək.</p>

<h2>4. Şərhlər və Müştəri Profili: Heç Bir Müraciət İtməsin</h2>
<h3>Post şərhləri ayrıca siyahıda</h3>
<p>Instagram və Facebook-da satışın böyük hissəsi şərhlərdən başlayır. Dovrun-da Facebook səhifəsi və Instagram post şərhləri ayrıca siyahıya düşür və "cavabsız", "cavablandırılıb", "həll edilib", "spam" kimi bölünür. Şərhə açıq cavab vermək, onu gizlətmək və platforma icazə verdikdə silmək, şərh yazana şəxsi mesaj göndərmək mümkündür. Şərhlər post üzrə filtrlənir, operatora təyin olunur, daxili qeyd əlavə edilir. Şərh yazan şəxs avtomatik müştəri bazasına düşür.</p>
<p>Nümunə: "Yeni qış kolleksiyası" postunun altında "qiyməti neçəyədir? şəkildəki palto" şərhi gəlir. Operator açıq cavab yazır ("89 AZN, ölçülər S–XL"), sonra müştəriyə şəxsi mesaj göndərir. Söhbət Inbox-a keçir və sifariş orada rəsmiləşir.</p>
<h3>Hər müştərinin vahid tarixçəsi</h3>
<p>Müştəri profilində telefon, e-poçt, sosial hesablar, şirkət və məsul işçi, tag-lar və qeydlər saxlanılır. Mesajlar, şərhlər, təyinatlar və status dəyişiklikləri bir zaman xəttində görünür. Eyni telefon və ya e-poçt üçün sistem dublikat təklif edir: Instagram-dan yazan və WhatsApp-dan yazan eyni şəxsdirsə, profilləri birləşdirmək olur. Səhv birləşdirmə olubsa, onu geri qaytarmaq və profilləri ayırmaq mümkündür.</p>
<p>Bu tarixçə xüsusilə təkrar satış üçün dəyərlidir: müştəri bir ay sonra yazanda operator onun əvvəl nə aldığını, hansı sualı verdiyini və hansı tag-la qeyd olunduğunu dərhal görür.</p>
<h3>Məlumatların qorunması</h3>
<p>Müştəri yazışmaları həssas məlumatdır. Dovrun-da sosial şəbəkə giriş açarları serverdə AES-256 ilə şifrələnir və brauzerə göndərilmir, loglar maskalanır. İki faktorlu giriş var və adminlər üçün məcburi edilə bilər. Audit jurnalı girişləri, dəyişiklikləri və hesab qoşulmalarını qeyd edir: kim, nə vaxt, nəyi dəyişib. Hesabı ayırdığınız an giriş açarları silinir, məlumatın silinməsi Meta tələblərinə uyğundur.</p>

<h2>5. Kimə Lazımdır və Necə Seçmək Olar</h2>
<p>Omnichannel CRM hər biznes üçün deyil. Gündə bir neçə mesaj alırsınızsa və hamısına özünüz cavab verirsinizsə, telefondakı WhatsApp Business kifayət edə bilər. Aşağıdakı hallarda isə vahid panel real fərq yaradır:</p>
<table>
  <thead>
    <tr><th>Biznes</th><th>Tipik vəziyyət</th><th>Panel nə verir</th></tr>
  </thead>
  <tbody>
    <tr><td>Onlayn mağaza</td><td>Instagram-dan sifariş, WhatsApp-dan çatdırılma sualı</td><td>Hamısı bir müştəri profilində</td></tr>
    <tr><td>Klinika və salon</td><td>Növbə sorğuları gün boyu gəlir</td><td>Sorğular itmir, hər pasiyentin yazışması saxlanılır</td></tr>
    <tr><td>Kurs və tədris mərkəzi</td><td>Qeydiyyat, qiymət və cədvəl sualları</td><td>Suallar operatorlar arasında bölüşdürülür</td></tr>
    <tr><td>Reklam agentliyi</td><td>Bir neçə müştərinin səhifələri</td><td>Ayrı komandalarla bir paneldə</td></tr>
  </tbody>
</table>
<p>Instagram-dan satırsınızsa və sayt açmağı düşünürsünüzsə, bu yazı da faydalı olacaq: <a href="/blog-details/instagram-magaza-ve-sayt-2026">Instagram mağazası varkən sayt lazımdırmı?</a> Reklamdan sonra mesaj axını artırsa, büdcəni düzgün planlamaq üçün baxın: <a href="/blog-details/instagram-facebook-reklami-qiymeti-2027">Instagram və Facebook reklamı qiyməti</a>.</p>
<h3>Seçim üçün yoxlama siyahısı</h3>
<ul>
  <li>Sistem yalnız Meta-nın rəsmi API-ləri ilə işləyirmi?</li>
  <li>WhatsApp, Instagram Direct və Messenger bir siyahıdadırmı?</li>
  <li>Telefondakı WhatsApp Business nömrəsi ilə paralel iş (Coexistence) mümkündürmü?</li>
  <li>Bir neçə WhatsApp nömrəsi və hər nömrəyə ayrıca komanda təyin etmək olurmu?</li>
  <li>Facebook və Instagram post şərhləri də paneldədirmi?</li>
  <li>Avtomatik təyinat, rollar və "operator yalnız öz söhbətlərini görür" qaydası varmı?</li>
  <li>24 saatlıq pəncərə göstərilirmi və WhatsApp şablonları dəstəklənirmi?</li>
  <li>Müştəri profilləri birləşdirilirmi?</li>
  <li>İki faktorlu giriş, şifrələnmiş açarlar və audit jurnalı varmı?</li>
  <li>İnterfeys Azərbaycan dilindədirmi və yerli dəstək varmı?</li>
</ul>
<h3>Çatbot, yoxsa canlı operator?</h3>
<p>Bir çox biznes mesaj axınını süni zəka ilə həll etmək istəyir. Çatbot tipik suallara gecə də cavab verə bilər, amma mürəkkəb sifariş, şikayət və danışıq üçün yenə də insan lazımdır. Ətraflı müqayisə: <a href="/blog-details/biznes-ucun-ai-chatbot-2026">Biznes üçün AI çatbot: sayt və WhatsApp-da süni zəka köməkçisi</a>. Dovrun hazırda canlı komanda üçün qurulub: AI cavab köməkçisi (cavab təklifləri və söhbət xülasəsi, həmişə operator təsdiqi ilə) növbəti mərhələlərdədir.</p>
<h3>Nə hazırdır, nə gəlir</h3>
<p>Dovrun platformanın icazə vermədiyi funksiyanı "var" kimi göstərmir. Hazırda işləyənlər: vahid Inbox (Messenger, Instagram, WhatsApp), Facebook və Instagram şərhləri, müştəri bazası və tarixçə, komanda, rollar, avtomatik təyinat, sürətli cavablar və daxili qeydlər. Növbəti mərhələlərdə: post planlayıcı və kontent təqvimi, satış pipeline-ı, avtomatlaşdırma və cavab müddəti nəzarəti, hesabatlar, AI köməkçi və TikTok. TikTok mesajları yalnız TikTok-un ayrıca təsdiqindən sonra əlçatan olacaq.</p>
<h3>Necə başlamaq olar</h3>
<ol>
  <li>Instagram hesabınız şəxsidirsə, onu Professional-a çevirin.</li>
  <li><a href="https://dovrun.com/" rel="noopener" target="_blank">dovrun.com</a>-da qeydiyyatdan keçin.</li>
  <li>Facebook səhifənizi, Instagram və WhatsApp hesabınızı qoşun.</li>
  <li>Komanda üzvlərini əlavə edin, rolları və təyinat qaydasını seçin.</li>
  <li>Ən çox verilən 10–15 sual üçün sürətli cavablar hazırlayın.</li>
</ol>
<p>Mesajları idarə etmək işin yarısıdır, digər yarısı müraciət gətirən kontentdir. Bunun üçün <a href="/smm-xidmeti">SMM xidmətimizə</a> və <a href="/facebook-ve-instagram-reklamlari">Facebook və Instagram reklamları</a> səhifəmizə baxa bilərsiniz.</p>

<h2>Tez-tez Verilən Suallar</h2>
<div itemscope itemtype="https://schema.org/FAQPage">
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">WhatsApp, Instagram və Facebook mesajlarını bir yerdə necə idarə etmək olar?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Omnichannel CRM vasitəsilə. Məsələn, Dovrun Messenger, Instagram Direct və WhatsApp mesajlarını, həmçinin Facebook və Instagram post şərhlərini bir paneldə toplayır, söhbətləri operatorlara təyin edir və hər müştərinin bütün kanallardakı tarixçəsini bir profildə saxlayır.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">WhatsApp CRM-ə qoşulanda telefondakı WhatsApp Business işləməyə davam edirmi?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Bəli. Meta-nın Coexistence imkanı ilə nömrə həm telefondakı WhatsApp Business tətbiqində, həm də Dovrun-da işləyir. Müştərilər eyni nömrəyə yazmağa davam edir.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Şəxsi Instagram hesabının mesajlarını panelə qoşmaq olarmı?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Xeyr. Meta-nın qaydasına görə yalnız Professional (Business və ya Creator) Instagram hesabları API ilə qoşula bilir. Hesabı Professional-a çevirmək pulsuzdur və bir neçə dəqiqə çəkir.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">24 saatlıq qayda nədir?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Meta platformalarında müştərinin son mesajından 24 saat ərzində sərbəst cavab yazmaq olur. WhatsApp-da bu müddətdən sonra yalnız Meta-nın təsdiqlədiyi şablon mesajlar göndərilir. Dovrun qalan vaxtı göstərir və qaydanı pozacaq mesajın qarşısını alır.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Bir neçə operator eyni hesaba cavab verə bilərmi?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Bəli. Söhbətlər növbə ilə və ya ən az yüklənmiş operatora avtomatik təyin olunur, operator yalnız öz müraciətlərini görür. Bir neçə WhatsApp nömrəsi qoşmaq və hər nömrəyə ayrıca komanda təyin etmək olur.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Belə sistemdən istifadə edəndə hesab bloklanırmı?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Sistem yalnız Meta-nın rəsmi API-ləri ilə işləyirsə, bloklanma riski yaranmır. Dovrun WhatsApp Cloud API və Meta-nın rəsmi API-lərindən istifadə edir, giriş açarları AES-256 ilə şifrələnir. Qeyri-rəsmi, parol və ya WhatsApp Web sessiyası ilə işləyən alətlərdən uzaq durmaq tövsiyə olunur.</p>
    </div>
  </div>
</div>

<h3>Bunları da oxuyun</h3>
<ul>
  <li><a href="/blog-details/biznes-ucun-ai-chatbot-2026">Biznes üçün AI çatbot</a></li>
  <li><a href="/blog-details/instagram-magaza-ve-sayt-2026">Instagram mağazası varkən sayt lazımdırmı?</a></li>
  <li><a href="/blog-details/instagram-facebook-reklami-qiymeti-2027">Instagram və Facebook reklamı qiyməti</a></li>
  <li><a href="/blog-details/smm-xidmeti-qiymeti-2026">SMM xidməti qiyməti</a></li>
  <li><a href="/blog-details/crm-erp-sistemleri-azerbaycanda-2026">CRM və ERP sistemləri</a></li>
</ul>

<h2>Nəticə</h2>
<p>Müştəri artıq hansı kanaldan yazacağını özü seçir və cavabı tez gözləyir. WhatsApp, Instagram və Facebook mesajları ayrı-ayrı telefonlarda qaldıqca söhbətlər itir, iki işçi eyni müştəriyə yazır, şərhlər cavabsız qalır. Omnichannel CRM bu kanalları bir paneldə birləşdirir: hər söhbətin sahibi var, hər müştərinin tarixçəsi bir profildədir, 24 saatlıq pəncərə və Meta qaydaları nəzarətdədir. Seçim edərkən əsas meyar rəsmi API, komanda qaydaları və məlumat təhlükəsizliyidir.</p>
<p><strong>Mesajları bir paneldə idarə etməyə hazırsınız? <a href="/mehsullar/dovrun">Dovrun</a> ilə tanış olun</strong> və ya birbaşa <a href="https://dovrun.com/" rel="noopener" target="_blank">dovrun.com</a>-da qeydiyyatdan keçin. Sualınız varsa, <a href="/elaqe">bizimlə əlaqə saxlayın</a>.</p>
<p><small><em>Bu yazı ümumi məlumat xarakteri daşıyır. Dovrun imkanları dekabr 2026 vəziyyətinə görə dovrun.com əsasında təsvir olunub; Meta qaydaları dəyişə bilər.</em></small></p>
HTML;

        $textEn = <<<'HTML'
<p>In the morning a customer asks in Instagram Direct, "Do you have it in black?" At noon the same customer writes on WhatsApp, "When will my order arrive?" In the evening a comment under your Facebook post, "How much is it?", goes unanswered. Messages are scattered across three apps, sometimes across several phones. When the shift changes the history is lost, two employees reply to the same customer, and some customers get no reply at all. That unanswered message is exactly where sales disappear.</p>
<p>This article is for businesses that want to manage customer messages in one inbox in 2027: online stores, clinics, beauty salons, course centres and agencies running pages for several clients. We explain what an omnichannel CRM is, which Meta rules you need to know to run a WhatsApp CRM and manage Instagram messages, how teamwork is organised and what to look for when choosing a system. As an example we use <a href="/mehsullar/dovrun">Dovrun</a>, the omnichannel CRM built by RS Code.</p>

<h3>Quick answer</h3>
<table>
  <thead>
    <tr><th>Question</th><th>Answer</th></tr>
  </thead>
  <tbody>
    <tr><td>What is an omnichannel CRM?</td><td>A system that collects WhatsApp, Instagram Direct and Facebook Messenger messages and post comments in one inbox, where the whole team replies together</td></tr>
    <tr><td>Will I lose the WhatsApp Business number on my phone?</td><td>No. With Meta's Coexistence feature the number works both on the phone and in the inbox</td></tr>
    <tr><td>Can a personal Instagram account be connected?</td><td>No, only a Professional (Business or Creator) account; switching is free</td></tr>
    <tr><td>Can I message a customer after 24 hours?</td><td>On WhatsApp, only with a template message approved by Meta</td></tr>
    <tr><td>How do I avoid account bans?</td><td>Make sure the system uses only Meta's official APIs</td></tr>
    <tr><td>Who needs it?</td><td>Businesses that receive dozens of messages a day and have more than one person replying</td></tr>
  </tbody>
</table>

<h2>1. What a Business Loses When Messages Are Scattered, and What an Omnichannel CRM Is</h2>
<p>A small business usually starts like this: one phone, one WhatsApp Business account, one Instagram account. While messages are few, the owner answers all of them. Problems start when ads kick in and a second and third employee join:</p>
<ul>
  <li><strong>The phone gets passed around.</strong> When the shift changes, the answer to "what did we discuss with this customer?" lives only in the phone's memory.</li>
  <li><strong>Two people reply to the same customer.</strong> One quotes a price, the other quotes a different one. The customer is confused and trust drops.</li>
  <li><strong>Some messages are never answered.</strong> Everyone assumes someone else will reply.</li>
  <li><strong>Comments are forgotten.</strong> A "How much is it?" question under a post is visible to other followers too. Left unanswered, it costs both a sale and your reputation.</li>
  <li><strong>The customer's history is fragmented.</strong> The person who wrote on Instagram and later on WhatsApp is the same person, but nobody knows it.</li>
  <li><strong>There is no oversight.</strong> The owner cannot see who replied to what, and when.</li>
</ul>
<p>An <strong>omnichannel CRM</strong> solves these problems in one place: whichever channel the customer uses, the message lands in a single list, is linked to the customer's profile and is assigned to a specific employee. "Omnichannel" means "all channels". It is not just several apps open on one screen: conversations, comments, customer data and team rules are combined in one system.</p>
<p>In many businesses the word CRM gets confused with a sales funnel or an ERP. We have a separate article on the difference: <a href="/blog-details/crm-erp-systems-azerbaijan-2026">CRM and ERP systems: which one does your business need?</a> This article is specifically about managing messaging channels.</p>
<table>
  <thead>
    <tr><th>Criterion</th><th>Separate apps on a phone</th><th>Omnichannel CRM</th></tr>
  </thead>
  <tbody>
    <tr><td>Where are the messages?</td><td>WhatsApp, Instagram and Messenger separately</td><td>In one list, filterable by channel</td></tr>
    <tr><td>Who replies?</td><td>Whoever is holding the phone</td><td>The conversation is assigned to a specific agent</td></tr>
    <tr><td>Customer history</td><td>Separate in each app</td><td>All channels in one profile</td></tr>
    <tr><td>Post comments</td><td>Lost among notifications</td><td>In a separate list, with statuses</td></tr>
    <tr><td>Internal discussion</td><td>In a separate chat, without context</td><td>Internal notes inside the conversation, hidden from the customer</td></tr>
    <tr><td>Oversight</td><td>None</td><td>Who replied to what is visible in the history</td></tr>
  </tbody>
</table>

<h2>2. WhatsApp, Instagram and Facebook: the Meta Rules You Need to Know</h2>
<p>All three channels belong to Meta, and Meta has its own rules for business messaging. Whichever system you choose, these rules stay the same. Knowing them in advance helps you set the right expectations and avoid putting your accounts at risk.</p>
<h3>Official API and the risk of bans</h3>
<p>There are unofficial tools on the market that hijack the phone's WhatsApp Web session or log in to Instagram with your password. They look cheap, but they put your number or account at risk of being banned. A reliable omnichannel CRM works only through Meta's official APIs. Dovrun uses the official WhatsApp Cloud API for WhatsApp and Meta's official APIs for Instagram and Facebook, so your accounts are not exposed to the risk of bans.</p>
<h3>Instagram: Professional accounts only</h3>
<p>Under Meta's rules only Professional (Business or Creator) Instagram accounts can be connected through the API. If you have a personal account, switching it to Professional is free and takes a few minutes.</p>
<h3>The 24-hour reply window</h3>
<p>On Meta platforms you can reply freely within 24 hours of the customer's last message. On WhatsApp, after this window closes, only template messages approved by Meta can be sent. On Messenger and Instagram, messaging after 24 hours is possible only in cases Meta permits. Starting a conversation from the business side is also only possible on WhatsApp, with a template message.</p>
<p>The practical conclusion is simple: <strong>reply speed is money</strong>. If a customer wrote in the evening and you reply the next evening, the window has already closed. Dovrun shows the remaining time in every conversation and blocks messages that would break the rule. When the window is closed, on WhatsApp you can send a template approved by Meta with variables (for example, the customer's name).</p>
<h3>The number on your phone: Coexistence</h3>
<p>The most common question is: "If I move to an inbox, won't I be able to use WhatsApp Business on my phone?" With Meta's Coexistence feature the number works in parallel both in the WhatsApp Business app on your phone and in Dovrun. Customers keep writing to the same number, and you can also connect a new number if you wish.</p>
<h3>Private replies to commenters</h3>
<p>You can send a private message to a customer in response to a post comment, but this is limited by Meta's rules: in Dovrun it can be sent to the same commenter once every 7 days. After the private message, the conversation moves to the inbox and continues like a normal chat.</p>

<h2>3. How the Team Works: Assignment, Roles and Quick Replies</h2>
<p>The main value of an omnichannel CRM is not seeing everything on one screen, but letting the team work without chaos. Here is what a working day looks like in Dovrun:</p>
<ol>
  <li><strong>09:12.</strong> A "Do you have it in black?" question arrives in Instagram Direct. The conversation is assigned to Leyla in rotation, so no other agent writes to the same customer.</li>
  <li><strong>09:14.</strong> Leyla types <code>/price</code>, and a saved reply is filled in automatically with the customer's name.</li>
  <li><strong>11:40.</strong> The same customer writes on WhatsApp. The whole history is in their profile, Leyla sees the earlier conversation and chooses the reply channel.</li>
  <li><strong>18:00.</strong> The "Unanswered" list is empty. Who replied to what is visible in the history.</li>
</ol>
<h3>Auto-assignment</h3>
<p>A new conversation is automatically assigned either in rotation or to the least busy agent. If you have several WhatsApp numbers (for example, "Sales" and "Support"), each number gets its own team. Teams and departments are set up separately.</p>
<h3>Roles and permissions</h3>
<p>Dovrun has 8 ready-made roles, you can also create your own, and permissions are granted individually. An agent only sees their own conversations. This matters for both privacy and focus: a new employee sees only the conversations assigned to them, not the whole customer base.</p>
<h3>Quick replies and internal notes</h3>
<p>Saved replies for frequent questions (price, delivery, opening hours, address) are called up with a short name and filled in with variables such as the customer's name. Inside a conversation you can write an internal note and mention a colleague with <code>@name</code>, for example: "@Rauf, is the courier going out today?". The customer does not see this note.</p>
<h3>The agent's screen</h3>
<p>Conversations on the left, the chat in the middle, customer details on the right. The list can be filtered by "mine", "unassigned", "unread", status, channel, team and tag. Text, image, video, voice, file and location messages are supported, you can reply to a specific message and see read and delivered statuses. If a message fails to send, the reason is shown and there is a "retry" button. For agents handling hundreds of conversations a day there are keyboard shortcuts too: J/K to move between conversations, A to assign to yourself, E to mark as resolved, Ctrl+Enter to send.</p>

<h2>4. Comments and Customer Profiles: Don't Let a Single Request Slip</h2>
<h3>Post comments in a separate list</h3>
<p>On Instagram and Facebook a large share of sales starts in the comments. In Dovrun, Facebook page and Instagram post comments go into a separate list, split into "unanswered", "answered", "resolved" and "spam". You can reply publicly, hide a comment, delete it when the platform allows, and send a private message to the commenter. Comments can be filtered by post, assigned to an agent and given internal notes. The commenter is automatically added to the customer base.</p>
<p>Example: under a "New winter collection" post, a comment arrives: "How much is the coat in the photo?" The agent replies publicly ("89 AZN, sizes S–XL"), then sends the customer a private message. The conversation moves to the inbox, and the order is completed there.</p>
<h3>A single history for every customer</h3>
<p>The customer profile stores phone, email, social accounts, company and responsible employee, tags and notes. Messages, comments, assignments and status changes appear on one timeline. For the same phone number or email the system suggests a duplicate: if the person who wrote on Instagram and the person who wrote on WhatsApp are the same, the profiles can be merged. If a merge was a mistake, it can be undone and the profiles split again.</p>
<p>This history is especially valuable for repeat sales: when a customer writes a month later, the agent immediately sees what they bought before, what they asked and which tag they have.</p>
<h3>Data protection</h3>
<p>Customer conversations are sensitive data. In Dovrun, social media access tokens are encrypted on the server with AES-256 and never sent to the browser, and logs are masked. There is two-factor login, which can be made mandatory for admins. The audit log records logins, changes and account connections: who changed what, and when. The moment you disconnect an account its access tokens are deleted, and data deletion complies with Meta's requirements.</p>

<h2>5. Who Needs It and How to Choose</h2>
<p>An omnichannel CRM is not for every business. If you get a few messages a day and answer them all yourself, WhatsApp Business on your phone may be enough. In the following cases, however, a unified inbox makes a real difference:</p>
<table>
  <thead>
    <tr><th>Business</th><th>Typical situation</th><th>What the inbox gives you</th></tr>
  </thead>
  <tbody>
    <tr><td>Online store</td><td>Orders via Instagram, delivery questions via WhatsApp</td><td>All in one customer profile</td></tr>
    <tr><td>Clinic and salon</td><td>Booking requests arrive all day</td><td>Requests are not lost, every patient's conversation is kept</td></tr>
    <tr><td>Course and training centre</td><td>Questions about enrolment, prices and schedules</td><td>Questions are shared among agents</td></tr>
    <tr><td>Advertising agency</td><td>Pages of several clients</td><td>In one inbox with separate teams</td></tr>
  </tbody>
</table>
<p>If you sell on Instagram and are thinking about a website, this article will also help: <a href="/blog-details/instagram-shop-vs-website-2026">Do you need a website if you sell on Instagram?</a> If message volume grows after ads, see this to plan your budget properly: <a href="/blog-details/instagram-facebook-ads-cost-azerbaijan-2027">Instagram and Facebook ads cost</a>.</p>
<h3>Checklist for choosing</h3>
<ul>
  <li>Does the system work only through Meta's official APIs?</li>
  <li>Are WhatsApp, Instagram Direct and Messenger in one list?</li>
  <li>Can it work in parallel with the WhatsApp Business number on your phone (Coexistence)?</li>
  <li>Can you connect several WhatsApp numbers and assign a separate team to each?</li>
  <li>Are Facebook and Instagram post comments in the inbox too?</li>
  <li>Are there auto-assignment, roles and an "agents only see their own conversations" rule?</li>
  <li>Is the 24-hour window shown, and are WhatsApp templates supported?</li>
  <li>Can customer profiles be merged?</li>
  <li>Are there two-factor login, encrypted tokens and an audit log?</li>
  <li>Is the interface available in Azerbaijani, and is there local support?</li>
</ul>
<h3>Chatbot or live agents?</h3>
<p>Many businesses want to handle message volume with AI. A chatbot can answer typical questions even at night, but complex orders, complaints and negotiations still need a human. For a detailed comparison: <a href="/blog-details/ai-chatbot-for-business-2026">AI chatbot for business: an AI assistant on your website and WhatsApp</a>. Dovrun is currently built for live teams: an AI reply assistant (reply suggestions and conversation summaries, always with agent approval) is in the next stages.</p>
<h3>What is ready and what is coming</h3>
<p>Dovrun does not present a feature the platform does not allow as "available". Working today: the unified inbox (Messenger, Instagram, WhatsApp), Facebook and Instagram comments, customer base and history, teams, roles, auto-assignment, quick replies and internal notes. In the next stages: a post planner and content calendar, a sales pipeline, automation and reply-time control, reports, an AI assistant and TikTok. TikTok messages will become available only after separate approval from TikTok.</p>
<h3>How to get started</h3>
<ol>
  <li>If your Instagram account is personal, switch it to Professional.</li>
  <li>Sign up at <a href="https://dovrun.com/" rel="noopener" target="_blank">dovrun.com</a>.</li>
  <li>Connect your Facebook page, Instagram and WhatsApp accounts.</li>
  <li>Add your team members and choose roles and the assignment rule.</li>
  <li>Prepare quick replies for the 10–15 most frequent questions.</li>
</ol>
<p>Managing messages is half the job; the other half is content that brings in enquiries. For that, take a look at our <a href="/smm-services">SMM services</a> and our <a href="/facebook-instagram-ads">Facebook and Instagram ads</a> page.</p>

<h2>Frequently Asked Questions</h2>
<div itemscope itemtype="https://schema.org/FAQPage">
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">How can I manage WhatsApp, Instagram and Facebook messages in one place?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">With an omnichannel CRM. For example, Dovrun collects Messenger, Instagram Direct and WhatsApp messages, as well as Facebook and Instagram post comments, in one inbox, assigns conversations to agents and keeps every customer's history across all channels in a single profile.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Does WhatsApp Business on my phone keep working after I connect a WhatsApp CRM?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Yes. With Meta's Coexistence feature the number works both in the WhatsApp Business app on your phone and in Dovrun. Customers keep writing to the same number.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Can I connect the messages of a personal Instagram account?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">No. Under Meta's rules only Professional (Business or Creator) Instagram accounts can be connected through the API. Switching to a Professional account is free and takes a few minutes.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">What is the 24-hour rule?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">On Meta platforms you can reply freely within 24 hours of the customer's last message. After that, WhatsApp only allows template messages approved by Meta. Dovrun shows the remaining time and blocks messages that would break the rule.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Can several agents reply from the same account?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Yes. Conversations are assigned automatically in rotation or to the least busy agent, and each agent only sees their own conversations. You can connect several WhatsApp numbers and assign a separate team to each.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Will my account be banned if I use such a system?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">If the system works only through Meta's official APIs, there is no risk of bans. Dovrun uses the WhatsApp Cloud API and Meta's official APIs, and access tokens are encrypted with AES-256. It is best to stay away from unofficial tools that work with your password or a WhatsApp Web session.</p>
    </div>
  </div>
</div>

<h3>Read also</h3>
<ul>
  <li><a href="/blog-details/ai-chatbot-for-business-2026">AI Chatbot for Business</a></li>
  <li><a href="/blog-details/instagram-shop-vs-website-2026">Do You Need a Website If You Sell on Instagram?</a></li>
  <li><a href="/blog-details/instagram-facebook-ads-cost-azerbaijan-2027">Instagram and Facebook Ads Cost</a></li>
  <li><a href="/blog-details/smm-services-cost-azerbaijan-2026">SMM Services Cost</a></li>
  <li><a href="/blog-details/crm-erp-systems-azerbaijan-2026">CRM and ERP Systems</a></li>
</ul>

<h2>Conclusion</h2>
<p>Customers now choose for themselves which channel to write on, and they expect a quick reply. As long as WhatsApp, Instagram and Facebook messages stay on separate phones, conversations get lost, two employees write to the same customer and comments go unanswered. An omnichannel CRM brings these channels together in one inbox: every conversation has an owner, every customer's history is in one profile, and the 24-hour window and Meta's rules are under control. When choosing, the key criteria are the official API, team rules and data security.</p>
<p><strong>Ready to manage your messages in one inbox? Take a look at <a href="/mehsullar/dovrun">Dovrun</a></strong> or sign up directly at <a href="https://dovrun.com/" rel="noopener" target="_blank">dovrun.com</a>. If you have questions, <a href="/contact">get in touch with us</a>.</p>
<p><small><em>This article is for general information purposes. Dovrun features are described based on dovrun.com as of December 2026; Meta's rules may change.</em></small></p>
HTML;

        $textRu = <<<'HTML'
<p>Утром в Instagram Direct приходит вопрос «Есть в чёрном цвете?», днём тот же клиент пишет в WhatsApp «Когда приедет мой заказ?», а вечером комментарий «Сколько стоит?» под постом в Facebook остаётся без ответа. Сообщения разбросаны по трём приложениям, а иногда и по нескольким телефонам. При смене оператора история теряется, два сотрудника отвечают одному и тому же клиенту, а кому-то не отвечает никто. Именно в этом неотвеченном сообщении и теряются продажи.</p>
<p>Эта статья для бизнеса, который в 2027 году хочет управлять сообщениями клиентов в одной панели: интернет-магазинов, клиник, салонов красоты, учебных центров и агентств, ведущих страницы нескольких клиентов. Разбираем, что такое омниканальная CRM, какие правила Meta нужно знать, чтобы вести WhatsApp CRM и управлять сообщениями Instagram, как организовать работу команды и на что смотреть при выборе системы. В качестве примера используем <a href="/mehsullar/dovrun">Dovrun</a> — омниканальную CRM, разработанную RS Code.</p>

<h3>Коротко</h3>
<table>
  <thead>
    <tr><th>Вопрос</th><th>Ответ</th></tr>
  </thead>
  <tbody>
    <tr><td>Что такое омниканальная CRM?</td><td>Система, которая собирает сообщения WhatsApp, Instagram Direct, Facebook Messenger и комментарии к постам в одной панели, где отвечает вся команда</td></tr>
    <tr><td>Пропадёт ли номер WhatsApp Business на телефоне?</td><td>Нет. Благодаря функции Meta Coexistence номер работает и на телефоне, и в панели</td></tr>
    <tr><td>Подключается ли личный аккаунт Instagram?</td><td>Нет, только профессиональный (Business или Creator); перевод бесплатный</td></tr>
    <tr><td>Можно ли написать клиенту через 24 часа?</td><td>В WhatsApp — только шаблонным сообщением, одобренным Meta</td></tr>
    <tr><td>Как не получить блокировку аккаунта?</td><td>Убедиться, что система использует только официальные API Meta</td></tr>
    <tr><td>Кому это нужно?</td><td>Бизнесу, который получает десятки сообщений в день и где отвечает больше одного сотрудника</td></tr>
  </tbody>
</table>

<h2>1. Что теряет бизнес, когда сообщения разбросаны, и что такое омниканальная CRM</h2>
<p>Малый бизнес обычно начинается так: один телефон, один WhatsApp Business, один аккаунт Instagram. Пока сообщений мало, владелец отвечает на все сам. Проблемы начинаются, когда запускается реклама и приходят второй и третий сотрудники:</p>
<ul>
  <li><strong>Телефон переходит из рук в руки.</strong> При смене ответ на вопрос «о чём мы говорили с этим клиентом?» хранится только в памяти телефона.</li>
  <li><strong>Одному клиенту пишут двое.</strong> Один называет одну цену, другой — другую. Клиент путается, доверие падает.</li>
  <li><strong>Часть сообщений остаётся без ответа.</strong> Каждый думает, что ответит кто-то другой.</li>
  <li><strong>Комментарии забываются.</strong> Вопрос «Сколько стоит?» под постом видят и другие подписчики. Без ответа теряются и продажа, и репутация.</li>
  <li><strong>История клиента разорвана.</strong> Тот, кто писал в Instagram, а потом в WhatsApp, — один и тот же человек, но об этом никто не знает.</li>
  <li><strong>Нет контроля.</strong> Владелец не видит, кто, на что и когда ответил.</li>
</ul>
<p><strong>Омниканальная CRM</strong> решает эти проблемы в одном месте: из какого бы канала ни написал клиент, сообщение попадает в единый список, привязывается к профилю клиента и назначается конкретному сотруднику. «Омниканальный» означает «все каналы». Это не просто несколько приложений, открытых на одном экране: переписка, комментарии, данные клиентов и правила команды объединены в одной системе.</p>
<p>Во многих компаниях слово CRM путают с воронкой продаж или ERP. О разнице у нас есть отдельная статья: <a href="/blog-details/crm-erp-sistemy-azerbajdzan-2026">CRM и ERP системы: что нужно вашему бизнесу?</a> Здесь же речь идёт именно об управлении каналами переписки.</p>
<table>
  <thead>
    <tr><th>Критерий</th><th>Отдельные приложения на телефоне</th><th>Омниканальная CRM</th></tr>
  </thead>
  <tbody>
    <tr><td>Где сообщения?</td><td>WhatsApp, Instagram и Messenger по отдельности</td><td>В одном списке, с фильтром по каналу</td></tr>
    <tr><td>Кто отвечает?</td><td>Тот, у кого в руках телефон</td><td>Диалог назначается конкретному оператору</td></tr>
    <tr><td>История клиента</td><td>Отдельно в каждом приложении</td><td>Все каналы в одном профиле</td></tr>
    <tr><td>Комментарии к постам</td><td>Теряются среди уведомлений</td><td>В отдельном списке, со статусами</td></tr>
    <tr><td>Внутреннее обсуждение</td><td>В отдельном чате, без контекста</td><td>Внутренняя заметка в диалоге, клиент её не видит</td></tr>
    <tr><td>Контроль</td><td>Отсутствует</td><td>Кто на что ответил — видно в истории</td></tr>
  </tbody>
</table>

<h2>2. WhatsApp, Instagram и Facebook: правила Meta, которые нужно знать</h2>
<p>Все три канала принадлежат Meta, и у Meta есть свои правила для бизнес-переписки. Какую бы систему вы ни выбрали, эти правила не меняются. Если знать их заранее, проще правильно настроить ожидания и не подвергать аккаунты риску.</p>
<h3>Официальный API и риск блокировки</h3>
<p>На рынке есть неофициальные инструменты, которые «перехватывают» сессию WhatsApp Web с телефона или входят в Instagram по паролю. Они кажутся дешёвыми, но создают риск блокировки номера или аккаунта. Надёжная омниканальная CRM работает только через официальные API Meta. Dovrun использует официальный WhatsApp Cloud API для WhatsApp и официальные API Meta для Instagram и Facebook, поэтому аккаунты не подвергаются риску блокировки.</p>
<h3>Instagram: только профессиональный аккаунт</h3>
<p>По правилам Meta через API подключаются только профессиональные (Business или Creator) аккаунты Instagram. Если у вас личный аккаунт, перевод в профессиональный бесплатный и занимает несколько минут.</p>
<h3>24-часовое окно для ответа</h3>
<p>На платформах Meta свободно отвечать можно в течение 24 часов после последнего сообщения клиента. В WhatsApp после этого срока разрешены только шаблонные сообщения, одобренные Meta. В Messenger и Instagram писать после 24 часов можно только в случаях, которые допускает Meta. Начать диалог со стороны бизнеса тоже можно только в WhatsApp и только шаблоном.</p>
<p>Практический вывод простой: <strong>скорость ответа — это деньги</strong>. Если клиент написал вечером, а вы отвечаете на следующий вечер, окно уже закрыто. Dovrun показывает оставшееся время в каждом диалоге и не даёт отправить сообщение с нарушением правила. Если окно закрыто, в WhatsApp можно отправить одобренный Meta шаблон с переменными (например, имя клиента).</p>
<h3>Номер на телефоне: Coexistence</h3>
<p>Самый частый вопрос: «Если перейду в панель, не смогу пользоваться WhatsApp Business на телефоне?» Благодаря функции Meta Coexistence номер параллельно работает и в приложении WhatsApp Business на телефоне, и в Dovrun. Клиенты продолжают писать на тот же номер, а при желании можно подключить и новый номер.</p>
<h3>Личное сообщение автору комментария</h3>
<p>В ответ на комментарий к посту можно отправить клиенту личное сообщение, но это ограничено правилами Meta: в Dovrun оно отправляется одному и тому же автору комментария не чаще одного раза в 7 дней. После личного сообщения диалог переходит в inbox и продолжается как обычная переписка.</p>

<h2>3. Как работает команда: назначение, роли и быстрые ответы</h2>
<p>Главная ценность омниканальной CRM не в том, чтобы видеть всё на одном экране, а в том, чтобы команда работала без хаоса. Вот как выглядит рабочий день в Dovrun:</p>
<ol>
  <li><strong>09:12.</strong> В Instagram Direct приходит вопрос «Есть в чёрном цвете?». Диалог по очереди назначается Лейле, и другой оператор этому клиенту не пишет.</li>
  <li><strong>09:14.</strong> Лейла набирает <code>/cena</code>, и готовый ответ автоматически заполняется именем клиента.</li>
  <li><strong>11:40.</strong> Тот же клиент пишет в WhatsApp. Вся история — в его профиле: Лейла видит прошлую переписку и выбирает канал для ответа.</li>
  <li><strong>18:00.</strong> Список «Без ответа» пуст. Кто на что ответил — видно в истории.</li>
</ol>
<h3>Автоназначение</h3>
<p>Новый диалог автоматически назначается по очереди или наименее загруженному оператору. Если у вас несколько номеров WhatsApp (например, «Продажи» и «Поддержка»), за каждым номером закрепляется своя команда. Команды и отделы настраиваются отдельно.</p>
<h3>Роли и права</h3>
<p>В Dovrun есть 8 готовых ролей, можно создавать и свои, права выдаются по отдельности. Оператор видит только свои обращения. Это важно и для конфиденциальности, и для концентрации: новый сотрудник видит не всю клиентскую базу, а только назначенные ему диалоги.</p>
<h3>Быстрые ответы и внутренние заметки</h3>
<p>Готовые ответы на частые вопросы (цена, доставка, часы работы, адрес) вызываются по короткому имени и заполняются переменными, например именем клиента. Внутри диалога можно оставить внутреннюю заметку и упомянуть коллегу через <code>@имя</code>, например: «@Rauf, курьер сегодня выезжает?». Клиент эту заметку не видит.</p>
<h3>Экран оператора</h3>
<p>Слева обращения, в центре переписка, справа данные клиента. Список фильтруется по «мои», «без назначения», «непрочитанные», статусу, каналу, команде и тегу. Поддерживаются текст, фото, видео, голосовые, файлы и геолокация; можно ответить на конкретное сообщение и видеть статусы «прочитано» и «доставлено». Если сообщение не отправилось, показывается причина и есть кнопка «повторить». Для операторов, которые ведут сотни диалогов в день, есть горячие клавиши: J/K — переход между диалогами, A — назначить на себя, E — отметить решённым, Ctrl+Enter — отправить.</p>

<h2>4. Комментарии и профиль клиента: чтобы ни одно обращение не потерялось</h2>
<h3>Комментарии к постам в отдельном списке</h3>
<p>В Instagram и Facebook значительная часть продаж начинается с комментариев. В Dovrun комментарии к странице Facebook и постам Instagram попадают в отдельный список и делятся на «без ответа», «отвечено», «решено» и «спам». Можно ответить публично, скрыть комментарий, удалить его, если позволяет платформа, и отправить автору личное сообщение. Комментарии фильтруются по посту, назначаются оператору, к ним добавляются внутренние заметки. Автор комментария автоматически попадает в клиентскую базу.</p>
<p>Пример: под постом «Новая зимняя коллекция» появляется комментарий «Сколько стоит пальто на фото?». Оператор отвечает публично («89 AZN, размеры S–XL»), затем отправляет клиенту личное сообщение. Диалог переходит в inbox, и заказ оформляется там.</p>
<h3>Единая история каждого клиента</h3>
<p>В профиле клиента хранятся телефон, e-mail, аккаунты в соцсетях, компания и ответственный сотрудник, теги и заметки. Сообщения, комментарии, назначения и смена статусов видны на одной временной шкале. Для одинакового телефона или e-mail система предлагает дубликат: если писавший в Instagram и писавший в WhatsApp — один человек, профили можно объединить. Если объединение было ошибочным, его можно отменить и снова разделить профили.</p>
<p>Эта история особенно ценна для повторных продаж: когда клиент пишет через месяц, оператор сразу видит, что он покупал раньше, какие вопросы задавал и каким тегом отмечен.</p>
<h3>Защита данных</h3>
<p>Переписка с клиентами — чувствительные данные. В Dovrun ключи доступа к соцсетям шифруются на сервере по AES-256 и не передаются в браузер, логи маскируются. Есть двухфакторный вход, который можно сделать обязательным для администраторов. Журнал аудита фиксирует входы, изменения и подключения аккаунтов: кто, когда и что изменил. В момент отключения аккаунта ключи доступа удаляются, а удаление данных соответствует требованиям Meta.</p>

<h2>5. Кому это нужно и как выбрать</h2>
<p>Омниканальная CRM нужна не каждому бизнесу. Если вы получаете несколько сообщений в день и отвечаете на все сами, WhatsApp Business на телефоне может быть достаточно. А вот в этих случаях единая панель даёт реальную разницу:</p>
<table>
  <thead>
    <tr><th>Бизнес</th><th>Типичная ситуация</th><th>Что даёт панель</th></tr>
  </thead>
  <tbody>
    <tr><td>Интернет-магазин</td><td>Заказ из Instagram, вопрос о доставке в WhatsApp</td><td>Всё в одном профиле клиента</td></tr>
    <tr><td>Клиника и салон</td><td>Запросы на запись приходят весь день</td><td>Запросы не теряются, переписка каждого пациента сохраняется</td></tr>
    <tr><td>Курсы и учебный центр</td><td>Вопросы о записи, ценах и расписании</td><td>Вопросы распределяются между операторами</td></tr>
    <tr><td>Рекламное агентство</td><td>Страницы нескольких клиентов</td><td>В одной панели с отдельными командами</td></tr>
  </tbody>
</table>
<p>Если вы продаёте в Instagram и думаете о сайте, будет полезна и эта статья: <a href="/blog-details/instagram-magazin-ili-sajt-2026">Нужен ли сайт, если вы продаёте в Instagram?</a> Если после запуска рекламы поток сообщений растёт, посмотрите, как правильно планировать бюджет: <a href="/blog-details/stoimost-reklamy-instagram-facebook-azerbaydzhan-2027">Стоимость рекламы в Instagram и Facebook</a>.</p>
<h3>Чек-лист для выбора</h3>
<ul>
  <li>Работает ли система только через официальные API Meta?</li>
  <li>Находятся ли WhatsApp, Instagram Direct и Messenger в одном списке?</li>
  <li>Возможна ли параллельная работа с номером WhatsApp Business на телефоне (Coexistence)?</li>
  <li>Можно ли подключить несколько номеров WhatsApp и закрепить за каждым отдельную команду?</li>
  <li>Есть ли в панели комментарии к постам Facebook и Instagram?</li>
  <li>Есть ли автоназначение, роли и правило «оператор видит только свои диалоги»?</li>
  <li>Показывается ли 24-часовое окно и поддерживаются ли шаблоны WhatsApp?</li>
  <li>Можно ли объединять профили клиентов?</li>
  <li>Есть ли двухфакторный вход, шифрование ключей и журнал аудита?</li>
  <li>Есть ли интерфейс на азербайджанском языке и местная поддержка?</li>
</ul>
<h3>Чат-бот или живой оператор?</h3>
<p>Многие компании хотят справиться с потоком сообщений с помощью искусственного интеллекта. Чат-бот может отвечать на типичные вопросы даже ночью, но для сложных заказов, жалоб и переговоров всё равно нужен человек. Подробное сравнение: <a href="/blog-details/ii-chat-bot-dlya-biznesa-2026">AI чат-бот для бизнеса: ИИ-помощник на сайте и в WhatsApp</a>. Dovrun сейчас создан для живой команды: AI-помощник для ответов (подсказки ответов и краткое содержание диалога, всегда с подтверждением оператора) — в следующих этапах.</p>
<h3>Что готово и что впереди</h3>
<p>Dovrun не показывает как «доступную» функцию, которую не разрешает платформа. Сейчас работают: единый inbox (Messenger, Instagram, WhatsApp), комментарии Facebook и Instagram, клиентская база и история, команды, роли, автоназначение, быстрые ответы и внутренние заметки. В следующих этапах: планировщик постов и контент-календарь, воронка продаж, автоматизация и контроль времени ответа, отчёты, AI-помощник и TikTok. Сообщения TikTok станут доступны только после отдельного одобрения TikTok.</p>
<h3>Как начать</h3>
<ol>
  <li>Если ваш аккаунт Instagram личный, переведите его в профессиональный.</li>
  <li>Зарегистрируйтесь на <a href="https://dovrun.com/" rel="noopener" target="_blank">dovrun.com</a>.</li>
  <li>Подключите страницу Facebook, аккаунты Instagram и WhatsApp.</li>
  <li>Добавьте сотрудников, выберите роли и правило назначения.</li>
  <li>Подготовьте быстрые ответы на 10–15 самых частых вопросов.</li>
</ol>
<p>Управление сообщениями — половина дела, вторая половина — контент, который приносит обращения. Для этого посмотрите наши <a href="/smm-uslugi">SMM-услуги</a> и страницу <a href="/reklama-facebook-instagram">рекламы в Facebook и Instagram</a>.</p>

<h2>Часто задаваемые вопросы</h2>
<div itemscope itemtype="https://schema.org/FAQPage">
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Как управлять сообщениями WhatsApp, Instagram и Facebook в одном месте?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">С помощью омниканальной CRM. Например, Dovrun собирает сообщения Messenger, Instagram Direct и WhatsApp, а также комментарии к постам Facebook и Instagram в одной панели, назначает диалоги операторам и хранит историю каждого клиента по всем каналам в одном профиле.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Продолжит ли работать WhatsApp Business на телефоне после подключения WhatsApp CRM?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Да. Благодаря функции Meta Coexistence номер работает и в приложении WhatsApp Business на телефоне, и в Dovrun. Клиенты продолжают писать на тот же номер.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Можно ли подключить сообщения личного аккаунта Instagram?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Нет. По правилам Meta через API подключаются только профессиональные (Business или Creator) аккаунты Instagram. Перевод в профессиональный аккаунт бесплатный и занимает несколько минут.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Что такое правило 24 часов?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">На платформах Meta свободно отвечать можно в течение 24 часов после последнего сообщения клиента. Потом в WhatsApp разрешены только шаблоны, одобренные Meta. Dovrun показывает оставшееся время и не даёт отправить сообщение с нарушением правила.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Могут ли несколько операторов отвечать с одного аккаунта?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Да. Диалоги автоматически назначаются по очереди или наименее загруженному оператору, и каждый оператор видит только свои обращения. Можно подключить несколько номеров WhatsApp и закрепить за каждым отдельную команду.</p>
    </div>
  </div>
  <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <h3 itemprop="name">Не заблокируют ли аккаунт при использовании такой системы?</h3>
    <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
      <p itemprop="text">Если система работает только через официальные API Meta, риска блокировки нет. Dovrun использует WhatsApp Cloud API и официальные API Meta, ключи доступа шифруются по AES-256. От неофициальных инструментов, работающих по паролю или через сессию WhatsApp Web, лучше держаться подальше.</p>
    </div>
  </div>
</div>

<h3>Читайте также</h3>
<ul>
  <li><a href="/blog-details/ii-chat-bot-dlya-biznesa-2026">AI чат-бот для бизнеса</a></li>
  <li><a href="/blog-details/instagram-magazin-ili-sajt-2026">Нужен ли сайт, если вы продаёте в Instagram?</a></li>
  <li><a href="/blog-details/stoimost-reklamy-instagram-facebook-azerbaydzhan-2027">Стоимость рекламы в Instagram и Facebook</a></li>
  <li><a href="/blog-details/stoimost-smm-azerbaydzhan-2026">Стоимость SMM</a></li>
  <li><a href="/blog-details/crm-erp-sistemy-azerbajdzan-2026">CRM и ERP системы</a></li>
</ul>

<h2>Итог</h2>
<p>Клиент сам выбирает, в какой канал написать, и ждёт быстрого ответа. Пока сообщения WhatsApp, Instagram и Facebook остаются на разных телефонах, диалоги теряются, два сотрудника пишут одному клиенту, а комментарии остаются без ответа. Омниканальная CRM объединяет эти каналы в одной панели: у каждого диалога есть ответственный, история каждого клиента — в одном профиле, а 24-часовое окно и правила Meta под контролем. Главные критерии выбора — официальный API, правила работы команды и безопасность данных.</p>
<p><strong>Готовы управлять сообщениями в одной панели? Познакомьтесь с <a href="/mehsullar/dovrun">Dovrun</a></strong> или сразу зарегистрируйтесь на <a href="https://dovrun.com/" rel="noopener" target="_blank">dovrun.com</a>. Если остались вопросы — <a href="/kontakty">свяжитесь с нами</a>.</p>
<p><small><em>Эта статья носит общий информационный характер. Возможности Dovrun описаны по данным dovrun.com по состоянию на декабрь 2026 года; правила Meta могут меняться.</em></small></p>
HTML;

        DB::table('blogs')->updateOrInsert(
            ['slug_az' => 'whatsapp-instagram-facebook-mesajlari-bir-panelde-2027'],
            [
                'slug_en' => 'whatsapp-instagram-facebook-messages-one-inbox-crm-2027',
                'slug_ru' => 'whatsapp-instagram-facebook-soobshcheniya-v-odnoj-paneli-2027',
                'title_az' => 'WhatsApp, Instagram və Facebook Mesajlarını Bir Paneldə İdarə Etmək: Biznes üçün Omnichannel CRM (2027)',
                'title_en' => 'Managing WhatsApp, Instagram and Facebook Messages in One Inbox: Omnichannel CRM for Business (2027)',
                'title_ru' => 'Сообщения WhatsApp, Instagram и Facebook в одной панели: омниканальная CRM для бизнеса (2027)',
                'review_az' => 'Müştəri mesajlarını bir paneldə idarə etmək: omnichannel CRM nədir, WhatsApp CRM və Instagram mesajları üçün Meta qaydaları (rəsmi API, Professional hesab, 24 saatlıq pəncərə, şablonlar, Coexistence), komanda işi, avtomatik təyinat, rollar, sürətli cavablar, post şərhləri, vahid müştəri profili, təhlükəsizlik, seçim siyahısı və Dovrun nümunəsi.',
                'review_en' => 'Managing customer messages in one inbox: what an omnichannel CRM is, Meta rules for WhatsApp CRM and Instagram DMs (official API, Professional accounts, 24-hour window, templates, Coexistence), teamwork, auto-assignment, roles, quick replies, post comments, unified customer profiles, security, a buying checklist and the Dovrun example.',
                'review_ru' => 'Как управлять сообщениями клиентов в одной панели: что такое омниканальная CRM, правила Meta для WhatsApp CRM и Instagram Direct (официальный API, профессиональный аккаунт, окно 24 часа, шаблоны, Coexistence), работа команды, автоназначение, роли, быстрые ответы, комментарии к постам, единый профиль клиента, безопасность, чек-лист выбора и пример Dovrun.',
                'date_az' => '4 Dekabr 2026',
                'date_en' => 'December 4, 2026',
                'date_ru' => '4 Декабря 2026',
                'photo' => 'cover-omnichannel-crm-az.png',
                'photo_en' => 'cover-omnichannel-crm-en.png',
                'photo_ru' => 'cover-omnichannel-crm-ru.png',
                'meta_title_az' => 'WhatsApp, Instagram, Facebook Mesajları Bir Paneldə: CRM 2027 | RS Code',
                'meta_title_en' => 'WhatsApp, Instagram & Facebook in One Inbox: CRM 2027 | RS Code',
                'meta_title_ru' => 'WhatsApp, Instagram и Facebook в одной панели: CRM 2027 | RS Code',
                'meta_description_az' => 'WhatsApp CRM və Instagram mesajlarını idarə etmək: müştəri mesajları bir paneldə, Meta qaydaları, 24 saat pəncərəsi, komanda, şərhlər və omnichannel CRM seçimi.',
                'meta_description_en' => 'WhatsApp CRM and Instagram DM management: customer messages in one inbox, Meta rules, the 24-hour window, teamwork, comments and choosing an omnichannel CRM.',
                'meta_description_ru' => 'WhatsApp CRM и управление Instagram Direct: сообщения клиентов в одной панели, правила Meta, окно 24 часа, команда, комментарии и выбор омниканальной CRM.',
                'meta_keywords_az' => 'whatsapp crm, instagram mesajlarını idarə etmək, müştəri mesajları bir paneldə, omnichannel crm, whatsapp business api, instagram direct, facebook messenger, dovrun, 2027',
                'meta_keywords_en' => 'whatsapp crm, manage instagram messages, customer messages in one inbox, omnichannel crm, whatsapp business api, instagram dm, facebook messenger, dovrun, 2027',
                'meta_keywords_ru' => 'whatsapp crm, управление сообщениями instagram, сообщения клиентов в одной панели, омниканальная crm, whatsapp business api, instagram direct, facebook messenger, dovrun, 2027',
                'text_az' => $textAz,
                'text_en' => $textEn,
                'text_ru' => $textRu,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Mövcud Dovrun abzaslarının ardına bu yazıya keçid (idempotent)
        $links = [
            'text_az' => '<p>Ətraflı bələdçi: <a href="/blog-details/whatsapp-instagram-facebook-mesajlari-bir-panelde-2027">WhatsApp, Instagram və Facebook mesajlarını bir paneldə idarə etmək</a>.</p>',
            'text_en' => '<p>Full guide: <a href="/blog-details/whatsapp-instagram-facebook-messages-one-inbox-crm-2027">Managing WhatsApp, Instagram and Facebook messages in one inbox</a>.</p>',
            'text_ru' => '<p>Подробное руководство: <a href="/blog-details/whatsapp-instagram-facebook-soobshcheniya-v-odnoj-paneli-2027">Сообщения WhatsApp, Instagram и Facebook в одной панели</a>.</p>',
        ];
        $targets = ['instagram-magaza-ve-sayt-2026', 'biznes-ucun-ai-chatbot-2026', 'smm-xidmeti-qiymeti-2026', 'instagram-facebook-reklami-qiymeti-2027'];
        foreach (DB::table('blogs')->whereIn('slug_az', $targets)->get() as $post) {
            $upd = [];
            foreach ($links as $col => $p) {
                $html = (string) $post->$col;
                if ($html === '' || str_contains($html, 'whatsapp-instagram-facebook-')) {
                    continue;
                }
                $pos = strpos($html, 'href="/mehsullar/dovrun"');
                if ($pos === false) {
                    continue;
                }
                $end = strpos($html, '</p>', $pos);
                if ($end === false) {
                    continue;
                }
                $end += 4;
                $upd[$col] = substr($html, 0, $end) . "\n" . $p . substr($html, $end);
            }
            if ($upd) {
                DB::table('blogs')->where('id', $post->id)->update($upd);
            }
        }
    }
}
