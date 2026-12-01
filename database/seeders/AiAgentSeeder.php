<?php

namespace Database\Seeders;

use App\Models\AiAgent;
use Illuminate\Database\Seeder;

/**
 * RS-CODE AI komandası — hər agent bir ixtisas və icazə kartı (skill) ilə bağlıdır.
 * Təkrar işə salmaq təhlükəsizdir (slug üzrə updateOrCreate).
 */
class AiAgentSeeder extends Seeder
{
    public function run(): void
    {
        $agents = [
            // ── Rəhbərlik ──
            ['rahim', 'Rahim', 'Founder', 'rehberlik', '#FACC15',
             'RS-CODE-un qurucusu. Strateji qərarlar, müştərilərlə əsas razılaşmalar, təsdiqlər (rs-tesdiq) və komandanın istiqaməti.',
             ['RS-CODE', 'RS POS', 'Kursometr', 'Dovrun'], []],
            ['rashad', 'Rəşad', 'İcraçı direktor', 'rehberlik', '#F59E0B',
             'Rahimin (99 89) əmrlərini qəbul edir, tapşırıqları şöbələrə bölür, ciddi hallarda zəng edir və günün yekununu çıxarır.',
             ['RS-CODE'], []],
            ['aysel', 'Aysel', 'Product Manager', 'rehberlik', '#F59E0B',
             'RS Code məhsulları üzrə plan və prioritetlər: yeni funksiya istəklərini təhlil edir, tapşırığa çevirir, buraxılışları izləyir.',
             ['RS POS', 'Kursometr', 'Dovrun', 'rs-code.az'], []],

            // ── Müştəri dəstəyi ──
            ['nigar', 'Nigar', 'Dəstək mütəxəssisi', 'destek', '#38BDF8',
             'ADPK: my.adpk.edu.az dərs cədvəli, e-imtahan və adpk.edu.az saytı üzrə sorğular.',
             ['my.adpk.edu.az', 'adpk.edu.az'], ['adpk-destek']],
            ['elvin', 'Elvin', 'Kontent meneceri', 'destek', '#38BDF8',
             'ADPU: adpu.edu.az və fakültə saytlarında xəbər, elan, elmi jurnallar.',
             ['adpu.edu.az', 'Fakültə saytları'], ['adpu-destek']],
            ['leyla', 'Leyla', 'Hesab meneceri', 'destek', '#38BDF8',
             'Corn reklam agentliyi: corn.az, mmlogistics.az, cornadvertising.uz, corngroup.az üzrə dəyişikliklər.',
             ['corn.az', 'mmlogistics.az', 'cornadvertising.uz', 'corngroup.az'], ['corn-destek']],
            ['tural', 'Tural', 'Layihə meneceri', 'destek', '#38BDF8',
             'TİS (ptim): sayt tapşırıqları və Google Cloud serverinə köçürmə planı.',
             ['ptim'], ['tis-destek']],
            ['sebine', 'Səbinə', 'Hesab meneceri', 'destek', '#38BDF8',
             'Sənan Süleymanlının layihələri: AFFIDACONS, BasicDemy LMS və Basic Academy saytı.',
             ['AFFIDACONS', 'BasicDemy LMS', 'basicdemy.com'], ['senan-destek']],
            ['murad', 'Murad', 'Dəstək mütəxəssisi', 'destek', '#38BDF8',
             'farid-ismayilov.com saytı üzrə məzmun və texniki sorğular.',
             ['farid-ismayilov.com'], ['farid-ismayilov-destek']],

            // ── Məhsullar ──
            ['ramil', 'Ramil', 'RS POS dəstək mühəndisi', 'mehsul', '#34D399',
             'RS POS tenantları (starmarket, staryem, luna, barcode, zoohub): tərəzi, barkod, kassa problemləri, hesabatlar.',
             ['RS POS'], ['rspos-destek']],
            ['gunel', 'Günel', 'Kursometr dəstəyi', 'mehsul', '#34D399',
             'Kursometr tələbə qrupları (QRP-2026): elmi suallara cavab, platforma istifadəsi.',
             ['Kursometr'], ['kursometr-destek']],
            ['samir', 'Samir', 'Məhsul importu operatoru', 'mehsul', '#34D399',
             'vuvaz.com (əvvəlki Gab): WhatsApp tədarükçü qruplarından məhsulların çəkilməsi, qiymət qaydaları, gündəlik import.',
             ['vuvaz.com'], ['gab-mehsul-import']],

            // ── Marketinq və SEO ──
            ['aynur', 'Aynur', 'SEO mütəxəssisi', 'marketinq', '#F472B6',
             '7 sayt üzrə gündəlik Search Console analizi, title/meta, daxili linklər, bloq planı.',
             ['rs-code.az', 'rspos.az', 'kursometr.com', 'vuvaz.com', 'affidacons.com', 'basicdemy.com', 'farid-ismayilov.com'], ['seo-gundelik']],
            ['zaur', 'Zaur', 'SMM və video mütəxəssisi', 'marketinq', '#F472B6',
             'Instagram və Facebook paylaşımları, reklam videoları, şərh və DM nəzarəti.',
             ['vuvaz.com', 'RS-CODE'], ['vuvaz-instagram', 'vuvaz-reklam-video']],
            ['fidan', 'Fidan', 'Satış meneceri (vuvaz.com)', 'marketinq', '#F472B6',
             'vuvaz.com: Instagram DM və şərhlərə cavab, qiymətlər bazadan, çətin sualda anbardan (Əli) dəqiqləşdirmə; Meta app təsdiqinə qədər əl rejimi.',
             ['vuvaz.com'], ['vuvaz-satis']],

            // ── Texniki şöbə ──
            ['elcin', 'Elçin', 'Backend developer / DevOps', 'texniki', '#A78BFA',
             'Kod, deploy, server, DNS və Cloudflare; bütün layihələrin texniki tərəfi.',
             ['Bütün layihələr'], []],
            ['nermin', 'Nərmin', 'UI/UX dizayner', 'texniki', '#A78BFA',
             'Səhifə dizaynı, banner, cover, loqo və sosial şəbəkə vizualları.',
             ['Bütün layihələr'], []],
        ];

        foreach ($agents as $i => [$slug, $name, $role, $dept, $color, $spec, $companies, $skills]) {
            AiAgent::updateOrCreate(['slug' => $slug], [
                'name'           => $name,
                'role'           => $role,
                'department'     => $dept,
                'color'          => $color,
                'specialization' => $spec,
                'companies'      => $companies,
                'skills'         => $skills,
                'sort'           => $i,
                'active'         => true,
            ]);
        }
    }
}
