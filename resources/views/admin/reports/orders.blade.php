@extends('layouts.admin')

@section('title', 'Laporan Pesanan')
@section('page-title', 'Laporan Pesanan')
@section('page-subtitle', 'Rekap pesanan berdasarkan rentang tanggal')

@section('content')

<a href="{{ route('admin.reports.index') }}" style="color:var(--gray-mid); font-size:0.88rem; display:inline-block; margin-bottom:12px;">&larr; Kembali ke daftar laporan</a>

<div class="card">
    <div class="card-body">
        <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
            <div class="form-group" style="margin-bottom:0;">
                <label>Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label>Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
        </form>
    </div>
</div>

<div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(160px,1fr));">
    <div class="stat-card">
        <div class="stat-label">Total Pesanan</div>
        <div class="stat-value">{{ $summary->total ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Selesai</div>
        <div class="stat-value">{{ $summary->completed ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Dibatalkan</div>
        <div class="stat-value">{{ $summary->cancelled ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Revenue</div>
        <div class="stat-value">Rp {{ number_format($summary->total_revenue ?? 0,0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Fee Platform</div>
        <div class="stat-value">Rp {{ number_format($summary->total_platform_fee ?? 0,0,',','.') }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Daftar Pesanan</h3></div>
    <div class="card-body no-pad">
        @if($orders->isEmpty())
        <div class="empty-state">
            <h4>Tidak ada pesanan pada periode ini</h4>
            <p>Coba ubah rentang tanggal.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>No. Order</th>
                        <th>Customer</th>
                        <th>Mitra</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td class="cell-strong">#{{ $order->order_number ?? $order->id }}</td>
                        <td>{{ $order->customer->name ?? '-' }}</td>
                        <td>{{ $order->tukang->name ?? '-' }}</td>
                        <td>@include('partials.admin-status-badge', ['status' => $order->status])</td>
                        <td>Rp {{ number_format($order->total_price ?? 0,0,',','.') }}</td>
                        <td><a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-ghost btn-sm">Detail</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="dash-pagination">
            <span class="muted" style="color:var(--gray-mid); font-size:0.85rem;">Menampilkan
                {{ $orders->firstItem() }}–{{ $orders->lastItem() }} dari {{ $orders->total() }}</span>
            <div class="page-links">{{ $orders->onEachSide(1)->links() }}</div>
        </div>
        @endif
    </div>
</div>

@endsection
