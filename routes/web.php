<?php

use App\Http\Controllers\Front\PagesController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FreeSeoAuditController;
use UniSharp\LaravelFilemanager\Lfm;

Route::group(['prefix' => 'filemanager', 'middleware' => ['auth']], static function () {
    Lfm::routes();
});

Route::prefix('admin')->middleware('isLogout')->group(function () {
    Route::get('/', static function () {
        return view('back.dashboard');
    });

    Route::get('/dashboard', static function () {
        return view('back.dashboard');
    });

    Route::get('/logout', 'App\Http\Controllers\Admin\AuthController@logout');

    // Profile
    Route::get('/profile', 'App\Http\Controllers\Admin\ProfileController@index')->name('admin.profile');
    Route::post('/profile/update', 'App\Http\Controllers\Admin\ProfileController@updateProfile')->name('admin.profile.update');
    Route::post('/profile/password', 'App\Http\Controllers\Admin\ProfileController@updatePassword')->name('admin.profile.password');
    Route::get('/profile/2fa-setup', 'App\Http\Controllers\Admin\ProfileController@setup2fa')->name('admin.2fa.setup');
    Route::post('/profile/2fa-enable', 'App\Http\Controllers\Admin\ProfileController@enable2fa')->name('admin.2fa.enable');
    Route::post('/profile/2fa-disable', 'App\Http\Controllers\Admin\ProfileController@disable2fa')->name('admin.2fa.disable');
    Route::post('/profile/backup/create',           'App\Http\Controllers\Admin\ProfileController@createBackup')->name('admin.backup.create');
    Route::get('/profile/backup/download/{file}',   'App\Http\Controllers\Admin\ProfileController@downloadBackup')->name('admin.backup.download');
    Route::delete('/profile/backup/delete/{file}',  'App\Http\Controllers\Admin\ProfileController@deleteBackup')->name('admin.backup.delete');
    Route::get('/partners', 'App\Http\Controllers\Admin\PartnerController@index');
    Route::post('/partners', 'App\Http\Controllers\Admin\PartnerController@store');
    Route::post('/edit-partner', 'App\Http\Controllers\Admin\PartnerController@edit')->name('edit.partner');
    Route::post('/delete-partner', 'App\Http\Controllers\Admin\PartnerController@delete');
    Route::post('/partner-reorder', 'App\Http\Controllers\Admin\PartnerController@reorder')->name('partner.reorder');


    Route::get('/about', 'App\Http\Controllers\Admin\AboutController@index');
    Route::get('/about/edit', 'App\Http\Controllers\Admin\AboutController@edit');
    Route::post('/about/edit', 'App\Http\Controllers\Admin\AboutController@update');

    // Notes
    Route::get('/notes', 'App\Http\Controllers\Admin\NoteController@index');
    Route::get('/notes/create', 'App\Http\Controllers\Admin\NoteController@create');
    Route::post('/notes', 'App\Http\Controllers\Admin\NoteController@store');
    Route::get('/notes/{id}/edit', 'App\Http\Controllers\Admin\NoteController@edit');
    Route::put('/notes/{id}', 'App\Http\Controllers\Admin\NoteController@update');
    Route::post('/notes/delete', 'App\Http\Controllers\Admin\NoteController@destroy');

    // Note Categories
    Route::get('/note-categories', 'App\Http\Controllers\Admin\NoteCategoryController@index');
    Route::get('/note-categories/create', 'App\Http\Controllers\Admin\NoteCategoryController@create');
    Route::post('/note-categories', 'App\Http\Controllers\Admin\NoteCategoryController@store');
    Route::get('/note-categories/{id}/edit', 'App\Http\Controllers\Admin\NoteCategoryController@edit');
    Route::put('/note-categories/{id}', 'App\Http\Controllers\Admin\NoteCategoryController@update');
    Route::post('/note-categories/delete', 'App\Http\Controllers\Admin\NoteCategoryController@destroy');

    Route::resource('services', ServiceController::class);

    Route::get('service-changer/{id}', [App\Http\Controllers\ServiceController::class, 'serviceChanger'])
        ->name('service.changer');

    Route::post('service-loader', [App\Http\Controllers\ServiceController::class, 'loader'])
        ->name('service.loader');

    Route::resource('product', App\Http\Controllers\ProductController::class);
    Route::post('product-order', [\App\Http\Controllers\ProductController::class, 'ordered'])
        ->name('product.order');
    Route::post('product-reorder', [\App\Http\Controllers\ProductController::class, 'reorder'])
        ->name('product.reorder');

    Route::get('product-image-deleter/{id}', [App\Http\Controllers\ProductImageController::class, 'deleter'])->name('image.deleter');
    Route::delete('product-image/{id}', [App\Http\Controllers\ProductImageController::class, 'destroyAjax'])->name('image.destroy');

    Route::post('img-ordered', [App\Http\Controllers\ProductImageController::class, 'ordered'])->name('image.ordered');

    Route::resource('company', \App\Http\Controllers\CompanyController::class);

    Route::resource('team', TeamController::class);
    Route::post('team-reorder', [TeamController::class, 'reorder'])->name('team.reorder');

    Route::get('/contacts',         'App\Http\Controllers\Admin\ContactAdminController@index');
    Route::get('/contacts/{id}',    'App\Http\Controllers\Admin\ContactAdminController@show');
    Route::post('/delete-contact',  'App\Http\Controllers\Admin\ContactAdminController@delete');

    // AI komanda — tapşırıqlar və 3D ofis
    Route::get('/ai-tasks', static fn () => redirect('/admin/ai-office?tasks=1' . (request('agent') ? '&agent=' . (int) request('agent') : '')));
    Route::post('/ai-tasks',             'App\Http\Controllers\Admin\AiTaskController@store');
    Route::post('/ai-tasks/{task}',      'App\Http\Controllers\Admin\AiTaskController@update');
    Route::post('/ai-tasks/{task}/delete','App\Http\Controllers\Admin\AiTaskController@destroy');
    Route::get('/ai-tasks/{task}/evidence', 'App\Http\Controllers\Admin\AiTaskController@evidence')->whereNumber('task');
    Route::get('/ai-evidence/{evidence}/file', 'App\Http\Controllers\Admin\AiTaskController@evidenceFile')->whereNumber('evidence');
    Route::get('/ai-office',             'App\Http\Controllers\Admin\AiOfficeController@index');
    Route::get('/ai-office/state',       'App\Http\Controllers\Admin\AiOfficeController@state');
    Route::get('/ai-office/tasks',       'App\Http\Controllers\Admin\AiOfficeController@tasks');

    Route::get('/brifs',              'App\Http\Controllers\Admin\BrifAdminController@index');
    Route::get('/brifs/{type}/{id}',  'App\Http\Controllers\Admin\BrifAdminController@show');
    Route::post('/delete-brif',       'App\Http\Controllers\Admin\BrifAdminController@delete');

    Route::get('/visitors', 'App\Http\Controllers\Admin\VisitorController@index');
    Route::get('/visitors/links', 'App\Http\Controllers\Admin\LinkClickAdminController@index');

    Route::get('/seo',            'App\Http\Controllers\Admin\SeoSettingsController@index');
    Route::post('/seo/robots',    'App\Http\Controllers\Admin\SeoSettingsController@saveRobots');

    Route::get('/settings',                   'App\Http\Controllers\Admin\SystemSettingsController@index')->name('admin.settings');
    Route::post('/settings/ai',               'App\Http\Controllers\Admin\SystemSettingsController@saveAi')->name('admin.settings.ai');
    Route::post('/settings/institution',      'App\Http\Controllers\Admin\SystemSettingsController@saveInstitution')->name('admin.settings.institution');
    Route::post('/settings/test-openai',      'App\Http\Controllers\Admin\SystemSettingsController@testOpenai')->name('admin.settings.test-openai');
    Route::post('/settings/maintenance',      'App\Http\Controllers\Admin\SystemSettingsController@toggleMaintenance')->name('admin.settings.maintenance');

    Route::get('/projects', 'App\Http\Controllers\Admin\ProjectController@index');
    Route::get('/add-project', 'App\Http\Controllers\Admin\ProjectController@index_add');
    Route::post('/add-project', 'App\Http\Controllers\Admin\ProjectController@store');
    Route::get('/edit-project/{id}', 'App\Http\Controllers\Admin\ProjectController@index_edit');
    Route::post('/edit-project/{id}', 'App\Http\Controllers\Admin\ProjectController@update');
    Route::post('/delete-project', 'App\Http\Controllers\Admin\ProjectController@delete');
    Route::post('/toggle-project-home/{id}', 'App\Http\Controllers\Admin\ProjectController@toggleHome');
    Route::delete('/project-image-delete/{id}', 'App\Http\Controllers\Admin\ProjectController@deleteImage');

    Route::get('/blogs', 'App\Http\Controllers\Admin\BlogController@index');
    Route::post('/blogs/ai-generate', 'App\Http\Controllers\Admin\BlogController@aiGenerate')->name('admin.blogs.ai-generate');
    Route::get('/add-blog', 'App\Http\Controllers\Admin\BlogController@index_add');
    Route::get('/edit-blog/{id}', 'App\Http\Controllers\Admin\BlogController@index_edit');
    Route::post('/edit-blog/{id}', 'App\Http\Controllers\Admin\BlogController@update');
    Route::post('/add-blog', 'App\Http\Controllers\Admin\BlogController@store');
    Route::post('/delete-blog', 'App\Http\Controllers\Admin\BlogController@delete');
    Route::post('/toggle-blog-noindex/{id}', 'App\Http\Controllers\Admin\BlogController@toggleNoindex');

    Route::get('/comments', 'App\Http\Controllers\Admin\CommentController@index');
    Route::get('/edit-comment/{id}', 'App\Http\Controllers\Admin\CommentController@index_edit');
    Route::post('/edit-comment/{id}', 'App\Http\Controllers\Admin\CommentController@update');
    Route::post('/delete-comment', 'App\Http\Controllers\Admin\CommentController@delete');

    // Gizli alət: müştəriyə giriş məlumatı (parol saxlanmır)
    Route::get('/tools/send-credentials', 'App\Http\Controllers\Admin\CredentialMailController@index')->name('admin.tools.send-credentials');
    Route::post('/tools/send-credentials', 'App\Http\Controllers\Admin\CredentialMailController@send')
        ->middleware('throttle:10,1')->name('admin.tools.send-credentials.send');
    Route::post('/tools/send-credentials/drafts', 'App\Http\Controllers\Admin\CredentialMailController@saveDraft')
        ->middleware('throttle:30,1')->name('admin.tools.send-credentials.draft');
    Route::delete('/tools/send-credentials/drafts/{id}', 'App\Http\Controllers\Admin\CredentialMailController@destroyDraft')
        ->whereNumber('id')->name('admin.tools.send-credentials.draft.delete');

    // Vakansiyalar — şəxsi iş axtarışı (job_watch.py API ilə doldurur)
    Route::get('/jobs', 'App\Http\Controllers\Admin\JobApplicationController@index')->name('admin.jobs');
    Route::post('/jobs/{job}', 'App\Http\Controllers\Admin\JobApplicationController@update')
        ->whereNumber('job')->name('admin.jobs.update');
    Route::post('/jobs/{job}/delete', 'App\Http\Controllers\Admin\JobApplicationController@destroy')
        ->whereNumber('job')->name('admin.jobs.delete');

});

