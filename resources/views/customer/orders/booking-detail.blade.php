@extends('layouts.customer')

@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking')
@section('page-subtitle', 'Order dari hasil survey')

@section('content')

<div class="card" style="max-width:640px;">
    <div class="card-body"
        style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
        <div>
            <div class="form-hint">No. Order</div>
            <div class="cell-strong">#{{ $order->order_number ?? $order->id }}</div>
        </div>
        @include('partials.customer-status-badge', ['status' => $order->status])
    </div>
    <div class="card-body" style="border-top:1px solid #F0F0F0;">
        <div class="cell-user" style="margin-bottom:14px;">
            @if($order->tukang->avatar ?? false)
            <img src="{{ asset($order->tukang->avatar) }}" alt="">
            @else
            <span class="avatar-fallback">{{ strtoupper(substr($order->tukang->name ?? '?',0,1)) }}</span>
            @endif
            <div class="name">{{ $order->tukang->name ?? '-' }}</div>
        </div>

        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Layanan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($order->details as $detail)
                    <tr>
                        <td>{{ $detail->service_name ?? $detail->service->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td>Tidak ada rincian layanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div
            style="display:flex; justify-content:space-between; margin-top:14px; padding-top:14px; border-top:1px solid #F0F0F0;">
            <span class="form-hint">Total</span>
            <span class="cell-strong">Rp {{ number_format($order->total_price ?? 0,0,',','.') }}</span>
        </div>
    </div>
    <div class="card-body" style="border-top:1px solid #F0F0F0;">
        <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-primary btn-block">Lihat Detail
            Lengkap</a>
    </div>
</div>

@endsection