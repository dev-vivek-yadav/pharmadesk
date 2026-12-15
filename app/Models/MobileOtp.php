<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $phone
 * @property string $otp_hash
 * @property Carbon $expires_at
 * @property int $attempts
 * @property Carbon $last_sent_at
 * @property Carbon|null $verified_at
 */
class MobileOtp extends Model
{
    protected $table = 'mobile_otps';

    protected $fillable = [
        'user_id',
        'phone',
        'otp_hash',
        'expires_at',
        'attempts',
        'last_sent_at',
        'verified_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_sent_at' => 'datetime',
        'verified_at' => 'datetime',
        'attempts' => 'integer',
    ];

    protected $hidden = [
        'otp_hash',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }
}
