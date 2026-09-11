@extends('layouts.customer')

@section('title', $service->name . ' - Nukang')

@section('content')
@include('public.partials.styles')

<div class="nk-shell">

    <div class="nk-breadcrumb">
        <a href="{{ route('public.services.index') }}">Layanan</a>
        &raquo; {{ $service->name }}
    </div>

    <div class="nk-detail-hero">
        <div class="nk-card-icon" style="width:64px;height:64px;font-size:24px;">
            {{ strtoupper(substr($service->name, 0, 1)) }}
        </div>
        <div>
            <h1 style="margin:0 0 4px;font-size:20px;font-weight:700;color:var(--nk-text);">
                {{ $service->name }}
            </h1>
            @if($service->category)
            <span class="nk-badge">{{ $service->category->name }}</span>
            @endif
            @if(!empty($service->description))
            <p style="margin:10px 0 0;color:var(--nk-text-muted);font-size:14px;">
                {{ $service->description }}
            </p>
            @endif
        </div>
    </div>

    <div class="nk-section-title">Cari Tukang untuk Layanan Ini</div>

    <form method="GET" action="{{ route('public.services.show', $service->id) }}" class="nk-filter-bar"
        id="nearby-form">
        <input type="hidden" name="lat" id="lat-input" value="{{ request('lat') }}">
        <input type="hidden" name="lng" id="lng-input" value="{{ request('lng') }}">
        <input type="number" step="any" min="1" name="radius" value="{{ request('radius', 10) }}"
            placeholder="Radius (km)" style="max-width:140px;">
        <button type="button" class="nk-btn nk-btn-outline" id="use-location-btn"
            onclick="window.__useLocation && window.__useLocation(this)">
            📍 Gunakan lokasi saya
        </button>
        <button type="submit" class="nk-btn nk-btn-primary">Cari Tukang</button>
    </form>

    @if(request()->filled('lat') && request()->filled('lng'))
    @if(empty($nearbyTukangs))
    <div class="nk-empty">
        <h3>Belum ada tukang tersedia</h3>
        <p>Coba perbesar radius pencarian atau cek lagi nanti.</p>
    </div>
    @else
    <div class="nk-grid">
        @foreach($nearbyTukangs as $tukang)
        <a href="{{ route('public.tukangs.show', $tukang['tukang_id']) }}" class="nk-tukang-card">
            @if($tukang['photo_url'])
            <img class="nk-avatar" src="{{ $tukang['photo_url'] }}" alt="{{ $tukang['name'] }}">
            @else
            <div class="nk-avatar">{{ strtoupper(substr($tukang['name'], 0, 1)) }}</div>
            @endif

            <div class="nk-tukang-body">
                <div class="nk-tukang-top">
                    <span class="nk-tukang-name">{{ $tukang['name'] }}</span>
                </div>
                <div class="nk-rating">★ {{ number_format($tukang['rating'], 1) }}</div>
                <div class="nk-meta-row">
                    <span>{{ $tukang['total_jobs'] }} pekerjaan</span>
                    <span>{{ $tukang['distance_km'] }} km</span>
                </div>
                @if($tukang['custom_price'])
                <div class="nk-price">Rp {{ number_format($tukang['custom_price'], 0, ',', '.') }}</div>
                @endif
            </div>
        </a>
        @endforeach
    </div>
    @endif
    @else
    <div class="nk-empty">
        <h3>Aktifkan lokasi untuk melihat tukang terdekat</h3>
        <p>Klik "Gunakan lokasi saya" di atas untuk mulai mencari.</p>
    </div>
    @endif

</div>

@push('scripts')
<script>
console.log('[nearby-script] loaded');

window.__useLocation = function(btn) {
    console.log('[nearby-script] button clicked');

    if (!navigator.geolocation) {
        alert('Browser kamu tidak mendukung geolocation.');
        return;
    }

    btn.disabled = true;
    btn.textContent = 'Mencari lokasi...';

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            console.log('[nearby-script] got position', pos.coords.latitude, pos.coords.longitude);
            document.getElementById('lat-input').value = pos.coords.latitude;
            document.getElementById('lng-input').value = pos.coords.longitude;
            document.getElementById('nearby-form').submit();
        },
        function(err) {
            console.error('[nearby-script] geolocation error', err);
            btn.disabled = false;
            btn.textContent = '📍 Gunakan lokasi saya';
            alert('Gagal mengambil lokasi. Pastikan izin lokasi diaktifkan. (' + err.message + ')');
        }, {
            enableHighAccuracy: false,
            timeout: 10000
        }
    );
};

// Fallback tambahan: event delegation di document, untuk jaga-jaga kalau
// onclick inline di atas entah kenapa tidak jalan (mis. CSP, cache lama, dsb).
document.addEventListener('click', function(e) {
    const btn = e.target.closest('#use-location-btn');
    if (btn) {
        console.log('[nearby-script] delegated click caught');
        window.__useLocation(btn);
    }
});
</script>
@endpush
@endsection