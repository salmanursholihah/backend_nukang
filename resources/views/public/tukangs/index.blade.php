@extends('layouts.customer')

@section('title', 'Cari Tukang - Nukang')

@section('content')
@include('public.partials.styles')

<div class="nk-shell">

    <div class="nk-header">
        <div>
            <h1>Cari Tukang</h1>
            <p>Menampilkan tukang online dalam radius {{ $meta['radius_km'] }} km dari lokasimu.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('tukangs.index') }}" class="nk-filter-bar" id="tukang-filter-form">
        <input type="hidden" name="lat" id="lat-input" value="{{ $meta['lat'] }}">
        <input type="hidden" name="lng" id="lng-input" value="{{ $meta['lng'] }}">

        <input type="number" step="any" name="radius" value="{{ $meta['radius_km'] }}" placeholder="Radius (km)"
            style="max-width:130px;">

        <select name="min_rating">
            <option value="">Semua Rating</option>
            @foreach([4, 3, 2, 1] as $r)
            <option value="{{ $r }}" @selected(request('min_rating')==$r)>{{ $r }}+ ★</option>
            @endforeach
        </select>

        <select name="sort">
            <option value="distance" @selected(request('sort', 'distance' )==='distance' )>Terdekat</option>
            <option value="rating" @selected(request('sort')==='rating' )>Rating tertinggi</option>
            <option value="jobs" @selected(request('sort')==='jobs' )>Paling berpengalaman</option>
        </select>

        <button type="button" class="nk-btn nk-btn-outline" id="use-location-btn">📍 Perbarui lokasi</button>
        <button type="submit" class="nk-btn nk-btn-primary">Terapkan</button>
    </form>

    @if($tukangs->isEmpty())
    <div class="nk-empty">
        <h3>Belum ada tukang online di sekitarmu</h3>
        <p>Coba perbesar radius pencarian.</p>
    </div>
    @else
    <div class="nk-grid">
        @foreach($tukangs as $tukang)
        <a href="{{ route('tukangs.show', $tukang->tukang_id) }}" class="nk-tukang-card">
            @if($tukang->photo)
            <img class="nk-avatar" src="{{ asset($tukang->photo) }}" alt="{{ $tukang->name }}">
            @else
            <div class="nk-avatar">{{ strtoupper(substr($tukang->name, 0, 1)) }}</div>
            @endif

            <div class="nk-tukang-body">
                <div class="nk-tukang-top">
                    <span class="nk-tukang-name">
                        {{ $tukang->name }}
                        @if($tukang->is_verified)
                        <span class="nk-verified" title="Terverifikasi">✔</span>
                        @endif
                    </span>
                    @if($tukang->is_online)
                    <span class="nk-online-dot" title="Online"></span>
                    @endif
                </div>
                <div class="nk-rating">★ {{ number_format($tukang->rating, 1) }} <span
                        style="color:var(--nk-text-muted);font-weight:400;">({{ $tukang->total_reviews }})</span></div>
                <div class="nk-meta-row">
                    <span>{{ $tukang->city }}</span>
                    <span>{{ round($tukang->distance_km, 1) }} km</span>
                    <span>{{ $tukang->total_jobs }} pekerjaan</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <div class="nk-pagination-wrap">
        {{ $tukangs->links() }}
    </div>
    @endif

</div>

@push('scripts')
<script>
function requestLocationThenSubmit() {
    const btn = document.getElementById('use-location-btn');
    if (!navigator.geolocation) {
        alert('Browser kamu tidak mendukung geolocation.');
        return;
    }
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Mencari lokasi...';
    }
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            document.getElementById('lat-input').value = pos.coords.latitude;
            document.getElementById('lng-input').value = pos.coords.longitude;
            document.getElementById('tukang-filter-form').submit();
        },
        () => {
            if (btn) {
                btn.disabled = false;
                btn.textContent = '📍 Perbarui lokasi';
            }
            alert('Gagal mengambil lokasi. Pastikan izin lokasi diaktifkan.');
        }
    );
}

document.getElementById('use-location-btn')?.addEventListener('click', requestLocationThenSubmit);

// Kalau lat/lng belum ada sama sekali (kunjungan pertama), langsung minta lokasi otomatis.
if (!document.getElementById('lat-input').value) {
    requestLocationThenSubmit();
}
</script>
@endpush
@endsection