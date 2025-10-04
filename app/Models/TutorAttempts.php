<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutorAttempts extends Model
{
    protected $table = 'subject_attempts';
    
    protected $fillable = [
        'tutor_id',
        'subject_id',
        'attempt_number'
    ];

    public function tutor()
    {
        return $this->belongsTo(Tutor::class);
    }
}
