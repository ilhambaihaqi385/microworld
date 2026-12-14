<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserCollection extends Model
{
    protected $fillable = [
        'user_id',
        'microorganism_id',
        'is_completed',
        'scan_count',
        'first_scanned_at',
        'last_scanned_at',
    ];

    protected $casts = [
        'is_completed'     => 'boolean',
        'first_scanned_at' => 'datetime',
        'last_scanned_at'  => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function microorganism(): BelongsTo
    {
        return $this->belongsTo(Microorganism::class);
    }
}