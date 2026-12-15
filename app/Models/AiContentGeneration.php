<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AiContentGeneration
 * 
 * @property int $id
 * @property int $organization_id
 * @property int $store_id
 * @property int|null $website_page_id
 * @property int $ai_run_id
 * @property string $content_type
 * @property string $language
 * @property array|null $input_data
 * @property string|null $generated_content
 * @property string $status
 * @property int|null $approved_by
 * @property Carbon|null $approved_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Organization $organization
 * @property Store $store
 * @property WebsitePage|null $website_page
 * @property AiRun $ai_run
 * @property User|null $user
 *
 * @package App\Models
 */
class AiContentGeneration extends Model
{
	protected $table = 'ai_content_generations';

	protected $casts = [
		'organization_id' => 'int',
		'store_id' => 'int',
		'website_page_id' => 'int',
		'ai_run_id' => 'int',
		'input_data' => 'json',
		'approved_by' => 'int',
		'approved_at' => 'datetime'
	];

	protected $fillable = [
		'organization_id',
		'store_id',
		'website_page_id',
		'ai_run_id',
		'content_type',
		'language',
		'input_data',
		'generated_content',
		'status',
		'approved_by',
		'approved_at'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function store()
	{
		return $this->belongsTo(Store::class)
					->where('stores.id', '=', 'ai_content_generations.store_id')
					->where('stores.organization_id', '=', 'ai_content_generations.organization_id');
	}

	public function website_page()
	{
		return $this->belongsTo(WebsitePage::class);
	}

	public function ai_run()
	{
		return $this->belongsTo(AiRun::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'approved_by');
	}
}
