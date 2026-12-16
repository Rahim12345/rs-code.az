<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 2026-12-17 rs-code SEO bərpası (Rahim: «özün qərar ver»). Təkrar işləmək zərərsizdir.
 *
 * 1) #19, #31, #93 → xidmət səhifələrinə 301 (routes/web.php); DB sətirləri silinmir, noindex=1.
 * 2) #64, #65 — real layihə nümunəsi olmayan sahə yazıları: bütün dillər noindex (301 yoxdur, səhifə açıq qalır).
 * 3) EN/RU versiyaları GSC-də 16 ayda ≤2 göstərilmə və 0 klik olan yazılar: həmin dil noindex (blogs.noindex_langs).
 * 4) Daxili linklər köhnə slug-lardan birbaşa xidmət səhifəsinə çevrilir (updated_at toxunulmur).
 * 5) #75-ə real nümunə (BasicDemy layihəsi) əlavə olunur — yalnız bu yazıda updated_at yenilənir.
 *
 * Backup: storage/app/seo-20261217-backup.json. Geri qaytarma: restore() — bax faylın sonu.
 */
class SeoConsolidation20261217Seeder extends Seeder
{
    private const BACKUP  = 'seo-20261217-backup.json';
    private const NOINDEX = [19, 31, 93, 64, 65];
    private const NOINDEX_LANGS = [
        'en' => [34, 37, 38, 39, 40, 42, 50, 87],
        'ru' => [32, 33, 34, 37, 43, 48, 52, 61, 62, 75],
    ];
    private const LINKS = [
        'seo-xidmeti-azerbaycan-2027'                 => '/seo-xidmeti',
        'seo-services-azerbaijan-2027'                => '/seo-services',
        'seo-uslugi-azerbajdzhan-2027'                => '/seo-uslugi',
        'sayta-texniki-destek-xidmeti-2027'           => '/texniki-destek',
        'website-maintenance-support-azerbaijan-2027' => '/technical-support',
        'tekhpodderzhka-sajta-azerbajdzhan-2027'      => '/tekhnicheskaya-podderzhka',
    ];
    /** Gəncə səhifəsinə istinad edən cümlələr (#33, #38) */
    private const PHRASES = [
        ' Gəncə nümunəsində ətraflı: <a href="/blog-details/gencede-veb-sayt-hazirlanmasi-2026">Gəncədə Veb Sayt Hazırlanması</a>.' => '',
        ' More in our Ganja example: <a href="/blog-details/website-development-in-ganja-2026">Website Development in Ganja</a>.' => '',
        ' Подробнее на примере Гянджи: <a href="/blog-details/razrabotka-sajtov-v-gyandzhe-2026">Разработка сайтов в Гяндже</a>.' => '',
        'Lokal SEO nümunəsi: <a href="/blog-details/gencede-veb-sayt-hazirlanmasi-2026">Gəncədə Veb Sayt Hazırlanması</a>.' => 'Lokal SEO xidmətinə nə daxildir: <a href="/seo-xidmeti">SEO xidməti</a>.',
        'A local SEO example: <a href="/blog-details/website-development-in-ganja-2026">Website Development in Ganja</a>.' => 'What local SEO work includes: <a href="/seo-services">SEO services</a>.',
        'Пример локального SEO: <a href="/blog-details/razrabotka-sajtov-v-gyandzhe-2026">Разработка сайтов в Гяндже</a>.' => 'Что входит в локальное SEO: <a href="/seo-uslugi">SEO-услуги</a>.',
    ];
    private const BASICDEMY = [
        'az' => ['<h2>Qiymət və Müddət</h2>', '<h2>Real Nümunə: BasicDemy</h2>
<p>Bakıda fəaliyyət göstərən <a href="/project-details/basicdemy">BasicDemy tədris mərkəzi</a> üçün hazırladığımız saytda bu yazıdakı quruluş tətbiq olunub: 8 təlim istiqaməti, hər təlimin ayrıca səhifəsi (proqram, kimlər üçündür, FAQ), müəllimlər, xaricdə təhsil bölməsi və bloq. Müraciət formalarından gələn sorğular admin paneldə izlənilir, texniki tərəfdə Course, FAQPage və BlogPosting schema-sı var, sayt mərkəzin kurs idarəetmə sisteminə bağlanıb.</p>

'],
        'en' => ['<h2>Price and Timeline</h2>', '<h2>Real Example: BasicDemy</h2>
<p>The website we built for <a href="/project-details/basicdemy">BasicDemy, a training centre in Baku</a>, follows the structure described here: 8 course tracks, a dedicated page per course (curriculum, who it is for, FAQ), teachers, a study-abroad section and a blog. Leads from the application forms are tracked in the admin panel, the pages use Course, FAQPage and BlogPosting schema, and the site links to the centre\'s course management system.</p>

'],
        'ru' => ['<h2>Цена и сроки</h2>', '<h2>Реальный пример: BasicDemy</h2>
<p>Сайт, который мы сделали для <a href="/project-details/basicdemy">учебного центра BasicDemy в Баку</a>, построен по описанной здесь структуре: 8 направлений обучения, отдельная страница каждого курса (программа, для кого, FAQ), преподаватели, раздел обучения за рубежом и блог. Заявки из форм видны в админ-панели, на страницах есть схема Course, FAQPage и BlogPosting, сайт связан с системой управления курсами.</p>

'],
    ];

    public function run(): void
    {
        $cols = ['id', 'text_az', 'text_en', 'text_ru', 'noindex', 'noindex_langs', 'updated_at'];
        if (!Storage::disk('local')->exists(self::BACKUP)) {
            Storage::disk('local')->put(self::BACKUP, DB::table('blogs')->orderBy('id')->get($cols)->toJson(JSON_UNESCAPED_UNICODE));
        }

        DB::transaction(function () {
            $n = DB::table('blogs')->whereIn('id', self::NOINDEX)->where('noindex', 0)->update(['noindex' => 1]);
            $this->log("noindex (bütün dillər): {$n}");

            $n = 0;
            foreach (self::NOINDEX_LANGS as $lang => $ids) {
                foreach (DB::table('blogs')->whereIn('id', $ids)->get(['id', 'noindex_langs']) as $b) {
                    $langs = array_filter(array_map('trim', explode(',', (string) $b->noindex_langs)));
                    if (!in_array($lang, $langs, true)) {
                        $langs[] = $lang;
                        DB::table('blogs')->where('id', $b->id)->update(['noindex_langs' => implode(',', $langs)]);
                        $n++;
                    }
                }
            }
            $this->log("noindex_langs: {$n}");

            $n = 0;
            foreach (DB::table('blogs')->get(['id', 'text_az', 'text_en', 'text_ru']) as $b) {
                $upd = [];
                foreach (['az', 'en', 'ru'] as $lang) {
                    $new = $this->relink($b->{'text_' . $lang});
                    if ($new !== $b->{'text_' . $lang}) {
                        $upd['text_' . $lang] = $new;
                    }
                }
                if ($upd) {
                    DB::table('blogs')->where('id', $b->id)->update($upd);
                    $n += count($upd);
                }
            }
            $this->log("daxili linki dəyişən mətn: {$n}");

            $b = DB::table('blogs')->where('id', 75)->first();
            if ($b && !str_contains($b->text_az, '/project-details/basicdemy')) {
                $upd = [];
                foreach (self::BASICDEMY as $lang => [$before, $html]) {
                    if (substr_count($b->{'text_' . $lang}, $before) === 1) {
                        $upd['text_' . $lang] = str_replace($before, $html . $before, $b->{'text_' . $lang});
                    }
                }
                DB::table('blogs')->where('id', 75)->update($upd + ['updated_at' => now()]);
                $this->log('#75 BasicDemy nümunəsi: ' . count($upd) . ' dil');
            }
        });
    }

    private function relink(string $html): string
    {
        $html = strtr($html, self::PHRASES);
        foreach (self::LINKS as $slug => $path) {
            $re = '~(<a\b[^>]*href=")(?:https://rs-code\.az)?/blog-details/' . preg_quote($slug, '~') . '(?:#[^"]*)?("[^>]*>)(.*?)</a>~su';
            $html = preg_replace_callback($re, fn ($m) => $m[1] . $path . $m[2]
                . preg_replace('/\s(?:in\s|в\s)?2027\b/u', '', $m[3]) . '</a>', $html);
        }

        return $html;
    }

    private function log(string $msg): void
    {
        $this->command?->info($msg);
    }

    /** Geri qaytarma: php artisan tinker --execute="(new Database\Seeders\SeoConsolidation20261217Seeder)->restore();" */
    public function restore(): void
    {
        foreach (json_decode(Storage::disk('local')->get(self::BACKUP), true) as $row) {
            DB::table('blogs')->where('id', $row['id'])->update(array_diff_key($row, ['id' => 1]));
        }
    }
}
