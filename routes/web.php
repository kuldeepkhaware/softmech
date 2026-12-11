
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PagesController;
use App\Http\Controllers\CareerApplicationController;
use App\Http\Controllers\ContactMessageController;

/*
|--------------------------------------------------------------------------
| FRONTEND WEBSITE ROUTES
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Company
Route::view('/company-profile', 'pages.company-profile')->name('company.profile');
Route::view('/team', 'pages.team')->name('team');
Route::view('/vision-mission', 'pages.vision-mission')->name('vision.mission');
Route::view('/certifications_compliance', 'pages.certifications_compliance')->name('certifications.compliance');
Route::view('/railway-government-empanelment-proof', 'pages.railway-government-empanelment-proof')->name('railway.empanelment');
Route::view('/testimonials', 'pages.testimonials')->name('testimonials');
Route::view('/clients', 'pages.clients')->name('clients');

// Contact
Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact/submit', [ContactMessageController::class, 'store'])
    ->name('contact.submit');

// Gallery
Route::view('/diwali-2026', 'pages.diwali-celebration-2026')->name('diwali-2026');
Route::view('/holi-celebration-2026', 'pages.holi-celebration-2026')->name('holi-2026');
Route::view('/diwali-celebration-2025', 'pages.diwali-celebration-2025')->name('diwali-2025');
Route::view('/birthday-celebration', 'pages.birthday-celebration')->name('birthday-2025');
Route::view('/video-gallery', 'pages.video-gallery')->name('video-gallery');

// Career
Route::view('/current-openings', 'pages.current-openings')->name('current-openings');
Route::view('/careers', 'pages.careers')->name('careers');
Route::post('/careers/apply', [CareerApplicationController::class, 'store'])
    ->name('careers.apply');
Route::view('/life-at-softmech', 'pages.life-at-softmech')->name('life-at-softmech');
Route::view('/internship-programs', 'pages.internship-programs')->name('internship-programs');

// Resources
Route::view('/blog', 'pages.blog')->name('blog');
Route::view('/downloads', 'pages.downloads')->name('downloads');

// Railway Application Development
Route::view('/obhs', 'pages.obhs')->name('obhs');
Route::view('/enhance-obhs-application', 'pages.enhance-obhs-application')->name('enhance-obhs-application');
Route::view('/mcc', 'pages.mcc')->name('mcc');
Route::view('/sac', 'pages.sac')->name('sac');
Route::view('/biometric-attendance', 'pages.biometric-attendance')->name('biometric-attendance');
Route::view('/face-attendance', 'pages.face-attendance')->name('face-attendance');
Route::view('/rlms', 'pages.rlms')->name('rlms');
Route::view('/rccms', 'pages.rccms')->name('rccms');
Route::view('/tatkal-e-token', 'pages.tatkal-e-token')->name('tatkal-e-token');
Route::view('/rcdms', 'pages.rcdms')->name('rcdms');

// Custom Software Development
Route::view('/tailored-erp-modules', 'pages.tailored-erp-modules')->name('tailored-erp-modules');
Route::view('/role-based-dashboards', 'pages.role-based-dashboards')->name('role-based-dashboards');
Route::view('/api-integration-third-party', 'pages.api-integration-third-party')->name('api-integration-third-party');

// Web Design & Development
Route::view('/web-design-development', 'pages.web-design-development')->name('web-design-development');

// Mobile App Solutions
Route::view('/android-app-development', 'pages.android-app-development')->name('android-app-development');
Route::view('/worker-tracking-geo-tagging', 'pages.worker-tracking-geo-tagging')->name('worker-tracking-geo-tagging');
Route::view('/daily-log-entries-real-time-alerts', 'pages.daily-log-entries-real-time-alerts')->name('daily-log-entries-real-time-alerts');
Route::view('/offline-data-sync-cloud-backup', 'pages.offline-data-sync-cloud-backup')->name('offline-data-sync-cloud-backup');

// Data Reporting & Analytics
Route::view('/daily-weekly-monthly-reports', 'pages.daily-weekly-monthly-reports')->name('daily-weekly-monthly-reports');
Route::view('/performance-dashboards', 'pages.performance-dashboards')->name('performance-dashboards');
Route::view('/auto-generated-contractor-reports', 'pages.auto-generated-contractor-reports')->name('auto-generated-contractor-reports');
Route::view('/mis-kpi-integration', 'pages.mis-kpi-integration')->name('mis-kpi-integration');

// AMC & Technical Support
Route::view('/annual-maintenance-contracts-amc', 'pages.annual-maintenance-contracts-amc')->name('annual-maintenance-contracts-amc');
Route::view('/24-7-technical-assistance', 'pages.24-7-technical-assistance')->name('24-7-technical-assistance');
Route::view('/bug-fixing-upgrades-monitoring', 'pages.bug-fixing-upgrades-monitoring')->name('bug-fixing-upgrades-monitoring');

// Industries
Route::view('/industries-railway-focused', 'pages.industries-railway-focused')->name('industries-railway-focused');
Route::view('/government-projects', 'pages.government-projects')->name('government-projects');
Route::view('/public-sector-utilities', 'pages.public-sector-utilities')->name('public-sector-utilities');
Route::view('/hotel-industries', 'pages.hotel-industries')->name('hotel-industries');
Route::view('/ecommerce-industry', 'pages.ecommerce-industry')->name('ecommerce-industry');
Route::view('/education-industry', 'pages.education-industry')->name('education-industry');
Route::view('/hospital-pharmacy', 'pages.hospital-pharmacy-industry')->name('hospital-pharmacy');
Route::view('/media-news', 'pages.media-news')->name('media-news');

// Projects / Case Studies
Route::view('/completed-projects', 'pages.completed-projects')->name('completed-projects');
Route::view('/ongoing-deployments', 'pages.ongoing-deployments')->name('ongoing-deployments');
Route::view('/client-success-stories', 'pages.client-success-stories')->name('client-success-stories');

// Other Pages
Route::view('/terms-and-conditions', 'pages.terms-and-conditions')->name('terms-and-conditions');
Route::view('/sitemap', 'pages.sitemap')->name('sitemap');


/*
|--------------------------------------------------------------------------
| XML SITEMAP
|--------------------------------------------------------------------------
*/

