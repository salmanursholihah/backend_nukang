@extends('layouts.customer')

@section('title', 'Detail Pembayaran')
@section('page-title', 'Detail Pembayaran')
@section('page-subtitle', $payment->type === 'survey' ? 'Biaya Survey' : 'Pesanan #' . ($payment->order->order_number ??
$payment->order_id))

@section('content')

<div class="card" style="max-width:560px;">
    <div class="card-body" style="text-align:center; padding:32px 20px; border-bottom:1px solid #F0F0F0;">
        <div class="form-hint">Jumlah Pembayaran</div>
        <div style="font-size:2rem; font-weight:800; margin:6px 0 12px;">Rp
            {{ number_format($payment->amount,0,',','.') }}</div>
        @include('partials.customer-status-badge', ['status' => $payment->status])
    </div>

    <div class="card-body">
        <div class="form-grid">
            <div>
                <div class="form-hint">Metode</div>
                <div class="cell-strong">{{ ucfirst($payment->method) }}</div>
            </div>
            @if($payment->va_number)
            <div>
                <div class="form-hint">Nomor Virtual Account</div>
                <div class="cell-strong">{{ $payment->va_number }}</div>
            </div>
            @endif
        </div>

        @if($payment->status === 'paid')
        <div class="dash-alert success" style="margin-top:16px;">
            <span>Pembayaran
                berhasil{{ $payment->paid_at ? ' pada '.$payment->paid_at->format('d M Y, H:i') : '' }}.</span>
        </div>
        @elseif($payment->status === 'pending' && $payment->method !== 'cash' && !$payment->va_number)
        <form action="{{ route('customer.payments.va') }}" method="POST" style="margin-top:16px;">
            @csrf
            <input type="hidden" name="payment_id" value="{{ $payment->id }}">
            <input type="hidden" name="gross_amount" value="{{ (int) $payment->amount }}">
            <input type="hidden" name="items[0][id]" value="order-{{ $payment->order_id }}">
            <input type="hidden" name="items[0][price]" value="{{ (int) $payment->amount }}">
            <input type="hidden" name="items[0][quantity]" value="1">
            <input type="hidden" name="items[0][name]" value="Pembayaran Nukang">

            <div class="form-group">
                <label>Pilih Bank untuk Virtual Account</label>
                <select name="bank" class="form-control" required>
                    <option value="bca">BCA</option>
                    <option value="bni">BNI</option>
                    <option value="bri">BRI</option>
                    <option value="mandiri">Mandiri</option>
                    <option value="permata">Permata</option>
                    <option value="cimb">CIMB Niaga</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Buat Virtual Account</button>
        </form>
        @elseif($payment->status === 'pending')
        <div class="dash-alert" style="background: var(--warning-bg); color:#8A6100; margin-top:16px;">
            <span>Menunggu konfirmasi pembayaran.</span>
        </div>
        @endif
    </div>
</div>

@endsection