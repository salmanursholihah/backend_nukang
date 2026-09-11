@extends('layouts.tukang')

@section('title', 'Ajukan Penarikan')
@section('page-title', 'Ajukan Penarikan Saldo')
@section('page-subtitle', 'Minimal penarikan Rp 50.000')

@section('content')

<div class="card" style="max-width:600px;">
    <div class="card-body">
        <form action="{{ route('tukang.withdrawals.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Jumlah Penarikan</label>
                <div class="input-affix">
                    <span class="prefix">Rp</span>
                    <input type="number" name="amount" min="50000" step="1000" class="form-control" required
                        placeholder="Minimal 50.000">
                </div>
                <span class="form-hint">Dana akan ditransfer manual oleh admin setelah pengajuan disetujui.</span>
            </div>

            <div class="form-group">
                <label>Nama Bank</label>
                <input type="text" name="bank_name" maxlength="50" class="form-control" required
                    placeholder="mis. BCA, BRI, Mandiri">
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Nomor Rekening</label>
                    <input type="text" name="bank_account_number" maxlength="30" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Nama Pemilik Rekening</label>
                    <input type="text" name="bank_account_name" maxlength="100" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label>Catatan <span class="opt">(opsional)</span></label>
                <input type="text" name="notes" maxlength="255" class="form-control">
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="{{ route('tukang.withdrawals.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">Ajukan Penarikan</button>
            </div>
        </form>
    </div>
</div>

@endsection