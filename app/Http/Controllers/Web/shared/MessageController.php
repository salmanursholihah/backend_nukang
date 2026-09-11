<?php

namespace App\Http\Controllers\Web\shared;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Message;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class MessageController extends Controller
{
    use ImageUploadTrait;

    // GET /chats/{chat}/messages
    public function index(Request $request, Chat $chat): View
    {
        $userId = $request->user()->id;

        abort_unless($chat->customer_id === $userId || $chat->tukang_id === $userId, 404, 'Chat tidak ditemukan.');

        $query = Message::where('chat_id', $chat->id);

        if ($request->filled('before_id')) {
            $query->where('id', '<', $request->before_id);
        }

        $messages = $query->latest()->paginate($request->get('per_page', 20))->withQueryString();

        Message::where('chat_id', $chat->id)
            ->where('sender_id', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('shared.chats.messages.index', [
            'chat'     => $chat,
            'messages' => $messages->getCollection()->reverse()->values(),
            'meta'     => [
                'total'        => $messages->total(),
                'current_page' => $messages->currentPage(),
                'last_page'    => $messages->lastPage(),
                'has_more'     => $messages->hasMorePages(),
            ],
        ]);
    }

    // POST /chats/{chat}/messages
    public function store(Request $request, Chat $chat): RedirectResponse
    {
        $userId = $request->user()->id;

        abort_unless($chat->customer_id === $userId || $chat->tukang_id === $userId, 404, 'Chat tidak ditemukan.');

        $request->validate([
            'message'    => 'nullable|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'type'       => 'sometimes|in:text,image,file',
        ]);

        if (! $request->filled('message') && ! $request->hasFile('attachment')) {
            return back()->with('error', 'Pesan atau attachment harus diisi.');
        }

        $attachmentPath = null;
        $messageType    = $request->input('type', 'text');

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $mime = $file->getMimeType();

            if (str_starts_with($mime, 'image/')) {
                $attachmentPath = $this->uploadImage($file, 'chats');
                $messageType    = 'image';
            } else {
                $directory = public_path('images/chats/files');
                if (! File::exists($directory)) {
                    File::makeDirectory($directory, 0755, true);
                }
                $filename       = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move($directory, $filename);
                $attachmentPath = "images/chats/files/{$filename}";
                $messageType    = 'file';
            }
        }

        $message = Message::create([
            'chat_id'    => $chat->id,
            'sender_id'  => $userId,
            'message'    => $request->input('message'),
            'attachment' => $attachmentPath,
            'type'       => $messageType,
            'is_read'    => false,
        ]);

        // Broadcast dibungkus try/catch supaya kirim pesan tetap sukses
        // walaupun broadcasting (Pusher/Reverb dsb) belum/gagal dikonfigurasi.
        try {
            broadcast(new MessageSent($message))->toOthers();
        } catch (\Throwable $e) {
            Log::warning('Gagal broadcast MessageSent: ' . $e->getMessage());
        }

        $chat->update(['last_message_at' => now()]);

        return back()->with('success', 'Pesan berhasil dikirim.');
    }

    // PUT /chats/{chat}/messages/read
    public function markRead(Request $request, Chat $chat): RedirectResponse
    {
        $userId = $request->user()->id;

        abort_unless($chat->customer_id === $userId || $chat->tukang_id === $userId, 404, 'Chat tidak ditemukan.');

        Message::where('chat_id', $chat->id)
            ->where('sender_id', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'Pesan berhasil ditandai sudah dibaca.');
    }
}