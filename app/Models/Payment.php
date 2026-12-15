<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Payment
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $subscription_id
 * @property string $gateway
 * @property string|null $gateway_order_id
 * @property string|null $gateway_payment_id
 * @property string|null $gateway_reference
 * @property float $amount
 * @property string $currency
 * @property string|null $method
 * @property string $status
 * @property Carbon|null $paid_at
 * @property string|null $failure_reason
 * @property array|null $gateway_response
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Organization $organization
 * @property Subscription $subscription
 * @property Collection|Invoice[] $invoices
 *
 * @package App\Models
 */
class Payment extends Model
{
	protected $table = 'payments';

	protected $casts = [
		'organization_id' => 'int',
		'subscription_id' => 'int',
		'amount' => 'float',
		'paid_at' => 'datetime',
		'gateway_response' => 'json'
	];

	protected $fillable = [
		'organization_id',
		'subscription_id',
		'gateway',
		'gateway_order_id',
		'gateway_payment_id',
		'gateway_reference',
		'amount',
		'currency',
		'method',
		'status',
		'paid_at',
		'failure_reason',
		'gateway_response'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function subscription()
	{
		return $this->belongsTo(Subscription::class);
	}

	public function invoices()
	{
		return $this->hasMany(Invoice::class);
	}
}
