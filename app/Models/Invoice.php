<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Invoice
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $subscription_id
 * @property int|null $payment_id
 * @property string $invoice_number
 * @property string $status
 * @property string $customer_name
 * @property string|null $customer_email
 * @property array|null $billing_address
 * @property string|null $gstin
 * @property float $subtotal
 * @property float $tax_amount
 * @property float $discount_amount
 * @property float $total_amount
 * @property string $currency
 * @property Carbon|null $issued_at
 * @property Carbon|null $due_at
 * @property Carbon|null $paid_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Organization $organization
 * @property Subscription $subscription
 * @property Payment|null $payment
 *
 * @package App\Models
 */
class Invoice extends Model
{
	protected $table = 'invoices';

	protected $casts = [
		'organization_id' => 'int',
		'subscription_id' => 'int',
		'payment_id' => 'int',
		'billing_address' => 'json',
		'subtotal' => 'float',
		'tax_amount' => 'float',
		'discount_amount' => 'float',
		'total_amount' => 'float',
		'issued_at' => 'datetime',
		'due_at' => 'datetime',
		'paid_at' => 'datetime'
	];

	protected $fillable = [
		'organization_id',
		'subscription_id',
		'payment_id',
		'invoice_number',
		'status',
		'customer_name',
		'customer_email',
		'billing_address',
		'gstin',
		'subtotal',
		'tax_amount',
		'discount_amount',
		'total_amount',
		'currency',
		'issued_at',
		'due_at',
		'paid_at'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function subscription()
	{
		return $this->belongsTo(Subscription::class);
	}

	public function payment()
	{
		return $this->belongsTo(Payment::class);
	}
}
