<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * Endpoint auth channel private: POST /api/broadcasting/auth
     * Memakai Bearer token Sanctum (bukan session/web) karena client-nya aplikasi Flutter.
     */
    public function boot(): void
    {
        Broadcast::routes([
            'prefix'     => 'api',
            'middleware' => ['auth:sanctum'],
        ]);

        require base_path('routes/channels.php');
    }
}
