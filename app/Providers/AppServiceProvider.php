<?php

namespace App\Providers;

use App\Models\PageSection;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $req = request();
            $shared = $req->attributes->get('_wana_shared_cms');

            if ($shared === null) {
                $settings = SiteSetting::allCached();
                $getSetting = function (string $key, $default = null) {
                    return SiteSetting::getValue($key, $default);
                };

                $sectionsByPage = collect();
                try {
                    if (Schema::hasTable('page_sections')) {
                        $sectionsByPage = PageSection::where('is_active', true)
                            ->orderBy('order')
                            ->orderBy('id')
                            ->get()
                            ->groupBy('page');
                    }
                } catch (\Throwable $e) {
                    $sectionsByPage = collect();
                }

                $shared = [
                    'siteSettings' => $settings,
                    'setting' => $getSetting,
                    'dynamicSectionsByPage' => $sectionsByPage,
                ];

                $req->attributes->set('_wana_shared_cms', $shared);
            }

            $view->with($shared);
        });
    }
}
