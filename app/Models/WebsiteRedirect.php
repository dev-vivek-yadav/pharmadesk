<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class WebsiteRedirect
 * 
 * @property int $id
 * @property int $store_id
 * @property string $source_path
 * @property string $destination_path
 * @property int $redirect_code
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Store $store
 *
 * @package App\Models
 */
class WebsiteRedirect extends Model
{
	protected $table = 'website_redirects';

	protected $casts = [
		'store_id' => 'int',
		'redirect_code' => 'int',
		'is_active' => 'bool'
	];

	protected $fillable = [
		'store_id',
		'source_path',
		'destination_path',
		'redirect_code',
		'is_active'
	];

	public function store()
	{
		return $this->belongsTo(Store::class);
	}
}
