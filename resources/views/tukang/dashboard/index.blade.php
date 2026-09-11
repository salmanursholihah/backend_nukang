@extends('layouts.tukang')

@section('title', 'Dashboard Mitra')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat bekerja, ' . $partner->name . '!')

@section('content')

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon primary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                </svg>
            </div>
        </div>
        <div class="stat-value">{{ $orderStats->total ?? 0 }}</div>
        <div class="stat-label">Total Pesanan</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon warning">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
        <div class="stat-value">{{ $orderStats->pending ?? 0 }}</div>
        <div class="stat-label">Menunggu Konfirmasi</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon info">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
        </div>
        <div class="stat-value">{{ $orderStats->in_progress ?? 0 }}</div>
        <div class="stat-label">Sedang Dikerjakan</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon success">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
        <div class="stat-value">{{ $orderStats->completed ?? 0 }}</div>
        <div class="stat-label">Selesai</div>
    </div>
</div>

<div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(240px,1fr));">
    <div class="stat-card"
        style="background: linear-gradient(135deg, var(--primary), var(--primary-hover)); color: #fff; border: none;">
        <div class="stat-label" style="color: rgba(255,255,255,0.85);">Saldo Tersedia</div>
        <div class="stat-value" style="color: #fff;">Rp {{ number_format($availableBalance, 0, ',', '.') }}</div>
        <a href="{{ route('tukang.withdrawals.create') }}" class="btn btn-white btn-sm"
            style="align-self: flex-start; margin-top: 4px;">Tarik Saldo</a>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Penghasilan</div>
        <div class="stat-value">Rp {{ number_format($earningStats->total_earned ?? 0, 0, ',', '.') }}</div>
        <div class="stat-trend up">Settled: Rp {{ number_format($earningStats->settled_balance ?? 0, 0, ',', '.') }}
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Permintaan Survey</div>
        <div class="stat-value">{{ $surveyStats->total ?? 0 }}</div>
        <div class="stat-trend">{{ $surveyStats->pending ?? 0 }} menunggu tindakan</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Pesanan Terbaru</h3>
        <a href="{{ route('tukang.orders.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="card-body no-pad">
        @if($recentOrders->isEmpty())
        <div class="empty-state">
            <div class="icon-circle">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                </svg>
            </div>
            <h4>Belum ada pesanan</h4>
            <p>Pesanan baru dari customer akan muncul di sini.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Layanan</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                    <tr>
                        <td>
                            <div class="cell-user">
                                @if($order->customer->avatar ?? false)
                                <img src="{{ asset($order->customer->avatar) }}" alt="">
                                @else
                                <span
                                    class="avatar-fallback">{{ strtoupper(substr($order->customer->name ?? '?', 0, 1)) }}</span>
                                @endif
                                <div>
                                    <div class="name">{{ $order->customer->name ?? '-' }}</div>
                                    <div class="sub">#{{ $order->order_number ?? $order->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $order->details->pluck('service_name')->join(', ') ?: '-' }}</td>
                        <td>@include('partials.tukang-status-badge', ['status' => $order->status])</td>
                        <td><a href="{{ route('tukang.orders.show', $order->id) }}"
                                class="btn btn-ghost btn-sm">Detail</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Survey Menunggu Tindakan</h3>
        <a href="{{ route('tukang.surveys.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="card-body no-pad">
        @if($pendingSurveys->isEmpty())
        <div class="empty-state">
            <div class="icon-circle">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618" />
                </svg>
            </div>
            <h4>Tidak ada survey menunggu</h4>
            <p>Permintaan survey baru akan tampil di sini.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingSurveys as $survey)
                    <tr>
                        <td>
                            <div class="cell-user">
                                <span
                                    class="avatar-fallback">{{ strtoupper(substr($survey->customer->name ?? '?', 0, 1)) }}</span>
                                <div class="name">{{ $survey->customer->name ?? '-' }}</div>
                            </div>
                        </td>
                        <td>@include('partials.tukang-status-badge', ['status' => $survey->status])</td>
                        <td><a href="{{ route('tukang.surveys.show', $survey->id) }}"
                                class="btn btn-ghost btn-sm">Detail</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

@endsection