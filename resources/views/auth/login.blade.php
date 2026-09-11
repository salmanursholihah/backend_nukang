@extends('layouts.guest')

@section('title', 'Masuk')
@section('brand-title', 'Selamat Datang Kembali di Nukang')
@section('brand-subtitle', 'Masuk untuk melanjutkan pesanan, memantau progres pekerjaan, dan mengelola akun kamu.')

@section('content')

  <div class="auth-form-header">
    <h1>Masuk ke Akun</h1>
    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
  </div>

  @if ($errors->has('email') || $errors->has('password'))
    <div class="alert alert-error">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      <span>{{ $errors->first('email') ?: $errors->first('password') }}</span>
    </div>
  @endif

  <form method="POST" action="{{ route('login.post') }}" novalidate>
    @csrf

    <div class="form-group">
      <label for="email" class="form-label">Alamat Email</label>
      <div class="input-wrapper">
        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z" opacity="0"/><path d="M22 6c0-1.1-.9-2-2-2H4a2 2 0 0 0-2 2v12c0 1.1.9 2 2 2h16a2 2 0 0 0 2-2V6z"/><path d="m22 6-10 7L2 6"/></svg>
        <input
          type="email"
          id="email"
          name="email"
          class="form-control @error('email') is-invalid @enderror"
          placeholder="nama@email.com"
          value="{{ old('email') }}"
          required
          autofocus
        >
      </div>
      @error('email')
        <span class="form-error">{{ $message }}</span>
      @enderror
    </div>

    <div class="form-group">
      <label for="password" class="form-label">Kata Sandi</label>
      <div class="input-wrapper has-toggle">
        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control @error('password') is-invalid @enderror"
          placeholder="Masukkan kata sandi"
          required
        >
        <button type="button" class="input-toggle" data-toggle-password="password" tabindex="-1">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        </button>
      </div>
      @error('password')
        <span class="form-error">{{ $message }}</span>
      @enderror
    </div>

    <div class="form-inline-between">
      <label class="form-check">
        <input type="checkbox" name="remember">
        Ingat saya
      </label>
    </div>

    <button type="submit" class="btn btn-primary btn-large btn-block">Masuk</button>
  </form>

  <p class="auth-footer-link">
    Ingin bergabung sebagai mitra tukang? <a href="{{ route('register') }}">Daftar jadi mitra</a>
  </p>

@endsection
