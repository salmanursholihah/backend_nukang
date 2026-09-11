@extends('layouts.customer')

@section('title', 'Detail Survey')
@section('page-title', 'Detail Permintaan Survey')
@section('page-subtitle', 'Mitra: ' . ($survey->tukang->name ?? '-'))

@section('content')

<div
    style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:6px;">
    <a href="{{ route('customer.surveys.index') }}" style="color:var(--gray-mid); font-size:0.88rem;">&larr; Kembali ke
        daftar survey</a>
    @include('partials.customer-status-badge', ['status' => $survey->status])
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
                <div class="form-group" style="margin-top:14px; margin-bottom:0;">
                    <div class="form-hint">Alamat</div>
                    <div>{{ $survey->address ?? '-' }}</div>
                </div>
            </div>
        </div>

        @if(in_array($survey->status, ['survey_priced', 'estimation_rejected']) && $survey->surveyServices->isNotEmpty())
        <div class="card">
            <div class="card-header">
                <h3>Estimasi dari Mitra</h3>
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
                    <span class="cell-strong" style="font-size:1.1rem;">Rp
                        {{ number_format($survey->estimated_price ?? 0,0,',','.') }}</span>
                </div>
                @if($survey->estimated_days)
                <div class="card-body"
                    style="border-top:1px solid #F0F0F0; display:flex; justify-content:space-between;">
                    <span class="form-hint">Estimasi Durasi</span>
                    <span>{{ $survey->estimated_days }} hari</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        @if($survey->status === 'estimation_rejected')
        <div class="card" style="border-left:3px solid var(--warning, #d97706);">
            <div class="card-header">
                <h3 style="color:var(--warning, #d97706);">Kamu Menolak Estimasi Ini</h3>
            </div>
            <div class="card-body">
                <p style="color:#4B5563; margin:0;">
                    {{ $survey->rejection_notes ?: 'Kamu menolak estimasi di atas tanpa memberikan alasan.' }}
                    Mitra akan mengirimkan estimasi baru untuk kamu tinjau kembali.
                </p>
            </div>
        </div>
        @endif

        @if($survey->tukang_notes ?? false)
        <div class="card">
            <div class="card-header">
                <h3>Catatan Mitra</h3>
            </div>
            <div class="card-body">
                <p style="color:#4B5563;">{{ $survey->tukang_notes }}</p>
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
                <a href="{{ route('customer.orders.show', $survey->order->id) }}" class="btn btn-ghost btn-sm">Lihat
                    Order</a>
            </div>
        </div>
        @endif
    </div>

    <div>
        <div class="card">
            <div class="card-header">
                <h3>Mitra Tukang</h3>
            </div>
            <div class="card-body">
                <div class="cell-user">
                    @if($survey->tukang->avatar ?? false)
                    <img src="{{ asset($survey->tukang->avatar) }}" alt="">
                    @else
                    <span class="avatar-fallback">{{ strtoupper(substr($survey->tukang->name ?? '?',0,1)) }}</span>
                    @endif
                    <div>
                        <div class="name">{{ $survey->tukang->name ?? '-' }}</div>
                        <div class="sub">Rating: {{ $survey->tukang->tukangProfile->rating ?? '-' }} / 5</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Tindakan</h3>
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:10px;">
                @if($survey->status === 'survey_priced')
                <form action="{{ route('customer.surveys.approve', $survey->id) }}" method="POST">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-success btn-block">Setujui Estimasi & Buat Order</button>
                </form>
                <button type="button" class="btn btn-warning btn-block"
                    data-confirm-target="#reject-estimation-modal">Tolak Estimasi</button>
                <button type="button" class="btn btn-danger btn-block" data-confirm-target="#cancel-modal">Batalkan
                    Survey</button>
                @elseif($survey->status === 'estimation_rejected')
                <p style="color:var(--gray-mid); font-size:0.88rem; margin:0;">Estimasi sudah kamu tolak. Menunggu mitra mengirim estimasi baru.</p>
                <button type="button" class="btn btn-danger btn-block" data-confirm-target="#cancel-modal">Batalkan
                    Survey</button>
                @elseif(!in_array($survey->status, ['approved', 'cancelled', 'rejected', 'completed']))
                <button type="button" class="btn btn-danger btn-block" data-confirm-target="#cancel-modal">Batalkan
                    Survey</button>
                @else
                <p style="color:var(--gray-mid); font-size:0.88rem; margin:0;">Tidak ada tindakan tersedia untuk status
                    ini.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="dash-modal-overlay" id="reject-estimation-modal">
    <div class="dash-modal">
        <form action="{{ route('customer.surveys.reject-estimation', $survey->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="dash-modal-header">Tolak Estimasi Harga</div>
            <div class="dash-modal-body">
                <p>Estimasi dari mitra akan ditolak. Kamu bisa menambahkan alasan (opsional):</p>
                <textarea name="reason" class="form-control" rows="3" placeholder="Alasan penolakan"></textarea>
            </div>
            <div class="dash-modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-warning">Ya, Tolak Estimasi</button>
            </div>
        </form>
    </div>
</div>

<div class="dash-modal-overlay" id="cancel-modal">
    <div class="dash-modal">
        <form action="{{ route('customer.surveys.cancel', $survey->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="dash-modal-header">Batalkan Permintaan Survey</div>
            <div class="dash-modal-body">
                <p>Apakah kamu yakin ingin membatalkan permintaan survey ini?</p>
            </div>
            <div class="dash-modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Tidak</button>
                <button type="submit" class="btn btn-danger">Ya, Batalkan</button>
            </div>
        </form>
    </div>
</div>

@endsection