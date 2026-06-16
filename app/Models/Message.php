<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['inbox_id', 'sender_id', 'content'])]
class Message extends Model
{
    use HasFactory;

    protected $appends = ['excerpt', 'timestamp'];

    public function inbox()
    {
        return $this->belongsTo(Inbox::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id', 'id');
    }

    public function getExcerptAttribute()
    {
        $result = substr($this->content, 0, 80);
        $result = trim($result);

        return $result;
    }

    public function getTimestampAttribute()
    {
        $result = $this->created_at->copy()->diffForHumans();

        return $result;
    }
}
