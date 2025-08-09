<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;
    protected $fillable = ['level', 'name'];

    public function topics()
    {
        return $this->hasMany(Topic::class);
    }

    public function lessonContents(){
        return $this->hasMany(LessonContent::class);
    }
}
