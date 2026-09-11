@extends('layouts.tukang')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Kelola informasi dan portofolio kamu')

@section('content')
@php $profile = $user->tukangProfile; @endphp

<div class="card">
    <div class="card-body" style="display:flex; gap:22px; flex-wrap:wrap; align-items:center;">
        <div style="position:relative;">
            @if($profile->photo ?? false)
                <img src="{{ asset($profile->photo) }}" alt="{{ $user->name }}" style="width:96px;height:96px;border-radius:50%;object-fit:cover;">
            @else
                <div class="avatar-fallback" style="width:96px;height:96px;font-size:2rem;">{{ strtoupper(substr($user->name,0,1)) }}</div>
            @endif
        </div>
        <div style="flex:1; min-width: 220px;">
            <h2 style="font-size:1.3rem;">{{ $user->name }}</h2>
            <p style="color:var(--gray-mid); margin-top:2px;">{{ $user->phone ?? '-' }} &middot; {{ $profile->city ?? 'Kota belum diisi' }}</p>
            <div style="margin-top:10px; display:flex; gap:8px; flex-wrap:wrap;">
                @if($profile->is_verified ?? false)
                    <span class="badge badge-success">Terverifikasi</span>
                @else
                    <span class="badge badge-warning">Menunggu Verifikasi</span>
                @endif
                @if($profile->is_available ?? false)
                    <span class="badge badge-info">Sedang Online</span>
                @endif
            </div>
        </div>
        <a href="{{ route('tukang.profile.edit') }}" class="btn btn-primary btn-sm">Edit Profil</a>
    </div>
</div>

<div class="form-grid" style="align-items:start;">
    <div class="card" style="margin-bottom:0;">
        <div class="card-header"><h3>Tentang Saya</h3></div>
        <div class="card-body">
            <p style="color:#4B5563; line-height:1.7;">{{ $profile->bio ?? 'Belum ada bio. Tambahkan deskripsi singkat tentang keahlianmu.' }}</p>
            <hr style="border:none; border-top:1px solid #F0F0F0; margin:18px 0;">
            <div class="form-grid">
                <div>
                    <div class="form-hint">Alamat</div>
                    <div style="font-weight:600;">{{ $profile->address ?? '-' }}</div>
                </div>
                <div>
                    <div class="form-hint">Provinsi</div>
                    <div style="font-weight:600;">{{ $profile->province ?? '-' }}</div>
                </div>
                <div>
                    <div class="form-hint">Radius Layanan</div>
                    <div style="font-weight:600;">{{ $profile->radius_km ?? '-' }} km</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom:0;">
        <div class="card-header"><h3>Dokumen KTP</h3></div>
        <div class="card-body">
            @if($profile->id_card_photo ?? false)
                <img src="{{ asset($profile->id_card_photo) }}" alt="KTP" style="width:100%; border-radius:var(--radius-sm); margin-bottom:14px;">
            @else
                <div class="empty-state" style="padding:24px;">
                    <p>Belum upload KTP</p>
                </div>
            @endif
            <form action="{{ route('tukang.profile.id-card') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Upload / Ganti KTP</label>
                    <input type="file" name="id_card" accept="image/*" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-outline btn-block">Kirim untuk Verifikasi</button>
            </form>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Layanan yang Ditawarkan</h3>
        <a href="{{ route('tukang.services.index') }}" class="btn btn-outline btn-sm">Kelola Layanan</a>
    </div>
    <div class="card-body">
        @if($user->tukangServices->isEmpty())
            <div class="empty-state">
                <h4>Belum ada layanan</h4>
                <p>Tambahkan layanan yang kamu kuasai agar customer bisa menemukanmu.</p>
                <a href="{{ route('tukang.services.create') }}" class="btn btn-primary btn-sm" style="margin-top:14px;">Tambah Layanan</a>
            </div>
        @else
            <div class="filter-bar">
                @foreach($user->tukangServices as $ts)
                    <span class="filter-pill active">{{ $ts->category->name ?? $ts->name ?? 'Layanan' }}</span>
                @endforeach
            </div>
        @endif
    </div>
</div>

@endsection
