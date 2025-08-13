<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password','grade','status'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function scopeRoleStudent($query){
        return $query->where('role','student');
    }

    public function getStatusTextAttribute(){
        return ($this->status == 1) ? 'Active':'InInactive';
    }

    public function practiceAttempts(){
        return $this->hasMany(\App\Models\PracticeQuestionAttempt::class, 'student_id');    
    }

    protected $appends = ['status_text'];
    protected $dates = ['last_login'];
}
