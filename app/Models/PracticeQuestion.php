<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PracticeQuestion extends Model
{
    use HasFactory;

    protected $fillable = ['grade_id', 'topic_id', 'question_text', 'options', 'correct_answer'];

    protected $casts = [
        'options' => 'array',
    ];

    public function grade() {
        return $this->belongsTo(Grade::class);
    }

    public function topic() {
        return $this->belongsTo(Topic::class);
    }
}
