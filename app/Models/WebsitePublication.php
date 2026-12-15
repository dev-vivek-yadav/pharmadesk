<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class WebsitePublication
 * 
 * @property int $id
 * @property int $store_id
 * @property int $version_number
 * @property array $snapshot
 * @property string $status
 * @property int|null $published_by
 * @property Carbon $published_at
 * @property Carbon|null $created_at
 * 
 * @property Store $store
 * @property User|null $user
 *
 * @package App\Models
 */
class WebsitePublication extends Model
{
	protected $table = 'website_publications';
	public $timestamps = false;

	protected $casts = [
		'store_id' => 'int',
		'version_number' => 'int',
		'snapshot' => 'json',
		'published_by' => 'int',
		'published_at' => 'datetime'
	];

	protected $fillable = [
		'store_id',
		'version_number',
		'snapshot',
		'status',
		'published_by',
		'published_at'
	];

	public function store()
	{
		return $this->belongsTo(Store::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'published_by');
	}
}
