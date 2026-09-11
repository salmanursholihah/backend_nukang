@extends('layouts.customer')

@section('title', 'Layanan ' . $tukang->name . ' - Nukang')

@section('content')
@include('public.partials.styles')

<div class="nk-shell">

    <div class="nk-breadcrumb">
        <a href="{{ route('tukangs.show', $tukang->id) }}">{{ $tukang->name }}</a>
        &raquo; Layanan
    </div>

    <div class="nk-header">
        <div>
            <h1>Layanan dari {{ $tukang->name }}</h1>
        </div>
    </div>

    @if($tukang->tukangServices->isEmpty())
    <div class="nk-empty">
        <h3>Belum ada layanan terdaftar</h3>
    </div>
    @else
    <div class="nk-grid">
        @foreach($tukang->tukangServices as $service)
        <a href="{{ route('services.show', $service->id) }}" class="nk-card">
            <div class="nk-card-icon">{{ strtoupper(substr($service->name, 0, 1)) }}</div>
            <div>
                <div class="nk-card-title">{{ $service->name }}</div>
                @if($service->category)
                <div class="nk-card-sub">{{ $service->category->name }}</div>
                @endif
            </div>
            @if(isset($service->pivot->custom_price) && $service->pivot->custom_price)
            <div class="nk-price">Rp {{ number_format($service->pivot->custom_price, 0, ',', '.') }}</div>
            @endif
        </a>
        @endforeach
    </div>
    @endif

</div>
@endsection