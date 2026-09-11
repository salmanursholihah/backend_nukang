@extends('layouts.app')

@section('title', 'Dashboard')

@section('main')

<section class="section">

    <div class="section-header">
        <h1>Dashboard</h1>
    </div>

    <div class="section-body">

        {{-- =========================
            ROW 1 — STATISTICS
        ========================== --}}
        <div class="row">

            {{-- Total Customer --}}
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">

                    <div class="card-icon bg-primary">
                        <i class="fas fa-users"></i>
                    </div>

                    <div class="card-wrap">

                        <div class="card-header">
                            <h4>Total Customer</h4>
                        </div>

                        <div class="card-body">
                            {{ number_format($users['total_customers'] ?? 0) }}
                        </div>

                    </div>
                </div>
            </div>


            {{-- Total Tukang --}}
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">

                    <div class="card-icon bg-success">
                        <i class="fas fa-user-cog"></i>
                    </div>

                    <div class="card-wrap">

                        <div class="card-header">
                            <h4>Total Tukang</h4>
                        </div>

                        <div class="card-body">
                            {{ number_format($users['total_tukangs'] ?? 0) }}
                        </div>

                    </div>
                </div>
            </div>


            {{-- Total Orders --}}
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">

                    <div class="card-icon bg-warning">
                        <i class="fas fa-shopping-cart"></i>
                    </div>

                    <div class="card-wrap">

                        <div class="card-header">
                            <h4>Total Orders</h4>
                        </div>

                        <div class="card-body">
                            {{ number_format($orders->total ?? 0) }}
                        </div>

                    </div>
                </div>
            </div>


            {{-- Total Revenue --}}
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">

                    <div class="card-icon bg-danger">
                        <i class="fas fa-wallet"></i>
                    </div>

                    <div class="card-wrap">

                        <div class="card-header">
                            <h4>Total Revenue</h4>
                        </div>

                        <div class="card-body">
                            Rp {{ number_format($revenue['total_revenue'] ?? 0, 0, ',', '.') }}
                        </div>

                    </div>
                </div>
            </div>

        </div>


        {{-- =========================
            ROW 2 — REVENUE
        ========================== --}}
        <div class="row">

            {{-- Revenue Today --}}
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">

                    <div class="card-icon bg-info">
                        <i class="fas fa-calendar-day"></i>
                    </div>

                    <div class="card-wrap">

                        <div class="card-header">
                            <h4>Pendapatan Hari Ini</h4>
                        </div>

                        <div class="card-body">
                            Rp {{ number_format($revenue['today'] ?? 0, 0, ',', '.') }}
                        </div>

                    </div>
                </div>
            </div>


            {{-- Revenue This Month --}}
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">

                    <div class="card-icon bg-danger">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>

                    <div class="card-wrap">

                        <div class="card-header">
                            <h4>Pendapatan Bulan Ini</h4>
                        </div>

                        <div class="card-body">
                            Rp {{ number_format($revenue['this_month'] ?? 0, 0, ',', '.') }}
                        </div>

                    </div>
                </div>
            </div>


            {{-- Platform Fee --}}
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">

                    <div class="card-icon bg-success">
                        <i class="fas fa-coins"></i>
                    </div>

                    <div class="card-wrap">

                        <div class="card-header">
                            <h4>Platform Fee</h4>
                        </div>

                        <div class="card-body">
                            Rp {{ number_format($revenue['total_platform_fee'] ?? 0, 0, ',', '.') }}
                        </div>

                    </div>
                </div>
            </div>

        </div>


        {{-- =========================
            ROW 3 — ORDER STATUS
        ========================== --}}
        <div class="row">

            {{-- Order Status --}}
            <div class="col-lg-8 col-md-12">

                <div class="card">

                    <div class="card-header">
                        <h4>Status Order</h4>

                        <div class="card-header-action">
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-primary btn-sm">
                                Lihat Semua
                            </a>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            {{-- Pending --}}
                            <div class="col-6 col-lg-4 mb-4">
                                <div class="d-flex align-items-center">

                                    <div class="bullet bullet-warning mr-2"></div>

                                    <div>
                                        <div class="text-muted text-small">
                                            Pending
                                        </div>

                                        <div class="font-weight-bold">
                                            {{ number_format($orders->pending ?? 0) }}
                                        </div>
                                    </div>

                                </div>
                            </div>


                            {{-- Accepted --}}
                            <div class="col-6 col-lg-4 mb-4">
                                <div class="d-flex align-items-center">

                                    <div class="bullet bullet-primary mr-2"></div>

                                    <div>
                                        <div class="text-muted text-small">
                                            Accepted
                                        </div>

                                        <div class="font-weight-bold">
                                            {{ number_format($orders->accepted ?? 0) }}
                                        </div>
                                    </div>

                                </div>
                            </div>


                            {{-- On Progress --}}
                            <div class="col-6 col-lg-4 mb-4">
                                <div class="d-flex align-items-center">

                                    <div class="bullet bullet-info mr-2"></div>

                                    <div>
                                        <div class="text-muted text-small">
                                            On Progress
                                        </div>

                                        <div class="font-weight-bold">
                                            {{ number_format($orders->on_progress ?? 0) }}
                                        </div>
                                    </div>

                                </div>
                            </div>


                            {{-- Completed --}}
                            <div class="col-6 col-lg-4 mb-4">
                                <div class="d-flex align-items-center">

                                    <div class="bullet bullet-success mr-2"></div>

                                    <div>
                                        <div class="text-muted text-small">
                                            Completed
                                        </div>

                                        <div class="font-weight-bold">
                                            {{ number_format($orders->completed ?? 0) }}
                                        </div>
                                    </div>

                                </div>
                            </div>


                            {{-- Cancelled --}}
                            <div class="col-6 col-lg-4 mb-4">
                                <div class="d-flex align-items-center">

                                    <div class="bullet bullet-danger mr-2"></div>

                                    <div>
                                        <div class="text-muted text-small">
                                            Cancelled
                                        </div>

                                        <div class="font-weight-bold">
                                            {{ number_format($orders->cancelled ?? 0) }}
                                        </div>
                                    </div>

                                </div>
                            </div>


                            {{-- Total --}}
                            <div class="col-6 col-lg-4 mb-4">
                                <div class="d-flex align-items-center">

                                    <div class="bullet bullet-dark mr-2"></div>

                                    <div>
                                        <div class="text-muted text-small">
                                            Total Order
                                        </div>

                                        <div class="font-weight-bold">
                                            {{ number_format($orders->total ?? 0) }}
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Pending Actions --}}
            <div class="col-lg-4 col-md-12">

                <div class="card">

                    <div class="card-header">
                        <h4>Pending Actions</h4>
                    </div>

                    <div class="card-body">

                        {{-- Pending Withdrawal --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div>
                                <div class="text-muted text-small">
                                    Pending Withdrawal
                                </div>

                                <div class="font-weight-bold">
                                    {{ number_format($withdrawals['pending_count'] ?? 0) }}
                                </div>
                            </div>

                            <div class="text-warning">
                                <i class="fas fa-money-bill-wave fa-lg"></i>
                            </div>

                        </div>


                        {{-- Pending Withdrawal Amount --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div>
                                <div class="text-muted text-small">
                                    Nominal Withdrawal
                                </div>

                                <div class="font-weight-bold">
                                    Rp {{ number_format($withdrawals['pending_amount'] ?? 0, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="text-danger">
                                <i class="fas fa-wallet fa-lg"></i>
                            </div>

                        </div>


                        {{-- Pending Survey --}}
                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <div class="text-muted text-small">
                                    Pending Survey
                                </div>

                                <div class="font-weight-bold">
                                    {{ number_format($surveys['pending_count'] ?? 0) }}
                                </div>
                            </div>

                            <div class="text-info">
                                <i class="fas fa-clipboard-list fa-lg"></i>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =========================
            RECENT ORDERS
        ========================== --}}
        <div class="card">

            <div class="card-header">

                <h4>Recent Orders</h4>

                <div class="card-header-action">
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-primary btn-sm">
                        Lihat Semua
                    </a>
                </div>

            </div>

            <div class="card-body table-responsive">

                <table class="table table-striped">

                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Tukang</th>
                            <th>Service</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentOrders ?? [] as $order)

                        <tr>

                            <td>
                                {{ $order->customer->name ?? '-' }}
                            </td>

                            <td>
                                {{ $order->tukang->name ?? '-' }}
                            </td>

                            <td>
                                {{ $order->service->name ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                            </td>

                            <td>

                                @php
                                $statusClass = match ($order->status) {
                                'pending' => 'badge-warning',
                                'accepted' => 'badge-primary',
                                'on_progress' => 'badge-info',
                                'completed' => 'badge-success',
                                'cancelled' => 'badge-danger',
                                default => 'badge-secondary',
                                };
                                @endphp

                                <span class="badge {{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status ?? '-')) }}
                                </span>

                            </td>

                            <td>
                                {{ optional($order->created_at)->format('d M Y H:i') }}
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada data order.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</section>

@endsection