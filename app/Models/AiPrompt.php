<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AiPrompt
 * 
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $module
 * @property string|null $description
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|AiPromptVersion[] $ai_prompt_versions
 *
 * @package App\Models
 */
class AiPrompt extends Model
{
	protected $table = 'ai_prompts';

	protected $casts = [
		'is_active' => 'bool'
	];

	protected $fillable = [
		'name',
		'slug',
		'module',
		'description',
		'is_active'
	];

	public function ai_prompt_versions()
	{
		return $this->hasMany(AiPromptVersion::class, 'prompt_id');
	}
}
