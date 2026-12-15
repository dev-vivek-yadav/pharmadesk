<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AiRunAttempt
 * 
 * @property int $id
 * @property int $ai_run_id
 * @property int $model_id
 * @property int $attempt_number
 * @property string|null $provider_request_id
 * @property string $status
 * @property Carbon|null $started_at
 * @property Carbon|null $completed_at
 * @property string|null $error_code
 * @property string|null $error_message
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property AiRun $ai_run
 * @property AiModel $ai_model
 *
 * @package App\Models
 */
class AiRunAttempt extends Model
{
	protected $table = 'ai_run_attempts';

	protected $casts = [
		'ai_run_id' => 'int',
		'model_id' => 'int',
		'attempt_number' => 'int',
		'started_at' => 'datetime',
		'completed_at' => 'datetime'
	];

	protected $fillable = [
		'ai_run_id',
		'model_id',
		'attempt_number',
		'provider_request_id',
		'status',
		'started_at',
		'completed_at',
		'error_code',
		'error_message'
	];

	public function ai_run()
	{
		return $this->belongsTo(AiRun::class);
	}

	public function ai_model()
	{
		return $this->belongsTo(AiModel::class, 'model_id');
	}
}
