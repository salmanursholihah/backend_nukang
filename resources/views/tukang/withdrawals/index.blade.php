@extends('layouts.tukang')

@section('title', 'Penarikan Saldo')
@section('page-title', 'Penarikan Saldo')
@section('page-subtitle', 'Riwayat permintaan penarikan saldo kamu')

@section('content')

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-label">Saldo Tersedia</div>
        <div class="stat-value" style="color: var(--primary);">Rp {{ number_format($availableBalance, 0, ',', '.') }}
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Riwayat Penarikan</h3>
        <a href="{{ route('tukang.withdrawals.create') }}" class="btn btn-primary btn-sm btn-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Ajukan Penarikan
        </a>
    </div>
    <div class="card-body no-pad">
        @if($withdrawals->isEmpty())
        <div class="empty-state">
            <div class="icon-circle">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17 9V7a4 4 0 00-8 0v2M5 9h14l1 11H4L5 9z" />
                </svg>
            </div>
            <h4>Belum ada penarikan</h4>
            <p>Ajukan penarikan saldo pertamamu di sini.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Bank Tujuan</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($withdrawals as $withdrawal)
                    <tr>
                        <td>{{ $withdrawal->created_at->format('d M Y') }}</td>
                        <td class="cell-strong">Rp {{ number_format($withdrawal->amount,0,',','.') }}</td>
                        <td>{{ $withdrawal->bank_name }} &middot; {{ $withdrawal->bank_account_number }}</td>
                        <td>@include('partials.tukang-status-badge', ['status' => $withdrawal->status])</td>
                        <td><a href="{{ route('tukang.withdrawals.show', $withdrawal->id) }}"
                                class="btn btn-ghost btn-sm">Detail</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="dash-pagination">
            <span class="muted" style="color:var(--gray-mid); font-size:0.85rem;">Menampilkan
                {{ $withdrawals->firstItem() }}–{{ $withdrawals->lastItem() }} dari {{ $withdrawals->total() }}</span>
            <div class="page-links">{{ $withdrawals->onEachSide(1)->links() }}</div>
        </div>
        @endif
    </div>
</div>

@endsection