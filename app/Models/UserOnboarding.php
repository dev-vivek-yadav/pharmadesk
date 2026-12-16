<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserOnboarding extends Model
{
    protected $table = 'user_onboardings';

    protected $fillable = [
        'user_id',
        'current_step',
        'business_type',
        'data',
        'completed_at',
    ];

    protected $casts = [
        'current_step' => 'integer',
        'data' => 'array',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
