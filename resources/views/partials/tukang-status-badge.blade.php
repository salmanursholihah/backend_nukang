@php
    $status = $status ?? 'pending';
    $map = [
        'pending'      => ['warning', 'Menunggu'],
        'requested'    => ['warning', 'Diminta'],
        'accepted'     => ['info', 'Diterima'],
        'approved'     => ['info', 'Disetujui'],
        'scheduled'    => ['info', 'Terjadwal'],
        'schedule'     => ['info', 'Terjadwal'],
        'on_survey'    => ['info', 'Survey Berlangsung'],
        'completed'    => ['success', 'Selesai'],
        'survey_priced'=> ['success', 'Estimasi Terkirim'],
        'estimation_rejected' => ['danger', 'Estimasi Ditolak'],
        'confirmed'    => ['info', 'Terkonfirmasi'],
        'done'         => ['success', 'Selesai'],
        'on_progress'  => ['info', 'Dikerjakan'],
        'in_progress'  => ['info', 'Dikerjakan'],
        'processing'   => ['info', 'Diproses'],
        'success'      => ['success', 'Berhasil'],
        'settled'      => ['success', 'Settled'],
        'paid'         => ['success', 'Dibayar'],
        'rejected'     => ['danger', 'Ditolak'],
        'cancelled'    => ['danger', 'Dibatalkan'],
        'failed'       => ['danger', 'Gagal'],
    ];
    [$variant, $label] = $map[$status] ?? ['neutral', ucfirst(str_replace('_', ' ', $status))];
@endphp
<span class="badge badge-{{ $variant }}">{{ $label }}</span>
