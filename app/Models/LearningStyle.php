<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningStyle extends Model
{
    protected $table = 'learning_style';
    protected $fillable = ['student_id', 'learning_style_type_id'];

    public function student(){
        return $this->belongsTo(Student::class);
    }

    public function learningStyleType(){
        return $this->belongsTo(LearningStyleType::class);
    }
}