Route::prefix('admin')->middleware('isLogin')->group(static function () {
    Route::get('/login', static function () {
        return view('back.login');
    });
    Route::post('/login', 'App\Http\Controllers\Admin\AuthController@login');
    Route::get('/2fa-challenge', 'App\Http\Controllers\Admin\AuthController@twofaChallenge')->name('2fa.challenge');
    Route::post('/2fa-challenge', 'App\Http\Controllers\Admin\AuthController@twofaVerify')->name('2fa.verify');
});

Route::post('/track-click', 'App\Http\Controllers\Front\LinkClickController@track')->name('track.click');
Route::get('/sitemap.xml', 'App\Http\Controllers\Front\SitemapController@index');
// Müvəqqəti (config/seo.php → cleanup_until): noindex/301 olunmuş URL-lər Google tərəfindən tez yenidən taransın
Route::get('/sitemap-cleanup.xml', 'App\Http\Controllers\Front\SitemapController@cleanup');
Route::get('/robots.txt',  'App\Http\Controllers\Front\RobotsController@index');
Route::get('/offline',     fn() => view('front.offline'));

Route::middleware('locale')->group(static function () {
    Route::get('/', "App\Http\Controllers\Front\IndexController@index");
    // 2026-12-10 SEO: ana səhifənin EN/RU versiyaları ayrıca URL-də (qarşılıqlı hreflang + x-default)
    Route::get('/en', "App\Http\Controllers\Front\IndexController@index");
    Route::get('/ru', "App\Http\Controllers\Front\IndexController@index");

    Route::post('/brif-modal-one', [PagesController::class, 'brifModalOne'])
        ->name('front.brif.modal.one');
    Route::post('/brif-modal-two', [PagesController::class, 'brifModalTwo'])
        ->name('front.brif.modal.two');
    Route::post('/brif-modal-three', [PagesController::class, 'brifModalThree'])
        ->name('front.brif.modal.three');
    Route::post('/brif-modal-four', [PagesController::class, 'brifModalFour'])
        ->name('front.brif.modal.four');
    Route::post('/brif-modal-five', [PagesController::class, 'brifModalFive'])
        ->name('front.brif.modal.five');


    Route::resource('free-seo-audit', FreeSeoAuditController::class);
    // About — AZ / EN / RU
    Route::get('/haqqimizda', "App\Http\Controllers\Front\AboutController@index");
    Route::get('/about',      "App\Http\Controllers\Front\AboutController@index");
    Route::get('/o-nas',      "App\Http\Controllers\Front\AboutController@index");

    // Contact — AZ / EN / RU
    Route::get('/elaqe',    "App\Http\Controllers\Front\ContactController@index");
    Route::get('/contact',  "App\Http\Controllers\Front\ContactController@index");
    Route::get('/kontakty', "App\Http\Controllers\Front\ContactController@index");
    Route::post('/contact', "App\Http\Controllers\Front\ContactController@mail")
        ->name('front.contact.mail');

    // Services — AZ / EN / RU
    Route::get('/xidmetler', "App\Http\Controllers\Front\ServiceController@index");
    Route::get('/services',  "App\Http\Controllers\Front\ServiceController@index");
    Route::get('/uslugi',    "App\Http\Controllers\Front\ServiceController@index");

    // Portfolio — AZ / EN / RU
    Route::get('/isler/{slug?}',        "App\Http\Controllers\Front\WorkController@index");
    Route::get('/portfolio/{slug?}',    "App\Http\Controllers\Front\WorkController@index")->name('front.portfolio');
    Route::get('/portfolio-ru/{slug?}', "App\Http\Controllers\Front\WorkController@index");

    Route::post('servis-loader', [PagesController::class, 'servisLoader'])
        ->name('front.servis.loader');

    Route::get('/portfolio/{slug?}/{id}/{productID}', [PagesController::class, 'prodoctDetails'])
        ->name('front.prodoct.details');

    // Blogs — AZ / EN / RU
    Route::get('/bloqlar', "App\Http\Controllers\Front\BlogController@index");
    Route::get('/blogs',   "App\Http\Controllers\Front\BlogController@index");
    Route::get('/blogi',   "App\Http\Controllers\Front\BlogController@index");

    // FAQ — AZ / EN / RU
    Route::get('/suallar',                    "App\Http\Controllers\Front\FaqController@index");
    Route::get('/faq',                        "App\Http\Controllers\Front\FaqController@index");
    Route::get('/chasto-zadavaemye-voprosy',  "App\Http\Controllers\Front\FaqController@index");
    // #26 LMS sistemi qiyməti 2026 → 2027 (eyni DB sətri, yeni slug) — 301
    Route::permanentRedirect('/blog-details/lms-sistemi-qiymeti-azerbaycanda-2026', '/blog-details/lms-sistemi-qiymeti-azerbaycan-2027');
    Route::permanentRedirect('/blog-details/lms-system-cost-azerbaijan-2026', '/blog-details/lms-price-azerbaijan-2027');
    Route::permanentRedirect('/blog-details/stoimost-lms-sistemy-azerbajdzan-2026', '/blog-details/stoimost-lms-sistemy-azerbaydzhan-2027');
    // #19 SEO xidməti 2026 → 2027 (eyni DB sətri, yeni slug) — 301
    Route::permanentRedirect('/blog-details/seo-xidmeti-azerbaycan-2026', '/seo-xidmeti');
    Route::permanentRedirect('/blog-details/why-you-need-seo-services-2026', '/seo-services');
    Route::permanentRedirect('/blog-details/zachem-nuzhny-seo-uslugi-2026', '/seo-uslugi');
    // #24 POS sistemi qiyməti 2026 → 2027 (eyni DB sətri, yeni slug) — 301
    Route::permanentRedirect('/blog-details/pos-sistemi-qiymeti-azerbaycanda-2026', '/blog-details/pos-sistemi-qiymeti-azerbaycan-2027');
    Route::permanentRedirect('/blog-details/pos-system-price-azerbaijan-2026', '/blog-details/pos-system-price-azerbaijan-2027');
    Route::permanentRedirect('/blog-details/stoimost-pos-sistemy-azerbaydzhan-2026', '/blog-details/stoimost-pos-sistemy-azerbaydzhan-2027');
    // #17 veb sayt qiyməti 2026 → 2027 (eyni DB sətri, yeni slug) — 301
    Route::permanentRedirect('/blog-details/veb-sayt-qiymeti-azerbaycan-2026', '/blog-details/veb-sayt-qiymeti-azerbaycan-2027');
    Route::permanentRedirect('/blog-details/website-cost-azerbaijan-2026', '/blog-details/website-cost-azerbaijan-2027');
    Route::permanentRedirect('/blog-details/stoimost-veb-sayta-azerbaydzhan-2026', '/blog-details/stoimost-veb-sayta-azerbaydzhan-2027');
    // #28 "12 sual" (2026) → 2027 versiyası "15 sual" (eyni DB sətri, yeni slug) — 301
    Route::permanentRedirect('/blog-details/veb-sayt-hazirlatmazdan-evvel-12-sual', '/blog-details/sayt-sifarisinden-evvel-15-sual-2027');
    Route::permanentRedirect('/blog-details/12-questions-before-building-website-2026', '/blog-details/questions-to-ask-before-hiring-web-developer-2027');
    Route::permanentRedirect('/blog-details/12-voprosov-pered-sozdaniem-sajta-2026', '/blog-details/voprosy-pered-zakazom-sajta-2027');
    // Köhnə zəif bloq (#21) yeni təhlükəsizlik yazısı ilə əvəzləndi — 301
    Route::permanentRedirect('/blog-details/kibertehlukesizlik-kicik-biznes-ucun-esaslar', '/blog-details/sayt-tehlukesizliyi-yoxlama-siyahisi-2026');
    Route::permanentRedirect('/blog-details/cybersecurity-essentials-small-businesses', '/blog-details/website-security-checklist-small-business-2026');
    Route::permanentRedirect('/blog-details/osnovy-kiberbezopasnosti-dlya-malogo-biznesa', '/blog-details/bezopasnost-sajta-chek-list-2026');
    // #20 "Mobil tətbiqlərin gələcəyi" → #46 mobil tətbiq vs PWA
    Route::permanentRedirect('/blog-details/mobil-tetbiqlerin-geleceyi-2026', '/blog-details/mobil-tetbiq-yoxsa-mobil-sayt-2026');
    Route::permanentRedirect('/blog-details/future-of-mobile-apps-2026', '/blog-details/mobile-app-vs-mobile-website-2026');
    Route::permanentRedirect('/blog-details/budushchee-mobilnykh-prilozheniy-2026', '/blog-details/mobilnoe-prilozhenie-ili-sajt-2026');
    // #22 "Süni zəka biznes həlləri" → #51 AI çatbot
    Route::permanentRedirect('/blog-details/suni-zeka-biznes-helleri', '/blog-details/biznes-ucun-ai-chatbot-2026');
    Route::permanentRedirect('/blog-details/ai-business-solutions', '/blog-details/ai-chatbot-for-business-2026');
    Route::permanentRedirect('/blog-details/ii-biznes-resheniya', '/blog-details/ii-chat-bot-dlya-biznesa-2026');
    // #23 "UI/UX trendləri" → #52 UX/konversiya auditi
    Route::permanentRedirect('/blog-details/ui-ux-dizayninda-2026-trendleri', '/blog-details/sayt-niye-muraciet-getirmir-ux-audit-2026');
    Route::permanentRedirect('/blog-details/ui-ux-design-trends-2026', '/blog-details/website-not-generating-leads-ux-audit-2026');
    Route::permanentRedirect('/blog-details/trendy-ui-ux-dizayna-2026', '/blog-details/pochemu-sajt-ne-prinosit-zayavki-ux-audit-2026');

    // 2026-12-07 SEO bərpası: şablon/üst-üstə düşən yazılar hub-lara birləşdirildi (MergeHubs20261207Seeder) — birbaşa son URL-ə, zəncir yox
    Route::permanentRedirect('/blog-details/dil-kursu-ucun-idareetme-proqrami-2027', '/blog-details/tedris-merkezi-idareetme-proqrami-2026');
    Route::permanentRedirect('/blog-details/language-course-management-software-2027', '/blog-details/training-centre-management-software-2026');
    Route::permanentRedirect('/blog-details/programma-dlya-yazykovyh-kursov-2027', '/blog-details/programma-dlya-uchebnogo-centra-2026');
    Route::permanentRedirect('/blog-details/abituriyent-hazirligi-kurs-merkezi-idareetme-2027', '/blog-details/tedris-merkezi-idareetme-proqrami-2026');
    Route::permanentRedirect('/blog-details/exam-prep-course-centre-management-2027', '/blog-details/training-centre-management-software-2026');
    Route::permanentRedirect('/blog-details/upravlenie-kursami-podgotovki-k-ekzamenam-2027', '/blog-details/programma-dlya-uchebnogo-centra-2026');
    Route::permanentRedirect('/blog-details/it-ve-proqramlasdirma-kursu-ucun-idareetme-proqrami-2027', '/blog-details/tedris-merkezi-idareetme-proqrami-2026');
    Route::permanentRedirect('/blog-details/management-software-for-it-and-coding-courses-2027', '/blog-details/training-centre-management-software-2026');
    Route::permanentRedirect('/blog-details/programma-dlya-it-kursov-i-kursov-programmirovaniya-2027', '/blog-details/programma-dlya-uchebnogo-centra-2026');
    Route::permanentRedirect('/blog-details/surucu-kursu-ucun-idareetme-proqrami-2027', '/blog-details/tedris-merkezi-idareetme-proqrami-2026');
    Route::permanentRedirect('/blog-details/management-software-for-driving-schools-2027', '/blog-details/training-centre-management-software-2026');
    Route::permanentRedirect('/blog-details/programma-dlya-avtoshkoly-2027', '/blog-details/programma-dlya-uchebnogo-centra-2026');
    Route::permanentRedirect('/blog-details/usaq-inkisaf-merkezi-ucun-idareetme-proqrami-2027', '/blog-details/tedris-merkezi-idareetme-proqrami-2026');
    Route::permanentRedirect('/blog-details/management-software-for-kids-development-centres-2027', '/blog-details/training-centre-management-software-2026');
    Route::permanentRedirect('/blog-details/programma-dlya-detskogo-razvivayushchego-centra-2027', '/blog-details/programma-dlya-uchebnogo-centra-2026');
    Route::permanentRedirect('/blog-details/musiqi-reqs-ve-resm-studiyasi-ucun-idareetme-proqrami-2027', '/blog-details/tedris-merkezi-idareetme-proqrami-2026');
    Route::permanentRedirect('/blog-details/management-software-for-music-dance-and-art-studios-2027', '/blog-details/training-centre-management-software-2026');
    Route::permanentRedirect('/blog-details/programma-dlya-muzykalnoj-tanczevalnoj-i-hudozhestvennoj-studii-2027', '/blog-details/programma-dlya-uchebnogo-centra-2026');
    Route::permanentRedirect('/blog-details/korporativ-telim-ucun-platforma-2027', '/blog-details/tedris-merkezi-idareetme-proqrami-2026');
    Route::permanentRedirect('/blog-details/corporate-training-platform-for-companies-2027', '/blog-details/training-centre-management-software-2026');
    Route::permanentRedirect('/blog-details/platforma-dlya-korporativnogo-obucheniya-2027', '/blog-details/programma-dlya-uchebnogo-centra-2026');
    Route::permanentRedirect('/blog-details/geyim-magazasi-ucun-proqram-2027', '/blog-details/market-ucun-kassa-proqrami-2027');
    Route::permanentRedirect('/blog-details/clothing-store-pos-software-2027', '/blog-details/grocery-store-pos-software-2027');
    Route::permanentRedirect('/blog-details/programma-dlya-magazina-odezhdy-2027', '/blog-details/kassovaya-programma-dlya-produktovogo-magazina-2027');
    Route::permanentRedirect('/blog-details/telefon-magazasi-ucun-proqram-2027', '/blog-details/market-ucun-kassa-proqrami-2027');
    Route::permanentRedirect('/blog-details/phone-store-pos-software-2027', '/blog-details/grocery-store-pos-software-2027');
    Route::permanentRedirect('/blog-details/programma-dlya-magazina-telefonov-2027', '/blog-details/kassovaya-programma-dlya-produktovogo-magazina-2027');
    Route::permanentRedirect('/blog-details/tikinti-materiallari-magazasi-ucun-proqram-2027', '/blog-details/market-ucun-kassa-proqrami-2027');
    Route::permanentRedirect('/blog-details/construction-materials-store-pos-software-2027', '/blog-details/grocery-store-pos-software-2027');
    Route::permanentRedirect('/blog-details/programma-dlya-magazina-strojmaterialov-2027', '/blog-details/kassovaya-programma-dlya-produktovogo-magazina-2027');
    Route::permanentRedirect('/blog-details/avto-ehtiyat-hisseleri-magazasi-ucun-proqram-2027', '/blog-details/market-ucun-kassa-proqrami-2027');
    Route::permanentRedirect('/blog-details/auto-parts-store-pos-software-2027', '/blog-details/grocery-store-pos-software-2027');
    Route::permanentRedirect('/blog-details/programma-dlya-magazina-avtozapchastej-2027', '/blog-details/kassovaya-programma-dlya-produktovogo-magazina-2027');
    Route::permanentRedirect('/blog-details/topdan-satis-proqrami-2027', '/blog-details/market-ucun-kassa-proqrami-2027');
    Route::permanentRedirect('/blog-details/wholesale-pos-software-2027', '/blog-details/grocery-store-pos-software-2027');
    Route::permanentRedirect('/blog-details/programma-dlya-optovoj-torgovli-2027', '/blog-details/kassovaya-programma-dlya-produktovogo-magazina-2027');
    Route::permanentRedirect('/blog-details/repetitor-ders-idareetme-proqrami-2026', '/blog-details/google-classroom-whatsapp-excel-yoxsa-kursometr-2027');
    Route::permanentRedirect('/blog-details/tutor-class-management-software-2026', '/blog-details/google-classroom-vs-whatsapp-vs-excel-vs-kursometr-2027');
    Route::permanentRedirect('/blog-details/programma-dlya-repetitorov-2026', '/blog-details/google-classroom-whatsapp-excel-ili-kursometr-2027');
    Route::permanentRedirect('/blog-details/magaza-proqrami-anbar-pos-azerbaycanda-2026', '/blog-details/pos-sistemi-qiymeti-azerbaycan-2027');
    Route::permanentRedirect('/blog-details/store-software-warehouse-pos-azerbaijan-2026', '/blog-details/pos-system-price-azerbaijan-2027');
    Route::permanentRedirect('/blog-details/programma-magazin-sklad-pos-azerbajdzan-2026', '/blog-details/stoimost-pos-sistemy-azerbaydzhan-2027');
    // 2026-12-17 SEO bərpası: eyni niyyətli bloqlar xidmət səhifələrinə birləşdirildi (praktik bölmələr x_sections-a köçürülüb)
    // #19 SEO xidməti qiyməti → xidmət səhifəsi
    Route::permanentRedirect('/blog-details/seo-xidmeti-azerbaycan-2027', '/seo-xidmeti');
    Route::permanentRedirect('/blog-details/seo-services-azerbaijan-2027', '/seo-services');
    Route::permanentRedirect('/blog-details/seo-uslugi-azerbajdzhan-2027', '/seo-uslugi');
    // #31 Gəncədə veb sayt (şəhər səhifəsi) → əsas xidmət
    Route::permanentRedirect('/blog-details/gencede-veb-sayt-hazirlanmasi-2026', '/veb-saytlarin-hazirlanmasi');
    Route::permanentRedirect('/blog-details/website-development-in-ganja-2026', '/website-development');
    Route::permanentRedirect('/blog-details/razrabotka-sajtov-v-gyandzhe-2026', '/razrabotka-sajtov');
    // #93 sayta texniki dəstək → xidmət səhifəsi
    Route::permanentRedirect('/blog-details/sayta-texniki-destek-xidmeti-2027', '/texniki-destek');
    Route::permanentRedirect('/blog-details/website-maintenance-support-azerbaijan-2027', '/technical-support');
    Route::permanentRedirect('/blog-details/tekhpodderzhka-sajta-azerbajdzhan-2027', '/tekhnicheskaya-podderzhka');
    Route::get('/blog-details/{slug}', "App\Http\Controllers\Front\BlogDetailsController@index");
    Route::get('/project-details/{slug}', "App\Http\Controllers\Front\ProjectDetailsController@index");

    // Web Development — AZ / EN / RU
    Route::get('/veb-saytlarin-hazirlanmasi', [PagesController::class, 'vebSaytlarinHazirlanmasi']);
    Route::get('/website-development',         [PagesController::class, 'vebSaytlarinHazirlanmasi']);
    Route::get('/razrabotka-sajtov',           [PagesController::class, 'vebSaytlarinHazirlanmasi']);

    // SEO — AZ / EN / RU
    Route::get('/seo-xidmeti',   [PagesController::class, 'seoXidmeti']);
    Route::get('/seo-services',  [PagesController::class, 'seoXidmeti']);
    Route::get('/seo-uslugi',    [PagesController::class, 'seoXidmeti']);

    // Domain — AZ / EN / RU
    Route::get('/domen-nedir',       [PagesController::class, 'domenNedir']);
    Route::get('/what-is-domain',    [PagesController::class, 'domenNedir']);
    Route::get('/chto-takoe-domen',  [PagesController::class, 'domenNedir']);

    // SSL — AZ / EN / RU
    Route::get('/ssl-sertifikati-nedir',    [PagesController::class, 'sslSertifikatiNedir']);
    Route::get('/what-is-ssl-certificate',  [PagesController::class, 'sslSertifikatiNedir']);
    Route::get('/chto-takoe-ssl-sertifikat',[PagesController::class, 'sslSertifikatiNedir']);

    // SMM — AZ / EN / RU
    Route::get('/smm-xidmeti',  [PagesController::class, 'smmXidmeti']);
    Route::get('/smm-services', [PagesController::class, 'smmXidmeti']);
    Route::get('/smm-uslugi',   [PagesController::class, 'smmXidmeti']);

    // Google Ads — AZ / EN / RU
    Route::get('/google-reklamlari', [PagesController::class, 'googleReklamlari']);
    Route::get('/google-ads',         [PagesController::class, 'googleReklamlari']);
    Route::get('/reklama-google',     [PagesController::class, 'googleReklamlari']);

    // Logo — AZ / EN / RU
    Route::get('/loqo-hazirlanmasi', [PagesController::class, 'loqoHazirlanmasi']);
    Route::get('/logo-design',        [PagesController::class, 'loqoHazirlanmasi']);
    Route::get('/razrabotka-logo',    [PagesController::class, 'loqoHazirlanmasi']);

    // Facebook/Instagram Ads — AZ / EN / RU
    Route::get('/facebook-ve-instagram-reklamlari', [PagesController::class, 'facebookVeInstagramReklamlari']);
    Route::get('/facebook-instagram-ads',            [PagesController::class, 'facebookVeInstagramReklamlari']);
    Route::get('/reklama-facebook-instagram',        [PagesController::class, 'facebookVeInstagramReklamlari']);

    // Backlink — AZ / EN / RU
    Route::get('/backlink-nedir',      [PagesController::class, 'backlinkNedir']);
    Route::get('/what-is-backlink',    [PagesController::class, 'backlinkNedir']);
    Route::get('/chto-takoe-backlink', [PagesController::class, 'backlinkNedir']);

    // Content Marketing — AZ / EN / RU
    Route::get('/kontent-marketinq',  [PagesController::class, 'kontentMarketinq']);
    Route::get('/content-marketing',  [PagesController::class, 'kontentMarketinq']);
    Route::get('/kontent-marketing',  [PagesController::class, 'kontentMarketinq']);

    // Technical Support — AZ / EN / RU
    Route::get('/texniki-destek',              [PagesController::class, 'texnikiDestek']);
    Route::get('/technical-support',           [PagesController::class, 'texnikiDestek']);
    Route::get('/tekhnicheskaya-podderzhka',   [PagesController::class, 'texnikiDestek']);

    // Corporate Email — AZ / EN / RU
    Route::get('/korporativ-email',       [PagesController::class, 'korporativEmail']);
    Route::get('/corporate-email',        [PagesController::class, 'korporativEmail']);
    Route::get('/korporativnaya-pochta',  [PagesController::class, 'korporativEmail']);

    Route::get('/seoblank', [PagesController::class, 'seoblank']);

    // Öz məhsullarımız — informasiya səhifələri
    Route::get('/mehsullar', 'App\Http\Controllers\Front\ProductController@index');
    Route::permanentRedirect('/mehsullar/rs-pos', '/mehsullar/rspos');
    Route::get('/mehsullar/{slug}', 'App\Http\Controllers\Front\ProductController@show');

    // Dev Notes (manual access only — not in nav)
    Route::get('/dev-notes',      'App\Http\Controllers\Front\NoteController@index');
    Route::get('/dev-notes/{id}', 'App\Http\Controllers\Front\NoteController@show');
});

Route::get('/language/{lang}', "App\Http\Controllers\Front\IndexController@lang")->name('front.lang');

