@extends('layouts.tukang')

@section('title', 'Pesanan Saya')
@section('page-title', 'Pesanan')
@section('page-subtitle', 'Kelola pesanan yang masuk dari customer')

@section('content')

<div class="card">
    <div class="card-header">
        <div class="filter-bar">
            <a href="{{ route('tukang.orders.index') }}"
                class="filter-pill {{ !request('status') ? 'active' : '' }}">Semua
                ({{ $summary['pending']+$summary['accepted']+$summary['on_progress']+$summary['completed']+$summary['cancelled'] }})</a>
            <a href="{{ route('tukang.orders.index', ['status'=>'pending']) }}"
                class="filter-pill {{ request('status')=='pending' ? 'active' : '' }}">Menunggu
                ({{ $summary['pending'] }})</a>
            <a href="{{ route('tukang.orders.index', ['status'=>'accepted']) }}"
                class="filter-pill {{ request('status')=='accepted' ? 'active' : '' }}">Diterima
                ({{ $summary['accepted'] }})</a>
            <a href="{{ route('tukang.orders.index', ['status'=>'on_progress']) }}"
                class="filter-pill {{ request('status')=='on_progress' ? 'active' : '' }}">Dikerjakan
                ({{ $summary['on_progress'] }})</a>
            <a href="{{ route('tukang.orders.index', ['status'=>'completed']) }}"
                class="filter-pill {{ request('status')=='completed' ? 'active' : '' }}">Selesai
                ({{ $summary['completed'] }})</a>
            <a href="{{ route('tukang.orders.index', ['status'=>'cancelled']) }}"
                class="filter-pill {{ request('status')=='cancelled' ? 'active' : '' }}">Dibatalkan
                ({{ $summary['cancelled'] }})</a>
        </div>
    </div>
    <div class="card-body no-pad">
        @if($orders->isEmpty())
        <div class="empty-state">
            <div class="icon-circle">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                </svg>
            </div>
            <h4>Belum ada pesanan</h4>
            <p>Pesanan pada kategori ini akan muncul di sini.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>No. Order</th>
                        <th>Customer</th>
                        <th>Layanan</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td class="cell-strong">#{{ $order->order_number ?? $order->id }}</td>
                        <td>
                            <div class="cell-user">
                                @if($order->customer->avatar ?? false)
                                <img src="{{ asset($order->customer->avatar) }}" alt="">
                                @else
                                <span
                                    class="avatar-fallback">{{ strtoupper(substr($order->customer->name ?? '?',0,1)) }}</span>
                                @endif
                                <div class="name">{{ $order->customer->name ?? '-' }}</div>
                            </div>
                        </td>
                        <td>{{ $order->details->pluck('service.name')->filter()->join(', ') ?: '-' }}</td>
                        <td>@include('partials.tukang-status-badge', ['status' => $order->payment->status ?? 'pending'])
                        </td>
                        <td>@include('partials.tukang-status-badge', ['status' => $order->status])</td>
                        <td><a href="{{ route('tukang.orders.show', $order->id) }}"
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