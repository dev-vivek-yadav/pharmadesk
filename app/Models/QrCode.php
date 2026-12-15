<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class QrCode
 * 
 * @property int $id
 * @property int $store_id
 * @property string|null $name
 * @property string $code_identifier
 * @property string $destination_url
 * @property string|null $image_path
 * @property string $status
 * @property int $scan_count
 * @property int|null $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Store $store
 * @property User|null $user
 * @property Collection|WebsiteAnalyticsEvent[] $website_analytics_events
 *
 * @package App\Models
 */
class QrCode extends Model
{
	use SoftDeletes;
	protected $table = 'qr_codes';

	protected $casts = [
		'store_id' => 'int',
		'scan_count' => 'int',
		'created_by' => 'int'
	];

	protected $fillable = [
		'store_id',
		'name',
		'code_identifier',
		'destination_url',
		'image_path',
		'status',
		'scan_count',
		'created_by'
	];

	public function store()
	{
		return $this->belongsTo(Store::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'created_by');
	}

	public function website_analytics_events()
	{
		return $this->hasMany(WebsiteAnalyticsEvent::class);
	}
}
