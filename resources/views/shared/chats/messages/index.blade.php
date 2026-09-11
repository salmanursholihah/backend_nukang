@extends('layouts.app')

@section('title', 'Pesan - Nukang')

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

/* ---------- Thread (percakapan) ---------- */
.thread-shell {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 64px);
    max-height: 820px;
    background: var(--chat-surface);
    border: 1px solid var(--chat-border);
    border-radius: var(--chat-radius);
    overflow: hidden;
    box-shadow: 0 1px 2px rgba(16, 24, 40, .04);
    padding: 0;
}

.thread-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 18px;
    border-bottom: 1px solid var(--chat-border);
    background: var(--chat-surface);
}

.thread-back {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    color: var(--chat-text-muted);
    transition: background .12s ease;
    flex-shrink: 0;
}

.thread-back:hover {
    background: var(--chat-bg);
}

.thread-title {
    font-weight: 700;
    font-size: 15.5px;
    color: var(--chat-text);
}

.thread-subtitle {
    font-size: 12.5px;
    color: var(--chat-text-muted);
    margin-top: 1px;
}

.thread-messages {
    flex: 1;
    overflow-y: auto;
    padding: 18px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    background: var(--chat-bg);
}

.load-more-wrap {
    text-align: center;
    margin-bottom: 8px;
}

.load-more-link {
    font-size: 12.5px;
    color: var(--chat-primary);
    text-decoration: none;
    font-weight: 600;
}

.load-more-link:hover {
    text-decoration: underline;
}

.bubble-row {
    display: flex;
    justify-content: flex-start;
}

.bubble-row.mine {
    justify-content: flex-end;
}

.bubble {
    max-width: 72%;
    padding: 10px 14px;
    border-radius: var(--chat-radius);
    background: var(--chat-bubble-theirs);
    color: var(--chat-text);
    font-size: 14px;
    line-height: 1.45;
    border-bottom-left-radius: 4px;
}

.bubble-row.mine .bubble {
    background: var(--chat-bubble-mine);
    color: #fff;
    border-bottom-left-radius: var(--chat-radius);
    border-bottom-right-radius: 4px;
}

.bubble-attachment {
    max-width: 100%;
    border-radius: 10px;
    display: block;
    margin-bottom: 6px;
}

.bubble-file-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: inherit;
    text-decoration: none;
    margin-bottom: 4px;
}

.bubble-file-link:hover {
    text-decoration: underline;
}

.bubble-meta {
    font-size: 10.5px;
    opacity: .7;
    margin-top: 4px;
    text-align: right;
}

.thread-composer {
    border-top: 1px solid var(--chat-border);
    padding: 12px 16px;
    background: var(--chat-surface);
}

.composer-form {
    display: flex;
    align-items: center;
    gap: 10px;
}

.composer-attach {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    color: var(--chat-text-muted);
    cursor: pointer;
    flex-shrink: 0;
    transition: background .12s ease;
}

.composer-attach:hover {
    background: var(--chat-bg);
}

.composer-form textarea {
    flex: 1;
    resize: none;
    border: 1px solid var(--chat-border);
    border-radius: 20px;
    padding: 10px 16px;
    font-size: 14px;
    font-family: inherit;
    max-height: 100px;
    outline: none;
    color: var(--chat-text);
}

.composer-form textarea:focus {
    border-color: var(--chat-primary);
}

.composer-send {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: var(--chat-primary);
    color: #fff;
    cursor: pointer;
    flex-shrink: 0;
    transition: background .15s ease;
}

.composer-send:hover {
    background: var(--chat-primary-dark);
}

.composer-file-name {
    font-size: 12px;
    color: var(--chat-text-muted);
    margin-top: 6px;
    padding-left: 4px;
}

/* ---------- Responsive ---------- */
@media (max-width: 640px) {
    .thread-shell {
        height: calc(100vh - 48px);
        border-radius: 0;
    }

    .bubble {
        max-width: 85%;
    }
}
</style>

@php
$me = auth()->user();
$isStaff = in_array($me->role, ['admin', 'superadmin']);
$counterpart = $isStaff
? null
: ($chat->customer_id === $me->id ? ($chat->tukang ?? null) : ($chat->customer ?? null));
@endphp

