@extends('layouts.admin')

@section('title', 'Laporan')
@section('page-title', 'Laporan')
@section('page-subtitle', 'Pilih jenis laporan yang ingin ditinjau')

@section('content')

<div class="form-grid" style="grid-template-columns: repeat(auto-fit, minmax(240px,1fr));">
    <div class="card">
        <div class="card-body">
            <div class="stat-icon primary" style="margin-bottom:12px;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <h3 style="font-size:1.05rem; margin-bottom:6px;">Laporan Pesanan</h3>
            <p style="color:var(--gray-mid); font-size:0.88rem; margin-bottom:16px;">Rekap seluruh pesanan berdasarkan rentang tanggal, lengkap dengan ringkasan pendapatan.</p>
            <a href="{{ route('admin.reports.orders') }}" class="btn btn-primary btn-block">Buka Laporan</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="stat-icon success" style="margin-bottom:12px;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 10v2m9-8a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 style="font-size:1.05rem; margin-bottom:6px;">Laporan Pendapatan</h3>
            <p style="color:var(--gray-mid); font-size:0.88rem; margin-bottom:16px;">Grafik pendapatan platform per bulan dalam satu tahun berjalan.</p>
            <a href="{{ route('admin.reports.revenue') }}" class="btn btn-primary btn-block">Buka Laporan</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="stat-icon warning" style="margin-bottom:12px;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <h3 style="font-size:1.05rem; margin-bottom:6px;">Performa Mitra Tukang</h3>
            <p style="color:var(--gray-mid); font-size:0.88rem; margin-bottom:16px;">Ranking mitra tukang berdasarkan jumlah pekerjaan selesai dan penghasilan.</p>
            <a href="{{ route('admin.reports.tukangs') }}" class="btn btn-primary btn-block">Buka Laporan</a>
        </div>
    </div>
</div>

@endsection
