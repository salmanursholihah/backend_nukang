@extends('layouts.admin')
@section('title', $step->exists ? 'Edit Langkah' : 'Tambah Langkah')
@section('page-title', $step->exists ? 'Edit Langkah' : 'Tambah Langkah')
@section('page-subtitle', 'Cara Kerja · Landing Page')
@section('content')
    <div class="cms-card" style="max-width:640px;">
        <h3>{{ $step->exists ? 'Edit Langkah' : 'Tambah Langkah' }}</h3>
        <form method="POST" action="{{ $step->exists ? route('admin.steps.update', $step) : route('admin.steps.store') }}">
            @csrf
            @if ($step->exists) @method('PUT') @endif

            <div class="cms-form-group">
                <label>Nomor Langkah</label>
                <input type="number" name="step_number" value="{{ old('step_number', $step->step_number ?? 1) }}" required>
            </div>
            <div class="cms-form-group">
                <label>Kode SVG Ikon</label>
                <textarea name="icon_svg">{{ old('icon_svg', $step->icon_svg) }}</textarea>
            </div>
            <div class="cms-form-group">
                <label>Judul</label>
                <input type="text" name="title" value="{{ old('title', $step->title) }}" required>
            </div>
            <div class="cms-form-group">
                <label>Deskripsi</label>
                <input type="text" name="description" value="{{ old('description', $step->description) }}" required>
            </div>
            <div class="cms-form-group">
                <label>Urutan tampil</label>
                <input type="number" name="order" value="{{ old('order', $step->order ?? $step->step_number ?? 0) }}">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.steps.index') }}" class="btn btn-outline">Batal</a>
        </form>
    </div>
@endsection
