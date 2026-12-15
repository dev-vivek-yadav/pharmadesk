<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class OrganizationAddress
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $address_id
 * @property string $address_type
 * @property bool $is_primary
 * @property Carbon|null $created_at
 * 
 * @property Organization $organization
 * @property Address $address
 *
 * @package App\Models
 */
class OrganizationAddress extends Model
{
	protected $table = 'organization_addresses';
	public $timestamps = false;

	protected $casts = [
		'organization_id' => 'int',
		'address_id' => 'int',
		'is_primary' => 'bool'
	];

	protected $fillable = [
		'organization_id',
		'address_id',
		'address_type',
		'is_primary'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function address()
	{
		return $this->belongsTo(Address::class);
	}
}
