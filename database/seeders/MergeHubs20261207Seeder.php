<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * 2026-12-07 SEO bərpası (Rahim təsdiqi: B, C, D, E).
 * Şablon/üst-üstə düşən yazılar hub-lara birləşdirilir:
 *  B) #70, #71, #78, #79, #80, #81, #82  → #45 (tədris mərkəzi hub-u)
 *  C) #35                                → #66
 *  D) #85, #86, #88, #89, #90            → #84 (mağaza kassa proqramı hub-u)
 *  E) #27                                → #24
 * Hər birləşən yazının sahəyə xas bölmələri (H2 indeksi hər 3 dildə eynidir) hub-a H3 kimi köçürülür.
 * Birləşən sətirlər SİLİNMİR: noindex=1 (siyahı/sitemap-dən çıxır), köhnə slug-lar routes/web.php-də 301.
 * Bütün bloqlarda köhnə slug-lara gedən linklər hub-a (#bölmə) çevrilir, hub-da özünə link və dublikat <li> silinir.
 * Backup: storage/app/merge-20261207-backup.json (seeder-dən əvvəl serverdə alınıb; yoxdursa seeder özü yazır).
 * İdempotentdir: hub-da <!-- merged:ID --> markeri varsa həmin bölmə təkrar əlavə olunmur.
 */
class MergeHubs20261207Seeder extends Seeder
{
    private const LANGS = ['az', 'en', 'ru'];

    private function plan(): array
    {
        return [
            45 => [
                'toc' => [
                    'az' => 'Bu bələdçidə mərkəz növünə görə fərqlər də ayrıca izah olunur: ',
                    'en' => 'This guide also explains what differs by type of centre: ',
                    'ru' => 'В этом руководстве отдельно разобраны особенности по типу центра: ',
                ],
                'prefix' => ['az' => 'Mərkəz növünə görə: ', 'en' => 'By type of centre: ', 'ru' => 'По типу центра: '],
                'items' => [
                    71 => ['id' => 'dil-kursu', 'sections' => [2, 5, 7],
                        'label' => ['az' => 'Dil kursları', 'en' => 'Language schools', 'ru' => 'Языковые курсы']],
                    70 => ['id' => 'abituriyent-hazirligi', 'sections' => [3, 4, 5],
                        'label' => ['az' => 'Abituriyent hazırlığı kurs mərkəzləri', 'en' => 'Exam preparation centres', 'ru' => 'Центры подготовки абитуриентов']],
                    79 => ['id' => 'it-kursu', 'sections' => [2, 4, 5],
                        'label' => ['az' => 'İT və proqramlaşdırma kursları', 'en' => 'IT and coding schools', 'ru' => 'IT-курсы и курсы программирования']],
                    81 => ['id' => 'surucu-kursu', 'sections' => [2, 3, 4],
                        'label' => ['az' => 'Sürücü kursları', 'en' => 'Driving schools', 'ru' => 'Автошколы']],
                    78 => ['id' => 'usaq-inkisaf-merkezi', 'sections' => [1, 2, 6],
                        'label' => ['az' => 'Uşaq inkişaf mərkəzləri', 'en' => "Children's development centres", 'ru' => 'Центры детского развития']],
                    80 => ['id' => 'musiqi-reqs-resm-studiyasi', 'sections' => [3, 5, 6],
                        'label' => ['az' => 'Musiqi, rəqs və rəsm studiyaları', 'en' => 'Music, dance and art studios', 'ru' => 'Студии музыки, танцев и рисования']],
                    82 => ['id' => 'korporativ-telim', 'sections' => [2, 3, 6],
                        'label' => ['az' => 'Korporativ təlim', 'en' => 'Corporate training', 'ru' => 'Корпоративное обучение']],
                ],
                'meta' => [
                    'title_az' => 'Tədris Mərkəzi üçün İdarəetmə Proqramı: Dil, İT, Sürücü, Abituriyent, Uşaq və Yaradıcı Mərkəzlər üçün Bələdçi',
                    'title_en' => "Training Centre Management Software: A Guide for Language, IT, Driving, Exam Prep, Children's and Creative Centres",
                    'title_ru' => 'Программа для учебного центра: руководство для языковых и IT-курсов, автошкол, подготовки абитуриентов, детских и творческих центров',
                    'meta_title_az' => 'Tədris Mərkəzi üçün İdarəetmə Proqramı: Sahələrə Görə Bələdçi | RS Code',
                    'meta_title_en' => 'Training Centre Management Software: Guide by Centre Type | RS Code',
                    'meta_title_ru' => 'Программа для учебного центра: по типам центров | RS Code',
                    'meta_description_az' => 'Tədris mərkəzi üçün proqram: CRM, qruplar, cədvəl, ödəniş və borclar, əməkhaqqı, filiallar. Dil, İT, sürücü kursu, abituriyent hazırlığı, uşaq mərkəzi, studiya və korporativ təlim üçün fərqlər.',
                    'meta_description_en' => "Training centre software: CRM, groups, schedules, payments and debts, teacher pay, branches. What differs for language, IT and driving schools, exam prep, children's centres, studios and corporate training.",
                    'meta_description_ru' => 'Программа для учебного центра: CRM, группы, расписание, оплаты и долги, зарплата, филиалы. Особенности языковых и IT-курсов, автошкол, подготовки абитуриентов, детских центров, студий и корпоративного обучения.',
                ],
            ],
            84 => [
                'toc' => [
                    'az' => 'Bu bələdçidə market ilə yanaşı digər mağaza növlərinin xüsusiyyətləri də ayrıca izah olunur: ',
                    'en' => 'Besides grocery stores, this guide covers what differs for other types of store: ',
                    'ru' => 'Помимо продуктовых магазинов, в руководстве отдельно разобраны другие типы магазинов: ',
                ],
                'prefix' => ['az' => 'Mağaza növünə görə: ', 'en' => 'By type of store: ', 'ru' => 'По типу магазина: '],
                'items' => [
                    85 => ['id' => 'geyim-magazasi', 'sections' => [2, 4, 5],
                        'label' => ['az' => 'Geyim mağazası', 'en' => 'Clothing stores', 'ru' => 'Магазины одежды']],
                    86 => ['id' => 'telefon-magazasi', 'sections' => [2, 4, 5],
                        'label' => ['az' => 'Telefon mağazası', 'en' => 'Phone shops', 'ru' => 'Магазины телефонов']],
                    89 => ['id' => 'tikinti-materiallari', 'sections' => [2, 3, 4],
                        'label' => ['az' => 'Tikinti materialları mağazası', 'en' => 'Construction materials shops', 'ru' => 'Магазины стройматериалов']],
                    90 => ['id' => 'avto-ehtiyat-hisseleri', 'sections' => [3, 4, 6],
                        'label' => ['az' => 'Avto ehtiyat hissələri mağazası', 'en' => 'Auto parts stores', 'ru' => 'Магазины автозапчастей']],
                    88 => ['id' => 'topdan-satis', 'sections' => [2, 3, 4],
                        'label' => ['az' => 'Topdan satış', 'en' => 'Wholesale', 'ru' => 'Оптовая торговля']],
                ],
                'meta' => [
                    'title_az' => 'Mağaza və Market üçün Kassa Proqramı 2027: Market, Geyim, Telefon, Tikinti, Avto Hissələri və Topdan Satış',
                    'title_en' => 'POS Software for Grocery and Retail Stores 2027: Grocery, Clothing, Phones, Construction Materials, Auto Parts and Wholesale',
                    'title_ru' => 'Кассовая программа для магазина 2027: продукты, одежда, телефоны, стройматериалы, автозапчасти и опт',
                    'meta_title_az' => 'Market və Mağaza üçün Kassa Proqramı 2027 | RS Code',
                    'meta_title_en' => 'POS Software for Grocery and Retail Stores 2027 | RS Code',
                    'meta_title_ru' => 'Кассовая программа для магазина 2027 | RS Code',
                    'meta_description_az' => 'Kassa proqramı necə seçilir: barkod və tərəzi, anbar qalığı, nisyə, mənfəət. Geyim (ölçü/rəng), telefon (IMEI, kredit), tikinti (ölçü vahidi), avto hissə (OEM) və topdan satış üçün fərqlər.',
                    'meta_description_en' => 'How to choose POS software: barcodes and scales, stock, store credit, profit. What differs for clothing (size/colour), phone shops (IMEI, instalments), construction materials, auto parts (OEM) and wholesale.',
                    'meta_description_ru' => 'Как выбрать кассовую программу: штрихкоды и весы, остатки, продажи в долг, прибыль. Особенности магазинов одежды (размер/цвет), телефонов (IMEI, рассрочка), стройматериалов, автозапчастей (OEM) и опта.',
                ],
            ],
            66 => [
                'toc' => null,
                'prefix' => ['az' => '', 'en' => '', 'ru' => ''],
                'items' => [
                    35 => ['id' => 'repetitor-ders-idareetmesi', 'sections' => [1, 2],
                        'label' => ['az' => 'Repetitor üçün dərs idarəetmə platforması: nələr olmalıdır', 'en' => 'A class management platform for tutors: what it should include', 'ru' => 'Платформа управления занятиями для репетитора: что в ней должно быть']],
                ],
                'meta' => [],
            ],
            24 => [
                'toc' => null,
                'prefix' => ['az' => '', 'en' => '', 'ru' => ''],
                'items' => [
                    27 => ['id' => 'pos-anbar-magaza-proqrami-ferqi', 'sections' => [2, 3, 4],
                        'label' => ['az' => 'POS, anbar sistemi və mağaza proqramı: fərqlər', 'en' => 'POS, warehouse system and store software: the differences', 'ru' => 'POS, складская система и программа для магазина: различия']],
                ],
                'meta' => [],
            ],
        ];
    }

    public function run(): void
    {
        $plan = $this->plan();
        $allIds = [];
        foreach ($plan as $hubId => $p) {
            $allIds[] = $hubId;
            foreach ($p['items'] as $mid => $_) {
                $allIds[] = $mid;
            }
        }

        $backup = storage_path('app/merge-20261207-backup.json');
        if (!file_exists($backup)) {
            file_put_contents($backup, json_encode(DB::table('blogs')->whereIn('id', $allIds)->get(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        }

        $rows = DB::table('blogs')->whereIn('id', $allIds)->get()->keyBy('id');

        // köhnə slug (hər dil) => [hub slug həmin dildə, bölmə id]
        $linkMap = [];
        foreach ($plan as $hubId => $p) {
            $hub = $rows[$hubId];
            foreach ($p['items'] as $mid => $item) {
                $m = $rows[$mid];
                foreach (self::LANGS as $l) {
                    $linkMap[$m->{'slug_' . $l}] = [$hub->{'slug_' . $l}, $item['id']];
                }
            }
        }

        // 1) Hub məzmunu
        foreach ($plan as $hubId => $p) {
            $hub = $rows[$hubId];
            $upd = [];
            foreach (self::LANGS as $l) {
                $text = $hub->{'text_' . $l};
                $toc = [];
                foreach ($p['items'] as $mid => $item) {
                    $marker = '<!-- merged:' . $mid . ' -->';
                    $toc[] = '<a href="#' . $item['id'] . '">' . e($item['label'][$l]) . '</a>';
                    if (str_contains($text, $marker)) {
                        continue;
                    }
                    $src = $rows[$mid]->{'text_' . $l};
                    $block = $marker . "\n" . '<h2 id="' . $item['id'] . '">' . e($p['prefix'][$l] . $item['label'][$l]) . "</h2>\n";
                    foreach ($item['sections'] as $idx) {
                        $block .= $this->demote($this->section($src, $idx)) . "\n";
                    }
                    $text = $this->insertBeforeFaq($text, $block);
                }
                if ($p['toc'] && !str_contains($text, '<!-- merged-toc -->')) {
                    $tocHtml = '<!-- merged-toc --><p>' . e($p['toc'][$l]) . implode(', ', $toc) . ".</p>\n";
                    $pos = strpos($text, '<h2');
                    $text = $pos === false ? $text . $tocHtml : substr($text, 0, $pos) . $tocHtml . substr($text, $pos);
                }
                $upd['text_' . $l] = $text;
            }
            foreach ($p['meta'] as $k => $v) {
                $upd[$k] = $v;
            }
            $upd['updated_at'] = now();
            DB::table('blogs')->where('id', $hubId)->update($upd);
        }

        // 2) Birləşən yazılar: noindex (sətir saxlanır, 301 routes/web.php-də)
        foreach ($plan as $p) {
            DB::table('blogs')->whereIn('id', array_keys($p['items']))->update(['noindex' => 1]);
        }

        // 3) Bütün bloqlarda linkləri hub-a çevir; hub-da özünə linkləri və dublikat <li>-ləri təmizlə
        foreach (DB::table('blogs')->get() as $b) {
            $upd = [];
            foreach (self::LANGS as $l) {
                $orig = $text = (string) $b->{'text_' . $l};
                $text = preg_replace_callback(
                    '#href="(?:https://rs-code\.az)?/blog-details/([a-z0-9\-]+)(?:\?lang=[a-z]{2})?(?:\#[a-z0-9\-]*)?"#',
                    function ($m) use ($linkMap) {
                        if (!isset($linkMap[$m[1]])) {
                            return $m[0];
                        }
                        [$slug, $anchor] = $linkMap[$m[1]];
                        return 'href="/blog-details/' . $slug . '#' . $anchor . '"';
                    },
                    $text
                );
                $own = $b->{'slug_' . $l};
                if ($own) {
                    $q = preg_quote($own, '#');
                    // yalnız özünə link olan <li> silinir
                    $text = preg_replace('#[ \t]*<li>\s*<a href="(?:https://rs-code\.az)?/blog-details/' . $q . '(?:\#[^"]*)?"[^>]*>(?:(?!</li>).)*?</a>[^<]*</li>\s*\n?#su', '', $text);
                    // mətndaxili özünə link → bölməyə daxili keçid
                    $text = preg_replace('#href="(?:https://rs-code\.az)?/blog-details/' . $q . '\#([a-z0-9\-]+)"#', 'href="#$1"', $text);
                    // anchor-suz qalan mətndaxili özünə link → sadə mətn
                    $text = preg_replace('#<a href="(?:https://rs-code\.az)?/blog-details/' . $q . '"[^>]*>((?:(?!</a>).)*)</a>#su', '$1', $text);
                }
                $text = $this->dedupeListItems($text);
                if ($text !== $orig) {
                    $upd['text_' . $l] = $text;
                }
            }
            if ($upd) {
                DB::table('blogs')->where('id', $b->id)->update($upd);
            }
        }
    }

    /** H2 indeksinə görə bölmə (h2-dən növbəti h2-yə qədər). */
    private function section(string $html, int $idx): string
    {
        preg_match_all('#<h2[\s>]#', $html, $m, PREG_OFFSET_CAPTURE);
        $starts = array_column($m[0], 1);
        if (!isset($starts[$idx])) {
            return '';
        }
        $end = $starts[$idx + 1] ?? strlen($html);
        return trim(substr($html, $starts[$idx], $end - $starts[$idx]));
    }

    private function demote(string $html): string
    {
        $html = preg_replace(['#<h3([\s>])#', '#</h3>#'], ['<h4$1', '</h4>'], $html);
        $html = preg_replace(['#<h2([\s>])#', '#</h2>#'], ['<h3$1', '</h3>'], $html);
        // "3. Başlıq" nömrələri hub daxilində mənasızdır
        return preg_replace('#(<h3[^>]*>)\s*\d+\.\s*#u', '$1', $html);
    }

    private function insertBeforeFaq(string $text, string $block): string
    {
        if (preg_match('#<h2[^>]*>\s*(Tez-tez|Frequently|Часто)#u', $text, $m, PREG_OFFSET_CAPTURE)) {
            $pos = $m[0][1];
            return substr($text, 0, $pos) . $block . "\n" . substr($text, $pos);
        }
        return $text . "\n" . $block;
    }

    /** Eyni <ul> daxilində eyni href-li təkrar <li>-ləri sil. */
    private function dedupeListItems(string $html): string
    {
        return preg_replace_callback('#<ul>(.*?)</ul>#su', function ($ul) {
            $seen = [];
            $inner = preg_replace_callback('#[ \t]*<li>\s*<a href="([^"]+)"[^>]*>(?:(?!</li>).)*?</a>[^<]*</li>\s*\n?#su', function ($li) use (&$seen) {
                $key = preg_replace('#\#.*$#', '', $li[1]);
                if (isset($seen[$key])) {
                    return '';
                }
                $seen[$key] = true;
                return $li[0];
            }, $ul[1]);
            return '<ul>' . $inner . '</ul>';
        }, $html);
    }
}
