@extends('layouts.customer')

@section('title', 'Tulis Review')
@section('page-title', 'Tulis Review')
@section('page-subtitle', 'Order #' . ($order->order_number ?? $order->id) . ' &middot; ' . ($order->tukang->name ?? '-'))

@section('content')

<div class="card" style="max-width:560px;">
    <div class="card-body">
        <form action="{{ route('customer.reviews.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="order_id" value="{{ $order->id }}">

            <div class="form-group" style="text-align:center;">
                <label style="justify-content:center; display:flex;">Beri Rating</label>
                <div id="star-input" style="display:flex; justify-content:center; gap:8px; margin-top:6px;">
                    @for($i=1;$i<=5;$i++)
                    <label style="cursor:pointer;">
                        <input type="radio" name="rating" value="{{ $i }}" style="display:none;" {{ $i==5?'checked':'' }} required>
                        <svg class="star-icon" data-star="{{ $i }}" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: var(--primary);"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.539-1.118l1.519-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                    </label>
                    @endfor
                </div>
            </div>

            <div class="form-group">
                <label>Komentar <span class="opt">(opsional)</span></label>
                <textarea name="comment" class="form-control" maxlength="500" placeholder="Ceritakan pengalamanmu bekerja sama dengan mitra ini..."></textarea>
            </div>

            <div class="form-group">
                <label>Foto / Video Hasil Pekerjaan <span class="opt">(maks. 5 file)</span></label>
                <input type="file" name="media[]" multiple accept="image/*,video/*" class="form-control" data-photo-input>
                <div data-photo-preview style="display:flex; gap:8px; margin-top:10px; flex-wrap:wrap;"></div>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">Kirim Review</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var stars = document.querySelectorAll('.star-icon');
    function paint(count) {
        stars.forEach(function (s) {
            var n = parseInt(s.getAttribute('data-star'));
            s.setAttribute('fill', n <= count ? 'currentColor' : 'none');
        });
    }
    stars.forEach(function (s) {
        s.addEventListener('click', function () {
            var n = parseInt(s.getAttribute('data-star'));
            document.querySelector('input[name="rating"][value="' + n + '"]').checked = true;
            paint(n);
        });
    });
    paint(5);
});
</script>
@endpush

@endsection
