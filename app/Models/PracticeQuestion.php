<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PracticeQuestion extends Model
{
    use HasFactory;

    protected $fillable = ['grade_id', 'topic_id', 'question_text', 'question_type'];


    public function grade() {
        return $this->belongsTo(Grade::class);
    }

    public function topic() {
        return $this->belongsTo(Topic::class);
    }

    public function options()
    {
        return $this->hasMany(PracticeOption::class);
    }
}
