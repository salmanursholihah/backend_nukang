@extends('layouts.customer')

@section('title', 'Progres Pengerjaan')
@section('page-title', 'Progres Pengerjaan')
@section('page-subtitle', 'Pesanan #' . ($order->order_number ?? $order->id))

@section('content')

<a href="{{ route('customer.orders.show', $order->id) }}"
    style="color:var(--gray-mid); font-size:0.88rem; display:inline-block; margin-bottom:12px;">&larr; Kembali ke detail
    pesanan</a>

<div class="card">
    <div class="card-body">
        <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
            <span class="form-hint">Progres Keseluruhan</span>
            <span class="cell-strong">{{ $latestPercent }}%</span>
        </div>
        <div class="progress-track">
            <div class="progress-fill" style="width: {{ $latestPercent }}%;"></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Riwayat Progres</h3>
    </div>
    <div class="card-body">
        @if($progressList->isEmpty())
        <div class="empty-state">
            <h4>Belum ada progres</h4>
            <p>Mitra belum melaporkan progres pengerjaan.</p>
        </div>
        @else
        <div class="timeline">
            @foreach($progressList->sortByDesc('reported_at') as $progress)
            <div class="timeline-item done">
                <div class="t-title">{{ $progress->title }} &middot; {{ $progress->percent }}%</div>
                <div class="t-meta">{{ optional($progress->reported_at)->format('d M Y, H:i') }}</div>
                @if($progress->description)
                <div class="t-desc">{{ $progress->description }}</div>
                @endif
                @if($progress->photos->isNotEmpty())
                <div class="timeline-photos">
                    @foreach($progress->photos as $photo)
                    <img src="{{ $photo->photo_url ?? asset($photo->photo_path) }}" alt="">
                    @endforeach
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

@endsection