@extends('layouts.admin')

@section('title', 'Kategori')
@section('page-title', 'Kategori Layanan')
@section('page-subtitle', 'Kelola kategori layanan yang tersedia di platform')

@section('content')

<div class="card">
    <div class="card-header" style="flex-direction:column; align-items:stretch;">
        <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; width:100%; justify-content:space-between;">
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Cari kategori..." style="max-width:240px;">
                <select name="is_active" class="form-control" style="max-width:170px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="1" {{ ($filters['is_active'] ?? '')=='1'?'selected':'' }}>Aktif</option>
                    <option value="0" {{ ($filters['is_active'] ?? '')=='0'?'selected':'' }}>Nonaktif</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm btn-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                Tambah Kategori
            </a>
        </form>
    </div>
    <div class="card-body no-pad">
        @if($categories->isEmpty())
            <div class="empty-state">
                <h4>Belum ada kategori</h4>
                <p>Tambahkan kategori pertama untuk mengelompokkan layanan.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="dash-table">
                    <thead><tr><th>Kategori</th><th>Jumlah Layanan</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr>
                            <td>
                                <div class="cell-user">
                                    @if($category->image)
                                        <img src="{{ asset($category->image) }}" alt="" style="width:34px;height:34px;border-radius:8px;object-fit:cover;">
                                    @else
                                        <span class="avatar-fallback" style="border-radius:8px;">{{ strtoupper(substr($category->name,0,1)) }}</span>
                                    @endif
                                    <div class="name">{{ $category->name }}</div>
                                </div>
                            </td>
                            <td>{{ $category->services_count }}</td>
                            <td>
                                @if($category->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td style="display:flex; gap:6px;">
                                <a href="{{ route('admin.categories.show', $category->id) }}" class="btn btn-ghost btn-sm">Detail</a>
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-outline btn-sm">Edit</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="dash-pagination">
                <span class="muted" style="color:var(--gray-mid); font-size:0.85rem;">Menampilkan {{ $categories->firstItem() }}–{{ $categories->lastItem() }} dari {{ $categories->total() }}</span>
                <div class="page-links">{{ $categories->onEachSide(1)->links() }}</div>
            </div>
        @endif
    </div>
</div>

@endsection
