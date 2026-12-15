<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PlatformUserRole
 * 
 * @property int $id
 * @property int $user_id
 * @property int $role_id
 * @property int|null $assigned_by
 * @property Carbon|null $assigned_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User|null $user
 * @property Role $role
 *
 * @package App\Models
 */
class PlatformUserRole extends Model
{
	protected $table = 'platform_user_roles';

	protected $casts = [
		'user_id' => 'int',
		'role_id' => 'int',
		'assigned_by' => 'int',
		'assigned_at' => 'datetime'
	];

	protected $fillable = [
		'user_id',
		'role_id',
		'assigned_by',
		'assigned_at'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'assigned_by');
	}

	public function role()
	{
		return $this->belongsTo(Role::class);
	}
}
