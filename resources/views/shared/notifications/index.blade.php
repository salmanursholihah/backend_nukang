@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')
@section('page-subtitle', $unread_count > 0 ? $unread_count . ' notifikasi belum dibaca' : 'Semua notifikasi sudah
dibaca')

@push('styles')
<style>
.notif-page-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, .06);
    padding: 20px;
}

.notif-filter {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
}

.notif-filter select {
    padding: 8px 12px;
    border: 1px solid #E2E4E9;
    border-radius: 8px;
    font-family: inherit;
    font-size: 14px;
    color: #1B1E28;
    background: #fff;
}

.notif-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.notif-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 14px;
    border: 1px solid #EDEEF1;
    border-radius: 12px;
}

.notif-item.unread {
    background: #FFF8EE;
    border-color: #F5D9A8;
}

.notif-icon {
    flex: none;
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #F2F3F5;
    color: #F2994A;
}

.notif-icon svg {
    width: 18px;
    height: 18px;
}

.notif-body {
    flex: 1;
    min-width: 0;
}

.notif-title {
    font-weight: 600;
    font-size: 14px;
    color: #1B1E28;
}

.notif-message {
    font-size: 13px;
    color: #5C606B;
    margin-top: 2px;
}

.notif-time {
    font-size: 12px;
    color: #9A9EA8;
    margin-top: 6px;
}

.notif-item form button svg {
    width: 16px;
    height: 16px;
}

.notif-pagination {
    margin-top: 18px;
}

.notif-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 60px 20px;
    color: #9A9EA8;
}

.notif-empty svg {
    width: 56px;
    height: 56px;
    margin-bottom: 12px;
    color: #C7CAD1;
}

.notif-empty p {
    font-size: 14px;
    margin: 0;
}
</style>
@endpush

@section('content')
<div class="notif-page-card">

    {{-- ===== FILTER (opsional, pakai query string type / is_read) ===== --}}
    <form method="GET" action="{{ route('notifications.index') }}" class="notif-filter">
        <select name="type" onchange="this.form.submit()">
            <option value="">Semua Tipe</option>
            <option value="order" {{ request('type') === 'order' ? 'selected' : '' }}>Pesanan</option>
            <option value="survey" {{ request('type') === 'survey' ? 'selected' : '' }}>Survey</option>
            <option value="chat" {{ request('type') === 'chat' ? 'selected' : '' }}>Chat</option>
            <option value="system" {{ request('type') === 'system' ? 'selected' : '' }}>Sistem</option>
        </select>

        <select name="is_read" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="0" {{ request('is_read') === '0' ? 'selected' : '' }}>Belum Dibaca</option>
            <option value="1" {{ request('is_read') === '1' ? 'selected' : '' }}>Sudah Dibaca</option>
        </select>

        @if (request('type') || request('is_read') !== null)
        <a href="{{ route('notifications.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
    </form>

    {{-- ===== LIST NOTIFIKASI ===== --}}
    @if ($notifications->count() > 0)
    <div class="notif-list">
        @foreach ($notifications as $notification)
        <div class="notif-item {{ $notification->is_read ? '' : 'unread' }}">
            <div class="notif-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </div>

            <div class="notif-body">
                <div class="notif-title">{{ $notification->title ?? ucfirst($notification->type) }}</div>
                <div class="notif-message">{{ $notification->message }}</div>
                <div class="notif-time">{{ $notification->created_at->diffForHumans() }}</div>
            </div>

            @if (!$notification->is_read)
            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline btn-sm" title="Tandai dibaca">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </button>
            </form>
            @endif
        </div>
        @endforeach
    </div>

    <div class="notif-pagination">
        {{ $notifications->links() }}
    </div>
    @else
    <div class="notif-empty">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        <p>Belum ada notifikasi.</p>
    </div>
    @endif
</div>{{-- .notif-page-card --}}
@endsection