<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class StoreDomain
 * 
 * @property int $id
 * @property int $store_id
 * @property string $domain
 * @property string $type
 * @property string $status
 * @property string|null $verification_method
 * @property string|null $verification_token
 * @property Carbon|null $verified_at
 * @property string|null $ssl_status
 * @property Carbon|null $ssl_issued_at
 * @property Carbon|null $ssl_expires_at
 * @property bool $is_primary
 * @property bool $is_verified
 * @property Carbon|null $last_checked_at
 * @property string|null $failure_reason
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int|null $primary_store_id
 * 
 * @property Store $store
 *
 * @package App\Models
 */
class StoreDomain extends Model
{
	use SoftDeletes;
	protected $table = 'store_domains';

	protected $casts = [
		'store_id' => 'int',
		'verified_at' => 'datetime',
		'ssl_issued_at' => 'datetime',
		'ssl_expires_at' => 'datetime',
		'is_primary' => 'bool',
		'is_verified' => 'bool',
		'last_checked_at' => 'datetime',
		'primary_store_id' => 'int'
	];

	protected $hidden = [
		'verification_token'
	];

	protected $fillable = [
		'store_id',
		'domain',
		'type',
		'status',
		'verification_method',
		'verification_token',
		'verified_at',
		'ssl_status',
		'ssl_issued_at',
		'ssl_expires_at',
		'is_primary',
		'is_verified',
		'last_checked_at',
		'failure_reason',
		'primary_store_id'
	];

	public function store()
	{
		return $this->belongsTo(Store::class);
	}
}
