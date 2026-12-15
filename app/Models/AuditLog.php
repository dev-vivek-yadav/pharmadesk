<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AuditLog
 * 
 * @property int $id
 * @property int|null $organization_id
 * @property int|null $store_id
 * @property int|null $performed_by
 * @property string $subject_type
 * @property int $subject_id
 * @property string $action
 * @property array|null $old_values
 * @property array|null $new_values
 * @property array|null $changed_fields
 * @property string|null $reason
 * @property string|null $request_id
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
class AuditLog extends Model
{
	protected $table = 'audit_logs';
	public $timestamps = false;

	protected $casts = [
		'organization_id' => 'int',
		'store_id' => 'int',
		'performed_by' => 'int',
		'subject_id' => 'int',
		'old_values' => 'json',
		'new_values' => 'json',
		'changed_fields' => 'json'
	];

	protected $fillable = [
		'organization_id',
		'store_id',
		'performed_by',
		'subject_type',
		'subject_id',
		'action',
		'old_values',
		'new_values',
		'changed_fields',
		'reason',
		'request_id',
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
		return $this->belongsTo(User::class, 'performed_by');
	}
}
