<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutorAvailability extends Model
{
    protected $table = 'tutor_availabilities';
    
    protected $fillable = [
        'tutor_id',
        'subject_id',
        'date',
        'start_time',
        'end_time',
        'status',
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
