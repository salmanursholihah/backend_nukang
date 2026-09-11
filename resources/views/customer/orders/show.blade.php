@extends('layouts.customer')

@section('title', 'Detail Pesanan')
@section('page-title', 'Pesanan #' . ($order->order_number ?? $order->id))
@section('page-subtitle', 'Dibuat pada ' . $order->created_at->format('d M Y, H:i'))

@section('content')

<div
    style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:6px;">
    <a href="{{ route('customer.orders.index') }}" style="color:var(--gray-mid); font-size:0.88rem;">&larr; Kembali ke
        daftar pesanan</a>
    @include('partials.customer-status-badge', ['status' => $order->status])
</div>

<div class="form-grid" style="align-items:start; grid-template-columns: 2fr 1fr;">
    <div>
        <div class="card">
            <div class="card-header">
                <h3>Layanan Dipesan</h3>
            </div>
            <div class="card-body no-pad">
                <div class="table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Layanan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($order->details as $detail)
                            <tr>
                                <td class="cell-strong">{{ $detail->service->name ?? $detail->service_name ?? '-' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td>Tidak ada rincian layanan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Progres Pengerjaan</h3>
                <a href="{{ route('customer.orders.progress.index', $order->id) }}" class="btn btn-outline btn-sm">Lihat
                    Progres Lengkap</a>
            </div>
            <div class="card-body">
                @if($order->progresses->isEmpty())
                <p style="color:var(--gray-mid); font-size:0.9rem;">Belum ada progres yang dilaporkan mitra.</p>
                @else
                <div class="timeline">
                    @foreach($order->progresses->sortByDesc('reported_at')->take(3) as $progress)
                    <div class="timeline-item done">
                        <div class="t-title">{{ $progress->title }} &middot; {{ $progress->percent }}%</div>
                        <div class="t-meta">{{ optional($progress->reported_at)->format('d M Y, H:i') }}</div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        @if($order->status === 'completed' && !$order->review)
        <div class="card">
            <div class="card-body" style="text-align:center;">
                <h4 style="margin-bottom:8px;">Bagaimana pengalamanmu?</h4>
                <p style="color:var(--gray-mid); font-size:0.9rem; margin-bottom:14px;">Beri ulasan untuk pekerjaan
                    mitra ini.</p>
                <a href="{{ route('customer.reviews.create', $order->id) }}" class="btn btn-primary">Tulis Review</a>
            </div>
        </div>
        @elseif($order->review)
        <div class="card">
            <div class="card-header">
                <h3>Review Kamu</h3>
            </div>
            <div class="card-body">
                <div class="star-rating" style="margin-bottom:8px;">
                    @for($i=0;$i<5;$i++) <svg fill="{{ $i < $order->review->rating ? 'currentColor' : 'none' }}"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.539-1.118l1.519-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                        @endfor
                </div>
                <p style="color:#4B5563;">{{ $order->review->comment ?? '-' }}</p>
            </div>
        </div>
        @endif
    </div>

    <div>
        <div class="card">
            <div class="card-header">
                <h3>Mitra Tukang</h3>
            </div>
            <div class="card-body">
                <div class="cell-user" style="margin-bottom:10px;">
                    @if($order->tukang->avatar ?? false)
                    <img src="{{ asset($order->tukang->avatar) }}" alt="">
                    @else
                    <span class="avatar-fallback">{{ strtoupper(substr($order->tukang->name ?? '?',0,1)) }}</span>
                    @endif
                    <div>
                        <div class="name">{{ $order->tukang->name ?? '-' }}</div>
                        <div class="sub">Rating: {{ $order->tukang->tukangProfile->rating ?? '-' }} / 5</div>
                    </div>
                </div>
                <a href="{{ route('customer.chat.open', $order->id) }}" class="btn btn-outline btn-block btn-sm">Chat
                    Mitra</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Pembayaran</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <div class="form-hint">Total Harga</div>
                    <div class="cell-strong">Rp {{ number_format($order->total_price ?? 0,0,',','.') }}</div>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <div class="form-hint">Status Pembayaran</div>
                    @include('partials.customer-status-badge', ['status' => $order->payment->status ?? 'pending'])
                </div>
                @if(!$order->payment || $order->payment->status !== 'paid')
                <a href="{{ route('customer.orders.payment', $order->id) }}" class="btn btn-primary btn-block"
                    style="margin-top:14px;">Bayar Sekarang</a>
                @endif
            </div>
        </div>

        @if(in_array($order->status, ['pending', 'accepted']))
        <div class="card">
            <div class="card-header">
                <h3>Tindakan</h3>
            </div>
            <div class="card-body">
                <button type="button" class="btn btn-danger btn-block" data-confirm-target="#cancel-modal">Batalkan
                    Pesanan</button>
            </div>
        </div>
        @endif
    </div>
</div>

<div class="dash-modal-overlay" id="cancel-modal">
    <div class="dash-modal">
        <form action="{{ route('customer.orders.cancel', $order->id) }}" method="POST">
            @csrf @method('DELETE')
            <div class="dash-modal-header">Batalkan Pesanan</div>
            <div class="dash-modal-body">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Alasan Pembatalan</label>
                    <textarea name="cancel_reason" class="form-control" required
                        placeholder="Jelaskan alasan membatalkan pesanan ini..."></textarea>
                </div>
            </div>
            <div class="dash-modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-danger">Batalkan Pesanan</button>
            </div>
        </form>
    </div>
</div>

@endsection