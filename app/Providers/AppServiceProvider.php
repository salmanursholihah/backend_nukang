<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\Review;
use App\Models\SurveyRequest;
use App\Observers\OrderObserver;
use App\Observers\ReviewObserver;
use App\Observers\SurveyRequestObserver;
use Illuminate\Support\Facades\URL;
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
    // Hanya paksa HTTPS kalau di production (server sungguhan), bukan pas local development
    if ($this->app->environment('production')) {
        URL::forceScheme('https');
    }

    Review::observe(ReviewObserver::class);
    Order::observe(OrderObserver::class);
    SurveyRequest::observe(SurveyRequestObserver::class);
}
}