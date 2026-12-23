<?php

return [
    // Persentase komisi dari setiap order teman yang selesai.
    'percent' => (float) env('REFERRAL_PERCENT', 5),

    // Kolom order yang dijadikan dasar hitung: subtotal (jasa saja)
    // atau total_price (termasuk biaya layanan aplikasi).
    'base_column' => env('REFERRAL_BASE_COLUMN', 'subtotal'),
];
