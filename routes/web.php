<?php

use App\Livewire\Front\ServiceDetails;
use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\Settings;
use App\Livewire\Front\Home;
use App\Livewire\Front\About;
use App\Livewire\Front\Services;
use App\Livewire\Front\Blog;
use App\Livewire\Front\BlogDetail;
use App\Livewire\Front\Contact;
use App\Livewire\Front\Career;
use App\Livewire\Front\Refferal;
use App\Livewire\Front\Pricing;
use App\Livewire\Admin\Pages\HomePage;
use App\Livewire\Admin\Pages\AboutPage;
use Illuminate\Support\Facades\Artisan;
use App\Livewire\Admin\Contacts\Index as ContactIndex;
use App\Livewire\Admin\Pages\ContactPage;
use App\Livewire\Admin\Pages\PricingPage;
use App\Livewire\Admin\Pages\CareerPage;
use App\Livewire\Admin\CompanyManager;
use App\Livewire\Admin\TeamManager; 
use App\Livewire\Admin\BlogManager;
use App\Livewire\Admin\ServiceManager;
use App\Livewire\Admin\ServiceFaqManager;
use App\Livewire\Admin\TestimonialManager;
use App\Livewire\Admin\PricingManager;
use App\Livewire\Admin\Seo\Index;
use App\Livewire\Admin\CareerManager;
use App\Livewire\Front\CareerApply;
use App\Livewire\Admin\CareerApplicationManager;
use App\Livewire\Admin\HistoryManager;
use App\Livewire\Admin\SectionStyleManager;


Route::get('/', Home::class)->name('home');

Route::get('/about', About::class)->name('about');

Route::get('/services', Services::class)->name('services');

Route::get('/blog', Blog::class)->name('blog');

Route::get('/blog/{slug}', BlogDetail::class)
    ->name('blog.details');

Route::get('/contact', Contact::class)
    ->name('contact');

Route::get('/service/{slug}', ServiceDetails::class)
    ->name('service.details');
Route::get('/career', Career::class)
    ->name('career');
  Route::get('/refferal', Refferal::class)
    ->name('refferal');  
Route::get('/pricing', Pricing::class)
    ->name('pricing');  


Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::get('/settings', Settings::class)
    ->middleware(['auth', 'verified'])
    ->name('settings');
Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');
Route::post('logout', App\Livewire\Actions\Logout::class)
    ->name('logout');

    Route::middleware(['auth'])->group(function () {

    Route::get('/admin/companies', CompanyManager::class)
            ->name('admin.companies');

   Route::get('/admin/team', TeamManager::class)
    ->name('admin.team');

    Route::get('/admin/blogs', BlogManager::class)
    ->name('admin.blogs');
    
    Route::get('/admin/pages/home', HomePage::class)
        ->name('admin.pages.home');
Route::get('/admin/careers', CareerManager::class)
    ->name('admin.careers');
   Route::get(
    '/admin/pages/about-page',
    AboutPage::class
)->name('admin.pages.about');

 
 Route::get('/admin/seo', Index::class)
        ->name('admin.seo');
    Route::get('/admin/pages/contact', ContactPage::class)
        ->name('admin.pages.contact');
  Route::get('/admin/contacts', ContactIndex::class)
        ->name('admin.contacts');
    Route::get('/admin/pages/pricing', PricingPage::class)
        ->name('admin.pages.pricing');

    Route::get('/admin/pages/career', CareerPage::class)
        ->name('admin.pages.career');

        Route::get(
        '/admin/services',
        ServiceManager::class
    )->name('admin.services');

     Route::get(
        '/service-faqs',
        ServiceFaqManager::class
    )->name('admin.service-faqs');
Route::get(
    '/admin/career-applications',
    CareerApplicationManager::class
)->name('admin.career.applications');
Route::get(
    '/admin/history',
    HistoryManager::class
)->name('admin.history');

Route::get(
    '/admin/section-style',
    SectionStyleManager::class
)->name('admin.section-style');
Route::get(
    '/admin/testimonials',
    TestimonialManager::class
)->name(
    'admin.testimonials'
);
 Route::get('admin/pricing', PricingManager::class)->name('admin.pricing');
});
 
/*
|--------------------------------------------------------------------------
| Cache Clear
|--------------------------------------------------------------------------
*/
Route::get('/clear-cache', function () {

    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');

    return "Application cache cleared successfully!";
});


/*
|--------------------------------------------------------------------------
| Optimize Clear
|--------------------------------------------------------------------------
*/
Route::get('/optimize-clear', function () {

    Artisan::call('optimize:clear');

    return "Optimization cache cleared successfully!";
});


/*
|--------------------------------------------------------------------------
| Storage Link
|--------------------------------------------------------------------------
*/
Route::get('/storage-link', function () {

    Artisan::call('storage:link');

    return "Storage link created successfully!";
});


/*
|--------------------------------------------------------------------------
| Config Cache
|--------------------------------------------------------------------------
*/
Route::get('/config-cache', function () {

    Artisan::call('config:cache');

    return "Config cache created successfully!";
});


/*
|--------------------------------------------------------------------------
| Route Cache
|--------------------------------------------------------------------------
*/
Route::get('/route-cache', function () {

    Artisan::call('route:cache');

    return "Route cache created successfully!";
});


/*
|--------------------------------------------------------------------------
| View Cache
|--------------------------------------------------------------------------
*/
Route::get('/view-cache', function () {

    Artisan::call('view:cache');

    return "View cache created successfully!";
});


/*
|--------------------------------------------------------------------------
| Application Optimize
|--------------------------------------------------------------------------
*/
Route::get('/optimize', function () {

    Artisan::call('optimize');

    return "Application optimized successfully!";
});


/*
|--------------------------------------------------------------------------
| Migration Run
|--------------------------------------------------------------------------
*/
Route::get('/migrate', function () {

    Artisan::call('migrate', ['--force' => true]);

    return "Migration completed successfully!";
});


/*
|--------------------------------------------------------------------------
| Seed Database
|--------------------------------------------------------------------------
*/
Route::get('/seed', function () {

    Artisan::call('db:seed', ['--force' => true]);

    return "Database seeded successfully!";
});


/*
|--------------------------------------------------------------------------
| Migrate Fresh + Seed
|--------------------------------------------------------------------------
*/
Route::get('/fresh-seed', function () {

    Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);

    return "Database refreshed and seeded successfully!";
});
require __DIR__.'/auth.php';
