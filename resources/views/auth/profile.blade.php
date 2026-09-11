@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

@php
$isTukang = $user->role === 'tukang';
$roleLabels = [
'customer' => 'Customer',
'tukang' => 'Tukang / Mitra',
'admin' => 'Admin',
'superadmin' => 'Superadmin',
];
@endphp

{{-- ===== PROFILE COVER ===== --}}
<div class="profile-cover">
    <div class="profile-avatar-lg js-avatar-preview">
        @if ($user->avatar)
        <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}">
        @else
        {{ strtoupper(substr($user->name, 0, 1)) }}
        @endif

        <form method="POST" action="{{ route('me.avatar') }}" enctype="multipart/form-data">
            @csrf
            <label for="avatarInput" class="profile-avatar-edit" title="Ganti foto">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20h9" />
                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
                </svg>
            </label>
            <input type="file" name="avatar" id="avatarInput" accept="image/png, image/jpeg, image/webp"
                style="display:none;">
        </form>
    </div>

    <div class="profile-cover-info">
        <span class="role-badge">
            <span class="status-dot"></span> {{ $roleLabels[$user->role] ?? $user->role }}
        </span>
        <h2 style="margin-top: 10px;">{{ $user->name }}</h2>
        <div class="meta">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 6c0-1.1-.9-2-2-2H4a2 2 0 0 0-2 2v12c0 1.1.9 2 2 2h16a2 2 0 0 0 2-2V6z" />
                    <path d="m22 6-10 7L2 6" />
                </svg>
                {{ $user->email }}
            </span>
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path
                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                </svg>
                {{ $user->phone ?? '-' }}
            </span>
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
                Bergabung {{ optional($user->created_at)->translatedFormat('d M Y') ?? '-' }}
            </span>
        </div>
    </div>
</div>

