@extends('layouts.admin')

@section('title', 'Detail Kategori')
@section('page-title', $category->name)
@section('page-subtitle', $category->services->count() . ' layanan dalam kategori ini')

@section('content')

<a href="{{ route('admin.categories.index') }}" style="color:var(--gray-mid); font-size:0.88rem; display:inline-block; margin-bottom:12px;">&larr; Kembali ke daftar kategori</a>

<div class="card">
    <div class="card-body" style="display:flex; gap:20px; align-items:center; flex-wrap:wrap;">
        @if($category->image)
            <img src="{{ asset($category->image) }}" alt="" style="width:84px;height:84px;border-radius:var(--radius-sm);object-fit:cover;">
        @else
            <div class="avatar-fallback" style="width:84px;height:84px;border-radius:var(--radius-sm);font-size:1.6rem;">{{ strtoupper(substr($category->name,0,1)) }}</div>
        @endif
        <div style="flex:1; min-width:200px;">
            <h2 style="font-size:1.25rem;">{{ $category->name }}</h2>
            <p style="color:var(--gray-mid); font-size:0.85rem; margin-top:2px;">Slug: {{ $category->slug }}</p>
            @if($category->is_active)
                <span class="badge badge-success" style="margin-top:8px;">Aktif</span>
            @else
                <span class="badge badge-danger" style="margin-top:8px;">Nonaktif</span>
            @endif
            <p style="color:var(--gray-mid); font-size:0.8rem; margin-top:8px;">Dibuat: {{ $category->created_at->format('d M Y') }}</p>
        </div>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-outline btn-sm">Edit</a>
            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Layanan dalam Kategori Ini</h3></div>
    <div class="card-body no-pad">
        @if($category->services->isEmpty())
            <div class="empty-state">
                <h4>Belum ada layanan</h4>
                <p>Tambahkan layanan baru dan pilih kategori ini.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="dash-table">
                    <thead><tr><th>Layanan</th><th>Harga Dasar</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach($category->services as $service)
                        <tr>
                            <td class="cell-strong">{{ $service->name }}</td>
                            <td>Rp {{ number_format($service->base_price ?? 0,0,',','.') }}</td>
                            <td>
                                @if($service->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td><a href="{{ route('admin.services.show', $service->id) }}" class="btn btn-ghost btn-sm">Detail</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@endsection
