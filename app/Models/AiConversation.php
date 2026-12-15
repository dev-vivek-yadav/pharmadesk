<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AiConversation
 * 
 * @property int $id
 * @property int $organization_id
 * @property int|null $store_id
 * @property int $user_id
 * @property string|null $title
 * @property bool $is_archived
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Organization $organization
 * @property Store|null $store
 * @property User $user
 * @property Collection|AiMessage[] $ai_messages
 *
 * @package App\Models
 */
class AiConversation extends Model
{
	protected $table = 'ai_conversations';

	protected $casts = [
		'organization_id' => 'int',
		'store_id' => 'int',
		'user_id' => 'int',
		'is_archived' => 'bool'
	];

	protected $fillable = [
		'organization_id',
		'store_id',
		'user_id',
		'title',
		'is_archived'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function store()
	{
		return $this->belongsTo(Store::class)
					->where('stores.id', '=', 'ai_conversations.store_id')
					->where('stores.organization_id', '=', 'ai_conversations.organization_id');
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function ai_messages()
	{
		return $this->hasMany(AiMessage::class, 'conversation_id');
	}
}
