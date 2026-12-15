<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AiMonthlyUsage
 * 
 * @property int $id
 * @property int $organization_id
 * @property Carbon $usage_month
 * @property int $total_requests
 * @property int $assistant_requests
 * @property int $document_scans
 * @property int $content_generations
 * @property int $input_tokens
 * @property int $output_tokens
 * @property float $total_cost_inr
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Organization $organization
 *
 * @package App\Models
 */
class AiMonthlyUsage extends Model
{
	protected $table = 'ai_monthly_usage';

	protected $casts = [
		'organization_id' => 'int',
		'usage_month' => 'datetime',
		'total_requests' => 'int',
		'assistant_requests' => 'int',
		'document_scans' => 'int',
		'content_generations' => 'int',
		'input_tokens' => 'int',
		'output_tokens' => 'int',
		'total_cost_inr' => 'float'
	];

	protected $fillable = [
		'organization_id',
		'usage_month',
		'total_requests',
		'assistant_requests',
		'document_scans',
		'content_generations',
		'input_tokens',
		'output_tokens',
		'total_cost_inr'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}
}