<div class="profile-grid">
    {{-- ===== MAIN COLUMN ===== --}}
    <div>

        {{-- Informasi Profil --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h3>Informasi Profil</h3>
                    <p>Perbarui data diri kamu di sini</p>
                </div>
            </div>
            <form method="POST" action="{{ route('me.update') }}">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" id="name" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}">
                            @error('name') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="phone" class="form-label">No. HP / WhatsApp</label>
                            <input type="text" id="phone" name="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $user->phone) }}">
                            @error('phone') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email <span class="optional">(tidak dapat diubah)</span></label>
                        <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                    </div>

                    @if ($isTukang)
                    <div class="form-group">
                        <label for="bio" class="form-label">Bio / Deskripsi Keahlian</label>
                        <textarea id="bio" name="bio" class="form-control @error('bio') is-invalid @enderror"
                            placeholder="Ceritakan pengalaman & keahlian kamu...">{{ old('bio', $user->tukangProfile->bio ?? '') }}</textarea>
                        @error('bio') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="address" class="form-label">Alamat</label>
                        <input type="text" id="address" name="address"
                            class="form-control @error('address') is-invalid @enderror"
                            placeholder="Jalan, nomor rumah, RT/RW"
                            value="{{ old('address', $user->tukangProfile->address ?? '') }}">
                        @error('address') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="city" class="form-label">Kota</label>
                            <input type="text" id="city" name="city"
                                class="form-control @error('city') is-invalid @enderror"
                                value="{{ old('city', $user->tukangProfile->city ?? '') }}">
                            @error('city') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="province" class="form-label">Provinsi</label>
                            <input type="text" id="province" name="province"
                                class="form-control @error('province') is-invalid @enderror"
                                value="{{ old('province', $user->tukangProfile->province ?? '') }}">
                            @error('province') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="radius_km" class="form-label">Radius Area Kerja (km)</label>
                        <input type="number" step="0.1" min="1" max="50" id="radius_km" name="radius_km"
                            class="form-control @error('radius_km') is-invalid @enderror"
                            value="{{ old('radius_km', $user->tukangProfile->radius_km ?? '') }}">
                        <span class="form-hint">Jarak maksimal dari lokasi kamu untuk menerima order</span>
                        @error('radius_km') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    @endif
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        {{-- Keamanan / Password --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h3>Keamanan Akun</h3>
                    <p>Ubah kata sandi secara berkala untuk keamanan akun</p>
                </div>
            </div>
            <form method="POST" action="{{ route('me.password') }}">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="current_password" class="form-label">Kata Sandi Saat Ini</label>
                        <div class="input-wrapper has-toggle">
                            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <input type="password" id="current_password" name="current_password"
                                class="form-control @error('current_password') is-invalid @enderror"
                                placeholder="Masukkan kata sandi saat ini">
                            <button type="button" class="input-toggle" data-toggle-password="current_password"
                                tabindex="-1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                        </div>
                        @error('current_password') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="new_password" class="form-label">Kata Sandi Baru</label>
                            <div class="input-wrapper has-toggle">
                                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                                <input type="password" id="new_password" name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Min. 8 karakter">
                                <button type="button" class="input-toggle" data-toggle-password="new_password"
                                    tabindex="-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                            @error('password') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="new_password_confirmation" class="form-label">Ulangi Kata Sandi Baru</label>
                            <div class="input-wrapper has-toggle">
                                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                                <input type="password" id="new_password_confirmation" name="password_confirmation"
                                    class="form-control" placeholder="Ulangi kata sandi baru">
                                <button type="button" class="input-toggle"
                                    data-toggle-password="new_password_confirmation" tabindex="-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <span class="form-hint">Kamu akan diminta login ulang setelah kata sandi berhasil diubah.</span>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-dark">Ubah Kata Sandi</button>
                </div>
            </form>
        </div>

        @if ($isTukang)
        {{-- Layanan yang ditawarkan --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h3>Layanan yang Ditawarkan</h3>
                    <p>Daftar keahlian & layanan yang kamu buka untuk order</p>
                </div>
                <a href="{{ route('tukang.services.index') }}" class="btn btn-outline btn-small">Kelola Layanan</a>
            </div>
            <div class="card-body">
                @if (isset($user->tukangServices) && $user->tukangServices->count())
                <div class="service-chip-list">
                    @foreach ($user->tukangServices as $service)
                    <span class="service-chip">
                        {{ $service->category->name ?? $service->name ?? 'Layanan' }}
                        @isset($service->price)
                        <span class="price">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                        @endisset
                    </span>
                    @endforeach
                </div>
                @else
                <div class="empty-mini">Belum ada layanan yang ditambahkan.</div>
                @endif
            </div>
        </div>
        @endif
    </div>

    {{-- ===== SIDEBAR ===== --}}
    <div>
        @if ($isTukang)
        <div class="card">
            <div class="card-header">
                <h3>Status Ketersediaan</h3>
            </div>
            <div class="card-body">
                <div class="side-stat-item" style="justify-content: space-between;">
                    <div class="side-stat-item" style="gap: 12px;">
                        <div class="side-stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                        </div>
                        <div>
                            <div class="side-stat-value">
                                {{ ($user->tukangLocation->is_online ?? false) ? 'Online' : 'Offline' }}</div>
                            <div class="side-stat-label">Status saat ini</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('tukang.location.toggle') }}">
                        @csrf
                        @method('PUT')
                        <label class="switch">
                            <input type="checkbox" onchange="this.form.submit()"
                                {{ ($user->tukangLocation->is_online ?? false) ? 'checked' : '' }}>
                            <span class="switch-slider"></span>
                        </label>
                    </form>
                </div>
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3>Ringkasan Akun</h3>
            </div>
            <div class="card-body">
                <div class="side-stat-list">
                    <div class="side-stat-item">
                        <div class="side-stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                        </div>
                        <div>
                            <div class="side-stat-value">
                                {{ optional($user->created_at)->translatedFormat('d M Y') ?? '-' }}</div>
                            <div class="side-stat-label">Tanggal bergabung</div>
                        </div>
                    </div>
                    <div class="side-stat-item">
                        <div class="side-stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        </div>
                        <div>
                            <div class="side-stat-value">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</div>
                            <div class="side-stat-label">Status akun</div>
                        </div>
                    </div>
                    @if ($isTukang)
                    <div class="side-stat-item">
                        <div class="side-stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                                <line x1="12" y1="9" x2="12" y2="13" />
                                <line x1="12" y1="17" x2="12.01" y2="17" />
                            </svg>
                        </div>
                        <div>
                            <div class="side-stat-value">
                                {{ ($user->tukangProfile->is_verified ?? false) ? 'Terverifikasi' : 'Menunggu Verifikasi' }}
                            </div>
                            <div class="side-stat-label">Status mitra</div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection