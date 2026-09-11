@extends('layouts.admin')

@section('title', 'Detail Penarikan')
@section('page-title', 'Detail Penarikan Saldo')
@section('page-subtitle', 'Diajukan pada ' . $withdrawal->created_at->format('d M Y, H:i'))

@section('content')

<a href="{{ route('admin.withdrawals.index') }}"
    style="color:var(--gray-mid); font-size:0.88rem; display:inline-block; margin-bottom:12px;">&larr; Kembali ke daftar
    penarikan</a>

<div class="form-grid" style="align-items:start; grid-template-columns: 2fr 1fr;">
    <div class="card">
        <div class="card-body" style="text-align:center; padding:32px 20px; border-bottom:1px solid #F0F0F0;">
            <div class="form-hint">Jumlah Penarikan</div>
            <div style="font-size:2rem; font-weight:800; margin:6px 0 12px;">Rp
                {{ number_format($withdrawal->amount,0,',','.') }}</div>
            @include('partials.admin-status-badge', ['status' => $withdrawal->status])
        </div>
        <div class="card-body">
            <div class="form-grid">
                <div>
                    <div class="form-hint">Bank Tujuan</div>
                    <div class="cell-strong">{{ $withdrawal->bank_name }}</div>
                </div>
                <div>
                    <div class="form-hint">Nomor Rekening</div>
                    <div class="cell-strong">{{ $withdrawal->bank_account_number }}</div>
                </div>
                <div>
                    <div class="form-hint">Nama Pemilik</div>
                    <div class="cell-strong">{{ $withdrawal->bank_account_name }}</div>
                </div>
                <div>
                    <div class="form-hint">Referensi Transfer</div>
                    <div class="cell-strong">{{ $withdrawal->reference_id ?? '-' }}</div>
                </div>
            </div>
            @if($withdrawal->notes)
            <div class="form-group" style="margin-top:14px; margin-bottom:0;">
                <div class="form-hint">Catatan</div>
                <div>{{ $withdrawal->notes }}</div>
            </div>
            @endif
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card-header">
                <h3>Mitra</h3>
            </div>
            <div class="card-body">
                <div class="cell-user">
                    <span class="avatar-fallback">{{ strtoupper(substr($withdrawal->tukang->name ?? '?',0,1)) }}</span>
                    <div>
                        <div class="name">{{ $withdrawal->tukang->name ?? '-' }}</div>
                        <div class="sub">{{ $withdrawal->tukang->phone ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if(in_array($withdrawal->status, ['pending', 'processing']))
        <div class="card">
            <div class="card-header">
                <h3>Tindakan</h3>
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:10px;">
                <p style="color:var(--gray-mid); font-size:0.82rem; margin:0 0 4px;">
                    Transfer dulu secara manual lewat bank, lalu klik Approve dan catat nomor referensinya.
                </p>
                <button type="button" class="btn btn-success btn-block" data-confirm-target="#approve-modal">Approve
                    (Transfer Manual)</button>
                <button type="button" class="btn btn-danger btn-block" data-confirm-target="#reject-modal">Tolak
                    Penarikan</button>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Approve modal --}}
<div class="dash-modal-overlay" id="approve-modal">
    <div class="dash-modal">
        <form action="{{ route('admin.withdrawals.approve', $withdrawal->id) }}" method="POST">
            @csrf
            <div class="dash-modal-header">Approve & Tandai Transfer Selesai</div>
            <div class="dash-modal-body">
                <div class="form-group">
                    <label>Nomor Referensi Transfer <span class="opt">(opsional)</span></label>
                    <input type="text" name="reference_id" class="form-control"
                        placeholder="Nomor referensi transfer bank kamu">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Catatan <span class="opt">(opsional)</span></label>
                    <textarea name="notes" class="form-control"></textarea>
                </div>
            </div>
            <div class="dash-modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-success">Approve</button>
            </div>
        </form>
    </div>
</div>

{{-- Reject modal --}}
<div class="dash-modal-overlay" id="reject-modal">
    <div class="dash-modal">
        <form action="{{ route('admin.withdrawals.reject', $withdrawal->id) }}" method="POST">
            @csrf
            <div class="dash-modal-header">Tolak Penarikan Saldo</div>
            <div class="dash-modal-body">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Alasan Penolakan</label>
                    <textarea name="notes" class="form-control" required
                        placeholder="Jelaskan alasan menolak penarikan ini..."></textarea>
                </div>
            </div>
            <div class="dash-modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-danger">Tolak</button>
            </div>
        </form>
    </div>
</div>

@endsection