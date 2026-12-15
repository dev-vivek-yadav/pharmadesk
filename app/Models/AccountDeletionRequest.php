<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AccountDeletionRequest
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $requested_by
 * @property string|null $reason
 * @property string $status
 * @property int|null $reviewed_by
 * @property Carbon|null $reviewed_at
 * @property Carbon|null $scheduled_deletion_at
 * @property Carbon|null $completed_at
 * @property string|null $rejection_reason
 * @property array|null $metadata
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Organization $organization
 * @property User|null $user
 *
 * @package App\Models
 */
class AccountDeletionRequest extends Model
{
	protected $table = 'account_deletion_requests';

	protected $casts = [
		'organization_id' => 'int',
		'requested_by' => 'int',
		'reviewed_by' => 'int',
		'reviewed_at' => 'datetime',
		'scheduled_deletion_at' => 'datetime',
		'completed_at' => 'datetime',
		'metadata' => 'json'
	];

	protected $fillable = [
		'organization_id',
		'requested_by',
		'reason',
		'status',
		'reviewed_by',
		'reviewed_at',
		'scheduled_deletion_at',
		'completed_at',
		'rejection_reason',
		'metadata'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'reviewed_by');
	}
}
