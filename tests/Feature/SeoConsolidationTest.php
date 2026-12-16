<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * 2026-12-17: təmizlik sitemap-i, xidmət səhifələrinə birləşdirmə (301), statik noindex və x_sections bölmələri.
 */
class SeoConsolidationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_cleanup_sitemap_lists_only_deindexed_urls_and_expires(): void
    {
        config(['seo.cleanup_until' => now()->addDay()->toDateString()]);
        $blog = DB::table('blogs')->where('noindex', false)->whereNull('noindex_langs')->orderBy('id')->first();
        DB::table('blogs')->where('id', $blog->id)->update(['noindex_langs' => 'ru']);

        $xml = $this->get('/sitemap-cleanup.xml')->assertOk()->getContent();
        $this->assertNotFalse(simplexml_load_string($xml));
        $this->assertStringContainsString('/blog-details/' . $blog->slug_ru . '<', $xml);
        $this->assertStringNotContainsString('/blog-details/' . $blog->slug_az . '<', $xml);
        $this->assertStringContainsString('/dev-notes<', $xml);

        $main = $this->get('/sitemap.xml')->assertOk()->getContent();
        preg_match_all('~<loc>(.*?)</loc>~', $xml, $a);
        preg_match_all('~<loc>(.*?)</loc>~', $main, $b);
        $this->assertSame([], array_values(array_intersect($a[1], $b[1])));
        $this->assertStringContainsString('sitemap-cleanup.xml', $this->get('/robots.txt')->getContent());

        config(['seo.cleanup_until' => now()->subDay()->toDateString()]);
        $this->get('/sitemap-cleanup.xml')->assertNotFound();
        $this->assertStringNotContainsString('sitemap-cleanup.xml', $this->get('/robots.txt')->getContent());
    }

    public function test_merged_posts_redirect_once_to_service_pages(): void
    {
        $map = [
            'seo-xidmeti-azerbaycan-2026' => '/seo-xidmeti',
            'seo-xidmeti-azerbaycan-2027' => '/seo-xidmeti',
            'seo-services-azerbaijan-2027' => '/seo-services',
            'seo-uslugi-azerbajdzhan-2027' => '/seo-uslugi',
            'gencede-veb-sayt-hazirlanmasi-2026' => '/veb-saytlarin-hazirlanmasi',
            'website-development-in-ganja-2026' => '/website-development',
            'razrabotka-sajtov-v-gyandzhe-2026' => '/razrabotka-sajtov',
            'sayta-texniki-destek-xidmeti-2027' => '/texniki-destek',
            'website-maintenance-support-azerbaijan-2027' => '/technical-support',
            'tekhpodderzhka-sajta-azerbajdzhan-2027' => '/tekhnicheskaya-podderzhka',
        ];
        foreach ($map as $slug => $target) {
            $this->get('/blog-details/' . $slug)->assertStatus(301)->assertRedirect($target);
            $html = $this->get($target)->assertOk()->getContent();
            $this->assertStringContainsString('href="https://rs-code.az' . $target . '"', $html);
            $this->assertStringNotContainsString('content="noindex', $html);
        }
    }

    public function test_static_noindex_paths_leave_hreflang_group(): void
    {
        foreach (config('seo.noindex_paths') as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertStringContainsString('content="noindex, follow"', $html);
            $this->assertStringNotContainsString('hreflang=', $html);
        }
        $az = $this->get('/backlink-nedir')->assertOk()->getContent();
        $this->assertStringContainsString('content="index, follow', $az);
        $this->assertStringContainsString('hreflang="ru"', $az);
        $this->assertStringNotContainsString('hreflang="en"', $az);
    }

    public function test_service_sections_are_parallel_in_all_languages(): void
    {
        foreach (['seo', 'texniki', 'logo', 'google', 'facebook'] as $key) {
            $shape = fn (string $l) => array_map(
                fn ($s) => [$s['type'], count($s['items'] ?? $s['rows'] ?? $s['paras'])],
                __($key . '.x_sections', [], $l)
            );
            $this->assertSame($shape('az'), $shape('en'), $key);
            $this->assertSame($shape('az'), $shape('ru'), $key);
            $this->assertCount(count(__($key . '.x_faq', [], 'az')), __($key . '.x_faq', [], 'ru'));
        }
    }
}
