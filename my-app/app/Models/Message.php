<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'project_id',
        'thread_id',
        'parent_message_id',
        'subject',
        'content',
        'recipients',
        'send_email',
        'is_thread_starter',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'send_email' => 'boolean',
        'is_thread_starter' => 'boolean',
        'recipients' => 'array',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function parentMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'parent_message_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Message::class, 'parent_message_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(MessageFile::class);
    }

    public function threadMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'thread_id');
    }

    public function getRelativeTime()
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }

    public function getRecipientsUsers()
    {
        if (!$this->recipients) {
            return collect();
        }
        
        return User::whereIn('id', $this->recipients)->get();
    }

    public function isReply(): bool
    {
        return !is_null($this->parent_message_id);
    }

    public function isThreadStarter(): bool
    {
        return $this->is_thread_starter;
    }
}
