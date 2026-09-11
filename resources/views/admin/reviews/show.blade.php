@extends('layouts.admin')

@section('title', 'Detail Review')
@section('page-title', 'Detail Review')
@section('page-subtitle', 'Order #' . ($review->order->order_number ?? '-'))

@section('content')

<a href="{{ route('admin.reviews.index') }}" style="color:var(--gray-mid); font-size:0.88rem; display:inline-block; margin-bottom:12px;">&larr; Kembali ke daftar review</a>

<div class="card" style="max-width:640px;">
    <div class="card-body">
        <div class="cell-user" style="margin-bottom:14px;">
            @if($review->customer->avatar ?? false)
                <img src="{{ asset($review->customer->avatar) }}" alt="">
            @else
                <span class="avatar-fallback">{{ strtoupper(substr($review->customer->name ?? '?',0,1)) }}</span>
            @endif
            <div>
                <div class="name">{{ $review->customer->name ?? '-' }}</div>
                <div class="sub">untuk mitra {{ $review->tukang->name ?? '-' }}</div>
            </div>
        </div>

        <div class="star-rating" style="margin-bottom:12px;">
            @for($i=0;$i<5;$i++)
                <svg fill="{{ $i < $review->rating ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.539-1.118l1.519-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            @endfor
        </div>

        <p style="color:#4B5563; line-height:1.7;">{{ $review->comment ?? 'Tidak ada komentar.' }}</p>

        <div style="margin-top:14px;">
            @if($review->is_published)
                <span class="badge badge-success">Dipublish</span>
            @else
                <span class="badge badge-neutral">Disembunyikan</span>
            @endif
        </div>
    </div>

    <div class="card-body" style="border-top:1px solid #F0F0F0; display:flex; gap:10px;">
        <form action="{{ route('admin.reviews.unpublish', $review->id) }}" method="POST" style="flex:1;">
            @csrf @method('PUT')
            <button type="submit" class="btn btn-outline btn-block">{{ $review->is_published ? 'Sembunyikan' : 'Publish Kembali' }}</button>
        </form>
        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" style="flex:1;" onsubmit="return confirm('Hapus review ini secara permanen?');">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-block">Hapus Review</button>
        </form>
    </div>
</div>

@if($review->order)
<div class="card" style="max-width:640px;">
    <div class="card-header"><h3>Order Terkait</h3></div>
    <div class="card-body">
        <div class="form-group">
            <div class="form-hint">No. Order</div>
            <div class="cell-strong">{{ $review->order->order_number }}</div>
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <div class="form-hint">Tgl Servis</div>
            <div>{{ optional($review->order->service_date)->format('d M Y') ?? '-' }}</div>
        </div>
        <a href="{{ route('admin.orders.show', $review->order->id) }}" class="btn btn-outline btn-sm" style="margin-top:12px;">Lihat Detail Order</a>
    </div>
</div>
@endif

@endsection
