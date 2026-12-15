<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ActivityLog
 * 
 * @property int $id
 * @property int|null $organization_id
 * @property int|null $store_id
 * @property int|null $user_id
 * @property string $subject_type
 * @property int $subject_id
 * @property string $action
 * @property string|null $description
 * @property array|null $properties
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property Carbon|null $created_at
 * 
 * @property Organization|null $organization
 * @property Store|null $store
 * @property User|null $user
 *
 * @package App\Models
 */
class ActivityLog extends Model
{
	protected $table = 'activity_logs';
	public $timestamps = false;

	protected $casts = [
		'organization_id' => 'int',
		'store_id' => 'int',
		'user_id' => 'int',
		'subject_id' => 'int',
		'properties' => 'json'
	];

	protected $fillable = [
		'organization_id',
		'store_id',
		'user_id',
		'subject_type',
		'subject_id',
		'action',
		'description',
		'properties',
		'ip_address',
		'user_agent'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function store()
	{
		return $this->belongsTo(Store::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
