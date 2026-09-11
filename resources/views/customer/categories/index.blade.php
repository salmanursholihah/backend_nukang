@extends('layouts.customer')
@section('title', 'Cari Layanan')
@section('page-title', 'Cari Layanan')
@section('page-subtitle', 'Pilih kategori yang kamu butuhkan')

@section('content')

<div class="card">
    <div class="card-header">
        <form method="GET" style="width:100%;">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                placeholder="Cari kategori layanan..." style="max-width:320px;">
        </form>
    </div>
</div>

@if($categories->isEmpty())
<div class="card">
    <div class="empty-state">
        <h4>Kategori tidak ditemukan</h4>
        <p>Coba kata kunci pencarian lain.</p>
    </div>
</div>
@else
<div class="stat-grid" style="grid-template-columns: repeat(auto-fill, minmax(220px,1fr));">
    @foreach($categories as $category)
    <a href="{{ route('customer.categories.show', $category->id) }}" class="stat-card"
        style="text-decoration:none; color:inherit; align-items:center; text-align:center;">
        @if($category->image)
        <img src="{{ asset($category->image) }}" alt=""
            style="width:56px;height:56px;border-radius:var(--radius-sm);object-fit:cover;">
        @else
        <div class="stat-icon primary" style="width:56px;height:56px;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
        </div>
        @endif
        <div class="stat-label" style="font-weight:600; color:var(--dark); font-size:0.95rem;">{{ $category->name }}
        </div>
        <div class="form-hint">{{ $category->services_count ?? $category->services->count() ?? 0 }} layanan</div>
    </a>
    @endforeach
</div>

<div class="dash-pagination">
    <span class="muted" style="color:var(--gray-mid); font-size:0.85rem;">Menampilkan
        {{ $categories->firstItem() }}–{{ $categories->lastItem() }} dari {{ $categories->total() }}</span>
    <div class="page-links">{{ $categories->onEachSide(1)->links() }}</div>
</div>
@endif

@endsection