<?php

namespace App\Providers;

use App\Support\Visitors;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Data shared by the home page and every service and package page.
        View::composer(['home', 'home-new', 'service', 'package'], function ($view) {
            $site = config('aussietobali');
            $visible = fn (array $item) => $item['verified'] || app()->environment('local');

            $view->with([
                'site' => $site,
                'cards' => array_filter($site['packages'], fn (array $package) => $package['card']),
                'reviews' => array_values(array_filter($site['reviews'], $visible)),
                'visitors' => Visitors::current(),
                'guestCount' => $visible($site['guest_count']) ? $site['guest_count'] : null,
            ]);
        });
    }
}
