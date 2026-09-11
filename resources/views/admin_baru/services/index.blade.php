@extends('layouts.admin')

@section('title', 'Layanan')
@section('page-title', 'Layanan')
@section('page-subtitle', 'Kelola daftar layanan yang tersedia di platform')

@section('content')

<div class="card">
    <div class="card-header" style="flex-direction:column; align-items:stretch;">
        <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; width:100%; justify-content:space-between;">
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Cari layanan..." style="max-width:220px;">
                <select name="category_id" class="form-control" style="max-width:190px;" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ ($filters['category_id'] ?? '')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="is_active" class="form-control" style="max-width:160px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="1" {{ ($filters['is_active'] ?? '')=='1'?'selected':'' }}>Aktif</option>
                    <option value="0" {{ ($filters['is_active'] ?? '')=='0'?'selected':'' }}>Nonaktif</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            </div>
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm btn-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                Tambah Layanan
            </a>
        </form>
    </div>
    <div class="card-body no-pad">
        @if($services->isEmpty())
            <div class="empty-state">
                <h4>Belum ada layanan</h4>
                <p>Tambahkan layanan pertama untuk kategori yang tersedia.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="dash-table">
                    <thead><tr><th>Layanan</th><th>Kategori</th><th>Harga Dasar</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach($services as $service)
                        <tr>
                            <td>
                                <div class="cell-user">
                                    @if($service->thumbnail)
                                        <img src="{{ asset($service->thumbnail) }}" alt="" style="width:34px;height:34px;border-radius:8px;object-fit:cover;">
                                    @else
                                        <span class="avatar-fallback" style="border-radius:8px;">{{ strtoupper(substr($service->name,0,1)) }}</span>
                                    @endif
                                    <div class="name">{{ $service->name }}</div>
                                </div>
                            </td>
                            <td>{{ $service->category->name ?? '-' }}</td>
                            <td>Rp {{ number_format($service->base_price ?? 0,0,',','.') }}</td>
                            <td>
                                @if($service->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td style="display:flex; gap:6px;">
                                <a href="{{ route('admin.services.show', $service->id) }}" class="btn btn-ghost btn-sm">Detail</a>
                                <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-outline btn-sm">Edit</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="dash-pagination">
                <span class="muted" style="color:var(--gray-mid); font-size:0.85rem;">Menampilkan {{ $services->firstItem() }}–{{ $services->lastItem() }} dari {{ $services->total() }}</span>
                <div class="page-links">{{ $services->onEachSide(1)->links() }}</div>
            </div>
        @endif
    </div>
</div>

@endsection
