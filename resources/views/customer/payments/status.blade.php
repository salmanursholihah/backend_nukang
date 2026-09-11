@extends('layouts.customer')

@section('title', 'Status Pembayaran')
@section('page-title', 'Status Pembayaran')
@section('page-subtitle', 'Order ID: ' . $orderId)

@section('content')

<div class="card" style="max-width:480px;">
    <div class="card-body" style="text-align:center; padding:40px 24px;">
        @if($paymentStatus === 'paid')
            <div class="icon-circle" style="background: var(--success-bg); color: var(--success); margin:0 auto 16px;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <h3>Pembayaran Berhasil!</h3>
            <p style="color:var(--gray-mid); margin-top:6px;">Terima kasih, transaksi kamu sudah kami terima.</p>
        @elseif($paymentStatus === 'pending')
            <div class="icon-circle" style="background: var(--warning-bg); color: var(--warning); margin:0 auto 16px;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <h3>Menunggu Pembayaran</h3>
            <p style="color:var(--gray-mid); margin-top:6px;">Selesaikan pembayaran kamu untuk melanjutkan.</p>
        @else
            <div class="icon-circle" style="background: var(--danger-bg); color: var(--danger); margin:0 auto 16px;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </div>
            <h3>Pembayaran Gagal / Tidak Ditemukan</h3>
            <p style="color:var(--gray-mid); margin-top:6px;">Status transaksi: {{ $transactionStatus ?? 'tidak diketahui' }}</p>
        @endif

        <button onclick="window.location.reload()" class="btn btn-outline" style="margin-top:20px;">Refresh Status</button>
    </div>
</div>

@endsection
