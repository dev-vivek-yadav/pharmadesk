<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SystemHealthLog
 * 
 * @property int $id
 * @property string $service_name
 * @property string|null $component
 * @property string $status
 * @property int|null $response_time_ms
 * @property string|null $error_message
 * @property array|null $metadata
 * @property Carbon $checked_at
 *
 * @package App\Models
 */
class SystemHealthLog extends Model
{
	protected $table = 'system_health_logs';
	public $timestamps = false;

	protected $casts = [
		'response_time_ms' => 'int',
		'metadata' => 'json',
		'checked_at' => 'datetime'
	];

	protected $fillable = [
		'service_name',
		'component',
		'status',
		'response_time_ms',
		'error_message',
		'metadata',
		'checked_at'
	];
}
