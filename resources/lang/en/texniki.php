<?php

return [
    'title' => 'Technical support',
    'tex1' => 'These are the problems people most often describe when they contact us for support:',
    'tex2' => 'The person who built the site takes far too long to make changes',
    'tex3' => 'Contact with the developer has been lost',
    'tex4' => 'The developer has moved to another job and can no longer help',
    'tex5' => 'The developer cannot add a feature the site needs',
    'tex6' => 'The developer asks an unrealistic price for a small change',
    'tex7' => 'What we do for your website',
    'tex8' => 'Speeding up page loading',
    'tex9' => 'Fixing technical faults',
    'tex10' => 'Building new pages and features',
    'tex11' => 'Changing the design',
    'tex12' => 'Adapting an old site to phones and all screen sizes',
    'tex13' => 'Integrating online payment and SMS services',
    'tex14' => 'Help with hosting and domains',
    'tex15' => '24-hour monitoring of site availability',
    'tex16' => 'Setting up company email and keeping it working',
    'tex17' => 'Other technical issues',

    // 2026-12-17 SEO: mövcud bloq yazısından köçürülən praktik bölmələr (partial: service-sections)
    'x_short' => '<strong>Short answer:</strong> Technical support is the regular work that keeps a website stable, secure and up to date: monitoring, backups, updates, bug fixes and small content changes. You can pay <strong>hourly</strong>, with a <strong>monthly plan</strong> or <strong>per task</strong>; we give the exact price after an initial audit of the site. We also take over sites built by someone else.',
    'x_sections' => [
        [
            'type' => 'table',
            'title' => 'What Technical Support Includes: A Monthly Checklist',
            'head' => ['Task', 'Frequency', 'Why'],
            'rows' => [
                ['Availability monitoring (uptime)', 'Continuous, automatic', 'Know the site is down before customers tell you'],
                ['Backups (files + database)', 'Daily or weekly', 'Restore the site after a failure, a mistake or an attack'],
                ['Test restore from a backup', 'Once a quarter', 'Make sure the backup actually works'],
                ['Security updates (CMS, plugins, libraries)', 'Monthly, and immediately for critical updates', 'Protection against known vulnerabilities'],
                ['Checking contact forms, order and payment flows', 'Monthly', 'Make sure enquiries are not being lost'],
                ['Speed and Core Web Vitals check', 'Monthly', 'Do not fall behind in Google or in user experience'],
                ['Search Console errors (indexing, mobile, security)', 'Monthly', 'Spot pages dropping out of the index and warnings in time'],
                ['Domain, hosting and SSL expiry dates', 'Monthly', 'Prevent the site going down because of a "forgotten payment"'],
                ['Business email working properly', 'Monthly', 'Make sure messages are delivered and do not land in spam'],
                ['Small content changes', 'As needed', 'Keep prices, contacts, images and texts current'],
            ],
        ],
        [
            'type' => 'table',
            'title' => 'Website Support Pricing: How It Is Calculated',
            'head' => ['Model', 'How it works', 'Best for', 'Risk'],
            'rows' => [
                ['Hourly billing', 'Work is measured in hours and billed at the end of the month', 'Business card sites that rarely change', 'Preventive work is often forgotten; people only call when something breaks'],
                ['Monthly plan', 'A fixed monthly fee: monitoring, backups, updates plus a set number of hours', 'Corporate sites, online stores, sites with regular content changes', 'The price of extra hours above the allowance must be agreed in advance'],
                ['Per task', 'A separate quote for each job', 'One-off fixes, new features, design changes', 'No regular oversight'],
            ],
        ],
        [
            'type' => 'list',
            'title' => 'Factors that affect the price',
            'items' => [
                '<strong>Site type:</strong> the risk and workload of a business card site and an online store taking payments are not comparable.',
                '<strong>Technology:</strong> WordPress with many plugins, a custom Laravel site or old undocumented code all take different amounts of time.',
                '<strong>State of the code:</strong> a site written by someone else without documentation needs an initial audit and "learning" time.',
                '<strong>Response time:</strong> the difference between "same business day" and "within 48 hours" is reflected in the price.',
                '<strong>Volume of content changes:</strong> one price change a month and ten new products a week are different jobs.',
                '<strong>Integrations:</strong> payment systems, SMS, a POS or a CRM add testing and update work.',
            ],
        ],
        [
            'type' => 'list',
            'title' => 'Lost contact with your developer: the access you need',
            'items' => [
                '<strong>Domain registrar:</strong> account, password and whose name the domain is in.',
                '<strong>Hosting panel:</strong> login, FTP/SSH details, database access.',
                '<strong>Site admin panel:</strong> an administrator account.',
                '<strong>Code:</strong> access to the Git repository (GitHub, GitLab, etc.) if there is one.',
                '<strong>DNS:</strong> access to Cloudflare or another DNS service.',
                '<strong>Google services:</strong> Search Console, Analytics, Google Business Profile, ad accounts.',
                '<strong>Email:</strong> the business email admin panel.',
            ],
        ],
        [
            'type' => 'text',
            'title' => 'How we take over a site',
            'paras' => [
                '<strong>Backup and audit.</strong> Before making any change, the new team should take a full backup. Then comes an audit: technology and versions, security, speed, Search Console errors, broken forms and features. The result is a prioritised list: what must be fixed now, what can wait and what should be rewritten.',
                '<strong>Change the passwords.</strong> Once the handover is complete, all passwords should be changed, old user accounts removed and two-factor login switched on.',
            ],
        ],
        [
            'type' => 'table',
            'title' => 'What a support contract should say',
            'head' => ['Clause', 'What to include'],
            'rows' => [
                ['Scope of work', 'What the monthly plan includes and what it does not (new features, design)'],
                ['Response time', 'Separate times for a critical problem (site down) and a normal request'],
                ['Hours allowance and extra hours', 'Price of extra hours above the allowance and how they are approved in advance'],
                ['Backups', 'Frequency, where they are stored and for how many days'],
                ['Reporting', 'A short list of work done at the end of each month'],
                ['Access and ownership', 'Domain, hosting and code in the client\'s name; handover of access when the contract ends'],
            ],
        ],
        [
            'type' => 'text',
            'title' => 'What we pay special attention to',
            'paras' => [
                '<strong>PHP version and server software.</strong> A large share of websites in Azerbaijan run on PHP: WordPress, Laravel and many ready-made admin panels. Every PHP version has an official support period. According to the official php.net table, <strong>security support for PHP 8.2 ends on 31 December 2026</strong>, while for PHP 8.3 the date is 31 December 2027. This means that in 2027 no new security fixes will be released for sites running PHP 8.2 or older. Changing the version is not just a button in the hosting panel. Old code may throw errors on a new version, and old plugins may stop working. The correct sequence is: take a backup, test the site on the new version in a staging environment, fix the errors, and only then switch the live site.',
                '<strong>CMS, plugins and libraries.</strong> On WordPress sites most of the risk comes not from the core but from plugins and themes. The more plugins there are, the more update and compatibility work there is. An important part of support is removing unused plugins, testing updates first and refusing "nulled" (cracked free copies of paid) plugins entirely. On custom sites such as Laravel, regularly updating Composer and npm dependencies plays the same role.',
            ],
        ],
    ],
    'x_faq_title' => 'Frequently asked questions',
    'x_faq' => [
        [
            'What does website technical support include?',
            'Usually continuous monitoring, backups, software and security updates, bug fixes, speed checks, oversight of domain, hosting and SSL expiry dates, and small content changes. New features and design changes are often billed as separate work.',
        ],
        [
            'How much does website support cost?',
            'There is no single price: it depends on the site type, technology, response time and the expected amount of work per month. Billing can be hourly, a monthly plan or per task. The exact amount is set after an initial audit of the site.',
        ],
        ['Are domain and hosting fees included in support?', 'Usually not. Renewing the domain and hosting is a separate yearly cost. Technical support covers making sure these services are renewed on time and work properly.'],
        ['Can you support a site built by someone else?', 'Yes. This requires access to the domain, hosting, admin panel and, ideally, the code. The first step is a full backup and an audit, followed by a prioritised plan of fixes.'],
        [
            'How often should a website be backed up?',
            'Daily for online stores and sites whose content changes often, weekly for sites that rarely change. At least one copy should be kept off the site\'s server, with a test restore once a quarter.',
        ],
        [
            'What should I do if my site runs on an old PHP version?',
            'Official security support for PHP 8.2 ends on 31 December 2026. Take a backup, test the site on a newer version in a staging environment, fix the errors and only then switch the live site. Changing the version without testing can break the site.',
        ],
    ],
    'x_by' => true,
];
