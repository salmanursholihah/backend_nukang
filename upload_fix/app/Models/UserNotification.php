<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class UserNotification extends Model
{
    use HasFactory;

    protected $table   = 'user_notifications';
    protected $guarded = [];

    protected $casts = [
        'is_read' => 'boolean',
        'data'    => 'array',
        'read_at' => 'datetime',
    ];

    // ── Relasi ────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function notifiable()
    {
        return $this->morphTo();
    }

    // ── Scope ─────────────────────────────────────────────────

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    // ── Helper statis ─────────────────────────────────────────

    public static function send(
        int    $userId,
        string $title,
        string $body,
        string $type,
        Model  $notifiable,
        array  $data = [],
    ): UserNotification {
        // 1. Simpan ke DB — data disimpan as-is (JSON via cast 'array')
        $notif = UserNotification::create([
            'user_id'         => $userId,
            'title'           => $title,
            'body'            => $body,
            'type'            => $type,
            'notifiable_id'   => $notifiable->getKey(),
            'notifiable_type' => get_class($notifiable),
            'data'            => $data,
            'is_read'         => false,
        ]);

        // 2. Kirim FCM jika user punya token
        $user = User::find($userId);
        if ($user && $user->fcm_token) {
            UserNotification::sendFcm(
                token: $user->fcm_token,
                title: $title,
                body: $body,
                type: $type,
                notifId: $notif->id,
                refId: $notifiable->getKey(),
                extra: $data,
            );
        }

        return $notif;
    }

    /**
     * Kirim FCM push notification.
     *
     * ✅ FIX KRITIS: Hapus array_map('strval', $extra) yang merusak semua data.
     *
     * FCM legacy API mensyaratkan semua nilai di 'data' payload berupa string,
     * TAPI untuk nilai kompleks (array nested seperti survey_services),
     * kita encode ke JSON string terlebih dahulu secara selektif.
     *
     * Flutter FcmService sudah handle decode JSON string ini.
     */
    private static function sendFcm(
        string $token,
        string $title,
        string $body,
        string $type,
        int    $notifId,
        mixed  $refId,
        array  $extra = [],
    ): void {
        // Semua nilai data dikonversi ke string di FcmV1Service (array → JSON).
        $result = \App\Services\FcmV1Service::send(
            token: $token,
            title: $title,
            body:  $body,
            data:  array_merge([
                'type'            => $type,
                'notification_id' => (string) $notifId,
                'notifiable_id'   => (string) $refId,
            ], $extra),
        );

        // Token sudah tidak valid (app di-uninstall / login ulang) → bersihkan agar tidak dicoba terus.
        if ($result === \App\Services\FcmV1Service::INVALID_TOKEN) {
            User::where('fcm_token', $token)->update(['fcm_token' => null]);
        }
    }
}
