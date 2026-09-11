@extends('layouts.admin')

@section('title', 'Detail Survey')
@section('page-title', 'Detail Permintaan Survey')
@section('page-subtitle', 'Customer: ' . ($survey->customer->name ?? '-'))

@section('content')

<div
    style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:6px;">
    <a href="{{ route('admin.surveys.index') }}" style="color:var(--gray-mid); font-size:0.88rem;">&larr; Kembali ke
        daftar survey</a>
    @include('partials.admin-status-badge', ['status' => $survey->status])
</div>

<div class="form-grid" style="align-items:start; grid-template-columns: 2fr 1fr;">
    <div>
        <div class="card">
            <div class="card-header">
                <h3>Detail Permintaan</h3>
            </div>
            <div class="card-body">
                <div class="form-grid">
                    <div>
                        <div class="form-hint">Layanan</div>
                        <div class="cell-strong">{{ $survey->service->name ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="form-hint">Tanggal Survey</div>
                        <div class="cell-strong">{{ optional($survey->survey_date)->format('d M Y, H:i') ?? '-' }}</div>
                    </div>
                </div>
                <div class="form-group" style="margin-top:14px;">
                    <div class="form-hint">Alamat</div>
                    <div>{{ $survey->address ?? '-' }}</div>
                </div>
                @if($survey->description ?? false)
                <div class="form-group" style="margin-bottom:0;">
                    <div class="form-hint">Deskripsi Customer</div>
                    <div>{{ $survey->description }}</div>
                </div>
                @endif
            </div>
        </div>

        @if($survey->surveyServices->isNotEmpty())
        <div class="card">
            <div class="card-header">
                <h3>Rincian Estimasi</h3>
            </div>
            <div class="card-body no-pad">
                <div class="table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Layanan</th>
                                <th>Qty</th>
                                <th>Estimasi Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($survey->surveyServices as $item)
                            <tr>
                                <td>{{ $item->service_name }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>Rp {{ number_format($item->estimated_price,0,',','.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-body"
                    style="border-top:1px solid #F0F0F0; display:flex; justify-content:space-between;">
                    <span class="form-hint">Total Estimasi</span>
                    <span class="cell-strong">Rp {{ number_format($survey->estimated_price ?? 0,0,',','.') }}</span>
                </div>
            </div>
        </div>
        @endif

        @if($survey->order)
        <div class="card">
            <div class="card-header">
                <h3>Order Terkait</h3>
            </div>
            <div class="card-body" style="display:flex; justify-content:space-between; align-items:center;">
                <span class="cell-strong">#{{ $survey->order->order_number }}</span>
                <a href="{{ route('admin.orders.show', $survey->order->id) }}" class="btn btn-ghost btn-sm">Lihat
                    Order</a>
            </div>
        </div>
        @endif
    </div>

    <div>
        <div class="card">
            <div class="card-header">
                <h3>Customer</h3>
            </div>
            <div class="card-body">
                <div class="cell-user">
                    <span class="avatar-fallback">{{ strtoupper(substr($survey->customer->name ?? '?',0,1)) }}</span>
                    <div>
                        <div class="name">{{ $survey->customer->name ?? '-' }}</div>
                        <div class="sub">{{ $survey->customer->phone ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h3>Mitra Tukang</h3>
            </div>
            <div class="card-body">
                <div class="cell-user">
                    <span class="avatar-fallback">{{ strtoupper(substr($survey->tukang->name ?? '?',0,1)) }}</span>
                    <div>
                        <div class="name">{{ $survey->tukang->name ?? '-' }}</div>
                        <div class="sub">{{ $survey->tukang->phone ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection