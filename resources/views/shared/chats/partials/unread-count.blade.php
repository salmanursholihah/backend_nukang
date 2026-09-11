{{-- Partial badge unread chat. Bisa di-include langsung:
     @include('chats.partials.unread-count', ['total' => $globalChatUnread])
     atau di-fetch via AJAX ke route('chats.unread-count') untuk polling berkala. --}}
@if($total > 0)
<span class="icon-badge">{{ $total > 99 ? '99+' : $total }}</span>
@endif
