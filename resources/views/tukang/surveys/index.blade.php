@extends('layouts.tukang')

@section('title', 'Permintaan Survey')
@section('page-title', 'Permintaan Survey')
@section('page-subtitle', 'Kelola permintaan survey dari calon customer')

@section('content')

<div class="card">
    <div class="card-header">
        <div class="filter-bar">
            <a href="{{ route('tukang.surveys.index') }}"
                class="filter-pill {{ !request('status') ? 'active' : '' }}">Semua</a>
            <a href="{{ route('tukang.surveys.index', ['status'=>'requested']) }}"
                class="filter-pill {{ request('status')=='requested' ? 'active' : '' }}">Diminta</a>
            <a href="{{ route('tukang.surveys.index', ['status'=>'accepted']) }}"
                class="filter-pill {{ request('status')=='accepted' ? 'active' : '' }}">Diterima</a>
            <a href="{{ route('tukang.surveys.index', ['status'=>'approved']) }}"
                class="filter-pill {{ request('status')=='approved' ? 'active' : '' }}">Disetujui</a>
            <a href="{{ route('tukang.surveys.index', ['status'=>'on_survey']) }}"
                class="filter-pill {{ request('status')=='on_survey' ? 'active' : '' }}">Berlangsung</a>
            <a href="{{ route('tukang.surveys.index', ['status'=>'survey_priced']) }}"
                class="filter-pill {{ request('status')=='survey_priced' ? 'active' : '' }}">Estimasi Terkirim</a>
            <a href="{{ route('tukang.surveys.index', ['status'=>'estimation_rejected']) }}"
                class="filter-pill {{ request('status')=='estimation_rejected' ? 'active' : '' }}">Perlu Revisi</a>
            <a href="{{ route('tukang.surveys.index', ['status'=>'rejected']) }}"
                class="filter-pill {{ request('status')=='rejected' ? 'active' : '' }}">Ditolak</a>
        </div>
    </div>
    <div class="card-body no-pad">
        @if($surveys->isEmpty())
        <div class="empty-state">
            <div class="icon-circle">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618" />
                </svg>
            </div>
            <h4>Belum ada permintaan survey</h4>
            <p>Permintaan survey pada kategori ini akan muncul di sini.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Layanan</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($surveys as $survey)
                    <tr>
                        <td>
                            <div class="cell-user">
                                @if($survey->customer->avatar ?? false)
                                <img src="{{ asset($survey->customer->avatar) }}" alt="">
                                @else
                                <span
                                    class="avatar-fallback">{{ strtoupper(substr($survey->customer->name ?? '?',0,1)) }}</span>
                                @endif
                                <div class="name">{{ $survey->customer->name ?? '-' }}</div>
                            </div>
                        </td>
                        <td>{{ $survey->service->name ?? '-' }}</td>
                        <td style="max-width:220px;">{{ \Illuminate\Support\Str::limit($survey->address ?? '-', 40) }}
                        </td>
                        <td>@include('partials.tukang-status-badge', ['status' => $survey->status])</td>
                        <td><a href="{{ route('tukang.surveys.show', $survey->id) }}"
                                class="btn btn-ghost btn-sm">Detail</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="dash-pagination">
            <span class="muted" style="color:var(--gray-mid); font-size:0.85rem;">Menampilkan
                {{ $surveys->firstItem() }}–{{ $surveys->lastItem() }} dari {{ $surveys->total() }}</span>
            <div class="page-links">{{ $surveys->onEachSide(1)->links() }}</div>
        </div>
        @endif
    </div>
</div>

@endsection