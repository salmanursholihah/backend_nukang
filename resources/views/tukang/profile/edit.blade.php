@extends('layouts.tukang')

@section('title', 'Edit Profil')
@section('page-title', 'Edit Profil')
@section('page-subtitle', 'Perbarui data diri dan detail layanan kamu')

@section('content')
@php $profile = $user->tukangProfile; @endphp

<div class="card">
    <div class="card-body" style="display:flex; align-items:center; gap:18px; flex-wrap:wrap;">
        @if($profile->photo ?? false)
            <img src="{{ asset($profile->photo) }}" alt="" style="width:80px;height:80px;border-radius:50%;object-fit:cover;">
        @else
            <div class="avatar-fallback" style="width:80px;height:80px;font-size:1.6rem;">{{ strtoupper(substr($user->name,0,1)) }}</div>
        @endif
        <form action="{{ route('tukang.profile.photo') }}" method="POST" enctype="multipart/form-data" style="display:flex; gap:10px; align-items:center;">
            @csrf
            <input type="file" name="photo" accept="image/*" class="form-control" required style="max-width:220px;">
            <button type="submit" class="btn btn-outline btn-sm">Ganti Foto</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Informasi Dasar</h3></div>
    <div class="card-body">
        <form action="{{ route('tukang.profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
                </div>
                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                </div>
            </div>

            <div class="form-group">
                <label>Bio Singkat <span class="opt">(maks. 500 karakter)</span></label>
                <textarea name="bio" class="form-control" maxlength="500" placeholder="Ceritakan pengalaman dan keahlianmu...">{{ old('bio', $profile->bio ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="address" class="form-control" placeholder="Jalan, nomor rumah, RT/RW...">{{ old('address', $profile->address ?? '') }}</textarea>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Kota</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city', $profile->city ?? '') }}">
                </div>
                <div class="form-group">
                    <label>Provinsi</label>
                    <input type="text" name="province" class="form-control" value="{{ old('province', $profile->province ?? '') }}">
                </div>
                <div class="form-group">
                    <label>Radius Layanan (km)</label>
                    <input type="number" name="radius_km" min="1" max="100" class="form-control" value="{{ old('radius_km', $profile->radius_km ?? 10) }}">
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Latitude <span class="opt">(opsional)</span></label>
                    <input type="text" name="latitude" class="form-control" value="{{ old('latitude', $profile->latitude ?? '') }}">
                </div>
                <div class="form-group">
                    <label>Longitude <span class="opt">(opsional)</span></label>
                    <input type="text" name="longitude" class="form-control" value="{{ old('longitude', $profile->longitude ?? '') }}">
                </div>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="{{ route('tukang.profile.show') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Ubah Kata Sandi</h3></div>
    <div class="card-body">
        <form action="{{ route('me.password') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label>Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Kata Sandi Baru</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
            </div>
            <div style="display:flex; justify-content:flex-end;">
                <button type="submit" class="btn btn-dark">Update Kata Sandi</button>
            </div>
        </form>
    </div>
</div>

@endsection
