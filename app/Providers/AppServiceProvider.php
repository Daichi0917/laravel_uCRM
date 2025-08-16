<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        // 旧 Ziggy 名前空間への後方互換バインド
        $this->app->bind(
            'Tightenco\Ziggy\BladeRouteGenerator',
            \Tighten\Ziggy\BladeRouteGenerator::class
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
