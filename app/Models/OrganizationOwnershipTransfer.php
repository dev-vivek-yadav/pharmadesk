<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class OrganizationOwnershipTransfer
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $previous_owner_id
 * @property int $new_owner_id
 * @property int $transferred_by
 * @property string|null $reason
 * @property Carbon $transferred_at
 * @property Carbon|null $created_at
 * 
 * @property Organization $organization
 * @property User $user
 *
 * @package App\Models
 */
class OrganizationOwnershipTransfer extends Model
{
	protected $table = 'organization_ownership_transfers';
	public $timestamps = false;

	protected $casts = [
		'organization_id' => 'int',
		'previous_owner_id' => 'int',
		'new_owner_id' => 'int',
		'transferred_by' => 'int',
		'transferred_at' => 'datetime'
	];

	protected $fillable = [
		'organization_id',
		'previous_owner_id',
		'new_owner_id',
		'transferred_by',
		'reason',
		'transferred_at'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'transferred_by');
	}
}
