@extends('layouts.tukang')

@section('title', 'Penghasilan')
@section('page-title', 'Penghasilan')
@section('page-subtitle', 'Riwayat penghasilan dari setiap pekerjaan')

@section('content')

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-label">Saldo Tersedia</div>
        <div class="stat-value" style="color: var(--primary);">Rp
            {{ number_format($summary['available_balance'],0,',','.') }}</div>
        <a href="{{ route('tukang.withdrawals.create') }}" class="btn btn-primary btn-sm"
            style="align-self:flex-start;">Tarik Saldo</a>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Penghasilan</div>
        <div class="stat-value">Rp {{ number_format($summary['total_earned'],0,',','.') }}</div>
        <div class="stat-trend">{{ $summary['total_jobs'] }} pekerjaan</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Menunggu Settle</div>
        <div class="stat-value">Rp {{ number_format($summary['total_pending'],0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Sudah Dicairkan</div>
        <div class="stat-value">Rp {{ number_format($summary['total_paid'],0,',','.') }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="filter-bar">
            <a href="{{ route('tukang.earnings.index') }}"
                class="filter-pill {{ !request('status') ? 'active' : '' }}">Semua</a>
            <a href="{{ route('tukang.earnings.index', ['status'=>'pending']) }}"
                class="filter-pill {{ request('status')=='pending' ? 'active' : '' }}">Pending</a>
            <a href="{{ route('tukang.earnings.index', ['status'=>'settled']) }}"
                class="filter-pill {{ request('status')=='settled' ? 'active' : '' }}">Settled</a>
            <a href="{{ route('tukang.earnings.index', ['status'=>'paid']) }}"
                class="filter-pill {{ request('status')=='paid' ? 'active' : '' }}">Sudah Dibayar</a>
        </div>
    </div>
    <div class="card-body no-pad">
        @if($earnings->isEmpty())
        <div class="empty-state">
            <h4>Belum ada riwayat penghasilan</h4>
            <p>Penghasilan dari pekerjaan yang selesai akan tercatat di sini.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Nilai Order</th>
                        <th>Fee Platform</th>
                        <th>Penghasilan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($earnings as $earning)
                    <tr>
                        <td class="cell-strong">#{{ $earning->order->order_number ?? $earning->order_id }}</td>
                        <td>Rp {{ number_format($earning->order_amount,0,',','.') }}</td>
                        <td>Rp {{ number_format($earning->platform_fee,0,',','.') }}</td>
                        <td class="cell-strong">Rp {{ number_format($earning->amount,0,',','.') }}</td>
                        <td>@include('partials.tukang-status-badge', ['status' => $earning->status])</td>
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