@extends('layouts.tukang')

@section('title', 'Detail Survey')
@section('page-title', 'Detail Permintaan Survey')
@section('page-subtitle', 'Customer: ' . ($survey->customer->name ?? '-'))

@section('content')

<div
    style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:6px;">
    <a href="{{ route('tukang.surveys.index') }}" style="color:var(--gray-mid); font-size:0.88rem;">&larr; Kembali ke
        daftar survey</a>
    @include('partials.tukang-status-badge', ['status' => $survey->status])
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
                <div class="form-group">
                    <div class="form-hint">Keluhan / Deskripsi Customer</div>
                    <div>{{ $survey->description }}</div>
                </div>
                @endif
            </div>
        </div>

        @if(in_array($survey->status, ['survey_priced', 'estimation_rejected']) &&
        $survey->surveyServices->isNotEmpty())
        <div class="card">
            <div class="card-header">
                <h3>Estimasi Pekerjaan</h3>
            </div>
            <div class="card-body no-pad">
                <div class="table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Layanan</th>
                                <th>Qty</th>
                                <th>Estimasi Harga</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($survey->surveyServices as $item)
                            <tr>
                                <td>{{ $item->service_name }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>Rp {{ number_format($item->estimated_price,0,',','.') }}</td>
                                <td>{{ $item->notes ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-body" style="border-top:1px solid #F0F0F0;">
                    <div style="display:flex; justify-content:space-between;">
                        <span class="form-hint">Total Estimasi</span>
                        <span class="cell-strong">Rp {{ number_format($survey->estimated_price ?? 0,0,',','.') }}</span>
                    </div>
                    @if($survey->estimated_days)
                    <div style="display:flex; justify-content:space-between; margin-top:6px;">
                        <span class="form-hint">Estimasi Durasi</span>
                        <span>{{ $survey->estimated_days }} hari</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if($survey->status === 'estimation_rejected')
        <div class="card" style="border-left:3px solid var(--danger, #dc2626);">
            <div class="card-header">
                <h3 style="color:var(--danger, #dc2626);">Estimasi Ditolak Customer</h3>
            </div>
            <div class="card-body">
                <p style="color:#4B5563; margin:0;">
                    {{ $survey->rejection_notes ?: 'Customer menolak estimasi ini tanpa memberikan alasan.' }}
                </p>
            </div>
        </div>
        @endif

        @if($survey->tukang_notes ?? false)
        <div class="card">
            <div class="card-header">
                <h3>Catatan Kamu</h3>
            </div>
            <div class="card-body">
                <p style="color:#4B5563;">{{ $survey->tukang_notes }}</p>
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
                <div class="cell-user" style="margin-bottom:10px;">
                    @if($survey->customer->avatar ?? false)
                    <img src="{{ asset($survey->customer->avatar) }}" alt="">
                    @else
                    <span class="avatar-fallback">{{ strtoupper(substr($survey->customer->name ?? '?',0,1)) }}</span>
                    @endif
                    <div>
                        <div class="name">{{ $survey->customer->name ?? '-' }}</div>
                        <div class="sub">{{ $survey->customer->phone ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Tindakan</h3>
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:10px;">

                @if($survey->status === 'requested')
                <form action="{{ route('tukang.surveys.accept', $survey->id) }}" method="POST">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-success btn-block">Terima Permintaan</button>
                </form>
                <button type="button" class="btn btn-danger btn-block" data-confirm-target="#reject-modal">Tolak
                    Permintaan</button>

                @elseif($survey->status === 'accepted')
                <button type="button" class="btn btn-primary btn-block" data-confirm-target="#approve-modal">Approve &
                    Set Biaya Survey</button>
                <button type="button" class="btn btn-danger btn-block" data-confirm-target="#reject-modal">Tolak
                    Permintaan</button>

                @elseif(in_array($survey->status, ['scheduled', 'schedule', 'approved']))
                <form action="{{ route('tukang.surveys.start', $survey->id) }}" method="POST">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-primary btn-block">Mulai Survey</button>
                </form>

                @elseif($survey->status === 'on_survey')
                <button type="button" class="btn btn-success btn-block" data-confirm-target="#finish-modal">Selesaikan
                    Survey</button>

                @elseif($survey->status === 'done')
                <a href="{{ route('tukang.surveys.price.edit', $survey->id) }}" class="btn btn-primary btn-block">Input
                    Laporan & Estimasi</a>

                @elseif($survey->status === 'survey_priced')
                <a href="{{ route('tukang.surveys.price.edit', $survey->id) }}" class="btn btn-outline btn-block">Edit
                    Estimasi</a>
                <p style="color:var(--gray-mid); font-size:0.85rem; margin:0;">Menunggu keputusan customer.</p>

                @elseif($survey->status === 'estimation_rejected')
                <a href="{{ route('tukang.surveys.price.edit', $survey->id) }}" class="btn btn-primary btn-block">Revisi
                    Estimasi</a>
                <p style="color:var(--gray-mid); font-size:0.85rem; margin:0;">Customer menolak estimasi sebelumnya.
                    Perbaiki dan kirim ulang.</p>

                @else
                <p style="color:var(--gray-mid); font-size:0.88rem; margin:0;">Tidak ada tindakan tersedia untuk status
                    ini.</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Reject modal --}}
<div class="dash-modal-overlay" id="reject-modal">
    <div class="dash-modal">
        <form action="{{ route('tukang.surveys.reject', $survey->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="dash-modal-header">Tolak Permintaan Survey</div>
            <div class="dash-modal-body">
                <div class="form-group">
                    <label>Alasan <span class="opt">(opsional)</span></label>
                    <textarea name="reason" class="form-control" placeholder="Jelaskan alasan menolak..."></textarea>
                </div>
            </div>
            <div class="dash-modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-danger">Tolak</button>
            </div>
        </form>
    </div>
</div>

{{-- Approve modal --}}
<div class="dash-modal-overlay" id="approve-modal">
    <div class="dash-modal">
        <form action="{{ route('tukang.surveys.approve', $survey->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="dash-modal-header">Approve & Set Biaya Kunjungan</div>
            <div class="dash-modal-body">
                <div class="form-group">
                    <label>Biaya Survey</label>
                    <div class="input-affix">
                        <span class="prefix">Rp</span>
                        <input type="number" name="survey_fee" min="0" class="form-control" required placeholder="0">
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Catatan <span class="opt">(opsional)</span></label>
                    <textarea name="tukang_notes" class="form-control"></textarea>
                </div>
            </div>
            <div class="dash-modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Approve</button>
            </div>
        </form>
    </div>
</div>

{{-- Finish modal --}}
<div class="dash-modal-overlay" id="finish-modal">
    <div class="dash-modal">
        <form action="{{ route('tukang.surveys.finish', $survey->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="dash-modal-header">Selesaikan Survey</div>
            <div class="dash-modal-body">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Catatan Hasil Survey <span class="opt">(opsional)</span></label>
                    <textarea name="tukang_notes" class="form-control"
                        placeholder="Ringkasan temuan di lokasi..."></textarea>
                </div>
            </div>
            <div class="dash-modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-success">Selesai</button>
            </div>
        </form>
    </div>
</div>

@endsection