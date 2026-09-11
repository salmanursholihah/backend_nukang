<?php

namespace App\Http\Controllers\Web\shared;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Message;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Web\shared\ChatController
 *
 * Daftar "chat room" (model Chat, biasanya terikat ke Order atau
 * SurveyRequest) yang dipakai oleh SEMUA role: customer, tukang,
 * admin, dan superadmin.
 *
 * - customer  -> hanya melihat chat miliknya (customer_id = user login)
 * - tukang    -> hanya melihat chat miliknya (tukang_id = user login)
 * - admin/superadmin -> melihat seluruh chat (mode monitoring/support),
 *   dengan opsi pencarian berdasarkan nama customer/tukang.
 *
 * Detail pesan per-chat ditangani oleh Web\shared\MessageController
 * (route: chats.messages.index/store/read).
 */
class ChatController extends Controller
{
    private const STAFF_ROLES = ['admin', 'superadmin'];

    // =========================================================
    // INDEX - Daftar chat (inbox) milik user yang login
    // GET /chats
    // =========================================================
    public function index(Request $request): View
    {
        $me      = $request->user();
        $isStaff = in_array($me->role, self::STAFF_ROLES);

        $query = Chat::with([
            'customer:id,name,avatar,role',
            'tukang:id,name,avatar,role',
            'latestMessage',
        ]);

        if ($me->role === 'customer') {
            $query->where('customer_id', $me->id);
        } elseif ($me->role === 'tukang') {
            $query->where('tukang_id', $me->id);
        } elseif ($isStaff) {
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->whereHas('customer', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                      ->orWhereHas('tukang', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            }
        } else {
            abort(403, 'Role tidak dikenali untuk mengakses chat.');
        }

        // Urutkan berdasarkan pesan terakhir (chat paling aktif di atas)
        $chats = $query
            ->orderByDesc(function ($q) {
                $q->select('created_at')
                    ->from('messages')
                    ->whereColumn('chat_id', 'chats.id')
                    ->latest()
                    ->limit(1);
            })
            ->orderByDesc('updated_at')
            ->paginate($request->get('per_page', 15))
            ->withQueryString();

        $chatIds      = $chats->getCollection()->pluck('id');
        $unreadByChat = Message::whereIn('chat_id', $chatIds)
            ->where('sender_id', '!=', $me->id)
            ->where('is_read', false)
            ->selectRaw('chat_id, count(*) as total')
            ->groupBy('chat_id')
            ->pluck('total', 'chat_id');

        $chats->getCollection()->transform(function (Chat $chat) use ($me, $isStaff, $unreadByChat) {
            $chat->unread_count = $unreadByChat[$chat->id] ?? 0;
            $chat->counterpart  = $this->resolveCounterpart($chat, $me, $isStaff);

            return $chat;
        });

        return view('shared.chats.index', [
            'chats'       => $chats,
            'me'          => $me,
            'isStaff'     => $isStaff,
            'search'      => $request->search,
            'unreadTotal' => $this->unreadTotalFor($me),
        ]);
    }

    // =========================================================
    // SHOW - Buka satu chat, redirect ke daftar pesan
    // GET /chats/{chat}
    // =========================================================
    public function show(Request $request, Chat $chat): RedirectResponse
    {
        $this->authorizeChat($request->user(), $chat);

        return redirect()->route('chats.messages.index', $chat->id);
    }

    // =========================================================
    // OPEN - Buka/buat chat dari sebuah Order, lalu redirect ke chat-nya
    // GET /tukang/chat/{order}  (atau route serupa untuk customer)
    // =========================================================
    public function open(Order $order): RedirectResponse
    {
        $customerId = $order->customer_id;
        $tukangId   = $order->tukang_id ?? $order->partner_id; // adjust to your actual FK name

        // PENTING: unique key di tabel `chats` adalah (customer_id, tukang_id) SAJA,
        // tanpa order_id. Artinya satu chat dipakai bersama untuk semua order antara
        // pasangan customer-tukang yang sama. Kalau order_id ikut dijadikan kriteria
        // pencarian di sini, firstOrCreate akan mengira belum ada chat (karena
        // order_id beda) lalu mencoba insert baru — dan itu bentrok dengan unique
        // constraint (customer_id, tukang_id) yang sudah terisi dari order lain.
        $chat = Chat::firstOrCreate(
            [
                'customer_id' => $customerId,
                'tukang_id'   => $tukangId,
            ],
            [
                'order_id' => $order->id,
                // default columns lain kalau ada, mis. 'status' => 'open'
            ]
        );

        return redirect()->route('chats.show', $chat->id);
    }

    // =========================================================
    // UNREAD COUNT - Badge jumlah pesan belum dibaca
    // GET /chats/unread-count
    // =========================================================
    public function unreadCount(Request $request): View
    {
        $me = $request->user();

        return view('shared.chats.partials.unread-count', [
            'total' => $this->unreadTotalFor($me),
        ]);
    }

    // =========================================================
    // HELPERS
    // =========================================================

    private function authorizeChat($user, Chat $chat): void
    {
        $isParty = $chat->customer_id === $user->id || $chat->tukang_id === $user->id;
        $isStaff = in_array($user->role, self::STAFF_ROLES);

        abort_unless($isParty || $isStaff, 404, 'Chat tidak ditemukan.');
    }

    private function unreadTotalFor($user): int
    {
        $chatIds = $this->chatIdsFor($user);

        if ($chatIds->isEmpty()) {
            return 0;
        }

        return Message::whereIn('chat_id', $chatIds)
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->count();
    }

    private function chatIdsFor($user): Collection
    {
        if (in_array($user->role, self::STAFF_ROLES)) {
            return Chat::pluck('id');
        }

        return Chat::where('customer_id', $user->id)
            ->orWhere('tukang_id', $user->id)
            ->pluck('id');
    }

    private function resolveCounterpart(Chat $chat, $me, bool $isStaff): ?object
    {
        if ($isStaff) {
            return null;
        }

        return $chat->customer_id === $me->id ? $chat->tukang : $chat->customer;
    }
}