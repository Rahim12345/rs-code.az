<?php

return [
    'seoTitle' => 'SEO Services in Baku',

    // Xidmət səhifəsi əlavələri (service-extras partial)
    'x_short' => '<strong>Short answer:</strong> SEO is the technical, content and local work that gets your site higher in Google\'s organic (unpaid) results. Results usually show within <strong>3–6 months</strong>. An SEO audit costs <strong>AZN 150–500</strong> (one-off), monthly SEO <strong>AZN 300–1,000</strong>, more in competitive niches.',
    'x_prices_title' => 'SEO prices',
    'x_prices_head' => ['Service', 'Price (AZN)', 'What is included'],
    'x_prices' => [['SEO audit', '150 – 500, one-off', 'Technical check, speed, indexing, prioritised task list'], ['Monthly SEO', '300 – 1,000 / month', 'Keyword research, on-page optimisation, content, local SEO'], ['Competitive niches', '1,000 – 3,000+ / month', 'Extended content plan, link earning, several languages and regions']],
    'x_prices_note' => 'Prices are estimates and depend on competition and the current state of the site.',
    'x_faq_title' => 'Frequently asked questions',
    'x_faq' => [['When does SEO start working?', 'Usually within 3–6 months. Technical fixes can help quickly; competitive keywords take longer.'], ['Do you guarantee the #1 spot on Google?', 'No. Google itself states that no one can guarantee a specific ranking. We are accountable for measurable work: technical health, traffic and leads.'], ['What does SEO pricing depend on?', 'Competition in your niche, the technical state of the site, the number of pages and languages, target regions and how much new content is needed.'], ['SEO or Google Ads?', 'Ads bring traffic immediately but stop when you stop paying. SEO starts slower but brings long-term free traffic. We often run both together: <a href="/google-ads" class="text-violet-300 underline">Google Ads</a>.'], ['What is local SEO?', 'Work on your Google Business Profile, consistent address and contact details and reviews, so you appear on the map and in "near me" searches. See: <a href="/blog-details/how-to-create-google-business-profile-2026" class="text-violet-300 underline">how to create a Google Business Profile</a>.'], ['Is anything extra needed to appear in Google\'s AI answers?', 'According to Google\'s official guidance, AI Overviews and AI Mode have no special requirements: the page must be indexed and eligible to be shown in search results. Good SEO is exactly that work.']],

    // 2026-12-17 SEO: mövcud bloq yazısından köçürülən praktik bölmələr (partial: service-sections)
    'x_sections' => [
        [
            'type' => 'cards',
            'title' => 'What Does an SEO Service Include?',
            'items' => [
                [
                    'Technical SEO',
                    [
                        '<strong>Crawling and indexing:</strong> robots.txt, XML sitemap, canonical tags, broken pages (404), redirects (301), duplicate pages. If Google cannot see a page, it will not show it for any query.',
                        '<strong>Speed and mobile friendliness:</strong> Google\'s Core Web Vitals (LCP, INP, CLS), image sizes, caching. More: <a href="/blog-details/website-speed-core-web-vitals-2026" class="text-violet-300 underline">website speed and Core Web Vitals</a>.',
                        '<strong>hreflang on multilingual sites:</strong> linking the Azerbaijani, Russian and English versions correctly. Many customers in Azerbaijan search in Russian, so the Russian version is a separate source of traffic.',
                        '<strong>Structured data (schema.org):</strong> marking up company, article, service and Q&amp;A information for Google. The markup must match the visible text on the page.',
                    ],
                ],
                [
                    'On-page SEO',
                    [
                        'Writing each page\'s title and meta description to match the query.',
                        'Heading structure (H1, H2), internal links, image alt text.',
                        'A separate page for each service. The home page cannot rank for every keyword at once.',
                        'Short, clear URLs and 301 redirects from old URLs to new ones.',
                    ],
                ],
                [
                    'Keyword research and content',
                    [
                        'Finding the words customers actually search, separately in Azerbaijani and Russian, because the queries differ.',
                        'Understanding search intent: "what is SEO" is someone who wants to read, "SEO service price" is a customer close to buying.',
                        'Articles that answer customer questions: prices, comparisons, "how to choose", industry guides.',
                        'Updating old and weak pages, which often brings results faster than writing new ones.',
                    ],
                ],
                [
                    'Local SEO and Google Business Profile',
                    [
                        'Google Business Profile: the most important step for appearing on Maps and in "near me" searches. Step by step: <a href="/blog-details/how-to-create-google-business-profile-2026" class="text-violet-300 underline">how to create a Google Business Profile</a>.',
                        'The same name, address, phone and opening hours on the site, the profile and directories.',
                        'Customer reviews and timely replies to them.',
                        'A separate profile and a separate page for each branch, if you have several.',
                    ],
                ],
                [
                    'Links (backlinks)',
                    [
                        'Natural links from trustworthy sites: partners, news sites, industry directories, associations.',
                        'Staying away from spam and bought link packages. Google\'s spam policies treat buying and selling links to manipulate rankings as a violation. More: <a href="/what-is-backlink" class="text-violet-300 underline">what is a backlink</a>.',
                    ],
                ],
            ],
        ],
        [
            'type' => 'table',
            'title' => 'When Do Results Come?',
            'head' => ['Period', 'What happens'],
            'rows' => [
                ['Month 1', 'Audit, technical fixes, setting up Search Console and analytics'],
                ['Months 2–3', 'New and updated pages are indexed, first rankings appear for low-competition keywords'],
                ['Months 4–6', 'Movement on main keywords, more clicks and leads'],
                ['6+ months', 'More stable traffic; rankings strengthen as content and link work continue'],
            ],
        ],
        [
            'type' => 'list',
            'title' => 'How to Measure Results',
            'items' => [
                '<strong>Google Search Console:</strong> impressions, clicks, CTR and average position. This is Google\'s own data, and it is free.',
                '<strong>Indexed pages:</strong> are all important pages in the index, are there new errors?',
                '<strong>Movement by keyword group:</strong> look at groups of keywords per service, not a single word.',
                '<strong>Organic traffic:</strong> visits from the "Organic Search" channel in Google Analytics 4.',
                '<strong>Leads:</strong> calls, WhatsApp messages, forms, orders. This is the final goal of SEO.',
            ],
        ],
        [
            'type' => 'list',
            'title' => 'What changes the price?',
            'items' => [
                '<strong>Competition in your niche:</strong> "café Ganja" and "loan Baku" require completely different amounts of work.',
                '<strong>Technical state of the site:</strong> on an old, slow or badly built site the first months go into fixes.',
                '<strong>Number of pages and languages:</strong> a three-language site means three keyword lists and three times the content.',
                '<strong>Target regions:</strong> Baku only, the whole of Azerbaijan or a foreign market.',
                '<strong>Volume of new content:</strong> how many articles or new service pages are prepared each month.',
            ],
        ],
        [
            'type' => 'list',
            'title' => 'Free steps you can take before hiring an SEO service',
            'items' => [
                'Verify the site in Google Search Console and submit a sitemap. The "Pages" report shows which pages are not indexed.',
                'Create a Google Business Profile, fill in the category, opening hours and photos, and ask customers for reviews.',
                'Check that each main service has its own page with the service name and city in its title.',
                'Open the site on a phone: if it is slow or the buttons are small, write it down.',
                'List the 5 questions customers ask most often. Each one is a topic for a future article.',
            ],
        ],
        [
            'type' => 'list',
            'title' => 'Red Flags: Offers to Avoid',
            'items' => [
                '<strong>"Guaranteed #1 on Google":</strong> Google itself states that no one can guarantee a specific ranking. Such a promise is either false or a "guarantee" for a keyword nobody searches.',
                '<strong>Packages like "100 backlinks for 50 manat":</strong> cheap link packages usually come from spam sites and can harm the site.',
                '<strong>Hidden work:</strong> you are not shown what was done, and the report only lists rankings for a few keywords.',
                '<strong>Accounts in the agency\'s name:</strong> you are not given access to Search Console, Analytics or Google Business Profile.',
                '<strong>Automated or copied content:</strong> hundreds of near-identical pages, machine translation, text taken from other sites.',
                '<strong>"Results in a week":</strong> stable results in organic search this fast are not a realistic expectation.',
                '<strong>No contract, or a long mandatory one:</strong> the scope of work is not written down and leaving is hard.',
            ],
        ],
        [
            'type' => 'table',
            'title' => 'In-House Specialist, Agency or Freelancer?',
            'head' => ['Option', 'Advantage', 'Risk', 'Best for'],
            'rows' => [
                ['In-house SEO specialist', 'Knows the business well, works on your project full time', 'Salary and tax costs; one person rarely masters technical, content and link work', 'Large sites, online stores, a steady stream of content'],
                ['Agency', 'Technical, content and analytics in one place; process and reporting', 'Monthly fee; a small project can get less attention', 'Small and medium businesses, service companies, multilingual sites'],
                ['Freelancer', 'Usually cheaper, flexible', 'Dependence on one person; work stops during illness or busy periods', 'Small sites, a one-off audit or a narrow task'],
            ],
        ],
        [
            'type' => 'list',
            'title' => 'Checklist Before Ordering SEO',
            'items' => [
                'Which services and which region do you want customers for? Write them in one list.',
                'Are Search Console and Analytics set up, and are they in your name?',
                'Does each main service have its own page on the site?',
                'Does the site load quickly on a mobile phone?',
                'Has your Google Business Profile been created and verified?',
                'Does the quote describe the audit, the monthly scope of work and the report format?',
                'Has it been explained where links will come from?',
                'Who will write the content, and who will check its quality in Azerbaijani and Russian?',
                'Does the contract cover exit terms and handing over accounts?',
                'Do you have a budget for at least 6 months? Stopping SEO after 1–2 months usually means wasting the money.',
            ],
        ],
    ],
    'x_cases' => ['affidacons', 'basicdemy'],
];
