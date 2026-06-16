<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['sender_id', 'recipient_id'])]
class Inbox extends Model
{
    use HasFactory;

    protected $with = ['sender', 'recipient'];

    protected $appends = ['contact', 'timestamp', 'is_auth_user_original_sender'];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id', 'id');
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id', 'id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function getTimestampAttribute()
    {
        $result = $this->created_at->copy()->diffForHumans();

        return $result;
    }

    public function scopeParticipant($query, $id)
    {
        $query->where('recipient_id', $id)->orWhere('sender_id', $id);
    }

    public function scopeParticipants($query, $userId, $recipientId)
    {
        $query->where(function ($query) use ($userId, $recipientId) {
            $query->where('recipient_id', $userId)->where('sender_id', $recipientId);
        })->orWhere(function ($query) use ($userId, $recipientId) {
            $query->where('recipient_id', $recipientId)->where('sender_id', $userId);
        });
    }

    public function getIsAuthUserOriginalSenderAttribute()
    {
        return $this->sender_id === auth()->user()?->id;
    }

    public function getContactAttribute()
    {
        if ($this->sender_id === auth()->user()?->id) {
            $this->load(['recipient']);

            return $this->recipient;
        }

        $this->load(['sender']);

        return $this->sender;
    }

    public function isParticipant($userId)
    {
        return in_array($userId, [$this->sender_id, $this->recipient_id]);
    }
}
