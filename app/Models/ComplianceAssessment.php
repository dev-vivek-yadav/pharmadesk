<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ComplianceAssessment
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $store_id
 * @property float|null $score
 * @property string $status
 * @property int $total_requirements
 * @property int $passed_requirements
 * @property int $failed_requirements
 * @property int $pending_requirements
 * @property string|null $rules_version
 * @property int|null $assessed_by
 * @property Carbon $assessed_at
 * @property Carbon|null $created_at
 * 
 * @property Organization $organization
 * @property Store $store
 * @property User|null $user
 * @property Collection|ComplianceAssessmentItem[] $compliance_assessment_items
 *
 * @package App\Models
 */
class ComplianceAssessment extends Model
{
	protected $table = 'compliance_assessments';
	public $timestamps = false;

	protected $casts = [
		'organization_id' => 'int',
		'store_id' => 'int',
		'score' => 'float',
		'total_requirements' => 'int',
		'passed_requirements' => 'int',
		'failed_requirements' => 'int',
		'pending_requirements' => 'int',
		'assessed_by' => 'int',
		'assessed_at' => 'datetime'
	];

	protected $fillable = [
		'organization_id',
		'store_id',
		'score',
		'status',
		'total_requirements',
		'passed_requirements',
		'failed_requirements',
		'pending_requirements',
		'rules_version',
		'assessed_by',
		'assessed_at'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function store()
	{
		return $this->belongsTo(Store::class)
					->where('stores.id', '=', 'compliance_assessments.store_id')
					->where('stores.organization_id', '=', 'compliance_assessments.organization_id');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'assessed_by');
	}

	public function compliance_assessment_items()
	{
		return $this->hasMany(ComplianceAssessmentItem::class, 'assessment_id');
	}
}
