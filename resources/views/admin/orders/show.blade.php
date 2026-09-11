@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page-title', 'Pesanan #' . ($order->order_number ?? $order->id))
@section('page-subtitle', 'Dibuat pada ' . $order->created_at->format('d M Y, H:i'))

@section('content')

<div
    style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:6px;">
    <a href="{{ route('admin.orders.index') }}" style="color:var(--gray-mid); font-size:0.88rem;">&larr; Kembali ke
        daftar pesanan</a>
    @include('partials.admin-status-badge', ['status' => $order->status])
</div>

@if($order->cancel_reason)
<div class="alert alert-danger" style="margin-bottom:12px;">
    <strong>Alasan Batal:</strong> {{ $order->cancel_reason }}
</div>
@endif

<div class="form-grid" style="align-items:start; grid-template-columns: 2fr 1fr;">
    <div>
        <div class="card">
            <div class="card-header">
                <h3>Jadwal</h3>
            </div>
            <div class="card-body">
                <div class="form-grid" style="grid-template-columns: repeat(3,1fr);">
                    <div class="form-group" style="margin-bottom:0;">
                        <div class="form-hint">Tgl Servis</div>
                        <div>{{ optional($order->service_date)->format('d M Y H:i') ?? '-' }}</div>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <div class="form-hint">Mulai</div>
                        <div>{{ optional($order->started_at)->format('d M Y H:i') ?? '-' }}</div>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <div class="form-hint">Selesai</div>
                        <div>{{ optional($order->completed_at)->format('d M Y H:i') ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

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
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($order->details as $detail)
                            <tr>
                                <td class="cell-strong">{{ $detail->service->name ?? $detail->service_name ?? '-' }}
                                </td>
                                <td>Rp {{ number_format($detail->price ?? 0,0,',','.') }}</td>
                                <td>{{ $detail->qty ?? 1 }}</td>
                                <td>Rp {{ number_format($detail->subtotal ?? 0,0,',','.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4">Tidak ada rincian layanan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align:right;">Subtotal</td>
                                <td>Rp {{ number_format($order->subtotal ?? 0,0,',','.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" style="text-align:right;">Biaya Platform</td>
                                <td>Rp {{ number_format($order->service_fee ?? 0,0,',','.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" style="text-align:right;" class="cell-strong">Total</td>
                                <td class="cell-strong">Rp {{ number_format($order->total_price ?? 0,0,',','.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Alamat &amp; Catatan</h3>
            </div>
            <div class="card-body">
                <p style="margin-bottom:4px;">{{ $order->address ?? '-' }}</p>
                @if($order->notes)
                <p style="color:var(--gray-mid); font-size:0.9rem; margin-bottom:0;">{{ $order->notes }}</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Progres Pengerjaan</h3>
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
                <div class="cell-user">
                    @if($order->customer->avatar ?? null)
                    <img src="{{ asset($order->customer->avatar) }}" alt=""
                        style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                    @else
                    <span class="avatar-fallback">{{ strtoupper(substr($order->customer->name ?? '?',0,1)) }}</span>
                    @endif
                    <div>
                        <div class="name">{{ $order->customer->name ?? '-' }}</div>
                        <div class="sub">{{ $order->customer->phone ?? '-' }}</div>
                    </div>
                </div>
                <p style="color:var(--gray-mid); font-size:0.85rem; margin-top:8px; margin-bottom:0;">
                    {{ $order->customer->email ?? '-' }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Mitra Tukang</h3>
            </div>
            <div class="card-body">
                <div class="cell-user">
                    <span class="avatar-fallback">{{ strtoupper(substr($order->tukang->name ?? '?',0,1)) }}</span>
                    <div>
                        <div class="name">{{ $order->tukang->name ?? '-' }}</div>
                        <div class="sub">{{ $order->tukang->phone ?? '-' }}</div>
                    </div>
                </div>
                <p style="color:var(--gray-mid); font-size:0.85rem; margin-top:8px; margin-bottom:0;">
                    &#9733; {{ $order->tukang->tukangProfile->rating ?? 0 }}
                </p>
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
                <div class="form-group">
                    <div class="form-hint">Metode</div>
                    <div>{{ $order->payment->method ?? '-' }}</div>
                </div>
                <div class="form-group">
                    <div class="form-hint">Channel</div>
                    <div>{{ $order->payment->payment_channel ?? '-' }}</div>
                </div>
                <div class="form-group">
                    <div class="form-hint">Dibayar</div>
                    <div>{{ optional($order->payment->paid_at ?? null)->format('d M Y H:i') ?? '-' }}</div>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <div class="form-hint">Status Pembayaran</div>
                    @include('partials.admin-status-badge', ['status' => $order->payment->status ?? 'pending'])
                </div>
            </div>
        </div>

        @if(!in_array($order->status, ['completed', 'cancelled']))
        <div class="card">
            <div class="card-header">
                <h3>Tindakan Admin</h3>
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
        <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="dash-modal-header">Batalkan Pesanan</div>
            <div class="dash-modal-body">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Alasan Pembatalan</label>
                    <textarea name="cancel_reason" class="form-control" required
                        placeholder="Jelaskan alasan admin membatalkan pesanan ini..."></textarea>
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