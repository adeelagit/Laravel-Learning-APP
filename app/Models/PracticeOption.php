<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PracticeOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'practice_question_id',
        'option_text',
        'is_correct'
    ];

    public function question()
    {
        return $this->belongsTo(PracticeQuestion::class);
    }
}
