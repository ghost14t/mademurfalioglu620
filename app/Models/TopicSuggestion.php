<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Ek özellik #22: Okuyucunun önerdiği rota / konu.
 */
class TopicSuggestion extends Model
{
    protected $fillable = ['user_id', 'name', 'email', 'topic', 'message', 'status'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
