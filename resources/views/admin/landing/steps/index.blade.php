@extends('layouts.admin')
@section('title', 'Cara Kerja')
@section('page-title', 'Cara Kerja')
@section('page-subtitle', 'Langkah-langkah yang tampil di landing page')
@section('content')
    <div class="cms-card">
        <div class="cms-top-row">
            <h3>Cara Kerja Nukang</h3>
            <a href="{{ route('admin.steps.create') }}" class="btn btn-primary">+ Tambah Langkah</a>
        </div>
        <table class="cms-table">
            <thead><tr><th>No</th><th>Judul</th><th>Deskripsi</th><th></th></tr></thead>
            <tbody>
            @forelse ($steps as $step)
                <tr>
                    <td>{{ $step->step_number }}</td>
                    <td>{{ $step->title }}</td>
                    <td>{{ $step->description }}</td>
                    <td>
                        <a href="{{ route('admin.steps.edit', $step) }}" class="btn btn-outline">Edit</a>
                        <form action="{{ route('admin.steps.destroy', $step) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus langkah ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
