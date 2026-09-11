@extends('layouts.admin')

@section('title', 'Survey')
@section('page-title', 'Permintaan Survey')
@section('page-subtitle', 'Pantau seluruh permintaan survey di platform')

@section('content')

<div class="card">
    <div class="card-header" style="flex-direction:column; align-items:stretch;">
        <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control"
                placeholder="Cari nama customer..." style="max-width:220px;">
            <select name="status" class="form-control" style="max-width:190px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach(['requested'=>'Diminta','accepted'=>'Diterima','approved'=>'Disetujui','on_survey'=>'Berlangsung','completed'=>'Selesai','survey_priced'=>'Estimasi
                Terkirim','estimation_rejected'=>'Estimasi Ditolak','rejected'=>'Ditolak'] as $val=>$label)
                <option value="{{ $val }}" {{ ($filters['status'] ?? '')==$val?'selected':'' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            @if(collect($filters)->filter()->isNotEmpty())
            <a href="{{ route('admin.surveys.index') }}" class="btn btn-ghost btn-sm">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body no-pad">
        @if($surveys->isEmpty())
        <div class="empty-state">
            <h4>Tidak ada permintaan survey</h4>
            <p>Coba ubah filter pencarian.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Mitra</th>
                        <th>Layanan</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($surveys as $survey)
                    <tr>
                        <td>{{ $survey->customer->name ?? '-' }}</td>
                        <td>{{ $survey->tukang->name ?? '-' }}</td>
                        <td>{{ $survey->service->name ?? '-' }}</td>
                        <td>@include('partials.admin-status-badge', ['status' => $survey->status])</td>
                        <td><a href="{{ route('admin.surveys.show', $survey->id) }}"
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