<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

class ApiUsageLog extends Model
{
    protected $fillable = [
        'user_id', 'api_key_id', 'endpoint', 'method', 'status_code',
        'success', 'response_time_ms', 'request_meta', 'error_message',
    ];

    protected function casts(): array
    {
        return [
            'success' => 'boolean',
            'request_meta' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function apiKey(): BelongsTo
    {
        return $this->belongsTo(ApiKey::class);
    }
}
