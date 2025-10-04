<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_id',
        'id_file',
        'is_verified',
        'learning_preferences',
        'user_id'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function tutor(){
        return $this->hasOne(Tutor::class, 'student_id', 'id');
    }

    public function studentNotifications()
    {
        return $this->hasMany(StudentNotification::class);
    }

    /**
     * Get the full URL for the ID file
     */
    public function getIdFileUrlAttribute()
    {
        if ($this->id_file) {
            return asset('storage/' . $this->id_file);
        }
        return null;
    }

}
