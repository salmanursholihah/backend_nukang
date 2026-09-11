@extends('layouts.admin')

@section('title', 'Pengguna')
@section('page-title', 'Pengguna')
@section('page-subtitle', 'Kelola akun customer dan mitra tukang')

@section('content')

<div class="card">
    <div class="card-header" style="flex-direction:column; align-items:stretch;">
        <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; width:100%;">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Cari nama, email, atau telepon..." style="max-width:280px;">
            <select name="role" class="form-control" style="max-width:170px;" onchange="this.form.submit()">
                <option value="">Semua Role</option>
                <option value="customer" {{ ($filters['role'] ?? '')=='customer'?'selected':'' }}>Customer</option>
                <option value="tukang" {{ ($filters['role'] ?? '')=='tukang'?'selected':'' }}>Tukang</option>
                <option value="admin" {{ ($filters['role'] ?? '')=='admin'?'selected':'' }}>Admin</option>
            </select>
            <select name="is_active" class="form-control" style="max-width:170px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="1" {{ ($filters['is_active'] ?? '')=='1'?'selected':'' }}>Aktif</option>
                <option value="0" {{ ($filters['is_active'] ?? '')=='0'?'selected':'' }}>Nonaktif</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            @if(collect($filters)->filter()->isNotEmpty())
                <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body no-pad">
        @if($users->isEmpty())
            <div class="empty-state">
                <h4>Tidak ada pengguna ditemukan</h4>
                <p>Coba ubah kata kunci pencarian atau filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="dash-table">
                    <thead><tr><th>Nama</th><th>Role</th><th>Kontak</th><th>Status</th><th>Verifikasi</th><th></th></tr></thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>
                                <div class="cell-user">
                                    <span class="avatar-fallback">{{ strtoupper(substr($user->name,0,1)) }}</span>
                                    <div class="name">{{ $user->name }}</div>
                                </div>
                            </td>
                            <td><span class="badge badge-neutral">{{ ucfirst($user->role) }}</span></td>
                            <td><div>{{ $user->email }}</div><div class="form-hint">{{ $user->phone }}</div></td>
                            <td>
                                @if($user->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                @if($user->role === 'tukang')
                                    @if($user->tukangProfile->is_verified ?? false)
                                        <span class="badge badge-success">Terverifikasi</span>
                                    @else
                                        <span class="badge badge-warning">Belum</span>
                                    @endif
                                @else
                                    <span class="form-hint">-</span>
                                @endif
                            </td>
                            <td><a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-ghost btn-sm">Detail</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="dash-pagination">
                <span class="muted" style="color:var(--gray-mid); font-size:0.85rem;">Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }}</span>
                <div class="page-links">{{ $users->onEachSide(1)->links() }}</div>
            </div>
        @endif
    </div>
</div>

@endsection
