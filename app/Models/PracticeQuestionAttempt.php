<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PracticeQuestionAttempt extends Model
{
    use HasFactory;

    protected $fillable = ['student_id','practice_question_id','submitted_options','is_correct'];
    protected $casts = ['submitted_options' => 'array'];

    public function question(){
        return $this->belongsTo(PracticeQuestion::class, 'practice_question_id');
    }
}
