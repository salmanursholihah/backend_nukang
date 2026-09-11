@extends('layouts.customer')

@section('title', 'Kategori - Nukang')

@section('content')
@include('public.partials.styles')

<div class="nk-shell">

    <div class="nk-header">
        <div>
            <h1>Kategori Layanan</h1>
            <p>Jelajahi layanan berdasarkan kategori.</p>
        </div>
    </div>

    @if($categories->isEmpty())
    <div class="nk-empty">
        <h3>Belum ada kategori</h3>
    </div>
    @else
    <div class="nk-grid">
        @foreach($categories as $category)
        <a href="{{ route('public.categories.show', $category->id) }}" class="nk-card">
            <div class="nk-card-icon">
                {{ strtoupper(substr($category->name, 0, 1)) }}
            </div>
            <div>
                <div class="nk-card-title">{{ $category->name }}</div>
                <div class="nk-card-sub">{{ $category->services_count }} layanan</div>
            </div>
        </a>
        @endforeach
    </div>
    @endif

</div>
@endsection