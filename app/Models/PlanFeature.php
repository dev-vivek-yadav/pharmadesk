<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PlanFeature
 * 
 * @property int $id
 * @property int $plan_id
 * @property string $feature_key
 * @property string $feature_name
 * @property array|null $feature_value
 * @property bool $is_enabled
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Plan $plan
 *
 * @package App\Models
 */
class PlanFeature extends Model
{
	protected $table = 'plan_features';

	protected $casts = [
		'plan_id' => 'int',
		'feature_value' => 'json',
		'is_enabled' => 'bool'
	];

	protected $fillable = [
		'plan_id',
		'feature_key',
		'feature_name',
		'feature_value',
		'is_enabled'
	];

	public function plan()
	{
		return $this->belongsTo(Plan::class);
	}
}
