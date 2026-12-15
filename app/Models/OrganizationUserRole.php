<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class OrganizationUserRole
 * 
 * @property int $id
 * @property int $organization_member_id
 * @property int $role_id
 * @property int|null $assigned_by
 * @property Carbon|null $assigned_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property OrganizationMember $organization_member
 * @property Role $role
 * @property User|null $user
 *
 * @package App\Models
 */
class OrganizationUserRole extends Model
{
	protected $table = 'organization_user_roles';

	protected $casts = [
		'organization_member_id' => 'int',
		'role_id' => 'int',
		'assigned_by' => 'int',
		'assigned_at' => 'datetime'
	];

	protected $fillable = [
		'organization_member_id',
		'role_id',
		'assigned_by',
		'assigned_at'
	];

	public function organization_member()
	{
		return $this->belongsTo(OrganizationMember::class);
	}

	public function role()
	{
		return $this->belongsTo(Role::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'assigned_by');
	}
}
