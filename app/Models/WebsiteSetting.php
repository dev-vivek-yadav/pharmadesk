<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class WebsiteSetting
 * 
 * @property int $id
 * @property int $store_id
 * @property string|null $website_name
 * @property string|null $tagline
 * @property string|null $logo_path
 * @property string|null $favicon_path
 * @property string|null $theme
 * @property string|null $primary_color
 * @property string|null $secondary_color
 * @property string|null $contact_email
 * @property string|null $contact_phone
 * @property string|null $whatsapp_number
 * @property string $status
 * @property bool $maintenance_mode
 * @property array|null $configuration
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Store $store
 *
 * @package App\Models
 */
class WebsiteSetting extends Model
{
	protected $table = 'website_settings';

	protected $casts = [
		'store_id' => 'int',
		'maintenance_mode' => 'bool',
		'configuration' => 'json'
	];

	protected $fillable = [
		'store_id',
		'website_name',
		'tagline',
		'logo_path',
		'favicon_path',
		'theme',
		'primary_color',
		'secondary_color',
		'contact_email',
		'contact_phone',
		'whatsapp_number',
		'status',
		'maintenance_mode',
		'configuration'
	];

	public function store()
	{
		return $this->belongsTo(Store::class);
	}
}
