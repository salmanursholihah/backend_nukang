@extends('layouts.customer')

@section('title', 'Buat Pesanan')
@section('page-title', 'Buat Pesanan Baru')
@section('page-subtitle', 'Lengkapi detail pesanan kamu')

@section('content')

@if(!request('tukang_id'))
<div class="dash-alert" style="background: var(--info-bg); color: #1E5B94;">
    <span>Belum memilih mitra? <a href="{{ route('public.tukangs.index') }}"
            style="font-weight:700; color:inherit; text-decoration:underline;">Cari mitra tukang</a> terlebih dahulu
        sebelum membuat pesanan.</span>
</div>
@endif

<form action="{{ route('customer.orders.store') }}" method="POST">
    @csrf
    <input type="hidden" name="tukang_id" value="{{ old('tukang_id', request('tukang_id')) }}">

    <div class="card">
        <div class="card-header">
            <h3>Pilih Layanan</h3>
        </div>
        <div class="card-body">
            @if(request('tukang_id'))
            <p class="form-hint" style="margin-bottom:14px;">Memesan dari mitra ID #{{ request('tukang_id') }}</p>
            @endif

            <div data-price-lines>
                @php $selectedService = request('service_id'); @endphp
                <div class="price-line-row form-grid"
                    style="grid-template-columns: 2fr 1fr auto; align-items:end; margin-bottom:12px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Layanan</label>
                        <select name="items[0][service_id]" class="form-control" required>
                            <option value="">-- Pilih layanan --</option>
                            @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ $selectedService==$service->id?'selected':'' }}>
                                {{ $service->name }} &mdash; Rp {{ number_format($service->base_price ?? 0,0,',','.') }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Qty</label>
                        <input type="number" name="items[0][qty]" min="1" value="1" class="form-control" required>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm" data-remove-price-line>Hapus</button>
                </div>
            </div>
            <button type="button" class="btn btn-outline btn-sm" data-add-price-line>+ Tambah Layanan Lain</button>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Lokasi & Jadwal</h3>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea name="address" class="form-control" required
                    placeholder="Jalan, nomor rumah, patokan lokasi..."></textarea>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Latitude</label>
                    <input type="text" name="latitude" class="form-control" required placeholder="mis. -7.797068">
                </div>
                <div class="form-group">
                    <label>Longitude</label>
                    <input type="text" name="longitude" class="form-control" required placeholder="mis. 110.370529">
                </div>
                <div class="form-group">
                    <label>Tanggal & Jam Pengerjaan</label>
                    <input type="datetime-local" name="service_date" class="form-control" required>
                </div>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label>Catatan untuk Mitra <span class="opt">(opsional)</span></label>
                <textarea name="notes" class="form-control"
                    placeholder="mis. akses masuk lewat pintu samping..."></textarea>
            </div>
        </div>
    </div>

    <div style="display:flex; gap:10px; justify-content:flex-end;">
        <a href="{{ route('customer.categories.index') }}" class="btn btn-ghost">Batal</a>
        <button type="submit" class="btn btn-primary">Buat Pesanan</button>
    </div>
</form>

<template id="price-line-template">
    <div class="price-line-row form-grid"
        style="grid-template-columns: 2fr 1fr auto; align-items:end; margin-bottom:12px;">
        <div class="form-group" style="margin-bottom:0;">
            <label>Layanan</label>
            <select name="items[__INDEX__][service_id]" class="form-control" required>
                <option value="">-- Pilih layanan --</option>
                @foreach($services as $service)
                <option value="{{ $service->id }}">{{ $service->name }} &mdash; Rp
                    {{ number_format($service->base_price ?? 0,0,',','.') }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label>Qty</label>
            <input type="number" name="items[__INDEX__][qty]" min="1" value="1" class="form-control" required>
        </div>
        <button type="button" class="btn btn-danger btn-sm" data-remove-price-line>Hapus</button>
    </div>
</template>

@endsection