<?php

return [
    'facebookTitle' => 'Facebook and Instagram Ads',

    // 2026-12-17 SEO: mövcud bloq yazısından köçürülən praktik bölmələr (partial: service-sections)
    'x_short' => '<strong>Short answer:</strong> Facebook and Instagram ads are paid placements shown to a chosen audience through Meta Ads Manager. A realistic start for a small business is about <strong>AZN 150–500 a month</strong> in ad spend, with setup and management paid separately. Results are measured by <strong>enquiries and cost per enquiry</strong>, not likes.',
    'x_sections' => [
        [
            'type' => 'ol',
            'title' => 'How we run a campaign',
            'items' => [
                '<strong>Goal:</strong> messages, lead forms, sales or awareness — this decides the campaign type.',
                '<strong>Audience:</strong> city, age, interests and lookalikes of existing customers.',
                '<strong>Creative:</strong> several versions of images, video and copy.',
                '<strong>Tracking:</strong> Meta Pixel and enquiry events on the website.',
                '<strong>Testing:</strong> the budget moves to the ads that bring cheaper enquiries.',
                '<strong>Reporting:</strong> number of enquiries and cost per enquiry.',
            ],
        ],
        [
            'type' => 'table',
            'title' => 'How much the ads cost',
            'head' => ['Question', 'Answer'],
            'rows' => [
                ['Meta\'s minimum budget', 'Usually USD 1 per day per ad set when charged per impression. Meta recommends starting with at least USD 5 per day for longer than 6 days'],
                ['Realistic start for a small business', 'About AZN 150 – 500 a month in ad spend (market estimate)'],
                ['VAT', '18% for advertisers billed to Azerbaijan since 1 September 2026. With a valid TIN, Meta does not add VAT to the invoice and the advertiser self-assesses it'],
                ['Specialist fee', 'Setup and management about AZN 150 – 600 a month, separate from ad spend (market estimate)'],
                ['When do results stabilise?', 'According to Meta, an ad set exits the learning phase after roughly 50 results within 7 days'],
            ],
            'note' => 'Based on Meta rules and market estimates. More: <a href="/blog-details/instagram-facebook-ads-cost-azerbaijan-2027" class="text-violet-300 underline">Instagram and Facebook ads cost</a>.',
        ],
        [
            'type' => 'list',
            'title' => '7 Mistakes That Waste Ad Money',
            'items' => [
                '<strong>Wrong objective:</strong> you need leads, but the ad is optimised for followers or reach.',
                '<strong>Splitting the budget too thin:</strong> five ad sets at AZN 2 a day each, none of which leaves the learning phase.',
                '<strong>Daily changes:</strong> changing the audience, creative or objective restarts learning. Give an ad at least a week.',
                '<strong>Slow replies:</strong> the ad brings WhatsApp messages but the reply comes three hours later. That lead is already with a competitor.',
                '<strong>Weak landing page:</strong> the ad points to a site that loads slowly on mobile with a 10-field form. See: <a href="/blog-details/website-not-generating-leads-ux-audit-2026" class="text-violet-300 underline">why a website doesn\'t generate leads</a>.',
                '<strong>No Pixel or Conversions API:</strong> Meta doesn\'t know who converted, so the algorithm can\'t learn.',
                '<strong>The same creative for months:</strong> the audience gets tired and cost per result rises. Prepare a new variant every 2–4 weeks.',
            ],
        ],
        [
            'type' => 'text',
            'title' => 'Do not lose the messages your ads bring',
            'paras' => [
                'Many ad clicks end as a Direct or WhatsApp message. Our own product <a href="/mehsullar/dovrun" class="text-violet-300 underline">Dovrun</a> collects Instagram, WhatsApp and Facebook conversations in one inbox and shares them between operators.',
            ],
        ],
    ],
    'x_faq_title' => 'Frequently asked questions',
    'x_faq' => [
        ['Is VAT charged on Meta ads in Azerbaijan?', 'Yes. Since 1 September 2026, Meta charges 18% VAT to advertisers billed to Azerbaijan. With a valid TIN, Meta does not add VAT to the invoice and the advertiser self-assesses the VAT.'],
        [
            'When do ads start working?',
            'Meta typically reviews ads within 24 hours. The first leads can arrive within days, but results stabilise once the ad set exits the learning phase (about 50 results in 7 days). Treat the first 1–2 weeks as a test.',
        ],
        ['Should I boost a post or use Ads Manager?', 'Boost is fine for awareness and event announcements. If you need leads and sales, a campaign built in Ads Manager with the "Leads" or "Messages" objective is more effective.'],
        ['Who pays the ad budget — me or the agency?', 'The most transparent option: you pay ad spend with your own card from your own ad account, and the agency only charges a fee. The account, audiences and data then stay with you.'],
    ],
];
