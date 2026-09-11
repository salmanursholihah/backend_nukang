@extends('layouts.admin')
@section('title', 'Rekomendasi Jasa')
@section('page-title', 'Rekomendasi Jasa')
@section('page-subtitle', 'Kartu jasa yang tampil di landing page')
@section('content')
    <div class="cms-card">
        <div class="cms-top-row">
            <h3>Rekomendasi Jasa</h3>
            <a href="{{ route('admin.landing.services.create') }}" class="btn btn-primary">+ Tambah Jasa</a>
        </div>
        <table class="cms-table">
            <thead>
                <tr><th>#</th><th>Judul</th><th>Kategori</th><th>Provider</th><th>Harga</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($services as $service)
                <tr>
                    <td>{{ $service->order }}</td>
                    <td>{{ $service->title }}</td>
                    <td>{{ $service->category_name }}</td>
                    <td>{{ $service->provider_name }}</td>
                    <td>{{ $service->price_label }} {{ $service->price }}</td>
                    <td><span class="cms-badge {{ $service->is_active ? 'cms-badge-on' : 'cms-badge-off' }}">{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.landing.services.edit', $service) }}" class="btn btn-outline">Edit</a>
                        <form action="{{ route('admin.landing.services.destroy', $service) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus jasa ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
