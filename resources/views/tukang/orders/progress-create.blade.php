@extends('layouts.tukang')

@section('title', 'Tambah Progres')
@section('page-title', 'Tambah Progres Pekerjaan')
@section('page-subtitle', 'Pesanan #' . ($order->order_number ?? $order->id))

@section('content')

<div class="card" style="max-width:680px;">
    <div class="card-body">
        <form action="{{ route('tukang.orders.progress.store', $order->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Judul Progres</label>
                <input type="text" name="title" class="form-control" required placeholder="mis. Pemasangan pipa selesai">
            </div>

            <div class="form-group">
                <label>Deskripsi <span class="opt">(opsional)</span></label>
                <textarea name="description" class="form-control" placeholder="Jelaskan detail pekerjaan yang sudah dilakukan..."></textarea>
            </div>

            <div class="form-group">
                <label>Persentase Selesai: <strong data-range-value>0%</strong></label>
                <input type="range" name="percent" min="0" max="100" step="5" value="0" class="form-control" data-range-output="[data-range-value]" style="padding:0; accent-color: var(--primary);">
            </div>

            <div class="form-group">
                <label>Foto Progres <span class="opt">(maks. 5 foto)</span></label>
                <input type="file" name="photos[]" accept="image/*" multiple class="form-control" data-photo-input>
                <div data-photo-preview style="display:flex; gap:8px; margin-top:10px; flex-wrap:wrap;"></div>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="{{ route('tukang.orders.show', $order->id) }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Progres</button>
            </div>
        </form>
    </div>
</div>

@endsection
