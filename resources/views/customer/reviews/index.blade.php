@extends('layouts.customer')

@section('title', 'Review Saya')
@section('page-title', 'Review Saya')
@section('page-subtitle', 'Ulasan yang sudah kamu berikan ke mitra')

@section('content')

<div class="card">
    <div class="card-body no-pad">
        @if($reviews->isEmpty())
            <div class="empty-state">
                <div class="icon-circle">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915" /></svg>
                </div>
                <h4>Belum ada review</h4>
                <p>Setelah pesanan selesai, kamu bisa memberikan ulasan di sini.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="dash-table">
                    <thead><tr><th>Mitra</th><th>Order</th><th>Rating</th><th>Komentar</th></tr></thead>
                    <tbody>
                        @foreach($reviews as $review)
                        <tr>
                            <td>
                                <div class="cell-user">
                                    @if($review->tukang->avatar ?? false)
                                        <img src="{{ asset($review->tukang->avatar) }}" alt="">
                                    @else
                                        <span class="avatar-fallback">{{ strtoupper(substr($review->tukang->name ?? '?',0,1)) }}</span>
                                    @endif
                                    <div class="name">{{ $review->tukang->name ?? '-' }}</div>
                                </div>
                            </td>
                            <td>#{{ $review->order->order_number ?? '-' }}</td>
                            <td>
                                <div class="star-rating">
                                    @for($i=0;$i<5;$i++)
                                        <svg fill="{{ $i < $review->rating ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.539-1.118l1.519-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                    @endfor
                                </div>
                            </td>
                            <td style="max-width:280px;">{{ \Illuminate\Support\Str::limit($review->comment ?? '-', 60) }}</td>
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
