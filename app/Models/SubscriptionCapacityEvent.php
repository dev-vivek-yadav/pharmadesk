<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SubscriptionCapacityEvent
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $subscription_id
 * @property int|null $store_id
 * @property string $event_type
 * @property int|null $previous_limit
 * @property int|null $new_limit
 * @property string|null $reason
 * @property int|null $performed_by
 * @property Carbon|null $created_at
 * 
 * @property Organization $organization
 * @property Subscription $subscription
 * @property Store|null $store
 * @property User|null $user
 *
 * @package App\Models
 */
class SubscriptionCapacityEvent extends Model
{
	protected $table = 'subscription_capacity_events';
	public $timestamps = false;

	protected $casts = [
		'organization_id' => 'int',
		'subscription_id' => 'int',
		'store_id' => 'int',
		'previous_limit' => 'int',
		'new_limit' => 'int',
		'performed_by' => 'int'
	];

	protected $fillable = [
		'organization_id',
		'subscription_id',
		'store_id',
		'event_type',
		'previous_limit',
		'new_limit',
		'reason',
		'performed_by'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function subscription()
	{
		return $this->belongsTo(Subscription::class);
	}

	public function store()
	{
		return $this->belongsTo(Store::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'performed_by');
	}
}
