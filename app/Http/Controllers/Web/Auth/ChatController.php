<?php

namespace App\Http\Controllers\Web;

use App\Events\ChatMessageDeleted as ChatMessageDeletedEvent;
use App\Events\ChatMessageRead as ChatMessageReadEvent;
use App\Events\NewChatMessage;
use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\ChatMessageAttachment;
use App\Models\ChatMessageRead;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ChatController extends Controller
{
    // GET /chat — inbox
    public function conversations(Request $request): View
    {
        $me = $request->user();

        $conversations = ChatConversation::with([
            'userOne:id,name,avatar,role',
            'userTwo:id,name,avatar,role',
            'lastMessage.attachments',
            'lastMessage.reads',
        ])
            ->where(function ($q) use ($me) {
                $q->where('user_one_id', $me->id)->orWhere('user_two_id', $me->id);
            })
            ->orderByDesc(function ($q) {
                $q->select('created_at')
                    ->from('chat_messages')
                    ->whereColumn('conversation_id', 'chat_conversations.id')
                    ->latest()
                    ->limit(1);
            })
            ->paginate(20);

        return view('chat.conversations.index', [
            'conversations' => $conversations,
            'me'            => $me,
        ]);
    }

    // POST /chat/conversations — mulai / buka percakapan
    public function openConversation(Request $request): RedirectResponse
    {
        $me = $request->user();

        $request->validate([
            'target_user_id' => 'required|integer|exists:users,id',
        ]);

        $targetId = (int) $request->target_user_id;

        if ($targetId === $me->id) {
            return back()->with('error', 'Tidak bisa chat dengan diri sendiri.');
        }

        $target = User::find($targetId);
        abort_unless($target, 404, 'User tidak ditemukan.');

        $allowedPairs = [
            ['customer', 'tukang'], ['tukang', 'customer'],
            ['admin', 'customer'], ['customer', 'admin'],
            ['admin', 'tukang'], ['tukang', 'admin'],
        ];

        if (!in_array([$me->role, $target->role], $allowedPairs)) {
            return back()->with('error', 'Tidak bisa memulai percakapan dengan user ini.');
        }

        $conversation = ChatConversation::getOrCreate($me->id, $targetId);

        return redirect()->route('chat.messages.index', $conversation->id);
    }

    // GET /chat/conversations/{id}/messages
    public function messages(Request $request, int $conversationId): View
    {
        $me   = $request->user();
        $conv = $this->findConversation($conversationId, $me->id);

        abort_unless($conv, 404, 'Conversation tidak ditemukan.');

        $this->markAllAsRead($conv, $me->id);

        $messages = ChatMessage::with([
            'sender:id,name,avatar',
            'attachments',
            'reads',
            'replyTo.sender:id,name',
            'replyTo.attachments',
        ])
            ->where('conversation_id', $conversationId)
            ->whereNull('deleted_for_everyone_at')
            ->latest()
            ->paginate(30);

        return view('chat.messages.index', [
            'conversation' => $conv,
            'messages'     => $messages->getCollection()->reverse()->values(),
            'meta'         => [
                'current_page' => $messages->currentPage(),
                'last_page'    => $messages->lastPage(),
                'total'        => $messages->total(),
            ],
        ]);
    }

    // POST /chat/conversations/{id}/messages
    public function sendMessage(Request $request, int $conversationId): RedirectResponse
    {
        $me   = $request->user();
        $conv = $this->findConversation($conversationId, $me->id);

        abort_unless($conv, 404, 'Conversation tidak ditemukan.');

        $request->validate([
            'body'        => 'nullable|string|max:5000',
            'reply_to_id' => 'nullable|integer|exists:chat_messages,id',
            'files'       => 'nullable|array|max:10',
            'files.*'     => 'file|max:102400|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi,mkv,3gp',
        ]);

        if (empty($request->body) && !$request->hasFile('files')) {
            return back()->with('error', 'Pesan tidak boleh kosong.');
        }

        $type = 'text';
        if ($request->hasFile('files')) {
            $mime = $request->file('files')[0]->getMimeType();
            $type = str_starts_with($mime, 'video/') ? 'video' : 'image';
        }

        DB::beginTransaction();
        try {
            $message = ChatMessage::create([
                'conversation_id' => $conversationId,
                'sender_id'       => $me->id,
                'type'            => $type,
                'body'            => $request->body,
                'reply_to_id'     => $request->reply_to_id,
            ]);

            if ($request->hasFile('files')) {
                $this->handleFileUploads($request->file('files'), $message);
            }

            $conv->update(['last_message_id' => $message->id]);

            DB::commit();

            $message->load(['sender:id,name,avatar', 'attachments', 'replyTo.sender:id,name']);
            broadcast(new NewChatMessage($message));

            return back()->with('success', 'Pesan terkirim.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengirim pesan: ' . $e->getMessage());
        }
    }

    // PUT /chat/messages/{id}
    public function editMessage(Request $request, int $messageId): RedirectResponse
    {
        $me  = $request->user();
        $msg = ChatMessage::find($messageId);

        abort_unless($msg && $msg->sender_id === $me->id, 404, 'Pesan tidak ditemukan.');

        if ($msg->isDeletedForEveryone()) {
            return back()->with('error', 'Pesan sudah dihapus.');
        }
        if ($msg->created_at->diffInMinutes(now()) > 15) {
            return back()->with('error', 'Tidak bisa mengedit pesan lebih dari 15 menit yang lalu.');
        }
        if ($msg->type !== 'text') {
            return back()->with('error', 'Hanya pesan teks yang bisa diedit.');
        }

        $request->validate(['body' => 'required|string|max:5000']);

        $msg->update(['body' => $request->body, 'edited_at' => now()]);

        return back()->with('success', 'Pesan berhasil diedit.');
    }

    // DELETE /chat/messages/{id}
    public function deleteMessage(Request $request, int $messageId): RedirectResponse
    {
        $me  = $request->user();
        $msg = ChatMessage::find($messageId);

        abort_unless($msg && $msg->sender_id === $me->id, 404, 'Pesan tidak ditemukan.');

        $forEveryone = (bool) $request->input('delete_for_everyone', false);

        if ($forEveryone) {
            if ($msg->created_at->diffInHours(now()) > 1) {
                return back()->with('error', 'Batas waktu hapus untuk semua sudah lewat (1 jam).');
            }
            $msg->update(['deleted_for_everyone_at' => now()]);
            broadcast(new ChatMessageDeletedEvent(
                conversationId: $msg->conversation_id,
                messageId: $msg->id,
            ));
            return back()->with('success', 'Pesan dihapus untuk semua.');
        }

        $msg->update(['deleted_at_sender' => now()]);
        return back()->with('success', 'Pesan dihapus dari chat Anda.');
    }

    // POST /chat/conversations/{id}/read
    public function markAsRead(Request $request, int $conversationId): RedirectResponse
    {
        $me   = $request->user();
        $conv = $this->findConversation($conversationId, $me->id);

        abort_unless($conv, 404, 'Conversation tidak ditemukan.');

        $count = $this->markAllAsRead($conv, $me->id);

        return back()->with('success', "{$count} pesan ditandai sudah dibaca.");
    }

    // GET /chat/users
    public function listUsers(Request $request): View
    {
        $me     = $request->user();
        $search = $request->query('search');

        $query = User::where('id', '!=', $me->id)->where('is_active', true);

        if ($me->role === 'customer') {
            $query->where('role', 'tukang');
        } elseif ($me->role === 'tukang') {
            $query->where('role', 'customer');
        }

        $users = $query->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->select('id', 'name', 'avatar', 'role')
            ->orderBy('name')
            ->get();

        return view('chat.users.index', [
            'users'  => $users,
            'search' => $search,
        ]);
    }

    // =========================================================
    // PRIVATE HELPERS
    // =========================================================

    private function findConversation(int $conversationId, int $userId): ?ChatConversation
    {
        return ChatConversation::where('id', $conversationId)
            ->where(function ($q) use ($userId) {
                $q->where('user_one_id', $userId)->orWhere('user_two_id', $userId);
            })
            ->first();
    }

    private function markAllAsRead(ChatConversation $conv, int $userId): int
    {
        $unreadMessages = ChatMessage::where('conversation_id', $conv->id)
            ->where('sender_id', '!=', $userId)
            ->whereNull('deleted_for_everyone_at')
            ->whereDoesntHave('reads', fn($q) => $q->where('user_id', $userId))
            ->get();

        if ($unreadMessages->isEmpty()) return 0;

        $now = now()->toDateTimeString();
        $inserts = $unreadMessages->map(fn($msg) => [
            'message_id' => $msg->id,
            'user_id'    => $userId,
            'read_at'    => $now,
        ])->toArray();

        ChatMessageRead::insertOrIgnore($inserts);

        foreach ($unreadMessages as $msg) {
            broadcast(new ChatMessageReadEvent(
                conversationId: $conv->id,
                messageId: $msg->id,
                readerId: $userId,
            ));
        }

        return count($inserts);
    }

    private function handleFileUploads(array $files, ChatMessage $message): void
    {
        foreach ($files as $index => $file) {
            $mime    = $file->getMimeType();
            $isVideo = str_starts_with($mime, 'video/');
            $folder  = $isVideo ? 'chat/videos' : 'chat/images';
            $path    = $file->store($folder, 'public');
            $url     = Storage::url($path);

            ChatMessageAttachment::create([
                'message_id'    => $message->id,
                'type'          => $isVideo ? 'video' : 'image',
                'file_path'     => $path,
                'file_url'      => $url,
                'original_name' => $file->getClientOriginalName(),
                'file_size'     => $file->getSize(),
                'mime_type'     => $mime,
                'thumbnail_url' => null,
                'sort_order'    => $index,
            ]);
        }
    }
}
