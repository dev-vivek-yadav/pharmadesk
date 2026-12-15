<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AiDocumentScan
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $store_id
 * @property int $document_id
 * @property int|null $ai_run_id
 * @property string $scan_status
 * @property array|null $extracted_data
 * @property array|null $confidence_data
 * @property array|null $validation_errors
 * @property int|null $verified_by
 * @property Carbon|null $verified_at
 * @property string|null $rejection_reason
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Organization $organization
 * @property Store $store
 * @property Document $document
 * @property AiRun|null $ai_run
 * @property User|null $user
 *
 * @package App\Models
 */
class AiDocumentScan extends Model
{
	protected $table = 'ai_document_scans';

	protected $casts = [
		'organization_id' => 'int',
		'store_id' => 'int',
		'document_id' => 'int',
		'ai_run_id' => 'int',
		'extracted_data' => 'json',
		'confidence_data' => 'json',
		'validation_errors' => 'json',
		'verified_by' => 'int',
		'verified_at' => 'datetime'
	];

	protected $fillable = [
		'organization_id',
		'store_id',
		'document_id',
		'ai_run_id',
		'scan_status',
		'extracted_data',
		'confidence_data',
		'validation_errors',
		'verified_by',
		'verified_at',
		'rejection_reason'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function store()
	{
		return $this->belongsTo(Store::class)
					->where('stores.id', '=', 'ai_document_scans.store_id')
					->where('stores.organization_id', '=', 'ai_document_scans.organization_id');
	}

	public function document()
	{
		return $this->belongsTo(Document::class);
	}

	public function ai_run()
	{
		return $this->belongsTo(AiRun::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'verified_by');
	}
}
