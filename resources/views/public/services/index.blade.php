@extends('layouts.customer')

@section('title', 'Layanan - Nukang')

@section('content')
@include('public.partials.styles')

<div class="nk-shell">

    <div class="nk-header">
        <div>
            <h1>Semua Layanan</h1>
            <p>Pilih jenis layanan yang kamu butuhkan, lalu temukan tukang terdekat.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('public.services.index') }}" class="nk-filter-bar">
        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari layanan..." />

        {{-- Kalau nanti kamu kirim $categories dari controller, dropdown ini bisa dipakai --}}
        @isset($categories)
        <select name="category_id">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? null)==$category->id)>
                {{ $category->name }}
            </option>
            @endforeach
        </select>
        @endisset

        <input type="hidden" name="lat" value="{{ $filters['lat'] ?? '' }}">
        <input type="hidden" name="lng" value="{{ $filters['lng'] ?? '' }}">

        <button type="submit" class="nk-btn nk-btn-primary">Cari</button>

        @if(!empty($filters['search']) || !empty($filters['category_id']))
        <a href="{{ route('public.services.index') }}" class="nk-btn nk-btn-outline">Reset</a>
        @endif
    </form>

    @if($services->isEmpty())
    <div class="nk-empty">
        <h3>Layanan tidak ditemukan</h3>
        <p>Coba kata kunci lain atau reset pencarian.</p>
    </div>
    @else
    <div class="nk-grid">
        @foreach($services as $service)
        <a href="{{ route('public.services.show', $service->id) }}" class="nk-card">
            <div class="nk-card-icon">
                {{ strtoupper(substr($service->name, 0, 1)) }}
            </div>

            <div>
                <div class="nk-card-title">{{ $service->name }}</div>
                @if($service->category)
                <div class="nk-card-sub">{{ $service->category->name }}</div>
                @endif
            </div>

            @if(!empty($nearbyCount[$service->id]))
            <span class="nk-badge">
                {{ $nearbyCount[$service->id] }} tukang di sekitarmu
            </span>
            @elseif(isset($filters['lat']) && $filters['lat'])
            <span class="nk-badge nk-badge-muted">Belum ada tukang di sekitarmu</span>
            @endif
        </a>
        @endforeach
    </div>
    @endif

</div>
@endsection