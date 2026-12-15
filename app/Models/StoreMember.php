<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class StoreMember
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $store_id
 * @property int $user_id
 * @property string $status
 * @property int|null $assigned_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Store $store
 * @property OrganizationMember $organization_member
 * @property User|null $user
 * @property Collection|StoreUserRole[] $store_user_roles
 *
 * @package App\Models
 */
class StoreMember extends Model
{
	protected $table = 'store_members';

	protected $casts = [
		'organization_id' => 'int',
		'store_id' => 'int',
		'user_id' => 'int',
		'assigned_by' => 'int'
	];

	protected $fillable = [
		'organization_id',
		'store_id',
		'user_id',
		'status',
		'assigned_by'
	];

	public function store()
	{
		return $this->belongsTo(Store::class)
					->where('stores.id', '=', 'store_members.store_id')
					->where('stores.organization_id', '=', 'store_members.organization_id');
	}

	public function organization_member()
	{
		return $this->belongsTo(OrganizationMember::class, 'organization_id', 'organization_id')
					->where('organization_members.organization_id', '=', 'store_members.organization_id')
					->where('organization_members.user_id', '=', 'store_members.user_id');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'assigned_by');
	}

	public function store_user_roles()
	{
		return $this->hasMany(StoreUserRole::class);
	}
}
