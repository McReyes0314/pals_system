<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningStyleType extends Model
{
    protected $table = 'learning_style_types';
    protected $fillable = ['name', 'description', 'icon'];

    public function learningStyles()
    {
        return $this->hasMany(LearningStyle::class);
    }
}
