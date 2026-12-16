<?php

return [
    'googleTitle' => 'Google Ads',

    // 2026-12-17 SEO: mövcud bloq yazısından köçürülən praktik bölmələr (partial: service-sections)
    'x_short' => '<strong>Short answer:</strong> Google Ads is paid advertising in search results, on YouTube and on other websites; search ads are paid per click. A small business usually needs about <strong>AZN 300–1,500 a month</strong> in ad spend, paid directly to Google, while campaign setup and management are charged separately. Paid ads do not raise your organic (SEO) rankings: these are two different jobs.',
    'x_sections' => [
        [
            'type' => 'table',
            'title' => 'Campaign Types: Which One Do You Need?',
            'head' => ['Type', 'Where it appears', 'Best for'],
            'rows' => [
                ['Search', 'Google search results', 'Services and sales: highest-intent customers'],
                ['Performance Max', 'Search, YouTube, Gmail, Maps, websites', 'Online shops, accounts with plenty of conversion data'],
                ['Display', 'Banners on news and other sites', 'Brand awareness, remarketing'],
                ['Video (YouTube)', 'Before and during YouTube videos', 'Awareness, product launches'],
            ],
        ],
        [
            'type' => 'table',
            'title' => 'How Much Does Google Ads Cost?',
            'head' => ['Cost', 'Approximate (AZN)', 'Paid to'],
            'rows' => [
                ['Ad budget (small business)', '300 – 1,500 per month', 'Directly to Google'],
                ['Campaign setup', 'one-off 150 – 500', 'Specialist or agency'],
                ['Monthly management', '150 – 600 per month or 10–20% of budget', 'Specialist or agency'],
            ],
            'note' => 'Approximate market ranges. More: <a href="/blog-details/google-ads-azerbaijan-cost-guide-2027" class="text-violet-300 underline">Google Ads cost and budget</a>.',
        ],
        [
            'type' => 'ol',
            'title' => 'What we check in a campaign',
            'items' => [
                '<strong>Conversion tracking is set up:</strong> calls, WhatsApp clicks and form submissions are measured in Google Ads. Without this you cannot tell which keywords work.',
                '<strong>Negative keywords are added:</strong> searches that never bring customers, such as "free", "jobs", "course", "download", are excluded.',
                '<strong>Match types are considered:</strong> broad match on a weak account can spend budget on unrelated searches; phrase and exact match give more control at the start.',
                '<strong>Geography is correct:</strong> only the cities and districts you serve are selected.',
                '<strong>Ad schedule:</strong> ads are paused or reduced at hours when you cannot answer calls.',
                '<strong>Language and copy:</strong> Azerbaijani and Russian ads are set up separately, and the copy matches the search.',
                '<strong>Ad assets:</strong> call button, address, sitelinks, short benefits.',
                '<strong>Landing page:</strong> the offer in the ad is visible immediately, the page works well on mobile and has an enquiry button.',
                '<strong>Search terms report:</strong> real searches are reviewed weekly and irrelevant ones added to the negative list.',
                '<strong>The account is in your name:</strong> the business owns the Google Ads account; the agency only gets access.',
            ],
        ],
    ],
    'x_faq_title' => 'Frequently asked questions',
    'x_faq' => [
        [
            'How much budget do I need for Google Ads in Azerbaijan?',
            'A small business can start with roughly AZN 300–1,500 per month in ad budget. The exact amount depends on cost per click and competition in your industry. Management is paid separately.',
        ],
        ['Can Google spend more than my daily budget?', 'Yes, up to twice the average daily budget on a given day. But under Google\'s rules, monthly spend will not exceed 30.4 times the average daily budget.'],
        ['When do Google Ads results show?', 'Traffic can start as soon as ads are approved. But optimising the campaign and stabilising cost per enquiry usually takes 2–4 weeks of data.'],
        ['Can I run Google Ads without a website?', 'Partly, with call ads, but without a landing page Quality Score and results are usually weak. Even on a small budget, a simple landing page performs better.'],
    ],
];
