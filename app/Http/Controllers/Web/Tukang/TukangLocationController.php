<?php

namespace App\Http\Controllers\Web\Tukang;

use App\Http\Controllers\Controller;
use App\Models\TukangLocation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class TukangLocationController extends Controller
{
    // PUT /tukang/location
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        TukangLocation::updateOrCreate(
            ['tukang_id' => $request->user()->id],
            [
                'latitude'     => $request->latitude,
                'longitude'    => $request->longitude,
                'last_seen_at' => now(),
            ]
        );

        return back()->with('success', 'Lokasi berhasil diupdate.');
    }

    // PUT /tukang/location/toggle
    public function toggle(Request $request): RedirectResponse
    {
        $request->validate([
            'is_online' => 'required|boolean',
        ]);

        TukangLocation::updateOrCreate(
            ['tukang_id' => $request->user()->id],
            [
                'is_online'    => $request->is_online,
                'last_seen_at' => now(),
            ]
        );

        $request->user()->tukangProfile()->update([
            'is_available' => $request->is_online,
        ]);

        $status = $request->is_online ? 'Online' : 'Offline';

        return back()->with('success', "Status kamu sekarang {$status}.");
    }
}
