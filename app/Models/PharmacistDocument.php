<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PharmacistDocument
 * 
 * @property int $id
 * @property int $pharmacist_id
 * @property int $document_id
 * @property Carbon|null $created_at
 * 
 * @property Pharmacist $pharmacist
 * @property Document $document
 *
 * @package App\Models
 */
class PharmacistDocument extends Model
{
	protected $table = 'pharmacist_documents';
	public $timestamps = false;

	protected $casts = [
		'pharmacist_id' => 'int',
		'document_id' => 'int'
	];

	protected $fillable = [
		'pharmacist_id',
		'document_id'
	];

	public function pharmacist()
	{
		return $this->belongsTo(Pharmacist::class);
	}

	public function document()
	{
		return $this->belongsTo(Document::class);
	}
}
