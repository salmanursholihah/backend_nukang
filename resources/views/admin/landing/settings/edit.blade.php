@extends('layouts.admin')
@section('title', 'Pengaturan Umum')
@section('page-title', 'Pengaturan Umum')
@section('page-subtitle', 'Pengaturan umum landing page')
@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        @foreach ($fieldGroups as $group => $fields)
            <div class="cms-card">
                <h3 style="text-transform:capitalize;">{{ str_replace('_', ' ', $group) }}</h3>
                @foreach ($fields as $key => $label)
                    <div class="cms-form-group">
                        <label for="{{ $key }}">{{ $label }}</label>
                        <input type="text" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}">
                    </div>
                @endforeach
            </div>
        @endforeach

        <button type="submit" class="btn btn-primary" style="margin-top:20px;">Simpan Perubahan</button>
    </form>
@endsection
