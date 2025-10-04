<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Friend extends Model
{
    protected $fillable = [
        'request_from',
        'request_to',
        'is_accepted',
    ];

    // Get the user who sent the request
    public function requester()
    {
        return $this->belongsTo(User::class, 'request_from');
    }
    
    // Get the user who received the request
    public function requested()
    {
        return $this->belongsTo(User::class, 'request_to');
    }
    
    // Legacy relationships for backward compatibility
    public function tutor(){
        return $this->belongsTo(Tutor::class, 'request_to');
    }
    
    public function student()
    {
        return $this->belongsTo(Student::class, 'request_from');
    }
}
