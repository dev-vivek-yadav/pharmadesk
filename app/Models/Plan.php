<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Plan
 * 
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property int $store_limit
 * @property bool $is_active
 * @property int $sort_order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|PlanFeature[] $plan_features
 * @property Collection|PlanPrice[] $plan_prices
 * @property Collection|Subscription[] $subscriptions
 *
 * @package App\Models
 */
class Plan extends Model
{
	protected $table = 'plans';

	protected $casts = [
		'store_limit' => 'int',
		'is_active' => 'bool',
		'sort_order' => 'int'
	];

	protected $fillable = [
		'name',
		'slug',
		'description',
		'store_limit',
		'is_active',
		'sort_order'
	];

	public function plan_features()
	{
		return $this->hasMany(PlanFeature::class);
	}

	public function plan_prices()
	{
		return $this->hasMany(PlanPrice::class);
	}

	public function subscriptions()
	{
		return $this->hasMany(Subscription::class, 'scheduled_plan_id');
	}
}
