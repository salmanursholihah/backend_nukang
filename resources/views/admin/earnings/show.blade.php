@extends('layouts.admin')

@section('title', 'Detail Earning')
@section('page-title', 'Detail Earning')
@section('page-subtitle', 'Order #' . ($earning->order->order_number ?? $earning->order_id))

@section('content')

<a href="{{ route('admin.earnings.index') }}"
    style="color:var(--gray-mid); font-size:0.88rem; display:inline-block; margin-bottom:12px;">&larr; Kembali ke daftar
    earnings</a>

<div class="card" style="max-width:640px;">
    <div class="card-body" style="text-align:center; padding:32px 20px; border-bottom:1px solid #F0F0F0;">
        <div class="form-hint">Penghasilan Mitra</div>
        <div style="font-size:2rem; font-weight:800; margin:6px 0 12px;">Rp
            {{ number_format($earning->amount,0,',','.') }}</div>
        @include('partials.admin-status-badge', ['status' => $earning->status])
    </div>
    <div class="card-body">
        <div class="form-grid">
            <div>
                <div class="form-hint">Mitra</div>
                <div class="cell-strong">{{ $earning->tukang->name ?? '-' }}</div>
            </div>
            <div>
                <div class="form-hint">Order</div>
                <div class="cell-strong">#{{ $earning->order->order_number ?? '-' }}</div>
            </div>
            <div>
                <div class="form-hint">Nilai Order</div>
                <div class="cell-strong">Rp {{ number_format($earning->order_amount ?? 0,0,',','.') }}</div>
            </div>
            <div>
                <div class="form-hint">Fee Platform</div>
                <div class="cell-strong">Rp {{ number_format($earning->platform_fee ?? 0,0,',','.') }}</div>
            </div>
        </div>
        @if($earning->settled_at)
        <div class="form-group" style="margin-top:14px; margin-bottom:0;">
            <div class="form-hint">Disettle Pada</div>
            <div>{{ $earning->settled_at->format('d M Y, H:i') }}</div>
        </div>
        @endif
    </div>
    @if($earning->status === 'pending')
    <div class="card-body" style="border-top:1px solid #F0F0F0;">
        <form action="{{ route('admin.earnings.settle', $earning->id) }}" method="POST"
            onsubmit="return confirm('Settle earning ini? Mitra akan bisa mencairkan saldo setelah ini.');">
            @csrf @method('PUT')
            <button type="submit" class="btn btn-primary btn-block">Settle Earning</button>
        </form>
    </div>
    @endif
</div>

@endsection