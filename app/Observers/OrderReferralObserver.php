<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\ReferralService;

class OrderReferralObserver
{
    public function __construct(private ReferralService $referral)
    {
    }

    /** Saat status order berubah menjadi 'completed'. */
    public function updated(Order $order): void
    {
        if ($order->wasChanged('status') && $order->status === 'completed') {
            $this->referral->recordCommission($order);
        }
    }
}
