@extends('layouts.customer')

@section('title', 'Pembayaran')
@section('page-title', 'Pembayaran')
@section('page-subtitle', 'Pesanan #' . ($order->order_number ?? $order->id))

@section('content')

<div class="card" style="max-width:560px;">
    <div class="card-body" style="text-align:center; border-bottom:1px solid #F0F0F0; padding-bottom:24px;">
        <div class="form-hint">Total yang Harus Dibayar</div>
        <div style="font-size:2rem; font-weight:800; margin-top:6px;">Rp
            {{ number_format($order->total_price ?? 0,0,',','.') }}</div>
    </div>

    <div class="card-body">
        @if($order->payment && $order->payment->status === 'paid')
        <div class="empty-state">
            <h4>Pesanan sudah dibayar</h4>
            <p>Terima kasih! Pembayaran kamu sudah kami terima.</p>
        </div>
        @else
        <form action="{{ route('customer.payments.store') }}" method="POST">
            @csrf
            <input type="hidden" name="order_id" value="{{ $order->id }}">

            <div class="form-group">
                <label>Pilih Metode Pembayaran</label>
                <div class="radio-card-group">
                    <label class="radio-card">
                        <input type="radio" name="method" value="transfer" required>
                        Transfer Bank
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="method" value="ewallet">
                        E-Wallet
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="method" value="qris">
                        QRIS
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="method" value="cash">
                        Bayar Tunai (COD)
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Lanjutkan Pembayaran</button>
        </form>
        @endif
    </div>
</div>

@endsection