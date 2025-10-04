<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $fillable = [
        'admin_id',
        'user_id',
        'action'
    ];
    
    public function user(){
        return $this->belongsTo(User::class, 'admin_id');
    }
    
    public function student(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
