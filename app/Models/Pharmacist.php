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
 * Class Pharmacist
 * 
 * @property int $id
 * @property int $organization_id
 * @property string $full_name
 * @property string $registration_number
 * @property string|null $registration_council
 * @property Carbon|null $registration_valid_until
 * @property string|null $phone
 * @property string|null $email
 * @property int|null $photo_document_id
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Organization $organization
 * @property Document|null $document
 * @property Collection|PharmacistAssignment[] $pharmacist_assignments
 * @property Collection|Document[] $documents
 *
 * @package App\Models
 */
class Pharmacist extends Model
{
	use SoftDeletes;
	protected $table = 'pharmacists';

	protected $casts = [
		'organization_id' => 'int',
		'registration_valid_until' => 'datetime',
		'photo_document_id' => 'int'
	];

	protected $fillable = [
		'organization_id',
		'full_name',
		'registration_number',
		'registration_council',
		'registration_valid_until',
		'phone',
		'email',
		'photo_document_id',
		'status'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function document()
	{
		return $this->belongsTo(Document::class, 'photo_document_id');
	}

	public function pharmacist_assignments()
	{
		return $this->hasMany(PharmacistAssignment::class);
	}

	public function documents()
	{
		return $this->belongsToMany(Document::class, 'pharmacist_documents')
					->withPivot('id');
	}
}
