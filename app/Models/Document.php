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
 * Class Document
 * 
 * @property int $id
 * @property int $organization_id
 * @property int|null $store_id
 * @property int $document_type_id
 * @property string $original_name
 * @property string $storage_disk
 * @property string $storage_path
 * @property string|null $mime_type
 * @property int|null $file_size
 * @property string|null $checksum
 * @property string $status
 * @property int|null $uploaded_by
 * @property int|null $verified_by
 * @property Carbon|null $verified_at
 * @property string|null $rejection_reason
 * @property Carbon|null $issued_at
 * @property Carbon|null $expires_at
 * @property int $version_number
 * @property int|null $previous_document_id
 * @property Carbon|null $replaced_at
 * @property Carbon|null $retention_until
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Organization $organization
 * @property Store|null $store
 * @property DocumentType $document_type
 * @property User|null $user
 * @property Document|null $document
 * @property Collection|AiDocumentScan[] $ai_document_scans
 * @property Collection|Document[] $documents
 * @property Collection|DrugLicense[] $drug_licenses
 * @property Collection|Pharmacist[] $pharmacists
 *
 * @package App\Models
 */
class Document extends Model
{
	use SoftDeletes;
	protected $table = 'documents';

	protected $casts = [
		'organization_id' => 'int',
		'store_id' => 'int',
		'document_type_id' => 'int',
		'file_size' => 'int',
		'uploaded_by' => 'int',
		'verified_by' => 'int',
		'verified_at' => 'datetime',
		'issued_at' => 'datetime',
		'expires_at' => 'datetime',
		'version_number' => 'int',
		'previous_document_id' => 'int',
		'replaced_at' => 'datetime',
		'retention_until' => 'datetime'
	];

	protected $fillable = [
		'organization_id',
		'store_id',
		'document_type_id',
		'original_name',
		'storage_disk',
		'storage_path',
		'mime_type',
		'file_size',
		'checksum',
		'status',
		'uploaded_by',
		'verified_by',
		'verified_at',
		'rejection_reason',
		'issued_at',
		'expires_at',
		'version_number',
		'previous_document_id',
		'replaced_at',
		'retention_until'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function store()
	{
		return $this->belongsTo(Store::class)
					->where('stores.id', '=', 'documents.store_id')
					->where('stores.organization_id', '=', 'documents.organization_id');
	}

	public function document_type()
	{
		return $this->belongsTo(DocumentType::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'verified_by');
	}

	public function document()
	{
		return $this->belongsTo(Document::class, 'previous_document_id');
	}

	public function ai_document_scans()
	{
		return $this->hasMany(AiDocumentScan::class);
	}

	public function documents()
	{
		return $this->hasMany(Document::class, 'previous_document_id');
	}

	public function drug_licenses()
	{
		return $this->belongsToMany(DrugLicense::class, 'drug_license_documents')
					->withPivot('id');
	}

	public function pharmacists()
	{
		return $this->hasMany(Pharmacist::class, 'photo_document_id');
	}
}
