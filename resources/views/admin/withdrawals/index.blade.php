@extends('layouts.admin')

@section('title', 'Penarikan Saldo')
@section('page-title', 'Penarikan Saldo Mitra')
@section('page-subtitle', 'Tinjau dan proses permintaan penarikan saldo mitra')

@section('content')

<div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px,1fr)); margin-bottom:16px;">
    <div class="stat-card">
        <div class="stat-label">Penarikan Pending</div>
        <div class="stat-value">{{ $pendingCount ?? 0 }}</div>
        <div class="stat-trend">Rp {{ number_format($pendingAmount ?? 0,0,',','.') }}</div>
    </div>
</div>

<div class="card" style="margin-bottom:16px; background:#FFF7ED; border:1px solid #FED7AA;">
    <div class="card-body" style="padding:14px 18px;">
        <strong>Transfer manual sementara.</strong> Fitur disbursement otomatis (Midtrans Iris) belum aktif untuk akun
        ini.
        Approve penarikan berarti kamu sudah mentransfer sendiri lewat bank, lalu catat nomor referensi transfernya.
    </div>
</div>

<div class="card">
    <div class="card-header" style="flex-direction:column; align-items:stretch;">
        <div class="filter-bar">
            <a href="{{ route('admin.withdrawals.index') }}"
                class="filter-pill {{ !$status ? 'active' : '' }}">Semua</a>
            <a href="{{ route('admin.withdrawals.index', ['status'=>'pending']) }}"
                class="filter-pill {{ $status=='pending' ? 'active' : '' }}">Pending</a>
            <a href="{{ route('admin.withdrawals.index', ['status'=>'processing']) }}"
                class="filter-pill {{ $status=='processing' ? 'active' : '' }}">Diproses</a>
            <a href="{{ route('admin.withdrawals.index', ['status'=>'success']) }}"
                class="filter-pill {{ $status=='success' ? 'active' : '' }}">Berhasil</a>
            <a href="{{ route('admin.withdrawals.index', ['status'=>'failed']) }}"
                class="filter-pill {{ $status=='failed' ? 'active' : '' }}">Gagal</a>
        </div>
        <form method="GET" style="display:flex; gap:10px; margin-top:10px;">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                placeholder="Cari nama/HP mitra..." style="max-width:240px;">
            <button type="submit" class="btn btn-outline btn-sm">Cari</button>
        </form>
    </div>
    <div class="card-body no-pad">
        @if($withdrawals->isEmpty())
        <div class="empty-state">
            <h4>Tidak ada penarikan</h4>
            <p>Permintaan penarikan saldo dari mitra akan muncul di sini.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Mitra</th>
                        <th>Jumlah</th>
                        <th>Bank</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($withdrawals as $withdrawal)
                    <tr>
                        <td>{{ $withdrawal->created_at->format('d M Y') }}</td>
                        <td>{{ $withdrawal->tukang->name ?? '-' }}</td>
                        <td class="cell-strong">Rp {{ number_format($withdrawal->amount,0,',','.') }}</td>
                        <td>{{ $withdrawal->bank_name }}</td>
                        <td>@include('partials.admin-status-badge', ['status' => $withdrawal->status])</td>
                        <td><a href="{{ route('admin.withdrawals.show', $withdrawal->id) }}"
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