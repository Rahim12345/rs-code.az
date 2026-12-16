<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SitemapController extends Controller
{
    public function index()
    {
        $base = rtrim(config('app.url'), '/');

        $urls = [];

        // ── Static pages ──────────────────────────────────────────────
        $statics = [
            // AZ
            ['/', 1.0, 'daily'],
            ['/haqqimizda', 0.8, 'monthly'],
            ['/elaqe', 0.7, 'monthly'],
            ['/xidmetler', 0.9, 'weekly'],
            ['/isler', 0.9, 'weekly'],
            ['/bloqlar', 0.9, 'daily'],
            ['/suallar', 0.6, 'monthly'],
            // EN
            ['/en', 1.0, 'daily'],
            ['/about', 0.8, 'monthly'],
            ['/contact', 0.7, 'monthly'],
            ['/services', 0.9, 'weekly'],
            ['/portfolio', 0.9, 'weekly'],
            ['/blogs', 0.9, 'daily'],
            ['/faq', 0.6, 'monthly'],
            // RU
            ['/ru', 1.0, 'daily'],
            ['/o-nas', 0.8, 'monthly'],
            ['/kontakty', 0.7, 'monthly'],
            ['/uslugi', 0.9, 'weekly'],
            ['/portfolio-ru', 0.9, 'weekly'],
            ['/blogi', 0.9, 'daily'],
            ['/chasto-zadavaemye-voprosy', 0.6, 'monthly'],
            // Service pages
            ['/veb-saytlarin-hazirlanmasi', 0.8, 'monthly'],
            ['/website-development', 0.8, 'monthly'],
            ['/razrabotka-sajtov', 0.8, 'monthly'],
            ['/seo-xidmeti', 0.8, 'monthly'],
            ['/seo-services', 0.8, 'monthly'],
            ['/seo-uslugi', 0.8, 'monthly'],
            ['/smm-xidmeti', 0.7, 'monthly'],
            ['/smm-services', 0.7, 'monthly'],
            ['/smm-uslugi', 0.7, 'monthly'],
            ['/google-reklamlari', 0.7, 'monthly'],
            ['/google-ads', 0.7, 'monthly'],
            ['/reklama-google', 0.7, 'monthly'],
            ['/loqo-hazirlanmasi', 0.7, 'monthly'],
            ['/logo-design', 0.7, 'monthly'],
            ['/razrabotka-logo', 0.7, 'monthly'],
            ['/facebook-ve-instagram-reklamlari', 0.7, 'monthly'],
            ['/facebook-instagram-ads', 0.7, 'monthly'],
            ['/reklama-facebook-instagram', 0.7, 'monthly'],
            ['/texniki-destek', 0.6, 'monthly'],
            ['/technical-support', 0.6, 'monthly'],
            ['/tekhnicheskaya-podderzhka', 0.6, 'monthly'],
            ['/korporativ-email', 0.6, 'monthly'],
            ['/corporate-email', 0.6, 'monthly'],
            ['/korporativnaya-pochta', 0.6, 'monthly'],
            ['/domen-nedir', 0.6, 'monthly'],
            ['/what-is-domain', 0.6, 'monthly'],
            ['/chto-takoe-domen', 0.6, 'monthly'],
            ['/ssl-sertifikati-nedir', 0.6, 'monthly'],
            ['/what-is-ssl-certificate', 0.6, 'monthly'],
            ['/chto-takoe-ssl-sertifikat', 0.6, 'monthly'],
            ['/backlink-nedir', 0.6, 'monthly'],
            ['/what-is-backlink', 0.6, 'monthly'],
            ['/chto-takoe-backlink', 0.6, 'monthly'],
            ['/mehsullar', 0.8, 'monthly'],
            ['/mehsullar/rspos', 0.8, 'monthly'],
            ['/mehsullar/kursometr', 0.8, 'monthly'],
            ['/mehsullar/dovrun', 0.8, 'monthly'],
            ['/kontent-marketinq', 0.6, 'monthly'],
            ['/content-marketing', 0.6, 'monthly'],
            ['/kontent-marketing', 0.6, 'monthly'],
        ];

        // Real lastmod: son bloq yenilənməsi (hər gün "bu gün" yazmaq Google-da etibarı azaldır)
        $staticMod = Carbon::parse(DB::table('blogs')->max('updated_at') ?? now())->toDateString();

        // lastmod yalnız bloq siyahısı ilə həqiqətən dəyişən səhifələrə; digər statik səhifələrdə saxta lastmod verilmir
        $listingPaths = ['/', '/en', '/ru', '/bloqlar', '/blogs', '/blogi'];
        // Məzmunu həqiqətən dəyişən səhifələrin real tarixi (config/seo.php)
        $pageMod = config('seo.page_lastmod', []);
        foreach ($statics as [$path, $priority, $freq]) {
            if (in_array($path, config('seo.noindex_paths', []), true)) {
                continue;
            }
            $urls[] = [
                'loc'        => $base . $path,
                'lastmod'    => in_array($path, $listingPaths, true) ? $staticMod : ($pageMod[$path] ?? null),
                'changefreq' => $freq,
                'priority'   => $priority,
            ];
        }

        // ── Blogs ─────────────────────────────────────────────────────
        $blogs = DB::table('blogs')->where('noindex', false)->orderByDesc('id')->get(['slug_az', 'slug_en', 'slug_ru', 'noindex_langs', 'updated_at']);
        foreach ($blogs as $blog) {
            $mod = Carbon::parse($blog->updated_at)->toDateString();
            // Ayrıca noindex edilmiş dil versiyaları sitemap-ə düşmür (2026-12-10, plan F)
            $skipLangs = array_filter(array_map('trim', explode(',', (string) ($blog->noindex_langs ?? ''))));
            foreach (['slug_az', 'slug_en', 'slug_ru'] as $col) {
                if (in_array(substr($col, 5), $skipLangs, true)) {
                    continue;
                }
                if ($blog->$col) {
                    $urls[] = [
                        'loc'        => $base . '/blog-details/' . $blog->$col,
                        'lastmod'    => $mod,
                        'changefreq' => 'monthly',
                        'priority'   => 0.7,
                    ];
                }
            }
        }

        // ── Projects ──────────────────────────────────────────────────
        $projects = DB::table('projects')->orderByDesc('id')->get(['slug', 'slug_az', 'slug_en', 'slug_ru', 'updated_at']);
        foreach ($projects as $p) {
            $mod  = Carbon::parse($p->updated_at)->toDateString();
            $slug = $p->slug ?: $p->slug_az ?: $p->slug_en ?: null;
            if ($slug) {
                $urls[] = [
                    'loc'        => $base . '/project-details/' . $slug,
                    'lastmod'    => $mod,
                    'changefreq' => 'monthly',
                    'priority'   => 0.8,
                ];
            }
        }

        // Dev Notes sitemap-də yoxdur: noindex (2026-12-07 SEO bərpası, Rahim təsdiqi A)

        $content = view('front.sitemap', compact('urls'))->render();

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Müvəqqəti təmizlik sitemap-i: noindex və ya 301 edilmiş URL-lər, lastmod = dəyişikliyin real tarixi.
     * Məqsəd Google-un köhnə «index» nüsxəsini tez yeniləməsidir. seo.cleanup_until tarixindən sonra özü 404 verir
     * və robots.txt-dən çıxır.
     */
    public function cleanup()
    {
        abort_unless(self::cleanupActive(), 404);

        $base = rtrim(config('app.url'), '/');
        $urls = [];
        $add  = function (string $path, string $date) use (&$urls, $base) {
            $urls[] = ['loc' => $base . $path, 'lastmod' => $date, 'changefreq' => null, 'priority' => null];
        };

        $add('/dev-notes', '2026-12-07');
        foreach (DB::table('notes')->orderBy('id')->pluck('id') as $id) {
            $add('/dev-notes/' . $id, '2026-12-07');
        }

        $dates = config('seo.cleanup_dates', []);
        foreach (DB::table('blogs')->orderBy('id')->get(['id', 'slug_az', 'slug_en', 'slug_ru', 'noindex', 'noindex_langs']) as $blog) {
            $langs = array_filter(array_map('trim', explode(',', (string) $blog->noindex_langs)));
            foreach (['az', 'en', 'ru'] as $lang) {
                $slug = $blog->{'slug_' . $lang};
                if ($slug && ($blog->noindex || in_array($lang, $langs, true))) {
                    $add('/blog-details/' . $slug, $dates[$blog->id . ':' . $lang] ?? $dates[$blog->id] ?? '2026-12-17');
                }
            }
        }

        foreach (config('seo.noindex_paths', []) as $path) {
            $add($path, '2026-12-17');
        }

        return response(view('front.sitemap', compact('urls'))->render(), 200)
            ->header('Content-Type', 'application/xml');
    }

    public static function cleanupActive(): bool
    {
        return now()->toDateString() <= (string) config('seo.cleanup_until', '');
    }
}
