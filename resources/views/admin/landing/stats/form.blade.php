@extends('layouts.admin')
@section('title', $stat->exists ? 'Edit Statistik' : 'Tambah Statistik')
@section('page-title', $stat->exists ? 'Edit Statistik' : 'Tambah Statistik')
@section('page-subtitle', 'Statistik · Landing Page')
@section('content')
    <div class="cms-card" style="max-width:520px;">
        <h3>{{ $stat->exists ? 'Edit Statistik' : 'Tambah Statistik' }}</h3>
        <form method="POST" action="{{ $stat->exists ? route('admin.stats.update', $stat) : route('admin.stats.store') }}">
            @csrf
            @if ($stat->exists) @method('PUT') @endif

            <div class="cms-form-group">
                <label>Label (mis. "Pelanggan")</label>
                <input type="text" name="label" value="{{ old('label', $stat->label) }}" required>
            </div>
            <div class="cms-form-group">
                <label>Nilai Target (mis. 10000 atau 4.9)</label>
                <input type="number" step="0.1" name="target_value" value="{{ old('target_value', $stat->target_value) }}" required>
            </div>
            <div class="cms-form-group">
                <label><input type="checkbox" name="is_decimal" value="1" {{ old('is_decimal', $stat->is_decimal) ? 'checked' : '' }}> Tampilkan sebagai desimal (mis. rating 4.9)</label>
            </div>
            <div class="cms-form-group">
                <label>Urutan tampil</label>
                <input type="number" name="order" value="{{ old('order', $stat->order ?? 0) }}">
            </div>
            <div class="cms-form-group">
                <label><input type="checkbox" name="is_active" value="1" {{ old('is_active', $stat->is_active ?? true) ? 'checked' : '' }}> Aktif</label>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.stats.index') }}" class="btn btn-outline">Batal</a>
        </form>
    </div>
@endsection
