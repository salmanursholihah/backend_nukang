@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')
@section('page-subtitle', $category->name)

@section('content')

<div class="card" style="max-width:560px;">
    <div class="card-body">
        @if($category->image)
            <img src="{{ asset($category->image) }}" alt="" style="width:100%; max-width:200px; border-radius:var(--radius-sm); margin-bottom:16px;">
        @endif
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" maxlength="100">
            </div>
            <div class="form-group">
                <label>Ganti Gambar <span class="opt">(opsional)</span></label>
                <input type="file" name="image" accept="image/*" class="form-control">
            </div>
            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} style="width:auto; accent-color:var(--primary);">
                    Kategori aktif
                </label>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="{{ route('admin.categories.show', $category->id) }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@endsection
