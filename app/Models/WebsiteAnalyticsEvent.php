<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class WebsiteAnalyticsEvent
 * 
 * @property int $id
 * @property int $store_id
 * @property int|null $qr_code_id
 * @property string $event_type
 * @property string|null $page_path
 * @property string|null $visitor_hash
 * @property string|null $referrer
 * @property string|null $device_type
 * @property string|null $country_code
 * @property Carbon $occurred_at
 * 
 * @property Store $store
 * @property QrCode|null $qr_code
 *
 * @package App\Models
 */
class WebsiteAnalyticsEvent extends Model
{
	protected $table = 'website_analytics_events';
	public $timestamps = false;

	protected $casts = [
		'store_id' => 'int',
		'qr_code_id' => 'int',
		'occurred_at' => 'datetime'
	];

	protected $fillable = [
		'store_id',
		'qr_code_id',
		'event_type',
		'page_path',
		'visitor_hash',
		'referrer',
		'device_type',
		'country_code',
		'occurred_at'
	];

	public function store()
	{
		return $this->belongsTo(Store::class);
	}

	public function qr_code()
	{
		return $this->belongsTo(QrCode::class);
	}
}
