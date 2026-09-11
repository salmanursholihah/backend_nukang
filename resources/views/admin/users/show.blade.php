@extends('layouts.admin')

@section('title', 'Detail Pengguna')
@section('page-title', $user->name)
@section('page-subtitle', ucfirst($user->role) . ' &middot; bergabung ' . $user->created_at->format('d M Y'))

@section('content')

<a href="{{ route('admin.users.index') }}" style="color:var(--gray-mid); font-size:0.88rem; display:inline-block; margin-bottom:12px;">&larr; Kembali ke daftar pengguna</a>

<div class="form-grid" style="align-items:start; grid-template-columns: 1fr 2fr;">
    <div>
        <div class="card">
            <div class="card-body" style="text-align:center;">
                @if($user->avatar ?? false)
                    <img src="{{ asset($user->avatar) }}" alt="" style="width:90px;height:90px;border-radius:50%;object-fit:cover;margin:0 auto 12px;">
                @else
                    <div class="avatar-fallback" style="width:90px;height:90px;font-size:1.8rem;margin:0 auto 12px;">{{ strtoupper(substr($user->name,0,1)) }}</div>
                @endif
                <h3 style="font-size:1.1rem;">{{ $user->name }}</h3>
                <p style="color:var(--gray-mid); font-size:0.88rem;">{{ $user->email }}</p>
                <div style="display:flex; gap:6px; justify-content:center; margin-top:10px; flex-wrap:wrap;">
                    <span class="badge badge-neutral">{{ ucfirst($user->role) }}</span>
                    @if($user->is_active)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Nonaktif</span>
                    @endif
                </div>
            </div>
            <div class="card-body" style="border-top:1px solid #F0F0F0; display:flex; flex-direction:column; gap:10px;">
                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-outline btn-block btn-sm">Edit Data</a>

                <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                    @csrf @method('PUT')
                    <button type="submit" class="btn {{ $user->is_active ? 'btn-danger' : 'btn-success' }} btn-block btn-sm">
                        {{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                    </button>
                </form>

                @if($user->role === 'tukang')
                <form action="{{ route('admin.users.verify', $user->id) }}" method="POST">
                    @csrf @method('PUT')
                    <button type="submit" class="btn {{ ($user->tukangProfile->is_verified ?? false) ? 'btn-ghost' : 'btn-primary' }} btn-block btn-sm">
                        {{ ($user->tukangProfile->is_verified ?? false) ? 'Batalkan Verifikasi' : 'Verifikasi Mitra' }}
                    </button>
                </form>
                @endif

                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus akun ini secara permanen?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-block btn-sm">Hapus Akun</button>
                </form>
            </div>
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card-header"><h3>Informasi Kontak</h3></div>
            <div class="card-body">
                <div class="form-grid">
                    <div>
                        <div class="form-hint">Email</div>
                        <div class="cell-strong">{{ $user->email }}</div>
                    </div>
                    <div>
                        <div class="form-hint">Nomor HP</div>
                        <div class="cell-strong">{{ $user->phone ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if($orderStats)
        <div class="card">
            <div class="card-header"><h3>Statistik {{ $user->role === 'tukang' ? 'Pekerjaan' : 'Pesanan' }}</h3></div>
            <div class="card-body">
                <div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(120px,1fr));">
                    <div class="stat-card">
                        <div class="stat-value">{{ $orderStats['total'] }}</div>
                        <div class="stat-label">Total</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ $orderStats['completed'] }}</div>
                        <div class="stat-label">Selesai</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ $orderStats['cancelled'] }}</div>
                        <div class="stat-label">Dibatalkan</div>
                    </div>
                    @if($user->role === 'tukang')
                    <div class="stat-card">
                        <div class="stat-value">Rp {{ number_format($orderStats['earned'] ?? 0,0,',','.') }}</div>
                        <div class="stat-label">Total Pendapatan</div>
                    </div>
                    @else
                    <div class="stat-card">
                        <div class="stat-value">Rp {{ number_format($orderStats['spent'] ?? 0,0,',','.') }}</div>
                        <div class="stat-label">Total Belanja</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if($user->role === 'tukang')
        @php $profile = $user->tukangProfile; @endphp
        <div class="card">
            <div class="card-header"><h3>Profil Mitra</h3></div>
            <div class="card-body">
                <div class="form-grid">
                    <div>
                        <div class="form-hint">Kota</div>
                        <div class="cell-strong">{{ $profile->city ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="form-hint">Radius Layanan</div>
                        <div class="cell-strong">{{ $profile->radius_km ?? '-' }} km</div>
                    </div>
                    <div>
                        <div class="form-hint">Rating</div>
                        <div class="cell-strong">{{ $profile->rating ?? '-' }} / 5</div>
                    </div>
                    <div>
                        <div class="form-hint">Total Pekerjaan</div>
                        <div class="cell-strong">{{ $profile->total_jobs ?? 0 }}</div>
                    </div>
                </div>
                @if($profile->bio ?? false)
                <div class="form-group" style="margin-top:14px; margin-bottom:0;">
                    <div class="form-hint">Bio</div>
                    <p style="color:#4B5563;">{{ $profile->bio }}</p>
                </div>
                @endif
                @if($profile->id_card_photo ?? false)
                <div class="form-group" style="margin-top:14px; margin-bottom:0;">
                    <div class="form-hint">Foto KTP</div>
                    <img src="{{ asset($profile->id_card_photo) }}" alt="KTP" style="max-width:280px; border-radius:var(--radius-sm); margin-top:8px;">
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>Layanan yang Dikuasai</h3></div>
            <div class="card-body">
                @if($user->tukangServices->isEmpty())
                    <p style="color:var(--gray-mid); font-size:0.88rem;">Belum menambahkan layanan.</p>
                @else
                    <div class="filter-bar">
                        @foreach($user->tukangServices as $ts)
                            <span class="filter-pill active">{{ $ts->category->name ?? $ts->name ?? 'Layanan' }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

@endsection
