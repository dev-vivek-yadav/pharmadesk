<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class WebsiteSeoSetting
 * 
 * @property int $id
 * @property int $store_id
 * @property int|null $website_page_id
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property string|null $canonical_url
 * @property string|null $og_title
 * @property string|null $og_description
 * @property string|null $og_image_path
 * @property bool $robots_index
 * @property bool $robots_follow
 * @property array|null $structured_data
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Store $store
 * @property WebsitePage|null $website_page
 *
 * @package App\Models
 */
class WebsiteSeoSetting extends Model
{
	protected $table = 'website_seo_settings';

	protected $casts = [
		'store_id' => 'int',
		'website_page_id' => 'int',
		'robots_index' => 'bool',
		'robots_follow' => 'bool',
		'structured_data' => 'json'
	];

	protected $fillable = [
		'store_id',
		'website_page_id',
		'meta_title',
		'meta_description',
		'canonical_url',
		'og_title',
		'og_description',
		'og_image_path',
		'robots_index',
		'robots_follow',
		'structured_data'
	];

	public function store()
	{
		return $this->belongsTo(Store::class);
	}

	public function website_page()
	{
		return $this->belongsTo(WebsitePage::class);
	}
}
