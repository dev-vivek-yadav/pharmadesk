<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Address
 * 
 * @property int $id
 * @property string $address_line_1
 * @property string|null $address_line_2
 * @property string|null $landmark
 * @property string|null $city
 * @property string|null $district
 * @property string|null $state
 * @property string|null $postal_code
 * @property string $country
 * @property float|null $latitude
 * @property float|null $longitude
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|DrugLicense[] $drug_licenses
 * @property Collection|Organization[] $organizations
 * @property Collection|Store[] $stores
 *
 * @package App\Models
 */
class Address extends Model
{
	protected $table = 'addresses';

	protected $casts = [
		'latitude' => 'float',
		'longitude' => 'float'
	];

	protected $fillable = [
		'address_line_1',
		'address_line_2',
		'landmark',
		'city',
		'district',
		'state',
		'postal_code',
		'country',
		'latitude',
		'longitude'
	];

	public function drug_licenses()
	{
		return $this->hasMany(DrugLicense::class, 'license_address_id');
	}

	public function organizations()
	{
		return $this->belongsToMany(Organization::class, 'organization_addresses')
					->withPivot('id', 'address_type', 'is_primary');
	}

	public function stores()
	{
		return $this->belongsToMany(Store::class, 'store_addresses')
					->withPivot('id', 'address_type', 'is_primary');
	}
}
