@extends('layouts.admin')

@section('title', 'Detail Layanan')
@section('page-title', $service->name)
@section('page-subtitle', 'Kategori: ' . ($service->category->name ?? '-'))

@section('content')

<a href="{{ route('admin.services.index') }}" style="color:var(--gray-mid); font-size:0.88rem; display:inline-block; margin-bottom:12px;">&larr; Kembali ke daftar layanan</a>

<div class="card">
    <div class="card-body" style="display:flex; gap:20px; flex-wrap:wrap;">
        @if($service->thumbnail)
            <img src="{{ asset($service->thumbnail) }}" alt="" style="width:140px;height:140px;border-radius:var(--radius-sm);object-fit:cover;">
        @else
            <div class="avatar-fallback" style="width:140px;height:140px;border-radius:var(--radius-sm);font-size:2.4rem;">{{ strtoupper(substr($service->name,0,1)) }}</div>
        @endif
        <div style="flex:1; min-width:220px;">
            <h2 style="font-size:1.3rem;">{{ $service->name }}</h2>
            <p style="color:var(--gray-mid); margin-top:4px;">{{ $service->description ?? 'Tidak ada deskripsi.' }}</p>
            <div style="display:flex; gap:8px; margin-top:12px; flex-wrap:wrap;">
                @if($service->is_active)
                    <span class="badge badge-success">Aktif</span>
                @else
                    <span class="badge badge-danger">Nonaktif</span>
                @endif
                <span class="badge badge-neutral">{{ $service->category->name ?? '-' }}</span>
            </div>
        </div>
        <div style="display:flex; gap:8px; align-items:flex-start;">
            <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-outline btn-sm">Edit</a>
            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?');">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Detail Harga</h3></div>
    <div class="card-body">
        <div class="form-grid">
            <div>
                <div class="form-hint">Harga Dasar</div>
                <div class="cell-strong">Rp {{ number_format($service->base_price ?? 0,0,',','.') }}</div>
            </div>
            <div>
                <div class="form-hint">Harga per Unit</div>
                <div class="cell-strong">{{ $service->price_per_unit ? 'Rp '.number_format($service->price_per_unit,0,',','.') : '-' }}</div>
            </div>
            <div>
                <div class="form-hint">Satuan</div>
                <div class="cell-strong">{{ $service->unit ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>

@endsection
