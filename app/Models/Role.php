<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Role
 * 
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $scope
 * @property string|null $description
 * @property bool $is_system
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|User[] $users
 * @property Collection|Permission[] $permissions
 *
 * @package App\Models
 */
class Role extends Model
{
	protected $table = 'roles';

	protected $casts = [
		'is_system' => 'bool'
	];

	protected $fillable = [
		'name',
		'slug',
		'scope',
		'description',
		'is_system'
	];

	public function users()
	{
		return $this->belongsToMany(User::class, 'store_user_roles', 'role_id', 'assigned_by')
					->withPivot('id', 'store_member_id', 'assigned_at')
					->withTimestamps();
	}

	public function permissions()
	{
		return $this->belongsToMany(Permission::class, 'role_permissions')
					->withPivot('id');
	}
}
