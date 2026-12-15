<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AiProvider
 * 
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $base_url
 * @property bool $is_active
 * @property array|null $configuration
 * @property string|null $secret_reference
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|AiModel[] $ai_models
 *
 * @package App\Models
 */
class AiProvider extends Model
{
	protected $table = 'ai_providers';

	protected $casts = [
		'is_active' => 'bool',
		'configuration' => 'json'
	];

	protected $hidden = [
		'secret_reference'
	];

	protected $fillable = [
		'name',
		'slug',
		'base_url',
		'is_active',
		'configuration',
		'secret_reference'
	];

	public function ai_models()
	{
		return $this->hasMany(AiModel::class, 'provider_id');
	}
}
