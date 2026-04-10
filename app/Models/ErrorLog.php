<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErrorLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'error_type',
        'message',
        'stack_trace',
        'context',
        'severity',
        'resolved_at',
        'created_at',
    ];

    protected $casts = [
        'context' => 'json',
        'created_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];
}
