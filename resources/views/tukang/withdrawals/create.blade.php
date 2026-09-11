@extends('layouts.tukang')

@section('title', 'Ajukan Penarikan')
@section('page-title', 'Ajukan Penarikan Saldo')
@section('page-subtitle', 'Minimal penarikan Rp 50.000')

@section('content')

<div class="card" style="max-width:600px;">
    <div class="card-body">
        <div class="form-hint" style="margin-bottom:4px;">Saldo Tersedia untuk Ditarik</div>
        <div style="font-size:1.8rem; font-weight:800; color:var(--primary); margin-bottom:20px;">
            Rp {{ number_format($availableBalance, 0, ',', '.') }}
        </div>

        <form action="{{ route('tukang.withdrawals.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Jumlah Penarikan</label>
                <div class="input-affix">
                    <span class="prefix">Rp</span>
                    <input type="number" name="amount" min="50000" max="{{ (int) $availableBalance }}" step="1000" class="form-control" required
                        value="{{ old('amount') }}"
                        placeholder="Minimal 50.000">
                </div>
                <span class="form-hint">Dana akan ditransfer manual oleh admin setelah pengajuan disetujui. Maksimal Rp {{ number_format($availableBalance, 0, ',', '.') }}.</span>
                @error('amount')
                    <span class="form-hint" style="color:var(--danger, #dc2626);">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Bank</label>
                <input type="text" name="bank_name" maxlength="50" class="form-control" required
                    value="{{ old('bank_name') }}"
                    placeholder="mis. BCA, BRI, Mandiri">
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Nomor Rekening</label>
                    <input type="text" name="bank_account_number" maxlength="30" class="form-control" required value="{{ old('bank_account_number') }}">
                </div>
                <div class="form-group">
                    <label>Nama Pemilik Rekening</label>
                    <input type="text" name="bank_account_name" maxlength="100" class="form-control" required value="{{ old('bank_account_name') }}">
                </div>
            </div>

            <div class="form-group">
                <label>Catatan <span class="opt">(opsional)</span></label>
                <input type="text" name="notes" maxlength="255" class="form-control" value="{{ old('notes') }}">
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="{{ route('tukang.withdrawals.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary" {{ $availableBalance < 50000 ? 'disabled' : '' }}>Ajukan Penarikan</button>
            </div>
        </form>
    </div>
</div>

@endsection