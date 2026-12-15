<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DrugLicenseDocument
 * 
 * @property int $id
 * @property int $drug_license_id
 * @property int $document_id
 * @property Carbon|null $created_at
 * 
 * @property DrugLicense $drug_license
 * @property Document $document
 *
 * @package App\Models
 */
class DrugLicenseDocument extends Model
{
	protected $table = 'drug_license_documents';
	public $timestamps = false;

	protected $casts = [
		'drug_license_id' => 'int',
		'document_id' => 'int'
	];

	protected $fillable = [
		'drug_license_id',
		'document_id'
	];

	public function drug_license()
	{
		return $this->belongsTo(DrugLicense::class);
	}

	public function document()
	{
		return $this->belongsTo(Document::class);
	}
}
