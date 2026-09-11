@extends('layouts.tukang')

@section('title', 'Detail Pesanan')
@section('page-title', 'Pesanan #' . ($order->order_number ?? $order->id))
@section('page-subtitle', 'Detail dan progres pengerjaan')

@section('content')

<div
    style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:6px;">
    <a href="{{ route('tukang.orders.index') }}" style="color:var(--gray-mid); font-size:0.88rem;">&larr; Kembali ke
        daftar pesanan</a>
    @include('partials.tukang-status-badge', ['status' => $order->status])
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
                                <th>Unit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($order->details as $detail)
                            <tr>
                                <td class="cell-strong">{{ $detail->service->name ?? $detail->service_name ?? '-' }}
                                </td>
                                <td>{{ $detail->service->unit ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2">Tidak ada rincian layanan.</td>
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
                @if($order->status === 'on_progress')
                <a href="{{ route('tukang.orders.progress.create', $order->id) }}" class="btn btn-primary btn-sm">Tambah
                    Progres</a>
                @endif
            </div>
            <div class="card-body">
                @if($order->progresses->isEmpty())
                <p style="color:var(--gray-mid); font-size:0.9rem;">Belum ada progres yang dilaporkan.</p>
                @else
                <div class="timeline">
                    @foreach($order->progresses->sortByDesc('reported_at') as $progress)
                    <div class="timeline-item done">
                        <div class="t-title">{{ $progress->title }} &middot; {{ $progress->percent }}%</div>
                        <div class="t-meta">{{ optional($progress->reported_at)->format('d M Y, H:i') }}</div>
                        @if($progress->description)
                        <div class="t-desc">{{ $progress->description }}</div>
                        @endif
                        @if($progress->photos->isNotEmpty())
                        <div class="timeline-photos">
                            @foreach($progress->photos as $photo)
                            <img src="{{ $photo->photo_url ?? asset($photo->photo_path) }}" alt="">
                            @endforeach
                        </div>
                        @endif
                        @if($order->status === 'on_progress')
                        <form action="{{ route('tukang.orders.progress.destroy', [$order->id, $progress->id]) }}"
                            method="POST" onsubmit="return confirm('Hapus progres ini?');" style="margin-top:8px;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-sm">Hapus</button>
                        </form>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        @if($order->review)
        <div class="card">
            <div class="card-header">
                <h3>Ulasan Customer</h3>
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
                <h3>Customer</h3>
            </div>
            <div class="card-body">
                <div class="cell-user" style="margin-bottom:10px;">
                    @if($order->customer->avatar ?? false)
                    <img src="{{ asset($order->customer->avatar) }}" alt="">
                    @else
                    <span class="avatar-fallback">{{ strtoupper(substr($order->customer->name ?? '?',0,1)) }}</span>
                    @endif
                    <div>
                        <div class="name">{{ $order->customer->name ?? '-' }}</div>
                        <div class="sub">{{ $order->customer->phone ?? '-' }}</div>
                    </div>
                </div>
                <a href="{{ route('tukang.chat.open', $order->id) }}" class="btn btn-outline btn-block btn-sm">Chat
                    Customer</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Pembayaran</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <div class="form-hint">Total Harga</div>
                    <div class="cell-strong">Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}</div>
                </div>
                <div class="form-group">
                    <div class="form-hint">Metode</div>
                    <div>{{ $order->payment->method ?? '-' }}</div>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <div class="form-hint">Status Pembayaran</div>
                    @include('partials.tukang-status-badge', ['status' => $order->payment->status ?? 'pending'])
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Tindakan</h3>
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:10px;">
                @if($order->status === 'pending')
                <form action="{{ route('tukang.orders.accept', $order->id) }}" method="POST">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-success btn-block">Terima Pesanan</button>
                </form>
                <button type="button" class="btn btn-danger btn-block" data-confirm-target="#reject-modal">Tolak
                    Pesanan</button>
                @elseif($order->status === 'accepted')
                <form action="{{ route('tukang.orders.start', $order->id) }}" method="POST">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-primary btn-block">Mulai Pengerjaan</button>
                </form>
                @elseif($order->status === 'on_progress')
                <form action="{{ route('tukang.orders.complete', $order->id) }}" method="POST"
                    onsubmit="return confirm('Tandai pesanan ini sebagai selesai?');">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-success btn-block">Selesaikan Pesanan</button>
                </form>
                @elseif($order->status === 'completed')
                <p style="color:var(--gray-mid); font-size:0.88rem; margin:0;">Pesanan sudah selesai pada
                    {{ optional($order->completed_at)->format('d M Y, H:i') }}.</p>
                @else
                <p style="color:var(--gray-mid); font-size:0.88rem; margin:0;">Tidak ada tindakan tersedia untuk status
                    ini.</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Reject modal --}}
<div class="dash-modal-overlay" id="reject-modal">
    <div class="dash-modal">
        <form action="{{ route('tukang.orders.reject', $order->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="dash-modal-header">Tolak Pesanan</div>
            <div class="dash-modal-body">
                <div class="form-group">
                    <label>Alasan Penolakan</label>
                    <textarea name="cancel_reason" class="form-control" required
                        placeholder="Jelaskan alasan menolak pesanan ini..."></textarea>
                </div>
            </div>
            <div class="dash-modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-danger">Tolak Pesanan</button>
            </div>
        </form>
    </div>
</div>

@endsection