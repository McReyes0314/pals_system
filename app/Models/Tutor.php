<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tutor extends Model
{
    protected $fillable = [
        'student_id',
        'is_active'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function user()
    {
        return $this->hasOneThrough(User::class, Student::class, 'id', 'id', 'student_id', 'user_id');
    }

    public function tutorSubjects()
    {
        return $this->hasMany(TutorSubject::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'tutor_subject_score', 'tutor_id', 'subject_id')
                    ->wherePivot('is_passed', true);
    }

    public function tutorNotifications()
    {
        return $this->hasMany(TutorNotification::class);
    }
}
