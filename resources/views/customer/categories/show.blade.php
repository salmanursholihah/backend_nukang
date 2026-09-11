@extends('layouts.customer')

@section('title', $category->name)
@section('page-title', $category->name)
@section('page-subtitle', 'Pilih layanan yang kamu butuhkan')

@section('content')

<a href="{{ route('customer.categories.index') }}"
    style="color:var(--gray-mid); font-size:0.88rem; display:inline-block; margin-bottom:12px;">&larr; Kembali ke semua
    kategori</a>

<div class="card">
    <div class="card-header">
        <h3>Layanan Tersedia</h3>
    </div>
    <div class="card-body no-pad">
        @if($category->services->isEmpty())
        <div class="empty-state">
            <h4>Belum ada layanan</h4>
            <p>Layanan untuk kategori ini akan segera tersedia.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Harga Mulai</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($category->services as $service)
                    <tr>
                        <td>
                            <div class="cell-user">
                                @if($service->thumbnail)
                                <img src="{{ asset($service->thumbnail) }}" alt=""
                                    style="width:34px;height:34px;border-radius:8px;object-fit:cover;">
                                @else
                                <span class="avatar-fallback"
                                    style="border-radius:8px;">{{ strtoupper(substr($service->name,0,1)) }}</span>
                                @endif
                                <div class="name">{{ $service->name }}</div>
                            </div>
                        </td>
                        <td class="cell-strong">Rp
                            {{ number_format($service->base_price ?? 0,0,',','.') }}{{ $service->unit ? ' / '.$service->unit : '' }}
                        </td>
                        <td>
                            <a href="{{ route('customer.surveys.create', ['service_id'=>$service->id]) }}"
                                class="btn btn-primary btn-sm">Minta Survey</a>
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