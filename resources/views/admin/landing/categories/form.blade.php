@extends('layouts.admin')
@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('page-title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('page-subtitle', 'Kategori Layanan · Landing Page')
@section('content')
    <div class="cms-card" style="max-width:640px;">
        <h3>{{ $category->exists ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>
        <form method="POST" action="{{ $category->exists ? route('admin.landing.categories.update', $category) : route('admin.landing.categories.store') }}">
            @csrf
            @if ($category->exists) @method('PUT') @endif

            <div class="cms-form-group">
                <label>Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required>
            </div>
            <div class="cms-form-group">
                <label>Kode SVG Ikon (tempel &lt;svg&gt;...&lt;/svg&gt;)</label>
                <textarea name="icon_svg">{{ old('icon_svg', $category->icon_svg) }}</textarea>
            </div>
            <div class="cms-form-group">
                <label>Link tujuan</label>
                <input type="text" name="link" value="{{ old('link', $category->link ?? '#') }}">
            </div>
            <div class="cms-form-group">
                <label><input type="checkbox" name="is_all" value="1" {{ old('is_all', $category->is_all) ? 'checked' : '' }}> Tandai sebagai kartu "Semua Kategori"</label>
            </div>
            <div class="cms-form-group">
                <label>Urutan tampil</label>
                <input type="number" name="order" value="{{ old('order', $category->order ?? 0) }}">
            </div>
            <div class="cms-form-group">
                <label><input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}> Aktif / tampilkan di landing page</label>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.landing.categories.index') }}" class="btn btn-outline">Batal</a>
        </form>
    </div>
@endsection
