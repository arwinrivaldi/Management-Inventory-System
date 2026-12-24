<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RagMessage extends Model
{
    protected $fillable = [
        'conversation_id',
        'role',
        'content',
        'sources',
        'model',
        'usage',
    ];

    protected $casts = [
        'sources' => 'array',
        'usage' => 'array',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(
            RagConversation::class,
            'conversation_id'
        );
    }
}
