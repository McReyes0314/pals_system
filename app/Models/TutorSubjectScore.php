<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutorSubjectScore extends Model
{
    protected $table = 'tutor_subject_score';
    
    protected $fillable = [
        'tutor_id',
        'subject_id',
        'score',
        'is_passed'
    ];

    public function tutor()
    {
        return $this->belongsTo(Tutor::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
