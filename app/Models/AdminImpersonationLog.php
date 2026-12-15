<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminImpersonationLog
 * 
 * @property int $id
 * @property int $admin_user_id
 * @property int $target_user_id
 * @property int|null $organization_id
 * @property string $reason
 * @property string $status
 * @property Carbon $started_at
 * @property Carbon|null $ended_at
 * @property Carbon|null $expires_at
 * @property string|null $start_ip_address
 * @property string|null $end_ip_address
 * @property array|null $metadata
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User $user
 * @property Organization|null $organization
 *
 * @package App\Models
 */
class AdminImpersonationLog extends Model
{
	protected $table = 'admin_impersonation_logs';

	protected $casts = [
		'admin_user_id' => 'int',
		'target_user_id' => 'int',
		'organization_id' => 'int',
		'started_at' => 'datetime',
		'ended_at' => 'datetime',
		'expires_at' => 'datetime',
		'metadata' => 'json'
	];

	protected $fillable = [
		'admin_user_id',
		'target_user_id',
		'organization_id',
		'reason',
		'status',
		'started_at',
		'ended_at',
		'expires_at',
		'start_ip_address',
		'end_ip_address',
		'metadata'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'target_user_id');
	}

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}
}
