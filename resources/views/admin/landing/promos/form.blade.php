@extends('layouts.admin')
@section('title', $promo->exists ? 'Edit Promo' : 'Tambah Promo')
@section('page-title', $promo->exists ? 'Edit Promo' : 'Tambah Promo')
@section('page-subtitle', 'Promo Slider · Landing Page')
@section('content')
    <div class="cms-card" style="max-width:640px;">
        <h3>{{ $promo->exists ? 'Edit Promo' : 'Tambah Promo' }}</h3>
        <form method="POST" action="{{ $promo->exists ? route('admin.promos.update', $promo) : route('admin.promos.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($promo->exists) @method('PUT') @endif

            <div class="cms-form-group">
                <label>Judul</label>
                <input type="text" name="title" value="{{ old('title', $promo->title) }}" required>
            </div>
            <div class="cms-form-group">
                <label>Deskripsi</label>
                <input type="text" name="description" value="{{ old('description', $promo->description) }}">
            </div>
            <div class="cms-form-group">
                <label>Teks Tombol</label>
                <input type="text" name="button_text" value="{{ old('button_text', $promo->button_text ?? 'Klaim Promo') }}">
            </div>
            <div class="cms-form-group">
                <label>Link Tombol</label>
                <input type="text" name="button_link" value="{{ old('button_link', $promo->button_link ?? '#') }}">
            </div>
            <div class="cms-form-group">
                <label>Warna Teks</label>
                <select name="text_theme">
                    <option value="dark" {{ old('text_theme', $promo->text_theme ?? 'dark') == 'dark' ? 'selected' : '' }}>Gelap</option>
                    <option value="light" {{ old('text_theme', $promo->text_theme) == 'light' ? 'selected' : '' }}>Putih</option>
                </select>
            </div>
            <div class="cms-form-group">
                <label>Warna Tombol</label>
                <select name="button_theme">
                    <option value="dark" {{ old('button_theme', $promo->button_theme ?? 'dark') == 'dark' ? 'selected' : '' }}>Gelap</option>
                    <option value="primary" {{ old('button_theme', $promo->button_theme) == 'primary' ? 'selected' : '' }}>Primary (oranye)</option>
                </select>
            </div>
            <div class="cms-form-group">
                <label>Background Foto (opsional)</label>
                <input type="file" name="background_image" accept="image/*">
                @if ($promo->background_image_url)<p><img src="{{ $promo->background_image_url }}" style="height:80px;border-radius:8px;"></p>@endif
            </div>
            <div class="cms-form-group">
                <label>Class gradient CSS fallback (mis. "slide-1")</label>
                <input type="text" name="background_class" value="{{ old('background_class', $promo->background_class) }}">
            </div>
            <div class="cms-form-group">
                <label>Urutan tampil</label>
                <input type="number" name="order" value="{{ old('order', $promo->order ?? 0) }}">
            </div>
            <div class="cms-form-group">
                <label><input type="checkbox" name="is_active" value="1" {{ old('is_active', $promo->is_active ?? true) ? 'checked' : '' }}> Aktif / tampilkan di landing page</label>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.promos.index') }}" class="btn btn-outline">Batal</a>
        </form>
    </div>
@endsection
