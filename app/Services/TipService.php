<?php

namespace App\Services;

use App\Models\OrderTip;
use App\Models\PartnerEarning;
use App\Models\UserNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Memproses status transaksi tip dari Midtrans (dipakai webhook dan endpoint sync).
 * Idempoten: tip yang sudah "paid" tidak akan diproses dua kali.
 */
class TipService
{
    public static function applyStatus(int $tipId, string $transactionStatus, string $fraudStatus = 'accept'): ?OrderTip
    {
        $isPaid   = in_array($transactionStatus, ['settlement', 'capture']) && $fraudStatus !== 'deny';
        $isFailed = in_array($transactionStatus, ['cancel', 'deny', 'expire']);
        $justPaid = false;

        $tip = DB::transaction(function () use ($tipId, $transactionStatus, $isPaid, $isFailed, &$justPaid) {
            $tip = OrderTip::lockForUpdate()->find($tipId);

            if (!$tip || $tip->status === 'paid') {
                return $tip;
            }

            if ($isPaid) {
                $tip->update(['status' => 'paid', 'paid_at' => now()]);

                // Tip masuk saldo tukang 100% (tanpa potongan platform), langsung bisa ditarik.
                PartnerEarning::create([
                    'tukang_id'    => $tip->tukang_id,
                    'order_id'     => $tip->order_id,
                    'type'         => 'tip',
                    'order_amount' => $tip->amount,
                    'platform_fee' => 0,
                    'amount'       => $tip->amount,
                    'status'       => 'settled',
                    'settled_at'   => now(),
                ]);

                $justPaid = true;
            } elseif ($isFailed && $tip->status === 'pending') {
                $tip->update(['status' => $transactionStatus === 'expire' ? 'expired' : 'failed']);
            }

            return $tip;
        });

        // Notifikasi dikirim setelah transaksi selesai; kegagalan notifikasi tidak boleh membatalkan tip.
        if ($justPaid && $tip) {
            try {
                $tip->loadMissing('order');
                UserNotification::send(
                    userId: $tip->tukang_id,
                    title: 'Kamu Mendapat Tip',
                    body: 'Customer memberi tip Rp ' . number_format($tip->amount, 0, ',', '.') . '. Tip sudah masuk ke saldomu.',
                    type: 'tip_received',
                    notifiable: $tip,
                    data: [
                        'order_id' => $tip->order_id,
                        'tip_id'   => $tip->id,
                        'amount'   => $tip->amount,
                    ],
                );
            } catch (\Throwable $e) {
                Log::warning('[Tip] Gagal kirim notifikasi: ' . $e->getMessage());
            }

            Log::info('[Tip] Tip lunas', ['tip_id' => $tip->id, 'amount' => $tip->amount]);
        }

        return $tip;
    }
}
