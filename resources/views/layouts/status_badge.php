@php
$statusMap = [
// order statuses
'pending' => ['label' => 'Menunggu Konfirmasi', 'class' => 'badge-yellow'],
'accepted' => ['label' => 'Diterima', 'class' => 'badge-blue'],
'in_progress' => ['label' => 'Dikerjakan', 'class' => 'badge-indigo'],
'completed' => ['label' => 'Selesai', 'class' => 'badge-green'],
'cancelled' => ['label' => 'Dibatalkan', 'class' => 'badge-red'],
'rejected' => ['label' => 'Ditolak', 'class' => 'badge-red'],
// survey statuses
'requested' => ['label' => 'Menunggu Konfirmasi', 'class' => 'badge-yellow'],
'survey_priced' => ['label' => 'Estimasi Diberikan', 'class' => 'badge-indigo'],
'approved' => ['label' => 'Disetujui', 'class' => 'badge-green'],
'waiting_payment' => ['label' => 'Menunggu Pembayaran', 'class' => 'badge-orange'],
'scheduled' => ['label' => 'Terjadwal', 'class' => 'badge-blue'],
'estimation_sent' => ['label' => 'Estimasi Terkirim', 'class' => 'badge-indigo'],
'estimation_approved' => ['label' => 'Estimasi Disetujui', 'class' => 'badge-green'],
'estimation_rejected' => ['label' => 'Estimasi Ditolak', 'class' => 'badge-red'],
// payment statuses
'paid' => ['label' => 'Lunas', 'class' => 'badge-green'],
'failed' => ['label' => 'Gagal', 'class' => 'badge-red'],
'settlement' => ['label' => 'Lunas', 'class' => 'badge-green'],
'capture' => ['label' => 'Lunas', 'class' => 'badge-green'],
'deny' => ['label' => 'Ditolak', 'class' => 'badge-red'],
'expire' => ['label' => 'Kedaluwarsa', 'class' => 'badge-red'],
];
$s = $statusMap[$status ?? ''] ?? ['label' => ucwords(str_replace('_', ' ', $status ?? '-')), 'class' => 'badge-gray'];
@endphp
<span class="badge {{ $s['class'] }}">{{ $s['label'] }}</span>