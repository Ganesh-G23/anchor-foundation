<?php

namespace App\Providers;

use App\Http\View\Composers\WebsiteLayoutComposer;
use App\Http\View\Composers\WebsiteLayoutData;
use App\Services\PaymentGateway\PaymentGatewayFactory;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(PaymentGatewayFactory::class, function ($app) {
            return new PaymentGatewayFactory();
        });

        $this->app->scoped(WebsiteLayoutData::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(
            ['layouts.website', 'partials.header', 'partials.footer', 'partials.nav-resources', 'website.*'],
            WebsiteLayoutComposer::class
        );
    }
}
