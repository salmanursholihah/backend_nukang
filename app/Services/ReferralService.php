<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReferralService
{
    /** Kode unik 7 karakter (A-Z, 0-9). */
    public static function generateCode(): string
    {
        do {
            $code = strtoupper(Str::random(7));
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }

    /**
     * Hubungkan akun baru ke pemilik kode. Dipanggil sekali saat registrasi.
     * Hanya customer yang bisa direferensikan; kode sendiri diabaikan.
     */
    public function attachReferrer(User $newUser, ?string $code): void
    {
        if (!$code || $newUser->role !== 'customer') {
            return;
        }

        $referrer = User::where('referral_code', strtoupper(trim($code)))->first();

        if (!$referrer || $referrer->id === $newUser->id) {
            return;
        }

        $newUser->forceFill(['referred_by' => $referrer->id])->save();
    }

    /**
     * Catat komisi untuk satu order selesai. Aman dipanggil berulang
     * (order_id unik). Mengembalikan true bila komisi baru tercatat.
     */
    public function recordCommission(Order $order): bool
    {
        $customerId = $order->customer_id ?? $order->user_id ?? null;
        if (!$customerId) {
            return false;
        }

        $customer = User::find($customerId);
        if (!$customer || !$customer->referred_by) {
            return false;
        }

        $percent = (float) config('referral.percent');
        $base    = (float) ($order->{config('referral.base_column')} ?? 0);
        $amount  = round($base * $percent / 100, 2);

        if ($amount <= 0) {
            return false;
        }

        // insertOrIgnore: order_id unik, jadi order yang sama tidak pernah
        // menghasilkan komisi ganda dan tidak melempar error ke alur selesai-order.
        $inserted = DB::table('referral_commissions')->insertOrIgnore([
            'referrer_id' => $customer->referred_by,
            'referred_id' => $customer->id,
            'order_id'    => $order->id,
            'base_amount' => $base,
            'percent'     => $percent,
            'amount'      => $amount,
            'status'      => 'pending',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return $inserted > 0;
    }
}
