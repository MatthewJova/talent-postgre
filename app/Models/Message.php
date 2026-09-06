<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'user_id',
        'body',
        'message_type',
        'attachment_path',
        'attachment_original_name',
        'attachment_size',
        'attachment_mime_type',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::created(function (Message $message) {
            $message->conversation->touch();
        });
    }

    public function isImage(): bool
    {
        return $this->message_type === 'image';
    }

    public function hasAttachment(): bool
    {
        return $this->attachment_path !== null;
    }
}
