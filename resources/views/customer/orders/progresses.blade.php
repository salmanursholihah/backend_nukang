@extends('layouts.customer')

@section('title', 'Progres Pesanan')
@section('page-title', 'Progres Pesanan')
@section('page-subtitle', 'Pesanan #' . ($order->order_number ?? $order->id))

@section('content')

<a href="{{ route('customer.orders.show', $order->id) }}"
    style="color:var(--gray-mid); font-size:0.88rem; display:inline-block; margin-bottom:12px;">&larr; Kembali ke detail
    pesanan</a>

<div class="card">
    <div class="card-header">
        <h3>Riwayat Progres</h3>
    </div>
    <div class="card-body">
        @if($order->progresses->isEmpty())
        <div class="empty-state">
            <h4>Belum ada progres</h4>
            <p>Mitra belum melaporkan progres pengerjaan.</p>
        </div>
        @else
        <div class="timeline">
            @foreach($order->progresses->sortByDesc('reported_at') as $progress)
            <div class="timeline-item done">
                <div class="t-title">{{ $progress->title }} &middot; {{ $progress->percent }}%</div>
                <div class="t-meta">{{ optional($progress->reported_at)->format('d M Y, H:i') }}</div>
                @if($progress->description)
                <div class="t-desc">{{ $progress->description }}</div>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

@endsection