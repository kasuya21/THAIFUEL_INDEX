<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationLog extends Model
{
    use HasFactory;
    protected $fillable = [
        'subscription_id',
        'channel',
        'recipient',
        'message',
        'status',
        'retry_count',
        'last_retry_at',
    ];

    protected $casts = [
        'last_retry_at' => 'datetime',
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(NotificationSubscription::class);
    }
}