Route::get('/sitemap.xml', function () {

    $pages = [
        '/',
        '/company-profile',
        '/team',
        '/vision-mission',
        '/certifications_compliance',
        '/railway-government-empanelment-proof',
        '/testimonials',
        '/clients',
        '/contact',

        '/diwali-2026',
        '/holi-celebration-2026',
        '/diwali-celebration-2025',
        '/birthday-celebration',
        '/video-gallery',

        '/current-openings',
        '/life-at-softmech',
        '/internship-programs',
        '/blog',
        '/downloads',

        '/obhs',
        '/enhance-obhs-application',
        '/mcc',
        '/sac',
        '/biometric-attendance',
        '/face-attendance',
        '/rlms',
        '/rccms',
        '/tatkal-e-token',
        '/rcdms',

        '/tailored-erp-modules',
        '/role-based-dashboards',
        '/api-integration-third-party',

        '/web-design-development',
        '/android-app-development',
        '/worker-tracking-geo-tagging',
        '/daily-log-entries-real-time-alerts',
        '/offline-data-sync-cloud-backup',

        '/daily-weekly-monthly-reports',
        '/performance-dashboards',
        '/auto-generated-contractor-reports',
        '/mis-kpi-integration',

        '/annual-maintenance-contracts-amc',
        '/24-7-technical-assistance',
        '/bug-fixing-upgrades-monitoring',

        '/industries-railway-focused',
        '/government-projects',
        '/public-sector-utilities',
        '/hotel-industries',
        '/ecommerce-industry',
        '/education-industry',
        '/hospital-pharmacy',
        '/media-news',

        '/completed-projects',
        '/ongoing-deployments',
        '/client-success-stories',

        '/terms-and-conditions',
        '/sitemap',
    ];

    return response()
        ->view('pages.sitemap-xml', compact('pages'))
        ->header('Content-Type', 'application/xml; charset=UTF-8');

})->name('sitemap.xml');


/*
|--------------------------------------------------------------------------
| ADMIN PANEL ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    // Login Routes
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    // Protected Admin Routes
    Route::middleware('auth')->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Pages Management
        Route::get('/pages', [PagesController::class, 'index'])
            ->name('pages.index');

        // Logout
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

    });

});
