@extends('layouts.tukang')

@section('title', 'Tambah Layanan')
@section('page-title', 'Tambah Layanan')
@section('page-subtitle', 'Pilih layanan yang ingin kamu tawarkan')

@section('content')

<div class="card">
    <div class="card-body">
        <form action="{{ route('tukang.services.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Pilih Layanan</label>
                <select name="service_id" class="form-control" required>
                    <option value="">-- Pilih layanan --</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}">{{ $service->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Harga Custom <span class="opt">(opsional)</span></label>
                    <div class="input-affix">
                        <span class="prefix">Rp</span>
                        <input type="number" name="custom_price" min="0" class="form-control" placeholder="Kosongkan jika ikut harga standar">
                    </div>
                </div>
                <div class="form-group">
                    <label>Catatan <span class="opt">(opsional)</span></label>
                    <input type="text" name="notes" maxlength="255" class="form-control" placeholder="mis. khusus renovasi rumah tinggal">
                </div>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="{{ route('tukang.services.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">Tambahkan Layanan</button>
            </div>
        </form>
    </div>
</div>

@endsection
