<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'photo_file_name',
        'role_id',
        'is_active',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function logs(){
        return $this->hasMany(Log::class, 'admin_id');
    }

    public function student(){
        return $this->hasOne(Student::class);
    }

    public function tutor(){
        return $this->hasOneThrough(Tutor::class, Student::class, 'user_id', 'student_id', 'id', 'id');
    }

    protected $hidden = [
        'password',
    ];
}
