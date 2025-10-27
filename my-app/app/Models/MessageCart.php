<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageCart extends Model
{
    protected $table = 'message_cart';
    
    protected $fillable = [
        'user_id',
        'subject',
        'content',
        'recipients',
        'send_email',
        'files',
    ];

    protected $casts = [
        'recipients' => 'array',
        'send_email' => 'boolean',
        'files' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getRecipientsUsers()
    {
        if (!$this->recipients) {
            return collect();
        }
        
        return User::whereIn('id', $this->recipients)->get();
    }

    public function getFilesCountAttribute()
    {
        return $this->files ? count($this->files) : 0;
    }
}
