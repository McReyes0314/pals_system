<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutorNotification extends Model
{
    protected $table = 'tutor_notifications';

    protected $fillable = [
        'tutor_id',
        'type',
        'message',
        'is_read',
    ];

    public function tutor()
    {
        return $this->belongsTo(Tutor::class);
    }
}
