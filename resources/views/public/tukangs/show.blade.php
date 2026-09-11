@extends('layouts.customer')

@section('title', $tukang->name . ' - Nukang')

@section('content')
@include('public.partials.styles')

<div class="nk-shell">

    <div class="nk-breadcrumb">
        <a href="{{ route('public.tukangs.index') }}">Cari Tukang</a>
        &raquo; {{ $tukang->name }}
    </div>

    <div class="nk-detail-hero">
        @if($profile?->photo)
        <img class="nk-avatar" style="width:80px;height:80px;font-size:26px;" src="{{ asset($profile->photo) }}"
            alt="{{ $tukang->name }}">
        @else
        <div class="nk-avatar" style="width:80px;height:80px;font-size:26px;">
            {{ strtoupper(substr($tukang->name, 0, 1)) }}
        </div>
        @endif

        <div>
            <h1
                style="margin:0 0 4px;font-size:20px;font-weight:700;color:var(--nk-text);display:flex;align-items:center;gap:8px;">
                {{ $tukang->name }}
                @if($profile?->is_verified)
                <span class="nk-verified" title="Terverifikasi">✔</span>
                @endif
            </h1>

            <div class="nk-meta-row" style="margin-top:0;">
                <span class="nk-rating">★ {{ number_format($profile->rating ?? 0, 1) }}</span>
                <span>{{ $profile->total_reviews ?? 0 }} ulasan</span>
                <span>{{ $profile->total_jobs ?? 0 }} pekerjaan selesai</span>
                @if($profile?->city)
                <span>{{ $profile->city }}</span>
                @endif
                @if($distanceKm !== null)
                <span>{{ $distanceKm }} km dari lokasimu</span>
                @endif
            </div>

            <div style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap;">
                @if($location?->is_online)
                <span class="nk-badge"><span class="nk-online-dot"></span>&nbsp;Online</span>
                @else
                <span class="nk-badge nk-badge-muted">Offline</span>
                @endif
                <a href="{{ route('public.tukangs.reviews', $tukang->id) }}" class="nk-badge nk-badge-muted">Lihat semua
                    ulasan</a>
            </div>
            <div style="margin-top:14px;">
                <a href="{{ route('customer.surveys.create', ['tukang_id' => $tukang->id]) }}" class="btn btn-primary">
                    Pesan Layanan Ini
                </a>
            </div>
        </div>
    </div>

    <div class="nk-section-title">Layanan yang Ditawarkan</div>

    @if($tukang->tukangServices->isEmpty())
    <div class="nk-empty">
        <h3>Belum ada layanan terdaftar</h3>
    </div>
    @else
    <div class="nk-grid">
        @foreach($tukang->tukangServices as $service)
        <div class="nk-card" style="display:flex;flex-direction:column;gap:10px;">
            <a href="{{ route('public.services.show', $service->id) }}"
                style="display:flex;align-items:center;gap:10px;text-decoration:none;color:inherit;">
                <div class="nk-card-icon">{{ strtoupper(substr($service->name, 0, 1)) }}</div>
                <div>
                    <div class="nk-card-title">{{ $service->name }}</div>
                    @if($service->category)
                    <div class="nk-card-sub">{{ $service->category->name }}</div>
                    @endif
                </div>
            </a>

            <div style="display:flex;align-items:center;justify-content:space-between;">
                @if(isset($service->pivot->custom_price) && $service->pivot->custom_price)
                <div class="nk-price">Rp {{ number_format($service->pivot->custom_price, 0, ',', '.') }}</div>
                @endif

                <a href="{{ route('customer.surveys.create', ['tukang_id' => $tukang->id, 'service_id' => $service->id]) }}"
                    class="btn btn-primary btn-sm">
                    Pesan
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <div class="nk-section-title">Ulasan Terbaru</div>

    @if($latestReviews->isEmpty())
    <div class="nk-empty">
        <h3>Belum ada ulasan</h3>
    </div>
    @else
    @foreach($latestReviews as $review)
    <div class="nk-review-item">
        <div class="nk-review-top">
            <span class="nk-review-name">{{ $review->customer->name ?? 'Pengguna' }}</span>
            <span class="nk-rating">★ {{ $review->rating }}</span>
        </div>
        @if(!empty($review->comment))
        <div class="nk-review-text">{{ $review->comment }}</div>
        @endif
        <div class="nk-review-date">{{ \Illuminate\Support\Carbon::parse($review->created_at)->diffForHumans() }}
        </div>
    </div>
    @endforeach
    @endif

</div>
@endsection