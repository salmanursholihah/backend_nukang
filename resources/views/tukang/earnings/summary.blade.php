@extends('layouts.tukang')

@section('title', 'Ringkasan Penghasilan')
@section('page-title', 'Ringkasan Penghasilan')
@section('page-subtitle', 'Rekap total penghasilan kamu sebagai mitra')

@section('content')

<div class="card">
    <div class="card-body" style="text-align:center; padding:36px 20px;">
        <div class="form-hint" style="margin-bottom:4px;">Saldo Tersedia untuk Ditarik</div>
        <div style="font-size:2.4rem; font-weight:800; color:var(--primary);">Rp {{ number_format($summary['available_balance'],0,',','.') }}</div>
        <a href="{{ route('tukang.withdrawals.create') }}" class="btn btn-primary" style="margin-top:16px;">Tarik Saldo Sekarang</a>
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-label">Total Penghasilan Kotor</div>
        <div class="stat-value">Rp {{ number_format($summary['total_earned'],0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Fee Platform</div>
        <div class="stat-value">Rp {{ number_format($summary['total_platform_fee'],0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Menunggu Settle</div>
        <div class="stat-value">Rp {{ number_format($summary['total_pending'],0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Sudah Settled</div>
        <div class="stat-value">Rp {{ number_format($summary['total_settled'],0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Sudah Dicairkan</div>
        <div class="stat-value">Rp {{ number_format($summary['total_paid'],0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Pekerjaan Selesai</div>
        <div class="stat-value">{{ $summary['total_jobs'] }}</div>
    </div>
</div>

<div style="text-align:center; margin-top:6px;">
    <a href="{{ route('tukang.earnings.index') }}" class="btn btn-outline">Lihat Riwayat Detail</a>
</div>

@endsection
