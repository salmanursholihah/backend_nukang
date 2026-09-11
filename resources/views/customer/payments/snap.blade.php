@extends('layouts.customer')

@section('title', 'Pembayaran Order')
@section('page-title', 'Pembayaran')
@section('page-subtitle', 'Order #' . ($order->order_number ?? $order->id))

@section('content')

<div class="card" style="max-width:480px;">
    <div class="card-body" style="text-align:center; padding:36px 24px;">
        <div class="form-hint">Total Pembayaran</div>
        <div style="font-size:2rem; font-weight:800; margin:6px 0 20px;">Rp {{ number_format($order->total_price ?? 0,0,',','.') }}</div>
        <button id="pay-button" class="btn btn-primary btn-block">Bayar dengan Midtrans</button>
        <p style="color:var(--gray-mid); font-size:0.82rem; margin-top:14px;">Kamu akan diarahkan ke halaman pembayaran aman Midtrans.</p>
    </div>
</div>

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    document.getElementById('pay-button').addEventListener('click', function () {
        window.snap.pay('{{ $payment->snap_token }}', {
            onSuccess: function () { window.location.href = "{{ route('customer.orders.payment-status', $order->id) }}"; },
            onPending: function () { window.location.href = "{{ route('customer.orders.payment-status', $order->id) }}"; },
            onError: function () { alert('Pembayaran gagal, silakan coba lagi.'); },
            onClose: function () { /* user closed the popup */ }
        });
    });
</script>
@endpush

@endsection
