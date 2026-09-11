@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('page-title', 'Edit Layanan')
@section('page-subtitle', $service->name)

@section('content')

<div class="card" style="max-width:680px;">
    <div class="card-body">
        @if($service->thumbnail)
            <img src="{{ asset($service->thumbnail) }}" alt="" style="width:140px;height:140px;border-radius:var(--radius-sm);object-fit:cover;margin-bottom:16px;">
        @endif
        <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category_id" class="form-control">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $service->category_id==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Nama Layanan</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $service->name) }}" maxlength="150">
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control">{{ old('description', $service->description) }}</textarea>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Harga Dasar</label>
                    <div class="input-affix">
                        <span class="prefix">Rp</span>
                        <input type="number" name="base_price" min="0" class="form-control" value="{{ old('base_price', $service->base_price) }}">
                    </div>
                </div>
                <div class="form-group">
                    <label>Harga per Unit</label>
                    <div class="input-affix">
                        <span class="prefix">Rp</span>
                        <input type="number" name="price_per_unit" min="0" class="form-control" value="{{ old('price_per_unit', $service->price_per_unit) }}">
                    </div>
                </div>
                <div class="form-group">
                    <label>Satuan</label>
                    <input type="text" name="unit" class="form-control" value="{{ old('unit', $service->unit) }}" maxlength="30">
                </div>
            </div>

            <div class="form-group">
                <label>Ganti Thumbnail <span class="opt">(opsional)</span></label>
                <input type="file" name="thumbnail" accept="image/*" class="form-control">
            </div>

            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }} style="width:auto; accent-color:var(--primary);">
                    Layanan aktif
                </label>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="{{ route('admin.services.show', $service->id) }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@endsection
