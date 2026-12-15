<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DocumentType
 * 
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string $applies_to
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Document[] $documents
 *
 * @package App\Models
 */
class DocumentType extends Model
{
	protected $table = 'document_types';

	protected $casts = [
		'is_active' => 'bool'
	];

	protected $fillable = [
		'name',
		'slug',
		'description',
		'applies_to',
		'is_active'
	];

	public function documents()
	{
		return $this->hasMany(Document::class);
	}
}
