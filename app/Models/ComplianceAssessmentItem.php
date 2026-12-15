<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ComplianceAssessmentItem
 * 
 * @property int $id
 * @property int $assessment_id
 * @property int $requirement_id
 * @property string $status
 * @property array|null $result_details
 * @property string|null $remarks
 * @property Carbon|null $created_at
 * 
 * @property ComplianceAssessment $compliance_assessment
 * @property ComplianceRequirement $compliance_requirement
 *
 * @package App\Models
 */
class ComplianceAssessmentItem extends Model
{
	protected $table = 'compliance_assessment_items';
	public $timestamps = false;

	protected $casts = [
		'assessment_id' => 'int',
		'requirement_id' => 'int',
		'result_details' => 'json'
	];

	protected $fillable = [
		'assessment_id',
		'requirement_id',
		'status',
		'result_details',
		'remarks'
	];

	public function compliance_assessment()
	{
		return $this->belongsTo(ComplianceAssessment::class, 'assessment_id');
	}

	public function compliance_requirement()
	{
		return $this->belongsTo(ComplianceRequirement::class, 'requirement_id');
	}
}
