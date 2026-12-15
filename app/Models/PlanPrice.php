<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PlanPrice
 * 
 * @property int $id
 * @property int $plan_id
 * @property string $billing_interval
 * @property float $amount
 * @property string $currency
 * @property bool $tax_inclusive
 * @property bool $is_active
 * @property Carbon|null $effective_from
 * @property Carbon|null $effective_until
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Plan $plan
 * @property Collection|Subscription[] $subscriptions
 *
 * @package App\Models
 */
class PlanPrice extends Model
{
	protected $table = 'plan_prices';

	protected $casts = [
		'plan_id' => 'int',
		'amount' => 'float',
		'tax_inclusive' => 'bool',
		'is_active' => 'bool',
		'effective_from' => 'datetime',
		'effective_until' => 'datetime'
	];

	protected $fillable = [
		'plan_id',
		'billing_interval',
		'amount',
		'currency',
		'tax_inclusive',
		'is_active',
		'effective_from',
		'effective_until'
	];

	public function plan()
	{
		return $this->belongsTo(Plan::class);
	}

	public function subscriptions()
	{
		return $this->hasMany(Subscription::class, 'scheduled_plan_price_id');
	}
}
