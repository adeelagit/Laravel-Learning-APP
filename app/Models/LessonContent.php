<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonContent extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'type', 'file_path', 'grade_id', 'topic_id'];
    
    public function grade(){
        return $this->belongsTo(Grade::class);
    }

    public function topic(){
        return $this->belongsTo(Topic::class);
    }

    public function skillType()
    {
        return $this->belongsTo(SkillType::class,'skill_type_id','id');
    }
}
