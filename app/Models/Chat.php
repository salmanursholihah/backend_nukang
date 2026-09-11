<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Chat
 *
 * Ruang percakapan antara customer <-> tukang, biasanya terikat ke
 * Order atau SurveyRequest.
 *
 * PENTING: sesuaikan $fillable dan nama kolom foreign key
 * (customer_id, tukang_id, order_id, survey_request_id, last_message_at)
 * dengan migration tabel `chats` yang sebenarnya ada di project kamu.
 */
class Chat extends Model
{
    use HasFactory;

    protected $guarded = [
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function tukang()
    {
        return $this->belongsTo(User::class, 'tukang_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Pesan terakhir di chat ini, diurutkan berdasarkan created_at
     * (bukan default latestOfMany() yang pakai primary key).
     */
    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany('created_at');
    }
}