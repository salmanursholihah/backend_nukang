<?php

namespace App\Http\Controllers\Web\landing;

use App\Http\Controllers\Controller;
use App\Models\HowItWorksStep;
use App\Models\LandingCategory;
use App\Models\LandingFeature;
use App\Models\LandingPromo;
use App\Models\LandingService;
use App\Models\LandingStat;
use App\Models\SiteSetting;

class LandingController extends Controller
{
    /**
     * Halaman landing publik — semua isi diambil dari database.
     */
    public function index()
    {
        return view('landing.index', [
            'settings'   => SiteSetting::all()->pluck('value', 'key'),
            'categories' => LandingCategory::active()->get(),
            'services'   => LandingService::active()->get(),
            'promos'     => LandingPromo::active()->get(),
            'features'   => LandingFeature::active()->get(),
            'stats'      => LandingStat::active()->get(),
            'steps'      => HowItWorksStep::ordered()->get(),
        ]);
    }
}