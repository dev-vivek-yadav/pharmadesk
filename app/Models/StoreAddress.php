<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class StoreAddress
 * 
 * @property int $id
 * @property int $store_id
 * @property int $address_id
 * @property string $address_type
 * @property bool $is_primary
 * @property Carbon|null $created_at
 * 
 * @property Store $store
 * @property Address $address
 *
 * @package App\Models
 */
class StoreAddress extends Model
{
	protected $table = 'store_addresses';
	public $timestamps = false;

	protected $casts = [
		'store_id' => 'int',
		'address_id' => 'int',
		'is_primary' => 'bool'
	];

	protected $fillable = [
		'store_id',
		'address_id',
		'address_type',
		'is_primary'
	];

	public function store()
	{
		return $this->belongsTo(Store::class);
	}

	public function address()
	{
		return $this->belongsTo(Address::class);
	}
}
