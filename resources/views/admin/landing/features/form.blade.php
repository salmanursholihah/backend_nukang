@extends('layouts.admin')
@section('title', $feature->exists ? 'Edit Fitur' : 'Tambah Fitur')
@section('page-title', $feature->exists ? 'Edit Fitur' : 'Tambah Fitur')
@section('page-subtitle', 'Kenapa Memilih Nukang · Landing Page')
@section('content')
    <div class="cms-card" style="max-width:640px;">
        <h3>{{ $feature->exists ? 'Edit Fitur' : 'Tambah Fitur' }}</h3>
        <form method="POST" action="{{ $feature->exists ? route('admin.features.update', $feature) : route('admin.features.store') }}">
            @csrf
            @if ($feature->exists) @method('PUT') @endif

            <div class="cms-form-group">
                <label>Kode SVG Ikon</label>
                <textarea name="icon_svg">{{ old('icon_svg', $feature->icon_svg) }}</textarea>
            </div>
            <div class="cms-form-group">
                <label>Judul</label>
                <input type="text" name="title" value="{{ old('title', $feature->title) }}" required>
            </div>
            <div class="cms-form-group">
                <label>Deskripsi</label>
                <input type="text" name="description" value="{{ old('description', $feature->description) }}" required>
            </div>
            <div class="cms-form-group">
                <label>Urutan tampil</label>
                <input type="number" name="order" value="{{ old('order', $feature->order ?? 0) }}">
            </div>
            <div class="cms-form-group">
                <label><input type="checkbox" name="is_active" value="1" {{ old('is_active', $feature->is_active ?? true) ? 'checked' : '' }}> Aktif</label>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.features.index') }}" class="btn btn-outline">Batal</a>
        </form>
    </div>
@endsection
