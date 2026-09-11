@extends('layouts.admin')

@section('title', 'Earnings Mitra')
@section('page-title', 'Earnings Mitra')
@section('page-subtitle', 'Kelola penghasilan mitra tukang dari setiap order')

@section('content')

<div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px,1fr)); margin-bottom:16px;">
    <div class="stat-card">
        <div class="stat-label">Pending</div>
        <div class="stat-value">Rp {{ number_format($summary->total_pending ?? 0,0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Settled</div>
        <div class="stat-value">Rp {{ number_format($summary->total_settled ?? 0,0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Sudah Dibayar</div>
        <div class="stat-value">Rp {{ number_format($summary->total_paid ?? 0,0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Fee Platform</div>
        <div class="stat-value">Rp {{ number_format($summary->total_platform_fee ?? 0,0,',','.') }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="filter-bar">
            <a href="{{ route('admin.earnings.index') }}"
                class="filter-pill {{ !request('status') ? 'active' : '' }}">Semua</a>
            <a href="{{ route('admin.earnings.index', ['status'=>'pending']) }}"
                class="filter-pill {{ request('status')=='pending' ? 'active' : '' }}">Pending</a>
            <a href="{{ route('admin.earnings.index', ['status'=>'settled']) }}"
                class="filter-pill {{ request('status')=='settled' ? 'active' : '' }}">Settled</a>
            <a href="{{ route('admin.earnings.index', ['status'=>'paid']) }}"
                class="filter-pill {{ request('status')=='paid' ? 'active' : '' }}">Sudah Dibayar</a>
        </div>
    </div>
    <div class="card-body no-pad">
        @if($earnings->isEmpty())
        <div class="empty-state">
            <h4>Belum ada data earnings</h4>
            <p>Earnings tercatat otomatis saat order selesai.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Mitra</th>
                        <th>Order</th>
                        <th>Penghasilan</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($earnings as $earning)
                    <tr>
                        <td>{{ $earning->tukang->name ?? '-' }}</td>
                        <td class="cell-strong">#{{ $earning->order->order_number ?? $earning->order_id }}</td>
                        <td class="cell-strong">Rp {{ number_format($earning->amount,0,',','.') }}</td>
                        <td>@include('partials.admin-status-badge', ['status' => $earning->status])</td>
                        <td><a href="{{ route('admin.earnings.show', $earning->id) }}"
                                class="btn btn-ghost btn-sm">Detail</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="dash-pagination">
            <span class="muted" style="color:var(--gray-mid); font-size:0.85rem;">Menampilkan
                {{ $earnings->firstItem() }}–{{ $earnings->lastItem() }} dari {{ $earnings->total() }}</span>
            <div class="page-links">{{ $earnings->onEachSide(1)->links() }}</div>
        </div>
        @endif
    </div>
</div>

@endsection