<div class="thread-shell">

    <div class="thread-header">
        <a href="{{ route('chats.index') }}" class="thread-back">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12" />
                <polyline points="12 19 5 12 12 5" />
            </svg>
        </a>

        <div class="avatar avatar-sm">
            {{ strtoupper(substr($isStaff ? ($chat->customer->name ?? '?') : (optional($counterpart)->name ?? '?'), 0, 1)) }}
        </div>

        <div>
            <div class="thread-title">
                @if($isStaff)
                {{ $chat->customer->name ?? 'Customer' }} &harr; {{ $chat->tukang->name ?? 'Tukang' }}
                @else
                {{ optional($counterpart)->name ?? 'Pengguna' }}
                @endif
            </div>
            <div class="thread-subtitle">
                @if($isStaff)
                Mode monitoring (admin)
                @else
                {{ optional($counterpart)->role ?? '' }}
                @endif
            </div>
        </div>
    </div>

    {{-- Flash message (mis. gagal kirim pesan) sudah dirender global oleh layout --}}

    <div class="thread-messages" id="thread-messages">

        @if($meta['has_more'] ?? false)
        <div class="load-more-wrap">
            <a class="load-more-link"
                href="{{ route('chats.messages.index', ['chat' => $chat->id, 'before_id' => $messages->first()->id ?? null]) }}">
                Muat pesan lebih lama
            </a>
        </div>
        @endif

        @forelse($messages as $message)
        @php($mine = $message->sender_id === $me->id)
        <div class="bubble-row {{ $mine ? 'mine' : '' }}">
            <div class="bubble">
                @if($message->type === 'image' && $message->attachment)
                <img class="bubble-attachment" src="{{ asset($message->attachment) }}" alt="Gambar">
                @elseif($message->type === 'file' && $message->attachment)
                <a class="bubble-file-link" href="{{ asset($message->attachment) }}" target="_blank" rel="noopener">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z" />
                        <polyline points="13 2 13 9 20 9" />
                    </svg>
                    Lihat File
                </a>
                @endif

                @if($message->message)
                <div>{{ $message->message }}</div>
                @endif

                <div class="bubble-meta">
                    {{ \Illuminate\Support\Carbon::parse($message->created_at)->format('H:i') }}
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <h3>Belum ada pesan</h3>
            <p>Mulai percakapan dengan mengirim pesan di bawah ini.</p>
        </div>
        @endforelse

    </div>

    @unless($isStaff)
    <div class="thread-composer">
        <form class="composer-form" method="POST" action="{{ route('chats.messages.store', $chat->id) }}"
            enctype="multipart/form-data" id="composer-form">
            @csrf

            <label class="composer-attach" title="Lampirkan file">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path
                        d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                </svg>
                <input type="file" name="attachment" id="attachment-input" style="display:none;"
                    accept=".jpg,.jpeg,.png,.webp,.pdf">
            </label>

            <textarea name="message" rows="1" placeholder="Tulis pesan..." maxlength="1000"></textarea>

            <button type="submit" class="composer-send" title="Kirim">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="22" y1="2" x2="11" y2="13" />
                    <polygon points="22 2 15 22 11 13 2 9 22 2" />
                </svg>
            </button>
        </form>
        <div class="composer-file-name" id="composer-file-name"></div>
    </div>
    @endunless

</div>

@push('scripts')
<script>
// Auto-scroll ke pesan terbaru
const box = document.getElementById('thread-messages');
if (box) box.scrollTop = box.scrollHeight;

// Tampilkan nama file yang dipilih
const fileInput = document.getElementById('attachment-input');
const fileLabel = document.getElementById('composer-file-name');
if (fileInput && fileLabel) {
    fileInput.addEventListener('change', () => {
        fileLabel.textContent = fileInput.files.length ? fileInput.files[0].name : '';
    });
}

// Kirim dengan Enter, baris baru dengan Shift+Enter
const textarea = document.querySelector('.composer-form textarea');
const form = document.getElementById('composer-form');
if (textarea && form) {
    textarea.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            if (textarea.value.trim().length > 0) {
                form.submit();
            }
        }
    });
    // auto-resize textarea sampai max-height (diatur di CSS)
    textarea.addEventListener('input', () => {
        textarea.style.height = 'auto';
        textarea.style.height = textarea.scrollHeight + 'px';
    });
}
</script>
@endpush
@endsection