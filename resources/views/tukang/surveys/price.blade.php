@extends('layouts.tukang')

@section('title', 'Input Estimasi Survey')
@section('page-title', 'Laporan & Estimasi Survey')
@section('page-subtitle', 'Customer: ' . ($survey->customer->name ?? '-'))

@section('content')

<form action="{{ route('tukang.surveys.price.update', $survey->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card">
        <div class="card-header">
            <h3>Laporan Kondisi Lapangan</h3>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label>Deskripsi Kerusakan / Temuan</label>
                <textarea name="damage_description" class="form-control"
                    placeholder="Jelaskan kondisi yang ditemukan di lokasi...">{{ old('damage_description', $survey->damage_description ?? '') }}</textarea>
            </div>
            <div class="form-group">
                <label>Material yang Dibutuhkan <span class="opt">(opsional)</span></label>
                <textarea name="materials_needed"
                    class="form-control">{{ old('materials_needed', $survey->materials_needed ?? '') }}</textarea>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Estimasi Durasi Pengerjaan (hari)</label>
                    <input type="number" name="estimated_days" min="1" class="form-control"
                        value="{{ old('estimated_days', $survey->estimated_days ?? '') }}">
                </div>
                <div class="form-group">
                    <label>Biaya Survey <span class="opt">(jika belum di-set)</span></label>
                    <div class="input-affix">
                        <span class="prefix">Rp</span>
                        <input type="number" name="survey_fee" min="0" class="form-control"
                            value="{{ old('survey_fee', $survey->survey_fee ?? '') }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Rincian Estimasi Pekerjaan</h3>
            <button type="button" class="btn btn-outline btn-sm" data-add-price-line>+ Tambah Item</button>
        </div>
        <div class="card-body">
            <div data-price-lines>
                @php $existing = old('services', $survey->surveyServices->map(fn($s) => $s->toArray())->toArray());
                @endphp
                @forelse($existing as $i => $item)
                <div class="price-line-row form-grid"
                    style="grid-template-columns: 2fr 1fr 1fr 1fr auto; align-items:end; margin-bottom:12px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Nama Layanan</label>
                        <input type="text" name="services[{{ $i }}][service_name]" class="form-control"
                            value="{{ $item['service_name'] ?? '' }}" required>
                        <input type="hidden" name="services[{{ $i }}][service_id]"
                            value="{{ $item['service_id'] ?? $survey->service_id }}">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Qty</label>
                        <input type="number" name="services[{{ $i }}][qty]" min="1" class="form-control"
                            value="{{ $item['qty'] ?? 1 }}" data-price-qty required>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Harga Satuan</label>
                        <input type="number" name="services[{{ $i }}][estimated_price]" min="0" class="form-control"
                            value="{{ $item['estimated_price'] ?? 0 }}" data-price-amount required>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Catatan</label>
                        <input type="text" name="services[{{ $i }}][notes]" class="form-control"
                            value="{{ $item['notes'] ?? '' }}">
                    </div>
                    <button type="button" class="btn btn-danger btn-sm" data-remove-price-line>Hapus</button>
                </div>
                @empty
                <div class="price-line-row form-grid"
                    style="grid-template-columns: 2fr 1fr 1fr 1fr auto; align-items:end; margin-bottom:12px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Nama Layanan</label>
                        <input type="text" name="services[0][service_name]" class="form-control" required>
                        <input type="hidden" name="services[0][service_id]" value="{{ $survey->service_id }}">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Qty</label>
                        <input type="number" name="services[0][qty]" min="1" value="1" class="form-control"
                            data-price-qty required>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Harga Satuan</label>
                        <input type="number" name="services[0][estimated_price]" min="0" value="0" class="form-control"
                            data-price-amount required>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Catatan</label>
                        <input type="text" name="services[0][notes]" class="form-control">
                    </div>
                    <button type="button" class="btn btn-danger btn-sm" data-remove-price-line>Hapus</button>
                </div>
                @endforelse
            </div>

            <div
                style="display:flex; justify-content:flex-end; align-items:center; gap:10px; padding-top:10px; border-top:1px solid #F0F0F0; margin-top:6px;">
                <span class="form-hint">Total Estimasi:</span>
                <span class="cell-strong" style="font-size:1.1rem;" data-price-total>Rp 0</span>
                <input type="hidden" name="estimated_price" data-price-total-input>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="form-group" style="margin-bottom:0;">
                <label>Catatan Tambahan untuk Customer <span class="opt">(opsional)</span></label>
                <textarea name="tukang_notes"
                    class="form-control">{{ old('tukang_notes', $survey->tukang_notes ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div style="display:flex; gap:10px; justify-content:flex-end;">
        <a href="{{ route('tukang.surveys.show', $survey->id) }}" class="btn btn-ghost">Batal</a>
        <button type="submit" class="btn btn-primary">Kirim Laporan & Estimasi</button>
    </div>
</form>

{{-- Template for dynamically added rows --}}
<template id="price-line-template">
    <div class="price-line-row form-grid"
        style="grid-template-columns: 2fr 1fr 1fr 1fr auto; align-items:end; margin-bottom:12px;">
        <div class="form-group" style="margin-bottom:0;">
            <label>Nama Layanan</label>
            <input type="text" name="services[__INDEX__][service_name]" class="form-control" required>
            <input type="hidden" name="services[__INDEX__][service_id]" value="{{ $survey->service_id }}">
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label>Qty</label>
            <input type="number" name="services[__INDEX__][qty]" min="1" value="1" class="form-control" data-price-qty
                required>
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label>Harga Satuan</label>
            <input type="number" name="services[__INDEX__][estimated_price]" min="0" value="0" class="form-control"
                data-price-amount required>
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label>Catatan</label>
            <input type="text" name="services[__INDEX__][notes]" class="form-control">
        </div>
        <button type="button" class="btn btn-danger btn-sm" data-remove-price-line>Hapus</button>
    </div>
</template>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // FIX: dispatch 'input' langsung di tiap field qty/harga (bukan di document),
    // supaya e.target di listener delegated (tukang_dashboard.js) benar-benar
    // elemen input dan cocok dengan selector [data-price-qty], [data-price-amount].
    // Ini yang bikin Total Estimasi otomatis terhitung saat halaman dibuka dengan
    // data lama (revisi estimasi setelah customer menolak, atau saat edit).
    document.querySelectorAll('[data-price-qty], [data-price-amount]').forEach(function(el) {
        el.dispatchEvent(new Event('input', { bubbles: true }));
    });
});
</script>
@endpush

@endsection