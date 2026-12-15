<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SubscriptionEvent
 * 
 * @property int $id
 * @property int $subscription_id
 * @property string $event_type
 * @property string|null $old_status
 * @property string|null $new_status
 * @property array|null $event_data
 * @property int|null $performed_by
 * @property Carbon|null $created_at
 * 
 * @property Subscription $subscription
 * @property User|null $user
 *
 * @package App\Models
 */
class SubscriptionEvent extends Model
{
	protected $table = 'subscription_events';
	public $timestamps = false;

	protected $casts = [
		'subscription_id' => 'int',
		'event_data' => 'json',
		'performed_by' => 'int'
	];

	protected $fillable = [
		'subscription_id',
		'event_type',
		'old_status',
		'new_status',
		'event_data',
		'performed_by'
	];

	public function subscription()
	{
		return $this->belongsTo(Subscription::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'performed_by');
	}
}
