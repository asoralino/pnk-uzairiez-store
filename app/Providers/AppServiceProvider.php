<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\PaymentService;
use App\Services\KHQRService;
use Illuminate\Support\Facades\View;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register KHQRService first
        $this->app->singleton(KHQRService::class, function ($app) {
            return new KHQRService();
        });

        // Register PaymentService with KHQRService dependency
        $this->app->singleton(PaymentService::class, function ($app) {
            return new PaymentService(
                $app->make(KHQRService::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        View::share('errors', session()->get('errors', new \Illuminate\Support\ViewErrorBag));

    }
}
