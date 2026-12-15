<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SecurityEvent
 * 
 * @property int $id
 * @property int|null $user_id
 * @property string $event_type
 * @property string|null $email
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property array|null $location_data
 * @property array|null $metadata
 * @property Carbon|null $created_at
 * 
 * @property User|null $user
 *
 * @package App\Models
 */
class SecurityEvent extends Model
{
	protected $table = 'security_events';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'location_data' => 'json',
		'metadata' => 'json'
	];

	protected $fillable = [
		'user_id',
		'event_type',
		'email',
		'ip_address',
		'user_agent',
		'location_data',
		'metadata'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
