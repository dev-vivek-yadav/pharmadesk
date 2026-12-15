<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AiUsageLog
 * 
 * @property int $id
 * @property int $ai_run_id
 * @property int $input_tokens
 * @property int $output_tokens
 * @property int $cached_input_tokens
 * @property float $input_cost
 * @property float $output_cost
 * @property float $total_cost
 * @property string $currency
 * @property float|null $exchange_rate
 * @property float|null $cost_in_inr
 * @property int|null $latency_ms
 * @property Carbon|null $created_at
 * 
 * @property AiRun $ai_run
 *
 * @package App\Models
 */
class AiUsageLog extends Model
{
	protected $table = 'ai_usage_logs';
	public $timestamps = false;

	protected $casts = [
		'ai_run_id' => 'int',
		'input_tokens' => 'int',
		'output_tokens' => 'int',
		'cached_input_tokens' => 'int',
		'input_cost' => 'float',
		'output_cost' => 'float',
		'total_cost' => 'float',
		'exchange_rate' => 'float',
		'cost_in_inr' => 'float',
		'latency_ms' => 'int'
	];

	protected $fillable = [
		'ai_run_id',
		'input_tokens',
		'output_tokens',
		'cached_input_tokens',
		'input_cost',
		'output_cost',
		'total_cost',
		'currency',
		'exchange_rate',
		'cost_in_inr',
		'latency_ms'
	];

	public function ai_run()
	{
		return $this->belongsTo(AiRun::class);
	}
}
