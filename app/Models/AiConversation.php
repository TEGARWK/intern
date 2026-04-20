<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiConversation extends Model
{
    protected $fillable = [
        'intern_id',
        'title',
        'total_tokens',
        'message_count',
    ];

    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }

    public function messages()
    {
        return $this->hasMany(AiMessage::class, 'conversation_id')->orderBy('created_at');
    }

    public function scopeForIntern($query, $internId)
    {
        return $query->where('intern_id', $internId);
    }
}
