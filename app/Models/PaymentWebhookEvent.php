<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PaymentWebhookEvent
 * 
 * @property int $id
 * @property string $gateway
 * @property string $gateway_event_id
 * @property string $event_type
 * @property array|null $payload
 * @property string $processing_status
 * @property Carbon|null $processed_at
 * @property Carbon|null $created_at
 *
 * @package App\Models
 */
class PaymentWebhookEvent extends Model
{
	protected $table = 'payment_webhook_events';
	public $timestamps = false;

	protected $casts = [
		'payload' => 'json',
		'processed_at' => 'datetime'
	];

	protected $fillable = [
		'gateway',
		'gateway_event_id',
		'event_type',
		'payload',
		'processing_status',
		'processed_at'
	];
}
