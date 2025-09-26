<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Questions extends Model
{
    public function quiz()
    {
        return $this->belongsTo(Quizs::class, 'quiz_id');
    }

    public function answers()
    {
        return $this->hasMany(Answers::class, 'question_id');
    }
}
