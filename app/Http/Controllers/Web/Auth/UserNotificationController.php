<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Models\SurveyRequest;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UserNotificationController extends Controller
{
    // GET /notifications
    public function index(Request $request): View
    {
        $userId = auth()->id();

        $notifications = UserNotification::where('user_id', $userId)
            ->latest()
            ->paginate($request->get('per_page', 15))
            ->withQueryString();

        return view('notifications.index', [
            'notifications' => $notifications,
            'unread_count'  => UserNotification::where('user_id', $userId)->where('is_read', false)->count(),
        ]);
    }

    // GET /notifications/unread-count (badge partial)
    public function unreadCount(): View
    {
        $count = UserNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return view('notifications.partials.badge', [
            'count' => $count,
        ]);
    }

    // PUT /notifications/{id}/read
    public function markRead(int $id): RedirectResponse
    {
        $notif = UserNotification::where('user_id', auth()->id())->findOrFail($id);

        $notif->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        // Redirect to the related object if it's a survey approval/pricing notification
        if (in_array($notif->type, ['survey_approved', 'survey_priced', 'survey']) && $notif->notifiable_id) {
            $survey = SurveyRequest::find($notif->notifiable_id);
            if ($survey) {
                $routeName = auth()->user()->role === 'tukang' ? 'tukang.surveys.show' : 'customer.surveys.show';
                return redirect()->route($routeName, $survey->id);
            }
        }

        return back()->with('success', 'Notifikasi ditandai dibaca.');
    }

    // PUT /notifications/read-all
    public function markAllRead(): RedirectResponse
    {
        UserNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai dibaca.');
    }

    // DELETE /notifications/{id}
    public function delete(int $id): RedirectResponse
    {
        UserNotification::where('user_id', auth()->id())->findOrFail($id)->delete();

        return back()->with('success', 'Notifikasi dihapus.');
    }
}