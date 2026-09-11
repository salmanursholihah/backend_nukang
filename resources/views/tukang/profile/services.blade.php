@extends('layouts.tukang')

@section('title', 'Layanan Saya')
@section('page-title', 'Layanan Saya')
@section('page-subtitle', 'Daftar keahlian yang kamu tawarkan ke customer')

@section('content')

<div class="card">
    <div class="card-header">
        <h3>Daftar Layanan</h3>
        <a href="{{ route('tukang.services.create') }}" class="btn btn-primary btn-sm btn-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Layanan
        </a>
    </div>
    <div class="card-body no-pad">
        @if($user->tukangServices->isEmpty())
            <div class="empty-state">
                <div class="icon-circle">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5" /></svg>
                </div>
                <h4>Belum ada layanan</h4>
                <p>Tambahkan layanan yang kamu kuasai supaya bisa menerima pesanan.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Layanan</th>
                            <th>Kategori</th>
                            <th>Harga Custom</th>
                            <th>Catatan</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user->tukangServices as $ts)
                        <tr>
                            <td class="cell-strong">{{ $ts->name ?? $ts->service_name ?? '-' }}</td>
                            <td>{{ $ts->category->name ?? '-' }}</td>
                            <td>{{ $ts->pivot->custom_price ?? null ? 'Rp '.number_format($ts->pivot->custom_price,0,',','.') : '-' }}</td>
                            <td>{{ $ts->pivot->notes ?? '-' }}</td>
                            <td>
                                <form action="{{ route('tukang.services.destroy', $ts->id) }}" method="POST" onsubmit="return confirm('Hapus layanan ini dari daftar keahlianmu?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@endsection
