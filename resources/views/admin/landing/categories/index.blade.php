@extends('layouts.admin')
@section('title', 'Kategori Layanan')
@section('page-title', 'Kategori Layanan')
@section('page-subtitle', 'Kartu kategori yang tampil di landing page')
@section('content')
<div class="cms-card">
    <div class="cms-top-row">
        <h3>Kategori Layanan</h3>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
    </div>
    <table class="cms-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Semua Kategori?</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
            <tr>
                <td>{{ $category->order }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->is_all ? 'Ya' : '-' }}</td>
                <td><span
                        class="cms-badge {{ $category->is_active ? 'cms-badge-on' : 'cms-badge-off' }}">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </td>
                <td>
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                        style="display:inline" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Belum ada kategori.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection