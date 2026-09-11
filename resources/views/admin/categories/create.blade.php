@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')
@section('page-subtitle', 'Buat kategori layanan baru')

@section('content')

<div class="card" style="max-width:560px;">
    <div class="card-body">
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="name" class="form-control" required maxlength="100" placeholder="mis. Instalasi Listrik">
            </div>
            <div class="form-group">
                <label>Gambar Kategori <span class="opt">(opsional)</span></label>
                <input type="file" name="image" accept="image/*" class="form-control">
            </div>
            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="is_active" value="1" checked style="width:auto; accent-color:var(--primary);">
                    Aktifkan kategori ini
                </label>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

@endsection
