<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_en',
        'question_ar',
        'answer_en',
        'answer_ar',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get localized question
     */
    public function getQuestionAttribute(): string
    {
        return lang_text($this->question_en, $this->question_ar);
    }

    /**
     * Get localized answer
     */
    public function getAnswerAttribute(): string
    {
        return lang_text($this->answer_en, $this->answer_ar);
    }
}
