<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class OrganizationMember
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $user_id
 * @property string $status
 * @property int|null $invited_by
 * @property Carbon|null $joined_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Organization $organization
 * @property User|null $user
 * @property Collection|OrganizationUserRole[] $organization_user_roles
 * @property Collection|StoreMember[] $store_members
 *
 * @package App\Models
 */
class OrganizationMember extends Model
{
	protected $table = 'organization_members';

	protected $casts = [
		'organization_id' => 'int',
		'user_id' => 'int',
		'invited_by' => 'int',
		'joined_at' => 'datetime'
	];

	protected $fillable = [
		'organization_id',
		'user_id',
		'status',
		'invited_by',
		'joined_at'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'invited_by');
	}

	public function organization_user_roles()
	{
		return $this->hasMany(OrganizationUserRole::class);
	}

	public function store_members()
	{
		return $this->hasMany(StoreMember::class, 'organization_id', 'organization_id');
	}
}
