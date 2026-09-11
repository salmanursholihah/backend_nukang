@extends('layouts.customer')

@section('title', 'Permintaan Survey')
@section('page-title', 'Permintaan Survey')
@section('page-subtitle', 'Riwayat permintaan survey ke mitra tukang')

@section('content')

<div class="card">
    <div class="card-header">
        <div class="filter-bar">
            <a href="{{ route('customer.surveys.index') }}"
                class="filter-pill {{ !request('status') ? 'active' : '' }}">Semua</a>
            <a href="{{ route('customer.surveys.index', ['status'=>'requested']) }}"
                class="filter-pill {{ request('status')=='requested' ? 'active' : '' }}">Diminta</a>
            <a href="{{ route('customer.surveys.index', ['status'=>'on_survey']) }}"
                class="filter-pill {{ request('status')=='on_survey' ? 'active' : '' }}">Berlangsung</a>
            <a href="{{ route('customer.surveys.index', ['status'=>'survey_priced']) }}"
                class="filter-pill {{ request('status')=='survey_priced' ? 'active' : '' }}">Estimasi Diterima</a>
            <a href="{{ route('customer.surveys.index', ['status'=>'estimation_rejected']) }}"
                class="filter-pill {{ request('status')=='estimation_rejected' ? 'active' : '' }}">Menunggu Revisi</a>
            <a href="{{ route('customer.surveys.index', ['status'=>'approved']) }}"
                class="filter-pill {{ request('status')=='approved' ? 'active' : '' }}">Disetujui</a>
            <a href="{{ route('customer.surveys.index', ['status'=>'rejected']) }}"
                class="filter-pill {{ request('status')=='rejected' ? 'active' : '' }}">Ditolak</a>
        </div>
    </div>
    <div class="card-body no-pad">
        @if($surveys->isEmpty())
        <div class="empty-state">
            <h4>Belum ada permintaan survey</h4>
            <p>Minta survey ke mitra untuk mendapatkan estimasi harga sebelum memesan.</p>
            <a href="{{ route('customer.categories.index') }}" class="btn btn-primary btn-sm"
                style="margin-top:14px;">Cari Layanan</a>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Mitra</th>
                        <th>Layanan</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($surveys as $survey)
                    <tr>
                        <td>
                            <div class="cell-user">
                                @if($survey->tukang->avatar ?? false)
                                <img src="{{ asset($survey->tukang->avatar) }}" alt="">
                                @else
                                <span
                                    class="avatar-fallback">{{ strtoupper(substr($survey->tukang->name ?? '?',0,1)) }}</span>
                                @endif
                                <div class="name">{{ $survey->tukang->name ?? '-' }}</div>
                            </div>
                        </td>
                        <td>{{ $survey->service->name ?? '-' }}</td>
                        <td>@include('partials.customer-status-badge', ['status' => $survey->status])</td>
                        <td><a href="{{ route('customer.surveys.show', $survey->id) }}"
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