<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ComplianceRequirement
 * 
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string|null $description
 * @property string $jurisdiction
 * @property string $category
 * @property string $applies_to
 * @property bool $is_mandatory
 * @property float $weight
 * @property array|null $validation_rules
 * @property Carbon|null $effective_from
 * @property Carbon|null $effective_until
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|ComplianceAssessmentItem[] $compliance_assessment_items
 *
 * @package App\Models
 */
class ComplianceRequirement extends Model
{
	protected $table = 'compliance_requirements';

	protected $casts = [
		'is_mandatory' => 'bool',
		'weight' => 'float',
		'validation_rules' => 'json',
		'effective_from' => 'datetime',
		'effective_until' => 'datetime',
		'is_active' => 'bool'
	];

	protected $fillable = [
		'code',
		'name',
		'description',
		'jurisdiction',
		'category',
		'applies_to',
		'is_mandatory',
		'weight',
		'validation_rules',
		'effective_from',
		'effective_until',
		'is_active'
	];

	public function compliance_assessment_items()
	{
		return $this->hasMany(ComplianceAssessmentItem::class, 'requirement_id');
	}
}
