<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReferralController extends Controller
{
    // GET /api/referral
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $totals = DB::table('referral_commissions')
            ->where('referrer_id', $user->id)
            ->selectRaw('COALESCE(SUM(amount),0) as total')
            ->first();

        $friends = User::where('referred_by', $user->id)
            ->orderByDesc('created_at')
            ->get(['id', 'name', 'created_at']);

        $perFriend = DB::table('referral_commissions')
            ->where('referrer_id', $user->id)
            ->groupBy('referred_id')
            ->selectRaw('referred_id, COUNT(*) as orders, SUM(amount) as commission')
            ->get()
            ->keyBy('referred_id');

        return response()->json([
            'status'  => true,
            'message' => 'OK',
            'data'    => [
                'code'               => $user->referral_code,
                'commission_percent' => (float) config('referral.percent'),
                'total_friends'      => $friends->count(),
                'total_commission'   => (float) $totals->total,
                'friends'            => $friends->map(fn ($f) => [
                    'name'             => $f->name,
                    'joined_at'        => $f->created_at?->toDateString(),
                    'completed_orders' => (int) ($perFriend[$f->id]->orders ?? 0),
                    'commission'       => (float) ($perFriend[$f->id]->commission ?? 0),
                ])->values(),
            ],
        ]);
    }
}
