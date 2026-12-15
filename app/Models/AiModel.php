<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AiModel
 * 
 * @property int $id
 * @property int $provider_id
 * @property string $name
 * @property string $model_identifier
 * @property array|null $capabilities
 * @property float|null $input_price_per_million
 * @property float|null $output_price_per_million
 * @property string $currency
 * @property int|null $context_window
 * @property bool $supports_vision
 * @property bool $supports_tools
 * @property bool $is_active
 * @property array|null $configuration
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property AiProvider $ai_provider
 * @property Collection|AiPromptVersion[] $ai_prompt_versions
 * @property Collection|AiRunAttempt[] $ai_run_attempts
 * @property Collection|AiRun[] $ai_runs
 *
 * @package App\Models
 */
class AiModel extends Model
{
	protected $table = 'ai_models';

	protected $casts = [
		'provider_id' => 'int',
		'capabilities' => 'json',
		'input_price_per_million' => 'float',
		'output_price_per_million' => 'float',
		'context_window' => 'int',
		'supports_vision' => 'bool',
		'supports_tools' => 'bool',
		'is_active' => 'bool',
		'configuration' => 'json'
	];

	protected $fillable = [
		'provider_id',
		'name',
		'model_identifier',
		'capabilities',
		'input_price_per_million',
		'output_price_per_million',
		'currency',
		'context_window',
		'supports_vision',
		'supports_tools',
		'is_active',
		'configuration'
	];

	public function ai_provider()
	{
		return $this->belongsTo(AiProvider::class, 'provider_id');
	}

	public function ai_prompt_versions()
	{
		return $this->hasMany(AiPromptVersion::class, 'model_id');
	}

	public function ai_run_attempts()
	{
		return $this->hasMany(AiRunAttempt::class, 'model_id');
	}

	public function ai_runs()
	{
		return $this->hasMany(AiRun::class, 'model_id');
	}
}
