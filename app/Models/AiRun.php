<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AiRun
 * 
 * @property int $id
 * @property int $organization_id
 * @property int|null $store_id
 * @property int|null $user_id
 * @property int|null $model_id
 * @property int|null $prompt_version_id
 * @property string $module
 * @property string $status
 * @property string|null $input_hash
 * @property array|null $request_metadata
 * @property array|null $response_metadata
 * @property Carbon|null $started_at
 * @property Carbon|null $completed_at
 * @property string|null $error_code
 * @property string|null $error_message
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Organization $organization
 * @property Store|null $store
 * @property User|null $user
 * @property AiModel|null $ai_model
 * @property AiPromptVersion|null $ai_prompt_version
 * @property Collection|AiContentGeneration[] $ai_content_generations
 * @property Collection|AiDocumentScan[] $ai_document_scans
 * @property Collection|AiMessage[] $ai_messages
 * @property Collection|AiRunAttempt[] $ai_run_attempts
 * @property Collection|AiUsageLog[] $ai_usage_logs
 *
 * @package App\Models
 */
class AiRun extends Model
{
	protected $table = 'ai_runs';

	protected $casts = [
		'organization_id' => 'int',
		'store_id' => 'int',
		'user_id' => 'int',
		'model_id' => 'int',
		'prompt_version_id' => 'int',
		'request_metadata' => 'json',
		'response_metadata' => 'json',
		'started_at' => 'datetime',
		'completed_at' => 'datetime'
	];

	protected $fillable = [
		'organization_id',
		'store_id',
		'user_id',
		'model_id',
		'prompt_version_id',
		'module',
		'status',
		'input_hash',
		'request_metadata',
		'response_metadata',
		'started_at',
		'completed_at',
		'error_code',
		'error_message'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function store()
	{
		return $this->belongsTo(Store::class)
					->where('stores.id', '=', 'ai_runs.store_id')
					->where('stores.organization_id', '=', 'ai_runs.organization_id');
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function ai_model()
	{
		return $this->belongsTo(AiModel::class, 'model_id');
	}

	public function ai_prompt_version()
	{
		return $this->belongsTo(AiPromptVersion::class, 'prompt_version_id');
	}

	public function ai_content_generations()
	{
		return $this->hasMany(AiContentGeneration::class);
	}

	public function ai_document_scans()
	{
		return $this->hasMany(AiDocumentScan::class);
	}

	public function ai_messages()
	{
		return $this->hasMany(AiMessage::class);
	}

	public function ai_run_attempts()
	{
		return $this->hasMany(AiRunAttempt::class);
	}

	public function ai_usage_logs()
	{
		return $this->hasMany(AiUsageLog::class);
	}
}
