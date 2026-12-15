<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UserSession
 * 
 * @property int $id
 * @property int $user_id
 * @property string $session_identifier_hash
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property Carbon|null $last_activity_at
 * @property Carbon|null $expires_at
 * @property Carbon|null $revoked_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User $user
 *
 * @package App\Models
 */
class UserSession extends Model
{
	protected $table = 'user_sessions';

	protected $casts = [
		'user_id' => 'int',
		'last_activity_at' => 'datetime',
		'expires_at' => 'datetime',
		'revoked_at' => 'datetime'
	];

	protected $fillable = [
		'user_id',
		'session_identifier_hash',
		'ip_address',
		'user_agent',
		'last_activity_at',
		'expires_at',
		'revoked_at'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
