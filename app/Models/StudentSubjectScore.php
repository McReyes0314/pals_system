<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSubjectScore extends Model
{
    protected $table = 'student_subject_score';
    
    protected $fillable = [
        'student_id',
        'subject_id',
        'score'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
