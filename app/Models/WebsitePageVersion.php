<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class WebsitePageVersion
 * 
 * @property int $id
 * @property int $website_page_id
 * @property int $version_number
 * @property string $title
 * @property array $content
 * @property string|null $change_summary
 * @property int|null $created_by
 * @property Carbon|null $created_at
 * 
 * @property WebsitePage $website_page
 * @property User|null $user
 *
 * @package App\Models
 */
class WebsitePageVersion extends Model
{
	protected $table = 'website_page_versions';
	public $timestamps = false;

	protected $casts = [
		'website_page_id' => 'int',
		'version_number' => 'int',
		'content' => 'json',
		'created_by' => 'int'
	];

	protected $fillable = [
		'website_page_id',
		'version_number',
		'title',
		'content',
		'change_summary',
		'created_by'
	];

	public function website_page()
	{
		return $this->belongsTo(WebsitePage::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'created_by');
	}
}
