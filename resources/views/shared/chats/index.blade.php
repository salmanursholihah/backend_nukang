@extends('layouts.app')

@section('title', 'Chat - Nukang')

@section('content')
<style>
/* =========================================================
   Nukang Chat - stylesheet
   Cocokkan class ini dengan chats/index.blade.php
   dan chats/messages/index.blade.php
   ========================================================= */

:root {
    --chat-primary: #4f46e5;
    --chat-primary-dark: #4338ca;
    --chat-primary-light: #eef2ff;
    --chat-bg: #f7f7fb;
    --chat-surface: #ffffff;
    --chat-border: #e5e7eb;
    --chat-text: #111827;
    --chat-text-muted: #6b7280;
    --chat-unread: #ef4444;
    --chat-bubble-mine: linear-gradient(135deg, #4f46e5, #6366f1);
    --chat-bubble-theirs: #f1f2f6;
    --chat-radius: 16px;
}

/* ---------- Shared ---------- */
.page-shell,
.thread-shell {
    max-width: 860px;
    margin: 0 auto;
    padding: 24px 16px 40px;
}

.avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(135deg, var(--chat-primary), #818cf8);
    flex-shrink: 0;
    font-size: 18px;
}

.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 15px;
}

.empty-state {
    text-align: center;
    padding: 56px 20px;
    color: var(--chat-text-muted);
}

.empty-state h3 {
    color: var(--chat-text);
    margin: 0 0 6px;
    font-size: 17px;
}

.empty-state p {
    margin: 0;
    font-size: 14px;
}

/* ---------- Badge ---------- */
.icon-badge,
.unread-dot {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 999px;
    background: var(--chat-unread);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    line-height: 1;
}

/* ---------- Chat list (inbox) ---------- */
.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.page-header h1 {
    font-size: 22px;
    font-weight: 700;
    color: var(--chat-text);
    margin: 0;
}

.chat-search {
    display: flex;
    align-items: center;
    gap: 8px;
    background: var(--chat-surface);
    border: 1px solid var(--chat-border);
    border-radius: 999px;
    padding: 8px 14px;
    flex: 1 1 260px;
    max-width: 360px;
}

.chat-search svg {
    flex-shrink: 0;
}

.chat-search input {
    border: none;
    outline: none;
    background: transparent;
    font-size: 14px;
    flex: 1;
    color: var(--chat-text);
}

.chat-search button {
    border: none;
    background: var(--chat-primary);
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 999px;
    cursor: pointer;
    transition: background .15s ease;
}

.chat-search button:hover {
    background: var(--chat-primary-dark);
}

.chat-list {
    background: var(--chat-surface);
    border: 1px solid var(--chat-border);
    border-radius: var(--chat-radius);
    overflow: hidden;
    box-shadow: 0 1px 2px rgba(16, 24, 40, .04);
}

.chat-row {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 18px;
    text-decoration: none;
    color: inherit;
    border-bottom: 1px solid var(--chat-border);
    transition: background .12s ease;
}

.chat-row:last-child {
    border-bottom: none;
}

.chat-row:hover {
    background: var(--chat-primary-light);
}

.chat-row-body {
    flex: 1;
    min-width: 0;
}

.chat-row-top {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 8px;
}

.chat-row-name {
    font-weight: 600;
    font-size: 15px;
    color: var(--chat-text);
    display: flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.chat-role-tag {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .03em;
    color: var(--chat-primary);
    background: var(--chat-primary-light);
    padding: 2px 8px;
    border-radius: 999px;
    flex-shrink: 0;
}

.chat-row-time {
    font-size: 12px;
    color: var(--chat-text-muted);
    flex-shrink: 0;
}

.chat-row-preview {
    margin-top: 3px;
    font-size: 13.5px;
    color: var(--chat-text-muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.chat-row-preview.unread {
    color: var(--chat-text);
    font-weight: 600;
}

.pagination-wrap {
    margin-top: 20px;
    display: flex;
    justify-content: center;
}

/* ---------- Responsive ---------- */
@media (max-width: 640px) {
    .thread-shell {
        height: calc(100vh - 48px);
        border-radius: 0;
    }
}
</style>

<div class="page-shell">

    <div class="page-header">
        <h1>Chat</h1>

        @if($isStaff)
        <form method="GET" action="{{ route('chats.index') }}" class="chat-search">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="#6B7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.3-4.3"></path>
            </svg>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama customer / tukang..." />
            <button type="submit">Cari</button>
        </form>
        @endif
    </div>

    {{-- Flash message (sukses/error) sudah dirender global oleh layout --}}

    @if($chats->isEmpty())
    <div class="chat-list">
        <div class="empty-state">
            <h3>Belum ada percakapan</h3>
            <p>
                @if($me->role === 'customer')
                Chat akan muncul setelah pesanan atau survey Anda diproses tukang.
                @elseif($me->role === 'tukang')
                Chat akan muncul setelah Anda menerima pesanan atau permintaan survey.
                @else
                Belum ada percakapan yang tercatat di sistem.
                @endif
            </p>
        </div>
    </div>
    @else
    <div class="chat-list">
        @foreach($chats as $chat)
        @php
        $preview = optional($chat->latestMessage);
        $previewText = $preview->message
        ?? ($preview->type === 'image' ? '📷 Gambar' : ($preview->type === 'file' ? '📎 File' : 'Belum ada pesan'));
        $previewTime = $preview->created_at ?? $chat->updated_at;
        @endphp

        <a href="{{ route('chats.show', $chat->id) }}" class="chat-row">
            @if($isStaff)
            <div class="avatar">
                {{ strtoupper(substr($chat->customer->name ?? '?', 0, 1)) }}
            </div>
            @else
            <div class="avatar">
                {{ strtoupper(substr(optional($chat->counterpart)->name ?? '?', 0, 1)) }}
            </div>
            @endif

            <div class="chat-row-body">
                <div class="chat-row-top">
                    <span class="chat-row-name">
                        @if($isStaff)
                        {{ $chat->customer->name ?? 'Customer' }} &harr; {{ $chat->tukang->name ?? 'Tukang' }}
                        @else
                        {{ optional($chat->counterpart)->name ?? 'Pengguna' }}
                        <span class="chat-role-tag">{{ optional($chat->counterpart)->role ?? '-' }}</span>
                        @endif
                    </span>
                    <span class="chat-row-time">
                        {{ $previewTime ? \Illuminate\Support\Carbon::parse($previewTime)->diffForHumans(null, true) : '' }}
                    </span>
                </div>
                <div class="chat-row-preview {{ $chat->unread_count > 0 ? 'unread' : '' }}">
                    {{ \Illuminate\Support\Str::limit($previewText, 60) }}
                </div>
            </div>

            @if($chat->unread_count > 0)
            <span class="unread-dot">{{ $chat->unread_count > 99 ? '99+' : $chat->unread_count }}</span>
            @endif
        </a>
        @endforeach
    </div>

    <div class="pagination-wrap">
        {{ $chats->links() }}
    </div>
    @endif

</div>
@endsection