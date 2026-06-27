<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\Service;
use App\Models\Setting;
use App\Models\SeoSetting;
use App\Models\SectionStyle;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         View::composer('*', function ($view) {

            $headerServices = Service::where('status', 1)
                ->orderBy('sort_order')
                ->get();

            $setting = Setting::first();
             $currentPath = request()->path();

        if ($currentPath == '/') {
            $currentPath = 'home';
        }

        $seo = SeoSetting::where('page_name', $currentPath)
                    ->where('status', 1)
                    ->first();
        $sectioncolor=SectionStyle::get();

            $view->with([
                'headerServices' => $headerServices,
                'setting' => $setting,
                 'seo' => $seo,
                 'sectionStyles'=>$sectioncolor,
            ]);
        });
        Schema::defaultStringLength(191);
    }
}
