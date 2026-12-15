<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class StoreStatusHistory
 * 
 * @property int $id
 * @property int $store_id
 * @property string|null $previous_status
 * @property string $new_status
 * @property string|null $reason
 * @property int|null $changed_by
 * @property Carbon $changed_at
 * 
 * @property Store $store
 * @property User|null $user
 *
 * @package App\Models
 */
class StoreStatusHistory extends Model
{
	protected $table = 'store_status_histories';
	public $timestamps = false;

	protected $casts = [
		'store_id' => 'int',
		'changed_by' => 'int',
		'changed_at' => 'datetime'
	];

	protected $fillable = [
		'store_id',
		'previous_status',
		'new_status',
		'reason',
		'changed_by',
		'changed_at'
	];

	public function store()
	{
		return $this->belongsTo(Store::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'changed_by');
	}
}
