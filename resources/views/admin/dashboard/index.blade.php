@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan performa platform Nukang')

@section('content')

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon primary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4z" />
                </svg>
            </div>
        </div>
        <div class="stat-value">{{ $users['total_customers'] }}</div>
        <div class="stat-label">Total Customer</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon info">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5" />
                </svg>
            </div>
        </div>
        <div class="stat-value">{{ $users['total_tukangs'] }}</div>
        <div class="stat-label">Total Mitra Tukang</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon success">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
            </div>
        </div>
        <div class="stat-value">{{ $users['new_today'] }}</div>
        <div class="stat-label">Pengguna Baru Hari Ini</div>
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
        <div class="stat-value">{{ $orders->pending ?? 0 }}</div>
        <div class="stat-label">Pesanan Menunggu</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon danger">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
        <a href="{{ route('admin.users.index', ['role' => 'tukang', 'is_verified' => 0]) }}" style="text-decoration:none; color:inherit;">
            <div class="stat-value">{{ $users['unverified_tukangs'] }}</div>
            <div class="stat-label">Tukang Belum Verifikasi</div>
        </a>
    </div>
</div>

<div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(240px,1fr));">
    <div class="stat-card"
        style="background: linear-gradient(135deg, var(--primary), var(--primary-hover)); color:#fff; border:none;">
        <div class="stat-label" style="color:rgba(255,255,255,0.85);">Total Revenue Platform</div>
        <div class="stat-value" style="color:#fff;">Rp {{ number_format($revenue['total_revenue'],0,',','.') }}</div>
        <div class="stat-trend" style="color:rgba(255,255,255,0.85);">Fee platform: Rp
            {{ number_format($revenue['total_platform_fee'],0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Revenue Hari Ini</div>
        <div class="stat-value">Rp {{ number_format($revenue['today'],0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Revenue Bulan Ini</div>
        <div class="stat-value">Rp {{ number_format($revenue['this_month'],0,',','.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Penarikan Menunggu</div>
        <div class="stat-value">{{ $withdrawals['pending_count'] }}</div>
        <div class="stat-trend">Rp {{ number_format($withdrawals['pending_amount'],0,',','.') }}</div>
        <a href="{{ route('admin.withdrawals.index', ['status'=>'pending']) }}" class="btn btn-outline btn-sm"
            style="align-self:flex-start;">Tinjau</a>
    </div>
</div>

<div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(160px,1fr));">
    <div class="stat-card">
        <div class="stat-label">Diterima</div>
        <div class="stat-value">{{ $orders->accepted ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Dikerjakan</div>
        <div class="stat-value">{{ $orders->on_progress ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Selesai</div>
        <div class="stat-value">{{ $orders->completed ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Dibatalkan</div>
        <div class="stat-value">{{ $orders->cancelled ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Survey Menunggu</div>
        <div class="stat-value">{{ $surveys['pending_count'] }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Pesanan Terbaru</h3>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="card-body no-pad">
        @if($recentOrders->isEmpty())
        <div class="empty-state">
            <h4>Belum ada pesanan</h4>
            <p>Pesanan yang masuk ke platform akan muncul di sini.</p>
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
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                    <tr>
                        <td class="cell-strong">#{{ $order->order_number ?? $order->id }}</td>
                        <td>{{ $order->customer->name ?? '-' }}</td>
                        <td>{{ $order->tukang->name ?? '-' }}</td>
                        <td>@include('partials.admin-status-badge', ['status' => $order->status])</td>
                        <td><a href="{{ route('admin.orders.show', $order->id) }}"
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
        <h3>Order 7 Hari Terakhir</h3>
    </div>
    <div class="card-body">
        <canvas id="orderChart" height="90"></canvas>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Penarikan Menunggu Persetujuan</h3>
        <a href="{{ route('admin.withdrawals.index', ['status' => 'pending']) }}" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="card-body no-pad">
        @if($recentWithdrawals->isEmpty())
        <div class="empty-state">
            <h4>Tidak ada penarikan pending</h4>
            <p>Permintaan penarikan saldo dari mitra tukang akan muncul di sini.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Tukang</th>
                        <th>Jumlah</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentWithdrawals as $withdrawal)
                    <tr>
                        <td>{{ $withdrawal->tukang->name ?? '-' }}</td>
                        <td class="cell-strong">Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</td>
                        <td><a href="{{ route('admin.withdrawals.show', $withdrawal->id) }}"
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

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
const orderChartData = @json($chartOrders);

const labels = [];
const dateKeys = [];
for (let i = 6; i >= 0; i--) {
    const d = new Date();
    d.setDate(d.getDate() - i);
    labels.push(d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' }));
    const yyyy = d.getFullYear();
    const mm = String(d.getMonth() + 1).padStart(2, '0');
    const dd = String(d.getDate()).padStart(2, '0');
    dateKeys.push(`${yyyy}-${mm}-${dd}`);
}

const orderValues = dateKeys.map(k => orderChartData[k] || 0);

const ctx = document.getElementById('orderChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Jumlah Order',
            data: orderValues,
            backgroundColor: 'rgba(54, 162, 235, 0.5)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1,
            borderRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>
@endpush