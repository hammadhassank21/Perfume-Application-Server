<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quizs extends Model
{

    protected $table = 'quizzes';

    


    public function questions()
    {
        return $this->hasMany(Questions::class, 'quiz_id');
    }
}
