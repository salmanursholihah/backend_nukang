@extends('layouts.customer')

@section('title', $category->name . ' - Nukang')

@section('content')
@include('public.partials.styles')

<div class="nk-shell">

    <div class="nk-breadcrumb">
        <a href="{{ route('public.categories.index') }}">Kategori</a>
        &raquo; {{ $category->name }}
    </div>

    <div class="nk-header">
        <div>
            <h1>{{ $category->name }}</h1>
            <p>{{ $category->services->count() }} layanan tersedia di kategori ini.</p>
        </div>
    </div>

    @if($category->services->isEmpty())
    <div class="nk-empty">
        <h3>Belum ada layanan di kategori ini</h3>
    </div>
    @else
    <div class="nk-grid">
        @foreach($category->services as $service)
        <a href="{{ route('public.services.show', $service->id) }}" class="nk-card">
            <div class="nk-card-icon">
                {{ strtoupper(substr($service->name, 0, 1)) }}
            </div>
            <div>
                <div class="nk-card-title">{{ $service->name }}</div>
            </div>
        </a>
        @endforeach
    </div>
    @endif

</div>
@endsection