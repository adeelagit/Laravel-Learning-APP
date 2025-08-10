<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'grade_id', 'topic_id', 'game_url'];

    public function grade() {
        return $this->belongsTo(Grade::class);
    }

    public function topic() {
        return $this->belongsTo(Topic::class);
    }
}
