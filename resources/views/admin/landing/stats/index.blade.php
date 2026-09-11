@extends('layouts.admin')
@section('title', 'Statistik')
@section('page-title', 'Statistik')
@section('page-subtitle', 'Angka statistik yang tampil di landing page')
@section('content')
    <div class="cms-card">
        <div class="cms-top-row">
            <h3>Statistik</h3>
            <a href="{{ route('admin.stats.create') }}" class="btn btn-primary">+ Tambah Statistik</a>
        </div>
        <table class="cms-table">
            <thead><tr><th>#</th><th>Label</th><th>Nilai</th><th>Desimal?</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($stats as $stat)
                <tr>
                    <td>{{ $stat->order }}</td>
                    <td>{{ $stat->label }}</td>
                    <td>{{ $stat->target_value }}</td>
                    <td>{{ $stat->is_decimal ? 'Ya' : '-' }}</td>
                    <td><span class="cms-badge {{ $stat->is_active ? 'cms-badge-on' : 'cms-badge-off' }}">{{ $stat->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.stats.edit', $stat) }}" class="btn btn-outline">Edit</a>
                        <form action="{{ route('admin.stats.destroy', $stat) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus statistik ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
