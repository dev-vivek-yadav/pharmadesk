<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AiPromptVersion
 * 
 * @property int $id
 * @property int $prompt_id
 * @property int $version_number
 * @property string|null $system_prompt
 * @property string|null $user_prompt_template
 * @property array|null $output_schema
 * @property int|null $model_id
 * @property array|null $parameters
 * @property bool $is_active
 * @property int|null $created_by
 * @property Carbon|null $created_at
 * 
 * @property AiPrompt $ai_prompt
 * @property AiModel|null $ai_model
 * @property User|null $user
 * @property Collection|AiRun[] $ai_runs
 *
 * @package App\Models
 */
class AiPromptVersion extends Model
{
	protected $table = 'ai_prompt_versions';
	public $timestamps = false;

	protected $casts = [
		'prompt_id' => 'int',
		'version_number' => 'int',
		'output_schema' => 'json',
		'model_id' => 'int',
		'parameters' => 'json',
		'is_active' => 'bool',
		'created_by' => 'int'
	];

	protected $fillable = [
		'prompt_id',
		'version_number',
		'system_prompt',
		'user_prompt_template',
		'output_schema',
		'model_id',
		'parameters',
		'is_active',
		'created_by'
	];

	public function ai_prompt()
	{
		return $this->belongsTo(AiPrompt::class, 'prompt_id');
	}

	public function ai_model()
	{
		return $this->belongsTo(AiModel::class, 'model_id');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'created_by');
	}

	public function ai_runs()
	{
		return $this->hasMany(AiRun::class, 'prompt_version_id');
	}
}
