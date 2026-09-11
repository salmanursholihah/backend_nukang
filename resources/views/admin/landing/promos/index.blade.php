@extends('layouts.admin')
@section('title', 'Promo Slider')
@section('page-title', 'Promo Slider')
@section('page-subtitle', 'Slider promo di halaman utama')
@section('content')
    <div class="cms-card">
        <div class="cms-top-row">
            <h3>Promo Slider</h3>
            <a href="{{ route('admin.promos.create') }}" class="btn btn-primary">+ Tambah Promo</a>
        </div>
        <table class="cms-table">
            <thead>
                <tr><th>#</th><th>Judul</th><th>Tombol</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($promos as $promo)
                <tr>
                    <td>{{ $promo->order }}</td>
                    <td>{{ $promo->title }}</td>
                    <td>{{ $promo->button_text }}</td>
                    <td><span class="cms-badge {{ $promo->is_active ? 'cms-badge-on' : 'cms-badge-off' }}">{{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.promos.edit', $promo) }}" class="btn btn-outline">Edit</a>
                        <form action="{{ route('admin.promos.destroy', $promo) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus promo ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada promo.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
