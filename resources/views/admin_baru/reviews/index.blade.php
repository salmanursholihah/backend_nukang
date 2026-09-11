@extends('layouts.admin')

@section('title', 'Review')
@section('page-title', 'Review Customer')
@section('page-subtitle', 'Moderasi ulasan yang diberikan customer ke mitra')

@section('content')

<div class="card">
    <div class="card-header" style="flex-direction:column; align-items:stretch;">
        <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
            <select name="rating" class="form-control" style="max-width:150px;" onchange="this.form.submit()">
                <option value="">Semua Rating</option>
                @for($i=5;$i>=1;$i--)
                    <option value="{{ $i }}" {{ (request('rating'))==$i?'selected':'' }}>{{ $i }} Bintang</option>
                @endfor
            </select>
            <select name="is_published" class="form-control" style="max-width:170px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="1" {{ request('is_published')=='1'?'selected':'' }}>Dipublish</option>
                <option value="0" {{ request('is_published')=='0'?'selected':'' }}>Disembunyikan</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>
    </div>
    <div class="card-body no-pad">
        @if($reviews->isEmpty())
            <div class="empty-state">
                <h4>Belum ada review</h4>
                <p>Review dari customer akan muncul di sini.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="dash-table">
                    <thead><tr><th>Customer</th><th>Mitra</th><th>Rating</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach($reviews as $review)
                        <tr>
                            <td>{{ $review->customer->name ?? '-' }}</td>
                            <td>{{ $review->tukang->name ?? '-' }}</td>
                            <td>
                                <div class="star-rating">
                                    @for($i=0;$i<5;$i++)
                                        <svg fill="{{ $i < $review->rating ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.539-1.118l1.519-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                    @endfor
                                </div>
                            </td>
                            <td>
                                @if($review->is_published)
                                    <span class="badge badge-success">Dipublish</span>
                                @else
                                    <span class="badge badge-neutral">Disembunyikan</span>
                                @endif
                            </td>
                            <td><a href="{{ route('admin.reviews.show', $review->id) }}" class="btn btn-ghost btn-sm">Detail</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="dash-pagination">
                <span class="muted" style="color:var(--gray-mid); font-size:0.85rem;">Menampilkan {{ $reviews->firstItem() }}–{{ $reviews->lastItem() }} dari {{ $reviews->total() }}</span>
                <div class="page-links">{{ $reviews->onEachSide(1)->links() }}</div>
            </div>
        @endif
    </div>
</div>

@endsection
