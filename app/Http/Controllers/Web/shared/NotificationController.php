<?php

namespace App\Http\Controllers\Web\shared;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    // GET /notifications
    public function index(Request $request): View
    {
        $query = Notification::where('user_id', $request->user()->id);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('is_read')) {
            $query->where('is_read', (bool) $request->is_read);
        }

        $notifications = $query->latest()->paginate($request->get('per_page', 15))->withQueryString();

        return view('shared.notifications.index', [
            'notifications' => $notifications,
            'unread_count'  => Notification::where('user_id', $request->user()->id)
                ->where('is_read', false)->count(),
        ]);
    }

    // GET /notifications/unread-count (used for header badge, still returns view/partial)
    public function unreadCount(Request $request): View
    {
        $counts = Notification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->selectRaw('type, count(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type')
            ->toArray();

        return view('notifications.partials.unread-count', [
            'total'   => array_sum($counts),
            'by_type' => [
                'order'   => $counts['order']   ?? 0,
                'payment' => $counts['payment'] ?? 0,
                'chat'    => $counts['chat']    ?? 0,
                'survey'  => $counts['survey']  ?? 0,
                'earning' => $counts['earning'] ?? 0,
                'system'  => $counts['system']  ?? 0,
            ],
        ]);
    }

    // PUT /notifications/{id}/read
    public function markRead(Request $request, int $id): RedirectResponse
    {
        $notification = Notification::where('user_id', $request->user()->id)->find($id);

        if (! $notification) {
            return back()->with('error', 'Notifikasi tidak ditemukan.');
        }

        $notification->markAsRead();

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    // PUT /notifications/read-all
    public function markAllRead(Request $request): RedirectResponse
    {
        Notification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}