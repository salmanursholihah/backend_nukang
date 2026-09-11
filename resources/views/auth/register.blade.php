@extends('layouts.guest')

@section('title', 'Daftar')
@section('brand-title', 'Mulai Perjalananmu Bersama Nukang')
@section('brand-subtitle', 'Daftar sebagai pelanggan untuk mencari tukang terbaik, atau sebagai mitra untuk mulai
mendapatkan pekerjaan.')

@section('content')

<div class="auth-form-header">
    <h1>Buat Akun Baru</h1>
    <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
</div>

<form method="POST" action="{{ route('register.post') }}" novalidate>
    @csrf

    <div class="form-group">
        <label class="form-label">Daftar Sebagai</label>
        <div class="role-select">
            <label class="role-option {{ old('role', 'customer') === 'customer' ? 'active' : '' }}">
                <input type="radio" name="role" value="customer"
                    {{ old('role', 'customer') === 'customer' ? 'checked' : '' }}>
                <span class="role-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </span>
                <span class="role-title">Customer</span>
                <span class="role-desc">Cari & pesan jasa tukang</span>
            </label>
            <label class="role-option {{ old('role') === 'tukang' ? 'active' : '' }}">
                <input type="radio" name="role" value="tukang" {{ old('role') === 'tukang' ? 'checked' : '' }}>
                <span class="role-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m18.5 4.5-9 9a2 2 0 0 0-2 2v2h2a2 2 0 0 0 2-2l9-9" />
                        <path d="M15 8l1-1" />
                    </svg>
                </span>
                <span class="role-title">Tukang / Mitra</span>
                <span class="role-desc">Terima pekerjaan & hasilkan cuan</span>
            </label>
        </div>
        @error('role')
        <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="name" class="form-label">Nama Lengkap</label>
        <div class="input-wrapper">
            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="12" cy="7" r="4" />
            </svg>
            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                placeholder="Nama sesuai KTP" value="{{ old('name') }}" required autofocus>
        </div>
        @error('name')
        <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <div class="input-wrapper">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 6c0-1.1-.9-2-2-2H4a2 2 0 0 0-2 2v12c0 1.1.9 2 2 2h16a2 2 0 0 0 2-2V6z" />
                    <path d="m22 6-10 7L2 6" />
                </svg>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    placeholder="nama@email.com" value="{{ old('email') }}" required>
            </div>
            @error('email')
            <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="phone" class="form-label">No. HP / WhatsApp</label>
            <div class="input-wrapper">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path
                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                </svg>
                <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                    placeholder="08xxxxxxxxxx" value="{{ old('phone') }}" required>
            </div>
            @error('phone')
            <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="password" class="form-label">Kata Sandi</label>
            <div class="input-wrapper has-toggle">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
                <input type="password" id="password" name="password"
                    class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 karakter" required>
                <button type="button" class="input-toggle" data-toggle-password="password" tabindex="-1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </button>
            </div>
            @error('password')
            <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Ulangi Kata Sandi</label>
            <div class="input-wrapper has-toggle">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                    placeholder="Ulangi kata sandi" required>
                <button type="button" class="input-toggle" data-toggle-password="password_confirmation" tabindex="-1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <label class="form-check" style="margin-bottom: 24px;">
        <input type="checkbox" required>
        Saya menyetujui <a href="#" style="color: var(--primary); font-weight: 600;">Syarat & Ketentuan</a> Nukang
    </label>

    <button type="submit" class="btn btn-primary btn-large btn-block">Buat Akun</button>
</form>

<p class="auth-footer-link">
    Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a>
</p>

@endsection