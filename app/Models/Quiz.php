<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'grade_id', 'topic_id'];

    public function grade() {
        return $this->belongsTo(Grade::class);
    }

    public function topic() {
        return $this->belongsTo(Topic::class);
    }

    public function questions() {
        return $this->belongsToMany(PracticeQuestion::class, 'quiz_questions');
    }
}
