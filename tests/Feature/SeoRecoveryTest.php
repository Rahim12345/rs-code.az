<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * 2026-12-10 SEO bərpası: ana səhifə hreflang (/, /en, /ru), dil üzrə noindex (blogs.noindex_langs),
 * sitemap və müəllif (Person) schema-sı. Dəyişikliklər tranzaksiyada geri qaytarılır.
 */
class SeoRecoveryTest extends TestCase
{
    use DatabaseTransactions;

    public function test_home_pages_have_reciprocal_hreflang_and_self_canonical(): void
    {
        foreach (['/' => 'az', '/en' => 'en', '/ru' => 'ru'] as $path => $lang) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertStringContainsString('<html lang="' . $lang . '"', $html);
            $this->assertStringContainsString('<link rel="canonical"            href="https://rs-code.az' . $path . '"', $html);
            $this->assertStringContainsString('hreflang="az"        href="https://rs-code.az/"', $html);
            $this->assertStringContainsString('hreflang="en"        href="https://rs-code.az/en"', $html);
            $this->assertStringContainsString('hreflang="ru"        href="https://rs-code.az/ru"', $html);
            $this->assertStringContainsString('hreflang="x-default" href="https://rs-code.az/"', $html);
        }
    }

    public function test_language_noindex_hides_version_from_sitemap_and_hreflang(): void
    {
        $blog = DB::table('blogs')->where('noindex', false)
            ->whereNotNull('slug_en')->whereNotNull('slug_ru')->orderBy('id')->first();
        $this->assertNotNull($blog);
        DB::table('blogs')->where('id', $blog->id)->update(['noindex_langs' => 'en']);

        $en = $this->get('/blog-details/' . $blog->slug_en)->assertOk()->getContent();
        $this->assertStringContainsString('content="noindex, follow"', $en);
        $this->assertStringNotContainsString('hreflang=', $en);

        $az = $this->get('/blog-details/' . $blog->slug_az)->assertOk()->getContent();
        $this->assertStringNotContainsString('content="noindex', $az);
        $this->assertStringContainsString('hreflang="ru"', $az);
        $this->assertStringNotContainsString('hreflang="en"', $az);
        // Müəllif Person kimi, About səhifəsinə bağlı
        $this->assertStringContainsString('"@type":"Person"', $az);
        $this->assertStringContainsString('haqqimizda#rahim-suleymanov', $az);

        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('/blog-details/' . $blog->slug_az . '<', $xml);
        $this->assertStringNotContainsString('/blog-details/' . $blog->slug_en . '<', $xml);
        $this->assertStringContainsString(rtrim(config('app.url'), '/') . '/en<', $xml);
        $this->assertStringContainsString(rtrim(config('app.url'), '/') . '/ru<', $xml);
    }
}
