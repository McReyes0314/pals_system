<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentNotification extends Model
{
    protected $table = 'student_notification';

    protected $fillable = [
        'student_id',
        'type',
        'message',
        'is_read',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
