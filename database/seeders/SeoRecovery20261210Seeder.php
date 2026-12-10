<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * 2026-12-10 rs-code SEO bərpası (Rahim: «lazımi SEO işlərini özün et»). Bir dəfə işlədilir, təkrar işləmək zərərsizdir.
 *
 * 1) Plan F — AZ bazarına xas niş yazıların EN versiyası noindex (blogs.noindex_langs = 'en'):
 *    sitemap və hreflang-dan çıxır, səhifə açıq qalır (301 yoxdur). RU saxlanılır (RU-dan real göstərilmə var idi).
 * 2) Plan G — #23 (UI/UX trendləri 2026) DB sətri silinir: artıq noindex idi, 3 slug routes/web.php-də #52-yə 301 olunur.
 * 3) 2026-cı ildə dərc olunmuş, real 2027 məlumatı verməyən yazıların title/H1 (title_*), meta_title_* və
 *    meta_description_* sahələrindən «2027» çıxarılır. Slug DƏYİŞMİR. updated_at toxunulmur (dateModified dürüst qalsın:
 *    məzmun dəyişməyib, yalnız başlıqdakı il çıxarılıb). Yalnız cari dəyər gözlənilən köhnə dəyərə bərabərdirsə yenilənir.
 *
 * Backup: storage/app/seo-berpa-20261210-backup.json (dəyişməzdən əvvəlki sahələr + #23-ün tam sətri).
 */
class SeoRecovery20261210Seeder extends Seeder
{
    /** EN versiyası noindex olan yazılar: Kursometr klasteri, iki hub (#45, #84) və sahə sayt seriyası (#61, #62, #64, #65) */
    private const NOINDEX_EN = [45, 84, 61, 62, 64, 65, 67, 68, 69, 72, 73, 74, 75, 76, 77, 83];

    private function titleMap(): array
    {
        return [
            17 => [
                'title_az' => [
                    'Veb Sayt Qiyməti Azərbaycanda 2027: Sayt Növlərinə Görə Qiymət Siyahısı, İllik Xərclər və Nümunə Hesablamalar',
                    'Veb Sayt Qiyməti Azərbaycanda: Sayt Növlərinə Görə Qiymət Siyahısı, İllik Xərclər və Nümunə Hesablamalar',
                ],
                'title_en' => [
                    'Website Cost in Azerbaijan 2027: Prices by Website Type, Yearly Costs and Example Estimates',
                    'Website Cost in Azerbaijan: Prices by Website Type, Yearly Costs and Example Estimates',
                ],
                'title_ru' => [
                    'Стоимость сайта в Азербайджане 2027: цены по типам сайтов, ежегодные расходы и примеры расчёта',
                    'Стоимость сайта в Азербайджане: цены по типам сайтов, ежегодные расходы и примеры расчёта',
                ],
                'meta_title_az' => [
                    'Veb Sayt Qiyməti 2027: 300 ₼-dən, Tam Qiymət Siyahısı | RS Code',
                    'Veb Sayt Qiyməti: 300 ₼-dən, Tam Qiymət Siyahısı | RS Code',
                ],
                'meta_title_en' => [
                    'Website Cost in Azerbaijan 2027: Full Price List | RS Code',
                    'Website Cost in Azerbaijan: Full Price List | RS Code',
                ],
                'meta_title_ru' => [
                    'Стоимость сайта в Азербайджане 2027: цены | RS Code',
                    'Стоимость сайта в Азербайджане: цены | RS Code',
                ],
            ],
            19 => [
                'title_az' => [
                    'SEO Xidməti Azərbaycanda 2027: Qiymət, Nəticə Müddəti və Nələr Daxildir',
                    'SEO Xidməti Azərbaycanda: Qiymət, Nəticə Müddəti və Nələr Daxildir',
                ],
                'title_en' => [
                    'SEO Services in Azerbaijan 2027: Prices, Time to Results and What Is Included',
                    'SEO Services in Azerbaijan: Prices, Time to Results and What Is Included',
                ],
                'title_ru' => [
                    'SEO-услуги в Азербайджане 2027: цены, сроки результата и что входит',
                    'SEO-услуги в Азербайджане: цены, сроки результата и что входит',
                ],
                'meta_title_az' => [
                    'SEO Xidməti Azərbaycanda 2027: Qiymət və Müddət | RS Code',
                    'SEO Xidməti Azərbaycanda: Qiymət və Müddət | RS Code',
                ],
                'meta_title_en' => [
                    'SEO Services in Azerbaijan 2027: Prices & Timeline | RS Code',
                    'SEO Services in Azerbaijan: Prices & Timeline | RS Code',
                ],
                'meta_title_ru' => [
                    'SEO-услуги в Азербайджане 2027: цены и сроки | RS Code',
                    'SEO-услуги в Азербайджане: цены и сроки | RS Code',
                ],
                'meta_description_az' => [
                    'SEO xidməti neçəyə başa gəlir? Audit 150–500 AZN, aylıq SEO 300–1 000 AZN. Nələr daxildir, nəticə nə vaxt gəlir, necə ölçülür və AI Overviews 2027.',
                    'SEO xidməti neçəyə başa gəlir? Audit 150–500 AZN, aylıq SEO 300–1 000 AZN. Nələr daxildir, nəticə nə vaxt gəlir, necə ölçülür və AI Overviews.',
                ],
                'meta_description_en' => [
                    'How much do SEO services cost? Audit AZN 150–500, monthly SEO AZN 300–1,000. What is included, when results come, how to measure them and AI Overviews in 2027.',
                    'How much do SEO services cost? Audit AZN 150–500, monthly SEO AZN 300–1,000. What is included, when results come, how to measure them and AI Overviews.',
                ],
                'meta_description_ru' => [
                    'Сколько стоит SEO? Аудит 150–500 AZN, ежемесячное SEO 300–1 000 AZN. Что входит, когда будет результат, как его измерить и AI Overviews в 2027 году.',
                    'Сколько стоит SEO? Аудит 150–500 AZN, ежемесячное SEO 300–1 000 AZN. Что входит, когда будет результат, как его измерить и AI Overviews.',
                ],
            ],
            24 => [
                'title_az' => [
                    'POS Sistemi Qiyməti Azərbaycanda 2027: Hazır vs Sifarişlə — Real Xərc Hesabı',
                    'POS Sistemi Qiyməti Azərbaycanda: Hazır vs Sifarişlə — Real Xərc Hesabı',
                ],
                'title_en' => [
                    'POS System Price in Azerbaijan 2027: Ready-Made vs Custom — The Real Cost Breakdown',
                    'POS System Price in Azerbaijan: Ready-Made vs Custom — The Real Cost Breakdown',
                ],
                'title_ru' => [
                    'Стоимость POS-системы в Азербайджане 2027: готовая или на заказ — реальный расчёт расходов',
                    'Стоимость POS-системы в Азербайджане: готовая или на заказ — реальный расчёт расходов',
                ],
                'meta_title_az' => [
                    'POS Sistemi Qiyməti 2027: Hazır vs Sifarişlə, Real Hesab | RS Code',
                    'POS Sistemi Qiyməti: Hazır vs Sifarişlə, Real Hesab | RS Code',
                ],
                'meta_title_en' => [
                    'POS System Price in Azerbaijan 2027: Real Cost | RS Code',
                    'POS System Price in Azerbaijan: Real Cost | RS Code',
                ],
                'meta_title_ru' => [
                    'Стоимость POS-системы 2027: реальный расчёт | RS Code',
                    'Стоимость POS-системы: реальный расчёт | RS Code',
                ],
            ],
            26 => [
                'title_az' => [
                    'LMS Sistemi Qiyməti Azərbaycanda 2027: Hazır Platforma, Moodle, yoxsa Sifarişlə — Real Xərc Hesabı',
                    'LMS Sistemi Qiyməti Azərbaycanda: Hazır Platforma, Moodle, yoxsa Sifarişlə — Real Xərc Hesabı',
                ],
                'title_en' => [
                    'LMS Price in Azerbaijan 2027: Ready-Made Platform, Moodle or Custom — The Real Cost Breakdown',
                    'LMS Price in Azerbaijan: Ready-Made Platform, Moodle or Custom — The Real Cost Breakdown',
                ],
                'title_ru' => [
                    'Стоимость LMS-системы в Азербайджане 2027: готовая платформа, Moodle или на заказ — реальный расчёт',
                    'Стоимость LMS-системы в Азербайджане: готовая платформа, Moodle или на заказ — реальный расчёт',
                ],
                'meta_title_az' => [
                    'LMS Sistemi Qiyməti 2027: Hazır, Moodle, Sifarişlə | RS Code',
                    'LMS Sistemi Qiyməti: Hazır, Moodle, Sifarişlə | RS Code',
                ],
                'meta_title_en' => [
                    'LMS Price in Azerbaijan 2027: Ready, Moodle, Custom | RS Code',
                    'LMS Price in Azerbaijan: Ready, Moodle, Custom | RS Code',
                ],
                'meta_title_ru' => [
                    'Стоимость LMS 2027: готовая, Moodle, на заказ | RS Code',
                    'Стоимость LMS: готовая, Moodle, на заказ | RS Code',
                ],
            ],
            28 => [
                'title_az' => [
                    'Sayt Sifariş Etməzdən Əvvəl Veb Studiyaya Verilməli 15 Sual (2027): Qiymət, Domen, SEO və Dəstək',
                    'Sayt Sifariş Etməzdən Əvvəl Veb Studiyaya Verilməli 15 Sual: Qiymət, Domen, SEO və Dəstək',
                ],
                'title_en' => [
                    '15 Questions to Ask a Web Studio Before Ordering a Website (2027): Price, Domain, SEO and Support',
                    '15 Questions to Ask a Web Studio Before Ordering a Website: Price, Domain, SEO and Support',
                ],
                'title_ru' => [
                    '15 вопросов веб-студии перед заказом сайта (2027): цена, домен, SEO и поддержка',
                    '15 вопросов веб-студии перед заказом сайта: цена, домен, SEO и поддержка',
                ],
                'meta_title_az' => [
                    'Sayt Sifarişindən Əvvəl 15 Sual 2027: Domen, Qiymət, SEO | RS Code',
                    'Sayt Sifarişindən Əvvəl 15 Sual: Domen, Qiymət, SEO | RS Code',
                ],
                'meta_title_en' => [
                    '15 Questions Before Ordering a Website 2027 | RS Code',
                    '15 Questions Before Ordering a Website | RS Code',
                ],
                'meta_title_ru' => [
                    '15 вопросов перед заказом сайта 2027 | RS Code',
                    '15 вопросов перед заказом сайта | RS Code',
                ],
            ],
            56 => [
                'title_az' => [
                    'Mobil Tətbiq Qiyməti Azərbaycanda 2027: Hazırlanma, App Store Haqları və İllik Xərclər',
                    'Mobil Tətbiq Qiyməti Azərbaycanda: Hazırlanma, App Store Haqları və İllik Xərclər',
                ],
                'title_en' => [
                    'Mobile App Development Cost in Azerbaijan 2027: Build Price, Store Fees and Annual Costs',
                    'Mobile App Development Cost in Azerbaijan: Build Price, Store Fees and Annual Costs',
                ],
                'title_ru' => [
                    'Стоимость мобильного приложения в Азербайджане 2027: разработка, сборы магазинов и годовые расходы',
                    'Стоимость мобильного приложения в Азербайджане: разработка, сборы магазинов и годовые расходы',
                ],
                'meta_title_az' => [
                    'Mobil Tətbiq Qiyməti Azərbaycanda 2027 | RS Code',
                    'Mobil Tətbiq Qiyməti Azərbaycanda | RS Code',
                ],
                'meta_title_en' => [
                    'Mobile App Development Cost in Azerbaijan 2027 | RS Code',
                    'Mobile App Development Cost in Azerbaijan | RS Code',
                ],
                'meta_title_ru' => [
                    'Стоимость мобильного приложения в Азербайджане 2027 | RS Code',
                    'Стоимость мобильного приложения в Азербайджане | RS Code',
                ],
                'meta_description_az' => [
                    'Mobil tətbiq hazırlamaq neçəyə başa gəlir? 2027 qiymətləri 4 000–60 000+ AZN, App Store 99 USD/il, Google Play 25 USD, komissiya qaydası, müddətlər və illik dəstək xərcləri.',
                    'Mobil tətbiq hazırlamaq neçəyə başa gəlir? Qiymətlər: 4 000–60 000+ AZN, App Store 99 USD/il, Google Play 25 USD, komissiya qaydası, müddətlər və illik dəstək xərcləri.',
                ],
                'meta_description_en' => [
                    'How much does it cost to build a mobile app in Azerbaijan? 2027 prices AZN 4,000–60,000+, App Store USD 99/year, Google Play USD 25, commission rules, timelines and support costs.',
                    'How much does it cost to build a mobile app in Azerbaijan? Prices: AZN 4,000–60,000+, App Store USD 99/year, Google Play USD 25, commission rules, timelines and support costs.',
                ],
                'meta_description_ru' => [
                    'Сколько стоит разработка мобильного приложения в Азербайджане? Цены 2027: 4 000–60 000+ AZN, App Store 99 USD/год, Google Play 25 USD, комиссии, сроки и поддержка.',
                    'Сколько стоит разработка мобильного приложения в Азербайджане? Цены: 4 000–60 000+ AZN, App Store 99 USD/год, Google Play 25 USD, комиссии, сроки и поддержка.',
                ],
            ],
            57 => [
                'title_az' => [
                    'Google Ads Azərbaycanda 2027: Qiymət, Büdcə və Reklamı Boşa Xərcləməmək üçün Bələdçi',
                    'Google Ads Azərbaycanda: Qiymət, Büdcə və Reklamı Boşa Xərcləməmək üçün Bələdçi',
                ],
                'title_en' => [
                    'Google Ads in Azerbaijan 2027: Cost, Budget and How Not to Waste Your Ad Spend',
                    'Google Ads in Azerbaijan: Cost, Budget and How Not to Waste Your Ad Spend',
                ],
                'title_ru' => [
                    'Google Ads в Азербайджане 2027: стоимость, бюджет и как не слить рекламу',
                    'Google Ads в Азербайджане: стоимость, бюджет и как не слить рекламу',
                ],
                'meta_title_az' => [
                    'Google Ads Azərbaycanda 2027: Qiymət və Büdcə | RS Code',
                    'Google Ads Azərbaycanda: Qiymət və Büdcə | RS Code',
                ],
                'meta_title_en' => [
                    'Google Ads in Azerbaijan 2027: Cost & Budget | RS Code',
                    'Google Ads in Azerbaijan: Cost & Budget | RS Code',
                ],
                'meta_title_ru' => [
                    'Google Ads в Азербайджане 2027: цена и бюджет | RS Code',
                    'Google Ads в Азербайджане: цена и бюджет | RS Code',
                ],
                'meta_description_az' => [
                    'Google reklamı neçəyə başa gəlir? 2027 büdcə və idarəetmə qiymətləri, kampaniya növləri, Google-un büdcə qaydası, Keyfiyyət Balı və pulu boşa xərcləməmək üçün 10 bənd.',
                    'Google reklamı neçəyə başa gəlir? Büdcə və idarəetmə qiymətləri, kampaniya növləri, Google-un büdcə qaydası, Keyfiyyət Balı və pulu boşa xərcləməmək üçün 10 bənd.',
                ],
                'meta_description_en' => [
                    'How much does Google Ads cost in Azerbaijan? 2027 budget and management prices, campaign types, Google\'s budget rule, Quality Score and a 10-point checklist.',
                    'How much does Google Ads cost in Azerbaijan? Budget and management prices, campaign types, Google\'s budget rule, Quality Score and a 10-point checklist.',
                ],
                'meta_description_ru' => [
                    'Сколько стоит реклама в Google в Азербайджане? Бюджет и ведение 2027, типы кампаний, правило бюджета Google, Показатель качества и чек-лист из 10 пунктов.',
                    'Сколько стоит реклама в Google в Азербайджане? Бюджет и ведение, типы кампаний, правило бюджета Google, Показатель качества и чек-лист из 10 пунктов.',
                ],
            ],
            58 => [
                'title_az' => [
                    'Korporativ Üslub və Brendbuk Azərbaycanda 2027: Nə Daxildir və Neçəyə Başa Gəlir',
                    'Korporativ Üslub və Brendbuk Azərbaycanda: Nə Daxildir və Neçəyə Başa Gəlir',
                ],
                'title_en' => [
                    'Corporate Identity and Brand Book in Azerbaijan 2027: What It Includes and What It Costs',
                    'Corporate Identity and Brand Book in Azerbaijan: What It Includes and What It Costs',
                ],
                'title_ru' => [
                    'Фирменный стиль и брендбук в Азербайджане 2027: что входит и сколько стоит',
                    'Фирменный стиль и брендбук в Азербайджане: что входит и сколько стоит',
                ],
                'meta_title_az' => [
                    'Korporativ Üslub və Brendbuk 2027: Qiymət | RS Code',
                    'Korporativ Üslub və Brendbuk: Qiymət | RS Code',
                ],
                'meta_title_en' => [
                    'Corporate Identity & Brand Book 2027: Cost | RS Code',
                    'Corporate Identity & Brand Book: Cost | RS Code',
                ],
                'meta_title_ru' => [
                    'Фирменный стиль и брендбук 2027: цена | RS Code',
                    'Фирменный стиль и брендбук: цена | RS Code',
                ],
                'meta_description_az' => [
                    'Korporativ üslub və brendbuk neçəyə başa gəlir? 2027 paketləri və qiymətləri, brendbuk vs loqobuk, şrift lisenziyası, iş mərhələləri və mütləq almalı olduğunuz fayllar.',
                    'Korporativ üslub və brendbuk neçəyə başa gəlir? Paketlər və qiymətlər, brendbuk vs loqobuk, şrift lisenziyası, iş mərhələləri və mütləq almalı olduğunuz fayllar.',
                ],
                'meta_description_en' => [
                    'How much does a corporate identity and brand book cost in Azerbaijan? 2027 packages and prices, brand book vs logo book, font licensing, stages and must-have files.',
                    'How much does a corporate identity and brand book cost in Azerbaijan? Packages and prices, brand book vs logo book, font licensing, stages and must-have files.',
                ],
                'meta_description_ru' => [
                    'Сколько стоит фирменный стиль и брендбук в Азербайджане? Пакеты и цены 2027, брендбук и логобук, лицензии на шрифты, этапы и обязательные файлы.',
                    'Сколько стоит фирменный стиль и брендбук в Азербайджане? Пакеты и цены, брендбук и логобук, лицензии на шрифты, этапы и обязательные файлы.',
                ],
            ],
            59 => [
                'title_az' => [
                    'Çap Dizaynı və Reklam Banneri Qiyməti Azərbaycanda 2027: Vizit Kartdan Bilborda',
                    'Çap Dizaynı və Reklam Banneri Qiyməti Azərbaycanda: Vizit Kartdan Bilborda',
                ],
                'title_en' => [
                    'Print Design and Advertising Banner Cost in Azerbaijan 2027: From Business Cards to Billboards',
                    'Print Design and Advertising Banner Cost in Azerbaijan: From Business Cards to Billboards',
                ],
                'title_ru' => [
                    'Стоимость дизайна полиграфии и рекламных баннеров в Азербайджане 2027: от визитки до билборда',
                    'Стоимость дизайна полиграфии и рекламных баннеров в Азербайджане: от визитки до билборда',
                ],
                'meta_title_az' => [
                    'Çap Dizaynı və Banner Qiyməti 2027 | RS Code',
                    'Çap Dizaynı və Banner Qiyməti | RS Code',
                ],
                'meta_title_en' => [
                    'Print Design & Banner Cost Azerbaijan 2027 | RS Code',
                    'Print Design & Banner Cost Azerbaijan | RS Code',
                ],
                'meta_title_ru' => [
                    'Дизайн полиграфии и баннеров: цены 2027 | RS Code',
                    'Дизайн полиграфии и баннеров: цены | RS Code',
                ],
                'meta_description_az' => [
                    'Vizit kart, buklet, menyu və banner dizaynı neçəyədir? 2027 qiymətləri, mətbəə üçün texniki yoxlama, küçə reklamına icazə və dövlət rüsumu (bilbord 15 ₼/m²).',
                    'Vizit kart, buklet, menyu və banner dizaynı neçəyədir? Qiymətlər, mətbəə üçün texniki yoxlama, küçə reklamına icazə və dövlət rüsumu (bilbord 15 ₼/m²).',
                ],
                'meta_description_en' => [
                    'How much does business card, booklet, menu and banner design cost in Azerbaijan? 2027 prices, printer checklist, outdoor ad permits and state fee.',
                    'How much does business card, booklet, menu and banner design cost in Azerbaijan? Prices, printer checklist, outdoor ad permits and state fee.',
                ],
                'meta_description_ru' => [
                    'Сколько стоит дизайн визитки, буклета, меню и баннера в Азербайджане? Цены 2027, чек-лист для типографии, разрешение и госпошлина на наружную рекламу.',
                    'Сколько стоит дизайн визитки, буклета, меню и баннера в Азербайджане? Цены, чек-лист для типографии, разрешение и госпошлина на наружную рекламу.',
                ],
            ],
            60 => [
                'title_az' => [
                    'Instagram və Facebook Reklamı Qiyməti 2027: Büdcə Necə Hesablanır və 18% ƏDV',
                    'Instagram və Facebook Reklamı Qiyməti: Büdcə Necə Hesablanır və 18% ƏDV',
                ],
                'title_en' => [
                    'Instagram and Facebook Ads Cost in Azerbaijan 2027: How to Calculate Your Budget, Plus 18% VAT',
                    'Instagram and Facebook Ads Cost in Azerbaijan: How to Calculate Your Budget, Plus 18% VAT',
                ],
                'title_ru' => [
                    'Стоимость рекламы в Instagram и Facebook в Азербайджане 2027: расчёт бюджета и НДС 18%',
                    'Стоимость рекламы в Instagram и Facebook в Азербайджане: расчёт бюджета и НДС 18%',
                ],
                'meta_title_az' => [
                    'Instagram Reklamı Qiyməti 2027: Büdcə və ƏDV | RS Code',
                    'Instagram Reklamı Qiyməti: Büdcə və ƏDV | RS Code',
                ],
                'meta_title_en' => [
                    'Instagram & Facebook Ads Cost Azerbaijan 2027 | RS Code',
                    'Instagram & Facebook Ads Cost Azerbaijan | RS Code',
                ],
                'meta_title_ru' => [
                    'Реклама в Instagram: цена 2027, бюджет и НДС | RS Code',
                    'Реклама в Instagram: цена, бюджет и НДС | RS Code',
                ],
            ],
            61 => [
                'title_az' => [
                    'Tikinti və Təchizat Şirkəti Üçün Korporativ Sayt 2027: Tender və B2B Müştəri Qazandıran 8 Bölmə',
                    'Tikinti və Təchizat Şirkəti Üçün Korporativ Sayt: Tender və B2B Müştəri Qazandıran 8 Bölmə',
                ],
                'title_en' => [
                    'Corporate Website for a Construction and Supply Company 2027: 8 Sections That Win Tenders and B2B Clients',
                    'Corporate Website for a Construction and Supply Company: 8 Sections That Win Tenders and B2B Clients',
                ],
                'title_ru' => [
                    'Корпоративный сайт для строительной и снабженческой компании 2027: 8 разделов для тендеров и B2B-клиентов',
                    'Корпоративный сайт для строительной и снабженческой компании: 8 разделов для тендеров и B2B-клиентов',
                ],
                'meta_title_az' => [
                    'Tikinti Şirkəti Üçün Sayt 2027: Tender və B2B | RS Code',
                    'Tikinti Şirkəti Üçün Sayt: Tender və B2B | RS Code',
                ],
                'meta_title_en' => [
                    'Construction Company Website 2027: Tenders & B2B | RS Code',
                    'Construction Company Website: Tenders & B2B | RS Code',
                ],
                'meta_title_ru' => [
                    'Сайт для строительной компании 2027 | RS Code',
                    'Сайт для строительной компании | RS Code',
                ],
            ],
            62 => [
                'title_az' => [
                    'Hüquq Firması və Vəkil üçün Sayt 2027: Etibar, Hüquqi Bloq və SEO',
                    'Hüquq Firması və Vəkil üçün Sayt: Etibar, Hüquqi Bloq və SEO',
                ],
                'title_en' => [
                    'Law Firm and Lawyer Website in Azerbaijan 2027: Trust, a Legal Blog and SEO',
                    'Law Firm and Lawyer Website in Azerbaijan: Trust, a Legal Blog and SEO',
                ],
                'title_ru' => [
                    'Сайт для юридической фирмы и адвоката 2027: доверие, юридический блог и SEO',
                    'Сайт для юридической фирмы и адвоката: доверие, юридический блог и SEO',
                ],
                'meta_title_az' => [
                    'Hüquq Firması və Vəkil üçün Sayt 2027 | RS Code',
                    'Hüquq Firması və Vəkil üçün Sayt | RS Code',
                ],
                'meta_title_en' => [
                    'Law Firm Website Azerbaijan 2027 | RS Code',
                    'Law Firm Website Azerbaijan | RS Code',
                ],
                'meta_title_ru' => [
                    'Сайт для юрфирмы и адвоката 2027 | RS Code',
                    'Сайт для юрфирмы и адвоката | RS Code',
                ],
            ],
            63 => [
                'title_az' => [
                    'Biznesinizi ChatGPT, Gemini və Google AI Cavablarında Necə Göstərmək Olar? 2027 Bələdçisi',
                    'Biznesinizi ChatGPT, Gemini və Google AI Cavablarında Necə Göstərmək Olar? Praktik Bələdçi',
                ],
                'title_en' => [
                    'How to Get Your Business into ChatGPT, Gemini and Google AI Answers: 2027 Guide',
                    'How to Get Your Business into ChatGPT, Gemini and Google AI Answers: A Practical Guide',
                ],
                'title_ru' => [
                    'Как попасть в ответы ChatGPT, Gemini и Google AI: руководство для бизнеса 2027',
                    'Как попасть в ответы ChatGPT, Gemini и Google AI: руководство для бизнеса',
                ],
                'meta_title_az' => [
                    'ChatGPT və Google AI-da Necə Görünmək Olar? 2027 | RS Code',
                    'ChatGPT və Google AI-da Necə Görünmək Olar? | RS Code',
                ],
                'meta_title_en' => [
                    'How to Appear in ChatGPT & Google AI Answers 2027 | RS Code',
                    'How to Appear in ChatGPT & Google AI Answers | RS Code',
                ],
                'meta_title_ru' => [
                    'Как попасть в ответы ChatGPT и Google AI 2027 | RS Code',
                    'Как попасть в ответы ChatGPT и Google AI | RS Code',
                ],
            ],
            64 => [
                'title_az' => [
                    'Klinika və Tibb Mərkəzi üçün Sayt 2027: Həkimlər, Onlayn Növbə və Yerli SEO',
                    'Klinika və Tibb Mərkəzi üçün Sayt: Həkimlər, Onlayn Növbə və Yerli SEO',
                ],
                'title_en' => [
                    'Clinic and Medical Centre Website in Azerbaijan 2027: Doctors, Online Booking and Local SEO',
                    'Clinic and Medical Centre Website in Azerbaijan: Doctors, Online Booking and Local SEO',
                ],
                'title_ru' => [
                    'Сайт для клиники и медицинского центра 2027: врачи, онлайн-запись и локальное SEO',
                    'Сайт для клиники и медицинского центра: врачи, онлайн-запись и локальное SEO',
                ],
                'meta_title_az' => [
                    'Klinika və Tibb Mərkəzi üçün Sayt 2027 | RS Code',
                    'Klinika və Tibb Mərkəzi üçün Sayt | RS Code',
                ],
                'meta_title_en' => [
                    'Clinic Website Azerbaijan 2027 | RS Code',
                    'Clinic Website Azerbaijan | RS Code',
                ],
                'meta_title_ru' => [
                    'Сайт для клиники и медцентра 2027 | RS Code',
                    'Сайт для клиники и медцентра | RS Code',
                ],
            ],
            65 => [
                'title_az' => [
                    'Restoran və Kafe üçün Sayt 2027: Menyu, Rezervasiya, Onlayn Sifariş və Yerli SEO',
                    'Restoran və Kafe üçün Sayt: Menyu, Rezervasiya, Onlayn Sifariş və Yerli SEO',
                ],
                'title_en' => [
                    'Restaurant and Cafe Website in Azerbaijan 2027: Menu, Reservations, Online Ordering and Local SEO',
                    'Restaurant and Cafe Website in Azerbaijan: Menu, Reservations, Online Ordering and Local SEO',
                ],
                'title_ru' => [
                    'Сайт для ресторана и кафе 2027: меню, бронирование, онлайн-заказ и локальное SEO',
                    'Сайт для ресторана и кафе: меню, бронирование, онлайн-заказ и локальное SEO',
                ],
                'meta_title_az' => [
                    'Restoran və Kafe üçün Sayt 2027 | RS Code',
                    'Restoran və Kafe üçün Sayt | RS Code',
                ],
                'meta_title_en' => [
                    'Restaurant Website Azerbaijan 2027 | RS Code',
                    'Restaurant Website Azerbaijan | RS Code',
                ],
                'meta_title_ru' => [
                    'Сайт для ресторана и кафе 2027 | RS Code',
                    'Сайт для ресторана и кафе | RS Code',
                ],
            ],
            66 => [
                'title_az' => [
                    'Google Classroom, WhatsApp Qrupu, Excel, yoxsa Kursometr? Müəllim və Repetitor üçün Hansı Alət Daha Yaxşıdır (2027)',
                    'Google Classroom, WhatsApp Qrupu, Excel, yoxsa Kursometr? Müəllim və Repetitor üçün Hansı Alət Daha Yaxşıdır',
                ],
                'title_en' => [
                    'Google Classroom, a WhatsApp Group, Excel or Kursometr? Which Tool Is Best for Teachers and Tutors (2027)',
                    'Google Classroom, a WhatsApp Group, Excel or Kursometr? Which Tool Is Best for Teachers and Tutors',
                ],
                'title_ru' => [
                    'Google Classroom, группа WhatsApp, Excel или Kursometr? Какой инструмент лучше для учителя и репетитора (2027)',
                    'Google Classroom, группа WhatsApp, Excel или Kursometr? Какой инструмент лучше для учителя и репетитора',
                ],
                'meta_title_az' => [
                    'Google Classroom Alternativi: Classroom, WhatsApp, Excel və Kursometr 2027 | RS Code',
                    'Google Classroom Alternativi: Classroom, WhatsApp, Excel və Kursometr | RS Code',
                ],
                'meta_title_en' => [
                    'Google Classroom Alternative: Classroom vs WhatsApp vs Excel vs Kursometr 2027 | RS Code',
                    'Google Classroom Alternative: Classroom vs WhatsApp vs Excel vs Kursometr | RS Code',
                ],
                'meta_title_ru' => [
                    'Альтернатива Google Classroom: Classroom, WhatsApp, Excel или Kursometr 2027 | RS Code',
                    'Альтернатива Google Classroom: Classroom, WhatsApp, Excel или Kursometr | RS Code',
                ],
            ],
            67 => [
                'title_az' => [
                    'Onlayn Test Necə Hazırlanır: Müəllim və Repetitorlar üçün Vaxtlı Sınaq, Avtomatik Nəticə (2027)',
                    'Onlayn Test Necə Hazırlanır: Müəllim və Repetitorlar üçün Vaxtlı Sınaq, Avtomatik Nəticə',
                ],
                'title_en' => [
                    'How to Create Online Tests: Timed Mock Exams and Automatic Results for Teachers and Tutors (2027)',
                    'How to Create Online Tests: Timed Mock Exams and Automatic Results for Teachers and Tutors',
                ],
                'title_ru' => [
                    'Как создать онлайн-тест: пробные экзамены с таймером и автоматическими результатами для учителей и репетиторов (2027)',
                    'Как создать онлайн-тест: пробные экзамены с таймером и автоматическими результатами для учителей и репетиторов',
                ],
                'meta_title_az' => [
                    'Onlayn Test Hazırlamaq: Müəllim üçün Sınaq 2027 | RS Code',
                    'Onlayn Test Hazırlamaq: Müəllim üçün Sınaq | RS Code',
                ],
                'meta_title_en' => [
                    'How to Create Online Tests for Teachers 2027 | RS Code',
                    'How to Create Online Tests for Teachers | RS Code',
                ],
                'meta_title_ru' => [
                    'Как создать онлайн-тест для учителя 2027 | RS Code',
                    'Как создать онлайн-тест для учителя | RS Code',
                ],
            ],
            68 => [
                'title_az' => [
                    'Müəllim və Repetitor üçün Şəxsi Sayt 2027: Tələbə Tapmaq, Etibar Qazanmaq və Dərsləri Bir Yerdən İdarə Etmək',
                    'Müəllim və Repetitor üçün Şəxsi Sayt: Tələbə Tapmaq, Etibar Qazanmaq və Dərsləri Bir Yerdən İdarə Etmək',
                ],
                'title_en' => [
                    'Personal Website for Teachers and Tutors 2027: Find Students, Build Trust and Manage Lessons in One Place',
                    'Personal Website for Teachers and Tutors: Find Students, Build Trust and Manage Lessons in One Place',
                ],
                'title_ru' => [
                    'Личный сайт для учителя и репетитора 2027: как найти учеников, завоевать доверие и управлять занятиями в одном месте',
                    'Личный сайт для учителя и репетитора: как найти учеников, завоевать доверие и управлять занятиями в одном месте',
                ],
                'meta_title_az' => [
                    'Müəllim və Repetitor üçün Şəxsi Sayt 2027 | RS Code',
                    'Müəllim və Repetitor üçün Şəxsi Sayt | RS Code',
                ],
                'meta_title_en' => [
                    'Personal Website for Teachers & Tutors 2027 | RS Code',
                    'Personal Website for Teachers & Tutors | RS Code',
                ],
                'meta_title_ru' => [
                    'Личный сайт для учителя и репетитора 2027 | RS Code',
                    'Личный сайт для учителя и репетитора | RS Code',
                ],
            ],
            69 => [
                'title_az' => [
                    'Repetitor və Kurs Mərkəzi Valideynlərlə Necə İşləsin: Nəticə Hesabatı, Davamiyyət və Dərs Haqqı İzləmə (2027)',
                    'Repetitor və Kurs Mərkəzi Valideynlərlə Necə İşləsin: Nəticə Hesabatı, Davamiyyət və Dərs Haqqı İzləmə',
                ],
                'title_en' => [
                    'How Tutors and Course Centres Should Work with Parents: Progress Reports, Attendance and Fee Tracking (2027)',
                    'How Tutors and Course Centres Should Work with Parents: Progress Reports, Attendance and Fee Tracking',
                ],
                'title_ru' => [
                    'Как репетитору и курсам работать с родителями: отчёты об успеваемости, посещаемость и учёт оплат (2027)',
                    'Как репетитору и курсам работать с родителями: отчёты об успеваемости, посещаемость и учёт оплат',
                ],
                'meta_title_az' => [
                    'Repetitor Ödəniş və Valideyn Hesabatı 2027 | RS Code',
                    'Repetitor Ödəniş və Valideyn Hesabatı | RS Code',
                ],
                'meta_title_en' => [
                    'Tutor Parent Reports and Payment Tracking 2027 | RS Code',
                    'Tutor Parent Reports and Payment Tracking | RS Code',
                ],
                'meta_title_ru' => [
                    'Репетитор: отчёты родителям и учёт оплат 2027 | RS Code',
                    'Репетитор: отчёты родителям и учёт оплат | RS Code',
                ],
            ],
            72 => [
                'title_az' => [
                    'Onlayn Dərs Necə Təşkil Olunur: Zoom, Google Meet, Dərs Yazıları və Materialların Paylaşılması (2027)',
                    'Onlayn Dərs Necə Təşkil Olunur: Zoom, Google Meet, Dərs Yazıları və Materialların Paylaşılması',
                ],
                'title_en' => [
                    'How to Run Online Lessons: Zoom, Google Meet, Lesson Recordings and Sharing Materials (2027)',
                    'How to Run Online Lessons: Zoom, Google Meet, Lesson Recordings and Sharing Materials',
                ],
                'title_ru' => [
                    'Как проводить онлайн-уроки: Zoom, Google Meet, записи уроков и обмен материалами (2027)',
                    'Как проводить онлайн-уроки: Zoom, Google Meet, записи уроков и обмен материалами',
                ],
                'meta_title_az' => [
                    'Onlayn Dərs Necə Təşkil Olunur 2027 | RS Code',
                    'Onlayn Dərs Necə Təşkil Olunur | RS Code',
                ],
                'meta_title_en' => [
                    'How to Run Online Lessons 2027 | RS Code',
                    'How to Run Online Lessons | RS Code',
                ],
                'meta_title_ru' => [
                    'Как проводить онлайн-уроки 2027 | RS Code',
                    'Как проводить онлайн-уроки | RS Code',
                ],
            ],
            73 => [
                'title_az' => [
                    'Repetitor Dərs Haqqını Necə Müəyyənləşdirsin: Saatlıq, Paket və Aylıq Ödəniş, Buraxılan Dərslər və Endirim Qaydaları (2027)',
                    'Repetitor Dərs Haqqını Necə Müəyyənləşdirsin: Saatlıq, Paket və Aylıq Ödəniş, Buraxılan Dərslər və Endirim Qaydaları',
                ],
                'title_en' => [
                    'How Tutors Should Set Lesson Prices: Per Lesson, Packages and Monthly Fees, Missed Lessons and Discount Rules (2027)',
                    'How Tutors Should Set Lesson Prices: Per Lesson, Packages and Monthly Fees, Missed Lessons and Discount Rules',
                ],
                'title_ru' => [
                    'Как репетитору установить цену за урок: поурочная, пакетная и помесячная оплата, пропуски и скидки (2027)',
                    'Как репетитору установить цену за урок: поурочная, пакетная и помесячная оплата, пропуски и скидки',
                ],
                'meta_title_az' => [
                    'Repetitor Dərs Haqqı Necə Təyin Olunur 2027 | RS Code',
                    'Repetitor Dərs Haqqı Necə Təyin Olunur | RS Code',
                ],
                'meta_title_en' => [
                    'How Tutors Should Set Lesson Prices 2027 | RS Code',
                    'How Tutors Should Set Lesson Prices | RS Code',
                ],
                'meta_title_ru' => [
                    'Как репетитору установить цену за урок 2027 | RS Code',
                    'Как репетитору установить цену за урок | RS Code',
                ],
            ],
            74 => [
                'title_az' => [
                    'Ev Tapşırığı Sistemi: Müəllim Tapşırıqları Necə Verir, Yoxlayır və İzləyir — Dəftər, WhatsApp, yoxsa Platforma (2027)',
                    'Ev Tapşırığı Sistemi: Müəllim Tapşırıqları Necə Verir, Yoxlayır və İzləyir — Dəftər, WhatsApp, yoxsa Platforma',
                ],
                'title_en' => [
                    'Homework System for Teachers: How to Set, Check and Track Assignments — Notebook, WhatsApp or a Platform (2027)',
                    'Homework System for Teachers: How to Set, Check and Track Assignments — Notebook, WhatsApp or a Platform',
                ],
                'title_ru' => [
                    'Система домашних заданий: как учителю задавать, проверять и отслеживать задания — тетрадь, WhatsApp или платформа (2027)',
                    'Система домашних заданий: как учителю задавать, проверять и отслеживать задания — тетрадь, WhatsApp или платформа',
                ],
                'meta_title_az' => [
                    'Ev Tapşırığı Sistemi Müəllim üçün 2027 | RS Code',
                    'Ev Tapşırığı Sistemi Müəllim üçün | RS Code',
                ],
                'meta_title_en' => [
                    'Homework System for Teachers 2027 | RS Code',
                    'Homework System for Teachers | RS Code',
                ],
                'meta_title_ru' => [
                    'Система домашних заданий для учителя 2027 | RS Code',
                    'Система домашних заданий для учителя | RS Code',
                ],
            ],
            75 => [
                'title_az' => [
                    'Kurs Mərkəzi üçün Sayt və Google-da Görünmək: Kurs Səhifələri, Yerli SEO və Qeydiyyat Forması (2027)',
                    'Kurs Mərkəzi üçün Sayt və Google-da Görünmək: Kurs Səhifələri, Yerli SEO və Qeydiyyat Forması',
                ],
                'title_en' => [
                    'Course Centre Website and Google Visibility: Course Pages, Local SEO and a Registration Form (2027)',
                    'Course Centre Website and Google Visibility: Course Pages, Local SEO and a Registration Form',
                ],
                'title_ru' => [
                    'Сайт для учебного центра и видимость в Google: страницы курсов, локальное SEO и форма записи (2027)',
                    'Сайт для учебного центра и видимость в Google: страницы курсов, локальное SEO и форма записи',
                ],
                'meta_title_az' => [
                    'Kurs Mərkəzi üçün Sayt və SEO 2027 | RS Code',
                    'Kurs Mərkəzi üçün Sayt və SEO | RS Code',
                ],
                'meta_title_en' => [
                    'Course Centre Website and SEO 2027 | RS Code',
                    'Course Centre Website and SEO | RS Code',
                ],
                'meta_title_ru' => [
                    'Сайт и SEO для учебного центра 2027 | RS Code',
                    'Сайт и SEO для учебного центра | RS Code',
                ],
            ],
            76 => [
                'title_az' => [
                    'Elektron Davamiyyət Uçotu: Kurs Mərkəzi və Repetitor üçün Jurnal, Excel, yoxsa Kursometr (2027)',
                    'Elektron Davamiyyət Uçotu: Kurs Mərkəzi və Repetitor üçün Jurnal, Excel, yoxsa Kursometr',
                ],
                'title_en' => [
                    'Electronic Attendance Tracking for Course Centres and Tutors: Paper Register, Excel or Kursometr (2027)',
                    'Electronic Attendance Tracking for Course Centres and Tutors: Paper Register, Excel or Kursometr',
                ],
                'title_ru' => [
                    'Электронный учёт посещаемости для учебного центра и репетитора: журнал, Excel или Kursometr (2027)',
                    'Электронный учёт посещаемости для учебного центра и репетитора: журнал, Excel или Kursometr',
                ],
                'meta_title_az' => [
                    'Elektron Davamiyyət Uçotu Kurs Mərkəzi 2027 | RS Code',
                    'Elektron Davamiyyət Uçotu Kurs Mərkəzi | RS Code',
                ],
                'meta_title_en' => [
                    'Attendance Tracking for Course Centres 2027 | RS Code',
                    'Attendance Tracking for Course Centres | RS Code',
                ],
                'meta_title_ru' => [
                    'Учёт посещаемости в учебном центре 2027 | RS Code',
                    'Учёт посещаемости в учебном центре | RS Code',
                ],
            ],
            77 => [
                'title_az' => [
                    'Kurs Mərkəzi Necə Açılır: Niş, Hüquqi Forma, Müəllimlər, Qiymət, Marketinq və İlk 90 Gün (2027)',
                    'Kurs Mərkəzi Necə Açılır: Niş, Hüquqi Forma, Müəllimlər, Qiymət, Marketinq və İlk 90 Gün',
                ],
                'title_en' => [
                    'How to Open a Course Centre: Niche, Legal Form, Teachers, Pricing, Marketing and the First 90 Days (2027)',
                    'How to Open a Course Centre: Niche, Legal Form, Teachers, Pricing, Marketing and the First 90 Days',
                ],
                'title_ru' => [
                    'Как открыть учебный центр: ниша, правовая форма, преподаватели, цены, маркетинг и первые 90 дней (2027)',
                    'Как открыть учебный центр: ниша, правовая форма, преподаватели, цены, маркетинг и первые 90 дней',
                ],
                'meta_title_az' => [
                    'Kurs Mərkəzi Necə Açılır 2027: Addım-addım | RS Code',
                    'Kurs Mərkəzi Necə Açılır: Addım-addım | RS Code',
                ],
                'meta_title_en' => [
                    'How to Open a Course Centre 2027: Step by Step | RS Code',
                    'How to Open a Course Centre: Step by Step | RS Code',
                ],
                'meta_title_ru' => [
                    'Как открыть учебный центр 2027: пошагово | RS Code',
                    'Как открыть учебный центр: пошагово | RS Code',
                ],
            ],
            83 => [
                'title_az' => [
                    'Kurs Mərkəzinə Tələbə Necə Cəlb Olunur və Saxlanılır: Kanallar, Sınaq Dərsi, Tələbə Başına Xərc və Tələbə İtkisi (2027)',
                    'Kurs Mərkəzinə Tələbə Necə Cəlb Olunur və Saxlanılır: Kanallar, Sınaq Dərsi, Tələbə Başına Xərc və Tələbə İtkisi',
                ],
                'title_en' => [
                    'How a Course Centre Attracts and Retains Students: Channels, Trial Lessons, Cost per Student and Drop-outs (2027)',
                    'How a Course Centre Attracts and Retains Students: Channels, Trial Lessons, Cost per Student and Drop-outs',
                ],
                'title_ru' => [
                    'Как учебному центру привлечь и удержать учеников: каналы, пробный урок, стоимость ученика и отток (2027)',
                    'Как учебному центру привлечь и удержать учеников: каналы, пробный урок, стоимость ученика и отток',
                ],
                'meta_title_az' => [
                    'Kurs Mərkəzinə Tələbə Cəlb Etmək və Saxlamaq 2027 | RS Code',
                    'Kurs Mərkəzinə Tələbə Cəlb Etmək və Saxlamaq | RS Code',
                ],
                'meta_title_en' => [
                    'How to Attract and Retain Students for a Course Centre 2027 | RS Code',
                    'How to Attract and Retain Students for a Course Centre | RS Code',
                ],
                'meta_title_ru' => [
                    'Как привлечь и удержать учеников учебного центра 2027 | RS Code',
                    'Как привлечь и удержать учеников учебного центра | RS Code',
                ],
            ],
            84 => [
                'title_az' => [
                    'Mağaza və Market üçün Kassa Proqramı 2027: Market, Geyim, Telefon, Tikinti, Avto Hissələri və Topdan Satış',
                    'Mağaza və Market üçün Kassa Proqramı: Market, Geyim, Telefon, Tikinti, Avto Hissələri və Topdan Satış',
                ],
                'title_en' => [
                    'POS Software for Grocery and Retail Stores 2027: Grocery, Clothing, Phones, Construction Materials, Auto Parts and Wholesale',
                    'POS Software for Grocery and Retail Stores: Grocery, Clothing, Phones, Construction Materials, Auto Parts and Wholesale',
                ],
                'title_ru' => [
                    'Кассовая программа для магазина 2027: продукты, одежда, телефоны, стройматериалы, автозапчасти и опт',
                    'Кассовая программа для магазина: продукты, одежда, телефоны, стройматериалы, автозапчасти и опт',
                ],
                'meta_title_az' => [
                    'Market və Mağaza üçün Kassa Proqramı 2027 | RS Code',
                    'Market və Mağaza üçün Kassa Proqramı | RS Code',
                ],
                'meta_title_en' => [
                    'POS Software for Grocery and Retail Stores 2027 | RS Code',
                    'POS Software for Grocery and Retail Stores | RS Code',
                ],
                'meta_title_ru' => [
                    'Кассовая программа для магазина 2027 | RS Code',
                    'Кассовая программа для магазина | RS Code',
                ],
            ],
            87 => [
                'title_az' => [
                    'LMS Nədir? Sadə İzah, Funksiyalar, Növlər, Nümunələr və LMS Necə Seçilir (2027)',
                    'LMS Nədir? Sadə İzah, Funksiyalar, Növlər, Nümunələr və LMS Necə Seçilir',
                ],
                'title_en' => [
                    'What Is an LMS? A Simple Explanation, Features, Types, Examples and How to Choose One (2027)',
                    'What Is an LMS? A Simple Explanation, Features, Types, Examples and How to Choose One',
                ],
                'title_ru' => [
                    'Что такое LMS? Простое объяснение, функции, виды, примеры и как выбрать систему (2027)',
                    'Что такое LMS? Простое объяснение, функции, виды, примеры и как выбрать систему',
                ],
                'meta_title_az' => [
                    'LMS Nədir? Sadə İzah, Növlər və Nümunələr (2027) | RS Code',
                    'LMS Nədir? Sadə İzah, Növlər və Nümunələr | RS Code',
                ],
                'meta_title_en' => [
                    'What Is an LMS? Simple Explanation, Types, Examples (2027) | RS Code',
                    'What Is an LMS? Simple Explanation, Types, Examples | RS Code',
                ],
                'meta_title_ru' => [
                    'Что такое LMS? Простое объяснение, виды и примеры (2027) | RS Code',
                    'Что такое LMS? Простое объяснение, виды и примеры | RS Code',
                ],
            ],
            91 => [
                'title_az' => [
                    'WhatsApp, Instagram və Facebook Mesajlarını Bir Paneldə İdarə Etmək: Biznes üçün Omnichannel CRM (2027)',
                    'WhatsApp, Instagram və Facebook Mesajlarını Bir Paneldə İdarə Etmək: Biznes üçün Omnichannel CRM',
                ],
                'title_en' => [
                    'Managing WhatsApp, Instagram and Facebook Messages in One Inbox: Omnichannel CRM for Business (2027)',
                    'Managing WhatsApp, Instagram and Facebook Messages in One Inbox: Omnichannel CRM for Business',
                ],
                'title_ru' => [
                    'Сообщения WhatsApp, Instagram и Facebook в одной панели: омниканальная CRM для бизнеса (2027)',
                    'Сообщения WhatsApp, Instagram и Facebook в одной панели: омниканальная CRM для бизнеса',
                ],
                'meta_title_az' => [
                    'WhatsApp, Instagram, Facebook Mesajları Bir Paneldə: CRM 2027 | RS Code',
                    'WhatsApp, Instagram, Facebook Mesajları Bir Paneldə: CRM | RS Code',
                ],
                'meta_title_en' => [
                    'WhatsApp, Instagram & Facebook in One Inbox: CRM 2027 | RS Code',
                    'WhatsApp, Instagram & Facebook in One Inbox: CRM | RS Code',
                ],
                'meta_title_ru' => [
                    'WhatsApp, Instagram и Facebook в одной панели: CRM 2027 | RS Code',
                    'WhatsApp, Instagram и Facebook в одной панели: CRM | RS Code',
                ],
            ],
            92 => [
                'title_az' => [
                    'Çoxdilli Sayt Hazırlanması 2027: İki və Üç Dilli Sayt (AZ, EN, RU) — Qiymət, hreflang və SEO',
                    'Çoxdilli Sayt Hazırlanması: İki və Üç Dilli Sayt (AZ, EN, RU) — Qiymət, hreflang və SEO',
                ],
                'title_en' => [
                    'Multilingual Website Development in Azerbaijan 2027: Two- and Three-Language Sites (AZ, EN, RU), Cost, hreflang and SEO',
                    'Multilingual Website Development in Azerbaijan: Two- and Three-Language Sites (AZ, EN, RU), Cost, hreflang and SEO',
                ],
                'title_ru' => [
                    'Многоязычный сайт в Азербайджане 2027: сайт на двух и трёх языках (AZ, EN, RU) — цена, hreflang и SEO',
                    'Многоязычный сайт в Азербайджане: сайт на двух и трёх языках (AZ, EN, RU) — цена, hreflang и SEO',
                ],
                'meta_title_az' => [
                    'Çoxdilli Sayt Hazırlanması 2027: İki və Üç Dilli Sayt | RS Code',
                    'Çoxdilli Sayt Hazırlanması: İki və Üç Dilli Sayt | RS Code',
                ],
                'meta_title_en' => [
                    'Multilingual Website Development Azerbaijan 2027 | RS Code',
                    'Multilingual Website Development Azerbaijan | RS Code',
                ],
                'meta_title_ru' => [
                    'Многоязычный сайт в Азербайджане 2027: цена и SEO | RS Code',
                    'Многоязычный сайт в Азербайджане: цена и SEO | RS Code',
                ],
            ],
            93 => [
                'title_az' => [
                    'Sayta Texniki Dəstək Xidməti 2027: Nələr Daxildir, Qiymət Necə Hesablanır və Saytı Kim Saxlamalı',
                    'Sayta Texniki Dəstək Xidməti: Nələr Daxildir, Qiymət Necə Hesablanır və Saytı Kim Saxlamalı',
                ],
                'title_en' => [
                    'Website Maintenance and Technical Support in Azerbaijan 2027: What It Includes, How Pricing Works and Who Should Look After Your Site',
                    'Website Maintenance and Technical Support in Azerbaijan: What It Includes, How Pricing Works and Who Should Look After Your Site',
                ],
                'title_ru' => [
                    'Техническая поддержка сайта в Азербайджане 2027: что входит, как считается цена и кто должен обслуживать сайт',
                    'Техническая поддержка сайта в Азербайджане: что входит, как считается цена и кто должен обслуживать сайт',
                ],
                'meta_title_az' => [
                    'Sayta Texniki Dəstək Xidməti 2027: Qiymət və Nələr Daxildir | RS Code',
                    'Sayta Texniki Dəstək Xidməti: Qiymət və Nələr Daxildir | RS Code',
                ],
                'meta_title_en' => [
                    'Website Maintenance & Support Azerbaijan 2027 | RS Code',
                    'Website Maintenance & Support Azerbaijan | RS Code',
                ],
                'meta_title_ru' => [
                    'Техподдержка сайта в Азербайджане 2027: цена и состав | RS Code',
                    'Техподдержка сайта в Азербайджане: цена и состав | RS Code',
                ],
            ],
        ];
    }

    public function run(): void
    {
        $map    = $this->titleMap();
        $ids    = array_values(array_unique(array_merge(array_keys($map), self::NOINDEX_EN)));
        $fields = ['id', 'noindex', 'noindex_langs', 'updated_at'];
        foreach (['title', 'meta_title', 'meta_description'] as $f) {
            foreach (['az', 'en', 'ru'] as $l) {
                $fields[] = $f . '_' . $l;
            }
        }

        $backupFile = 'seo-berpa-20261210-backup.json';
        if (!Storage::exists($backupFile)) {
            Storage::put($backupFile, json_encode([
                'rows'   => DB::table('blogs')->whereIn('id', $ids)->get($fields),
                'blog23' => DB::table('blogs')->where('id', 23)->first(),
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
            $this->command?->info("Backup: storage/app/{$backupFile}");
        }

        // 1) Plan F
        $f = DB::table('blogs')->whereIn('id', self::NOINDEX_EN)->where('noindex', false)
            ->where(fn ($q) => $q->whereNull('noindex_langs')->orWhere('noindex_langs', ''))
            ->update(['noindex_langs' => 'en']);
        $this->command?->info("F: EN noindex — {$f} yazı");

        // 2) Plan G
        $g = DB::table('blogs')->where('id', 23)->where('noindex', true)
            ->where('slug_az', 'ui-ux-dizayninda-2026-trendleri')->delete();
        $this->command?->info("G: #23 silindi — {$g}");

        // 3) «2027» başlıqları
        $changed = 0;
        $skipped = 0;
        foreach ($map as $id => $cols) {
            $row = DB::table('blogs')->where('id', $id)->first();
            if (!$row) {
                continue;
            }
            $upd = [];
            foreach ($cols as $col => [$old, $new]) {
                if ($row->$col === $old) {
                    $upd[$col] = $new;
                } elseif ($row->$col !== $new) {
                    $skipped++;
                    $this->command?->warn("#{$id} {$col}: gözlənilən dəyər deyil, toxunulmadı");
                }
            }
            if ($upd) {
                // query builder updated_at-ı avtomatik dəyişmir
                DB::table('blogs')->where('id', $id)->update($upd);
                $changed += count($upd);
            }
        }
        $this->command?->info("2027: {$changed} sahə yeniləndi, {$skipped} atlandı");
    }
}
