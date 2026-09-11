@extends('layouts.admin')
@section('title', 'Kenapa Memilih Nukang')
@section('page-title', 'Kenapa Memilih Nukang')
@section('page-subtitle', 'Daftar fitur unggulan di landing page')
@section('content')
    <div class="cms-card">
        <div class="cms-top-row">
            <h3>Kenapa Memilih Nukang (Fitur)</h3>
            <a href="{{ route('admin.features.create') }}" class="btn btn-primary">+ Tambah Fitur</a>
        </div>
        <table class="cms-table">
            <thead><tr><th>#</th><th>Judul</th><th>Deskripsi</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($features as $feature)
                <tr>
                    <td>{{ $feature->order }}</td>
                    <td>{{ $feature->title }}</td>
                    <td>{{ $feature->description }}</td>
                    <td><span class="cms-badge {{ $feature->is_active ? 'cms-badge-on' : 'cms-badge-off' }}">{{ $feature->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.features.edit', $feature) }}" class="btn btn-outline">Edit</a>
                        <form action="{{ route('admin.features.destroy', $feature) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus fitur ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
