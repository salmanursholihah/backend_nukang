@extends('layouts.tukang')

@section('title', 'Detail Penarikan')
@section('page-title', 'Detail Penarikan')
@section('page-subtitle', 'Diajukan pada ' . $withdrawal->created_at->format('d M Y, H:i'))

@section('content')

<a href="{{ route('tukang.withdrawals.index') }}"
    style="color:var(--gray-mid); font-size:0.88rem; display:inline-block; margin-bottom:12px;">&larr; Kembali ke
    riwayat penarikan</a>

<div class="card" style="max-width:640px;">
    <div class="card-body" style="text-align:center; padding:32px 20px; border-bottom:1px solid #F0F0F0;">
        <div class="form-hint">Jumlah Penarikan</div>
        <div style="font-size:2rem; font-weight:800; margin:6px 0 12px;">Rp
            {{ number_format($withdrawal->amount,0,',','.') }}</div>
        @include('partials.tukang-status-badge', ['status' => $withdrawal->status])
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
                <div class="form-hint">Referensi</div>
                <div class="cell-strong">{{ $withdrawal->reference_id }}</div>
            </div>
        </div>
        @if($withdrawal->notes)
        <div class="form-group" style="margin-top:12px;">
            <div class="form-hint">Catatan</div>
            <div>{{ $withdrawal->notes }}</div>
        </div>
        @endif
        @if($withdrawal->processed_at)
        <div class="form-group" style="margin-bottom:0;">
            <div class="form-hint">Diproses Pada</div>
            <div>{{ $withdrawal->processed_at->format('d M Y, H:i') }}</div>
        </div>
        @endif
    </div>
</div>

@endsection