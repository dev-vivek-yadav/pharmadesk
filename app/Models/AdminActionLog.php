<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminActionLog
 * 
 * @property int $id
 * @property int $admin_user_id
 * @property string $action
 * @property string|null $target_type
 * @property int|null $target_id
 * @property string|null $reason
 * @property array|null $metadata
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property Carbon|null $created_at
 * 
 * @property User $user
 *
 * @package App\Models
 */
class AdminActionLog extends Model
{
	protected $table = 'admin_action_logs';
	public $timestamps = false;

	protected $casts = [
		'admin_user_id' => 'int',
		'target_id' => 'int',
		'metadata' => 'json'
	];

	protected $fillable = [
		'admin_user_id',
		'action',
		'target_type',
		'target_id',
		'reason',
		'metadata',
		'ip_address',
		'user_agent'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'admin_user_id');
	}
}
