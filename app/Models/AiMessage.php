<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AiMessage
 * 
 * @property int $id
 * @property int $conversation_id
 * @property int|null $ai_run_id
 * @property string $role
 * @property string|null $content
 * @property array|null $structured_content
 * @property int $sequence_number
 * @property int|null $token_count
 * @property Carbon|null $created_at
 * 
 * @property AiConversation $ai_conversation
 * @property AiRun|null $ai_run
 *
 * @package App\Models
 */
class AiMessage extends Model
{
	protected $table = 'ai_messages';
	public $timestamps = false;

	protected $casts = [
		'conversation_id' => 'int',
		'ai_run_id' => 'int',
		'structured_content' => 'json',
		'sequence_number' => 'int',
		'token_count' => 'int'
	];

	protected $fillable = [
		'conversation_id',
		'ai_run_id',
		'role',
		'content',
		'structured_content',
		'sequence_number',
		'token_count'
	];

	public function ai_conversation()
	{
		return $this->belongsTo(AiConversation::class, 'conversation_id');
	}

	public function ai_run()
	{
		return $this->belongsTo(AiRun::class);
	}
}
