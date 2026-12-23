<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\Review;
use App\Models\SurveyRequest;
use App\Observers\OrderObserver;
use App\Observers\OrderReferralObserver;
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
        // Paksa https hanya jika APP_URL memang https (mis. ngrok/produksi).
        // Di lokal (http://127.0.0.1:8000) jangan dipaksa, supaya CSS/JS termuat.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Review::observe(ReviewObserver::class);
        Order::observe(OrderObserver::class);
        Order::observe(OrderReferralObserver::class);
        SurveyRequest::observe(SurveyRequestObserver::class);
    }
}
