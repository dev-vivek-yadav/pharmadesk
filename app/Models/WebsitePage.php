<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class WebsitePage
 * 
 * @property int $id
 * @property int $store_id
 * @property string $title
 * @property string $slug
 * @property string $page_type
 * @property array|null $content
 * @property string $status
 * @property bool $is_homepage
 * @property int $sort_order
 * @property int|null $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int|null $homepage_store_id
 * 
 * @property Store $store
 * @property User|null $user
 * @property Collection|AiContentGeneration[] $ai_content_generations
 * @property Collection|WebsitePageVersion[] $website_page_versions
 * @property WebsiteSeoSetting|null $website_seo_setting
 *
 * @package App\Models
 */
class WebsitePage extends Model
{
	use SoftDeletes;
	protected $table = 'website_pages';

	protected $casts = [
		'store_id' => 'int',
		'content' => 'json',
		'is_homepage' => 'bool',
		'sort_order' => 'int',
		'created_by' => 'int',
		'homepage_store_id' => 'int'
	];

	protected $fillable = [
		'store_id',
		'title',
		'slug',
		'page_type',
		'content',
		'status',
		'is_homepage',
		'sort_order',
		'created_by',
		'homepage_store_id'
	];

	public function store()
	{
		return $this->belongsTo(Store::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'created_by');
	}

	public function ai_content_generations()
	{
		return $this->hasMany(AiContentGeneration::class);
	}

	public function website_page_versions()
	{
		return $this->hasMany(WebsitePageVersion::class);
	}

	public function website_seo_setting()
	{
		return $this->hasOne(WebsiteSeoSetting::class);
	}
}
