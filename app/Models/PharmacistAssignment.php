<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PharmacistAssignment
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $store_id
 * @property int $pharmacist_id
 * @property string|null $appointment_reference
 * @property Carbon $appointment_start_date
 * @property Carbon|null $appointment_end_date
 * @property string $status
 * @property int|null $assigned_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Organization $organization
 * @property Store $store
 * @property Pharmacist $pharmacist
 * @property User|null $user
 *
 * @package App\Models
 */
class PharmacistAssignment extends Model
{
	protected $table = 'pharmacist_assignments';

	protected $casts = [
		'organization_id' => 'int',
		'store_id' => 'int',
		'pharmacist_id' => 'int',
		'appointment_start_date' => 'datetime',
		'appointment_end_date' => 'datetime',
		'assigned_by' => 'int'
	];

	protected $fillable = [
		'organization_id',
		'store_id',
		'pharmacist_id',
		'appointment_reference',
		'appointment_start_date',
		'appointment_end_date',
		'status',
		'assigned_by'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function store()
	{
		return $this->belongsTo(Store::class)
					->where('stores.id', '=', 'pharmacist_assignments.store_id')
					->where('stores.organization_id', '=', 'pharmacist_assignments.organization_id');
	}

	public function pharmacist()
	{
		return $this->belongsTo(Pharmacist::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'assigned_by');
	}
}
