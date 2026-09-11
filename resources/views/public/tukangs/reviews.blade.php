@extends('layouts.customer')

@section('title', 'Ulasan ' . $tukang->name . ' - Nukang')

@section('content')
@include('public.partials.styles')

@php
$totalReviews = array_sum($ratingSummary);
@endphp

<div class="nk-shell">

    <div class="nk-breadcrumb">
        <a href="{{ route('public.tukangs.show', $tukang->id) }}">{{ $tukang->name }}</a>
        &raquo; Ulasan
    </div>

    <div class="nk-header">
        <div>
            <h1>Ulasan untuk {{ $tukang->name }}</h1>
            <p>{{ $totalReviews }} ulasan dari pelanggan</p>
        </div>
    </div>

    <div class="nk-detail-hero" style="flex-direction:column;align-items:stretch;">
        @foreach($ratingSummary as $star => $count)
        <div class="nk-rating-bar-row">
            <span style="width:38px;">{{ $star }} ★</span>
            <div class="nk-rating-bar-track">
                <div class="nk-rating-bar-fill"
                    style="width: {{ $totalReviews > 0 ? round($count / $totalReviews * 100) : 0 }}%;"></div>
            </div>
            <span style="width:30px;text-align:right;">{{ $count }}</span>
        </div>
        @endforeach
    </div>

    <form method="GET" action="{{ route('public.tukangs.reviews', $tukang->id) }}" class="nk-filter-bar">
        <select name="rating">
            <option value="">Semua Rating</option>
            @foreach([5, 4, 3, 2, 1] as $r)
            <option value="{{ $r }}" @selected(request('rating')==$r)>{{ $r }} ★</option>
            @endforeach
        </select>
        <button type="submit" class="nk-btn nk-btn-primary">Filter</button>
    </form>

    @if($reviews->isEmpty())
    <div class="nk-empty">
        <h3>Belum ada ulasan{{ request('rating') ? ' dengan rating ini' : '' }}</h3>
    </div>
    @else
    @foreach($reviews as $review)
    <div class="nk-review-item">
        <div class="nk-review-top">
            <span class="nk-review-name">{{ $review->customer->name ?? 'Pengguna' }}</span>
            <span class="nk-rating">★ {{ $review->rating }}</span>
        </div>
        @if(!empty($review->comment))
        <div class="nk-review-text">{{ $review->comment }}</div>
        @endif
        <div class="nk-review-date">{{ \Illuminate\Support\Carbon::parse($review->created_at)->diffForHumans() }}</div>
    </div>
    @endforeach

    <div class="nk-pagination-wrap">
        {{ $reviews->links() }}
    </div>
    @endif

</div>
@endsection