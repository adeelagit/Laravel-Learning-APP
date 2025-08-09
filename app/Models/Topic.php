<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'grade_id'];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function lessonContents()
    {
        return $this->hasMany(LessonContent::class);
    }
}
