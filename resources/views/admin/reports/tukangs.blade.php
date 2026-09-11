@extends('layouts.admin')

@section('title', 'Performa Mitra Tukang')
@section('page-title', 'Performa Mitra Tukang')
@section('page-subtitle', 'Diurutkan berdasarkan jumlah pekerjaan selesai terbanyak')

@section('content')

<a href="{{ route('admin.reports.index') }}" style="color:var(--gray-mid); font-size:0.88rem; display:inline-block; margin-bottom:12px;">&larr; Kembali ke daftar laporan</a>

<div class="card">
    <div class="card-header"><h3>Ranking Mitra Tukang</h3></div>
    <div class="card-body no-pad">
        @if($tukangs->isEmpty())
        <div class="empty-state">
            <h4>Belum ada data mitra tukang</h4>
            <p>Data akan muncul setelah mitra menyelesaikan pekerjaan.</p>
        </div>
        @else
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Mitra</th>
                        <th>Kota</th>
                        <th>Rating</th>
                        <th>Selesai</th>
                        <th>Review</th>
                        <th>Total Penghasilan</th>
                        <th>Verifikasi</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tukangs as $tukang)
                    <tr>
                        <td class="cell-strong">{{ $tukangs->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="cell-user">
                                @if($tukang->tukangProfile->photo ?? null)
                                    <img src="{{ asset($tukang->tukangProfile->photo) }}" alt="" style="width:34px;height:34px;border-radius:50%;object-fit:cover;">
                                @else
                                    <span class="avatar-fallback">{{ strtoupper(substr($tukang->name,0,1)) }}</span>
                                @endif
                                <div>
                                    <div class="name">{{ $tukang->name }}</div>
                                    <div class="sub">{{ $tukang->phone }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $tukang->tukangProfile->city ?? '-' }}</td>
                        <td>&#9733; {{ $tukang->tukangProfile->rating ?? 0 }}</td>
                        <td>{{ $tukang->completed_orders }}</td>
                        <td>{{ $tukang->tukangProfile->total_reviews ?? 0 }}</td>
                        <td class="cell-strong">Rp {{ number_format($tukang->total_earned ?? 0,0,',','.') }}</td>
                        <td>
                            @if($tukang->tukangProfile->is_verified ?? false)
                                <span class="badge badge-success">Verified</span>
                            @else
                                <span class="badge badge-warning">Pending</span>
                            @endif
                        </td>
                        <td><a href="{{ route('admin.users.show', $tukang->id) }}" class="btn btn-ghost btn-sm">Detail</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="dash-pagination">
            <span class="muted" style="color:var(--gray-mid); font-size:0.85rem;">Menampilkan
                {{ $tukangs->firstItem() }}–{{ $tukangs->lastItem() }} dari {{ $tukangs->total() }}</span>
            <div class="page-links">{{ $tukangs->onEachSide(1)->links() }}</div>
        </div>
        @endif
    </div>
</div>

@endsection
