<?php

namespace App\Providers;

use App\Menu;
use App\langs;
use App\Visits;
use App\Gallery;
use App\Settings;
use App\FooterLink;
use App\helpers\Modules;
use App\SocialMediaLink;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('footer', function () {
            return (object) [
                'siteMap' => FooterLink::take(6)->where('category', 1)->get(),
                'importantLinks' => FooterLink::take(6)->where('category', 2)->get(),
            ];
        });

        $this->app->bind('types', function () {
            return new Modules();
        });

        $this->app->bind('social', function () {
            return SocialMediaLink::get();
        });

        $this->app->bind('settings', function () {
            return Settings::find(1);
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Blade::if('hasLocale', function (string $lang) {
            return langs::get()->pluck('lang')->contains($lang);
        });

        Blade::if('checkfor', function (array $expression) {
            $serializedPermissions = [];
            foreach ($expression as $row) {
                $permission = Str::of($row)->replace("'", "");
                $serializedPermissions[] = $permission;
            }
            return Auth::user()->userHasPermissions($serializedPermissions);
        });

        View::composer(['includes.header'], function ($view) {
            $view->with('menu', Menu::with(['getChildrenItems', 'getSubMenuChildren'])
                    ->where('parent_id', 0)
                    ->where('type', 1)
                    ->orderBy('sort', 'ASC')->get());
        });

        View::composer(['includes.stdheader'], function ($view) {
            $view->with('menu', Menu::with(['getChildrenItems', 'getSubMenuChildren'])
                    ->where('parent_id', 0)
                    ->where('type', 2)
                    ->orderBy('sort', 'ASC')->get());
        });

        View::composer(['includes.pstdheader'], function ($view) {
            $view->with('menu', Menu::with(['getChildrenItems', 'getSubMenuChildren'])
                    ->where('parent_id', 0)
                    ->where('type', 3)
                    ->orderBy('sort', 'ASC')->get());
        });

        View::composer(['includes.ceheader'], function ($view) {
            $view->with('menu', Menu::with(['getChildrenItems', 'getSubMenuChildren'])
                    ->where('parent_id', 0)
                    ->where('type', 4)
                    ->orderBy('sort', 'ASC')->get());
        });

        View::composer(['home', 'studentsSectors.index', 'postgraduateSectors.index', 'CESectors.index'], function ($view) {
            $view->with('gallery', Gallery::get());
        });

        View::composer(['layouts.master'], function ($view) {
            $view->with('visits', Visits::IsNewvisitor());
        });
    }
}
