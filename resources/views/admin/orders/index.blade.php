@extends('layouts.admin')

@section('title', 'Pesanan')
@section('page-title', 'Pesanan')
@section('page-subtitle', 'Pantau seluruh transaksi pesanan di platform')

@section('content')

<div class="card">
    <div class="card-header" style="flex-direction:column; align-items:stretch;">
        <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control"
                placeholder="Cari no. order..." style="max-width:200px;">
            <select name="status" class="form-control" style="max-width:170px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach(['pending'=>'Menunggu','accepted'=>'Diterima','on_progress'=>'Dikerjakan','completed'=>'Selesai','cancelled'=>'Dibatalkan']
                as $val=>$label)
                <option value="{{ $val }}" {{ ($filters['status'] ?? '')==$val?'selected':'' }}>{{ $label }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control"
                style="max-width:160px;">
            <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control"
                style="max-width:160px;">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(collect($filters)->filter()->isNotEmpty())
            <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body no-pad">
        @if($orders->isEmpty())
        <div class="empty-state">
            <h4>Tidak ada pesanan ditemukan</h4>
            <p>Coba ubah filter pencarian.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>No. Order</th>
                        <th>Customer</th>
                        <th>Mitra</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td class="cell-strong">#{{ $order->order_number ?? $order->id }}</td>
                        <td>{{ $order->customer->name ?? '-' }}</td>
                        <td>{{ $order->tukang->name ?? '-' }}</td>
                        <td>@include('partials.admin-status-badge', ['status' => $order->payment->status ?? 'pending'])
                        </td>
                        <td>@include('partials.admin-status-badge', ['status' => $order->status])</td>
                        <td><a href="{{ route('admin.orders.show', $order->id) }}"
                                class="btn btn-ghost btn-sm">Detail</a></td>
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