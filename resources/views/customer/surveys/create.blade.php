@extends('layouts.customer')

@section('title', 'Minta Survey')
@section('page-title', 'Minta Survey Lokasi')
@section('page-subtitle', 'Ajukan kunjungan survey sebelum memesan')

@section('content')

@if(!request('tukang_id'))
<div class="dash-alert" style="background: var(--info-bg); color: #1E5B94;">
    <span>Belum memilih mitra? <a href="{{ route('public.tukangs.index') }}"
            style="font-weight:700; color:inherit; text-decoration:underline;">Cari mitra tukang</a> terlebih
        dahulu.</span>
</div>
@endif

<div class="card" style="max-width:600px;">
    <div class="card-body">
        <form action="{{ route('customer.surveys.store') }}" method="POST">
            @csrf
            <input type="hidden" name="tukang_id" value="{{ old('tukang_id', request('tukang_id')) }}">

            <div class="form-group">
                <label>Layanan yang Dibutuhkan</label>
                <select name="service_id" class="form-control" required>
                    <option value="">-- Pilih layanan --</option>
                    @foreach($services ?? [] as $service)
                    <option value="{{ $service->id }}" {{ request('service_id')==$service->id?'selected':'' }}>
                        {{ $service->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Alamat Survey</label>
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
                    <label>Tanggal & Jam Survey</label>
                    <input type="datetime-local" name="survey_date" class="form-control" required>
                </div>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label>Catatan <span class="opt">(opsional)</span></label>
                <textarea name="notes" class="form-control"
                    placeholder="Jelaskan kondisi atau kebutuhanmu..."></textarea>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:18px;">
                <a href="{{ route('customer.surveys.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">Kirim Permintaan Survey</button>
            </div>
        </form>
    </div>
</div>

@endsection