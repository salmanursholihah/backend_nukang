@extends('layouts.admin')
@section('title', $service->exists ? 'Edit Jasa' : 'Tambah Jasa')
@section('page-title', $service->exists ? 'Edit Jasa' : 'Tambah Jasa')
@section('page-subtitle', 'Rekomendasi Jasa · Landing Page')
@section('content')
    <div class="cms-card" style="max-width:680px;">
        <h3>{{ $service->exists ? 'Edit Jasa' : 'Tambah Jasa' }}</h3>
        <form method="POST" action="{{ $service->exists ? route('admin.landing.services.update', $service) : route('admin.landing.services.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($service->exists) @method('PUT') @endif

            <div class="cms-form-group">
                <label>Nama Kategori (teks bebas, mis. "Listrik")</label>
                <input type="text" name="category_name" value="{{ old('category_name', $service->category_name) }}" required>
            </div>
            <div class="cms-form-group">
                <label>Judul Jasa</label>
                <input type="text" name="title" value="{{ old('title', $service->title) }}" required>
            </div>
            <div class="cms-form-group">
                <label>Nama Penyedia / Tukang</label>
                <input type="text" name="provider_name" value="{{ old('provider_name', $service->provider_name) }}" required>
            </div>
            <div class="cms-form-group">
                <label>Inisial Avatar (jika tanpa foto, mis. "B")</label>
                <input type="text" name="provider_avatar_initial" maxlength="2" value="{{ old('provider_avatar_initial', $service->provider_avatar_initial) }}">
            </div>
            <div class="cms-form-group">
                <label>Foto Avatar (opsional, menggantikan inisial)</label>
                <input type="file" name="avatar" accept="image/*">
                @if ($service->avatar_url)<p><img src="{{ $service->avatar_url }}" style="height:40px;border-radius:50%;"></p>@endif
            </div>
            <div class="cms-form-group">
                <label>Rating (0 - 5)</label>
                <input type="number" step="0.1" min="0" max="5" name="rating" value="{{ old('rating', $service->rating ?? 5) }}" required>
            </div>
            <div class="cms-form-group">
                <label>Label Harga (mis. "Mulai")</label>
                <input type="text" name="price_label" value="{{ old('price_label', $service->price_label ?? 'Mulai') }}">
            </div>
            <div class="cms-form-group">
                <label>Harga (mis. "Rp 150.000" atau "Rp 45.000 /m²")</label>
                <input type="text" name="price" value="{{ old('price', $service->price) }}" required>
            </div>
            <div class="cms-form-group">
                <label>Foto Layanan (opsional)</label>
                <input type="file" name="image" accept="image/*">
                @if ($service->image_url)<p><img src="{{ $service->image_url }}" style="height:80px;border-radius:8px;"></p>@endif
            </div>
            <div class="cms-form-group">
                <label>Class gradient CSS fallback jika tanpa foto (mis. "img-gradient-1")</label>
                <input type="text" name="image_gradient_class" value="{{ old('image_gradient_class', $service->image_gradient_class) }}">
            </div>
            <div class="cms-form-group">
                <label>Link "Lihat Detail"</label>
                <input type="text" name="link" value="{{ old('link', $service->link ?? '#') }}">
            </div>
            <div class="cms-form-group">
                <label>Urutan tampil</label>
                <input type="number" name="order" value="{{ old('order', $service->order ?? 0) }}">
            </div>
            <div class="cms-form-group">
                <label><input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}> Aktif / tampilkan di landing page</label>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.landing.services.index') }}" class="btn btn-outline">Batal</a>
        </form>
    </div>
@endsection
