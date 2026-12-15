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
 * Class DrugLicense
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $store_id
 * @property string $license_number
 * @property string $license_type
 * @property string $license_holder_name
 * @property string|null $issuing_authority
 * @property int|null $license_address_id
 * @property Carbon|null $issued_at
 * @property Carbon|null $expires_at
 * @property string $status
 * @property string|null $remarks
 * @property int|null $previous_license_id
 * @property int $version_number
 * @property Carbon|null $superseded_at
 * @property int|null $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Organization $organization
 * @property Store $store
 * @property Address|null $address
 * @property User|null $user
 * @property DrugLicense|null $drug_license
 * @property Collection|Document[] $documents
 *
 * @package App\Models
 */
class DrugLicense extends Model
{
	use SoftDeletes;
	protected $table = 'drug_licenses';

	protected $casts = [
		'organization_id' => 'int',
		'store_id' => 'int',
		'license_address_id' => 'int',
		'issued_at' => 'datetime',
		'expires_at' => 'datetime',
		'previous_license_id' => 'int',
		'version_number' => 'int',
		'superseded_at' => 'datetime',
		'created_by' => 'int'
	];

	protected $fillable = [
		'organization_id',
		'store_id',
		'license_number',
		'license_type',
		'license_holder_name',
		'issuing_authority',
		'license_address_id',
		'issued_at',
		'expires_at',
		'status',
		'remarks',
		'previous_license_id',
		'version_number',
		'superseded_at',
		'created_by'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function store()
	{
		return $this->belongsTo(Store::class)
					->where('stores.id', '=', 'drug_licenses.store_id')
					->where('stores.organization_id', '=', 'drug_licenses.organization_id');
	}

	public function address()
	{
		return $this->belongsTo(Address::class, 'license_address_id');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'created_by');
	}

	public function drug_license()
	{
		return $this->hasOne(DrugLicense::class, 'previous_license_id');
	}

	public function documents()
	{
		return $this->belongsToMany(Document::class, 'drug_license_documents')
					->withPivot('id');
	}
}
