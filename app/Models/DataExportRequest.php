<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DataExportRequest
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $requested_by
 * @property string $export_type
 * @property array|null $filters
 * @property string $status
 * @property string|null $storage_disk
 * @property string|null $storage_path
 * @property string|null $file_checksum
 * @property int|null $file_size
 * @property Carbon|null $requested_at
 * @property Carbon|null $completed_at
 * @property Carbon|null $expires_at
 * @property string|null $error_message
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Organization $organization
 * @property User $user
 *
 * @package App\Models
 */
class DataExportRequest extends Model
{
	protected $table = 'data_export_requests';

	protected $casts = [
		'organization_id' => 'int',
		'requested_by' => 'int',
		'filters' => 'json',
		'file_size' => 'int',
		'requested_at' => 'datetime',
		'completed_at' => 'datetime',
		'expires_at' => 'datetime'
	];

	protected $fillable = [
		'organization_id',
		'requested_by',
		'export_type',
		'filters',
		'status',
		'storage_disk',
		'storage_path',
		'file_checksum',
		'file_size',
		'requested_at',
		'completed_at',
		'expires_at',
		'error_message'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'requested_by');
	}
}
