<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Subscription
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $plan_id
 * @property int|null $plan_price_id
 * @property string $status
 * @property string $billing_interval
 * @property int $store_limit
 * @property float $amount
 * @property string $currency
 * @property bool $is_current
 * @property int|null $scheduled_plan_id
 * @property int|null $scheduled_plan_price_id
 * @property Carbon|null $scheduled_effective_at
 * @property int $grace_days_snapshot
 * @property Carbon $starts_at
 * @property Carbon $current_period_start
 * @property Carbon $current_period_end
 * @property Carbon|null $grace_ends_at
 * @property Carbon|null $trial_ends_at
 * @property Carbon|null $cancelled_at
 * @property Carbon|null $ended_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $current_organization_id
 * 
 * @property Organization $organization
 * @property Plan|null $plan
 * @property PlanPrice|null $plan_price
 * @property Collection|Invoice[] $invoices
 * @property Collection|Payment[] $payments
 * @property Collection|SubscriptionCapacityEvent[] $subscription_capacity_events
 * @property Collection|SubscriptionEvent[] $subscription_events
 *
 * @package App\Models
 */
class Subscription extends Model
{
	protected $table = 'subscriptions';

	protected $casts = [
		'organization_id' => 'int',
		'plan_id' => 'int',
		'plan_price_id' => 'int',
		'store_limit' => 'int',
		'amount' => 'float',
		'is_current' => 'bool',
		'scheduled_plan_id' => 'int',
		'scheduled_plan_price_id' => 'int',
		'scheduled_effective_at' => 'datetime',
		'grace_days_snapshot' => 'int',
		'starts_at' => 'datetime',
		'current_period_start' => 'datetime',
		'current_period_end' => 'datetime',
		'grace_ends_at' => 'datetime',
		'trial_ends_at' => 'datetime',
		'cancelled_at' => 'datetime',
		'ended_at' => 'datetime',
		'current_organization_id' => 'int'
	];

	protected $fillable = [
		'organization_id',
		'plan_id',
		'plan_price_id',
		'status',
		'billing_interval',
		'store_limit',
		'amount',
		'currency',
		'is_current',
		'scheduled_plan_id',
		'scheduled_plan_price_id',
		'scheduled_effective_at',
		'grace_days_snapshot',
		'starts_at',
		'current_period_start',
		'current_period_end',
		'grace_ends_at',
		'trial_ends_at',
		'cancelled_at',
		'ended_at',
		'current_organization_id'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function plan()
	{
		return $this->belongsTo(Plan::class, 'scheduled_plan_id');
	}

	public function plan_price()
	{
		return $this->belongsTo(PlanPrice::class, 'scheduled_plan_price_id');
	}

	public function invoices()
	{
		return $this->hasMany(Invoice::class);
	}

	public function payments()
	{
		return $this->hasMany(Payment::class);
	}

	public function subscription_capacity_events()
	{
		return $this->hasMany(SubscriptionCapacityEvent::class);
	}

	public function subscription_events()
	{
		return $this->hasMany(SubscriptionEvent::class);
	}
}
