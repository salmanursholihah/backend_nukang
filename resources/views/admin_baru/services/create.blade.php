@extends('layouts.admin')

@section('title', 'Tambah Layanan')
@section('page-title', 'Tambah Layanan')
@section('page-subtitle', 'Buat layanan baru untuk platform')

@section('content')

<div class="card" style="max-width:680px;">
    <div class="card-body">
        <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Pilih kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Nama Layanan</label>
                    <input type="text" name="name" class="form-control" required maxlength="150" placeholder="mis. Pasang Instalasi Titik Lampu">
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi <span class="opt">(opsional)</span></label>
                <textarea name="description" class="form-control" placeholder="Jelaskan cakupan layanan ini..."></textarea>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Harga Dasar</label>
                    <div class="input-affix">
                        <span class="prefix">Rp</span>
                        <input type="number" name="base_price" min="0" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Harga per Unit <span class="opt">(opsional)</span></label>
                    <div class="input-affix">
                        <span class="prefix">Rp</span>
                        <input type="number" name="price_per_unit" min="0" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Satuan <span class="opt">(opsional)</span></label>
                    <input type="text" name="unit" class="form-control" maxlength="30" placeholder="mis. titik, m2, unit">
                </div>
            </div>

            <div class="form-group">
                <label>Thumbnail <span class="opt">(opsional)</span></label>
                <input type="file" name="thumbnail" accept="image/*" class="form-control">
            </div>

            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="is_active" value="1" checked style="width:auto; accent-color:var(--primary);">
                    Aktifkan layanan ini
                </label>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="{{ route('admin.services.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Layanan</button>
            </div>
        </form>
    </div>
</div>

@endsection
