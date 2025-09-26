<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAnswers extends Model
{
    protected $table = 'user_answers';


    protected $fillable = [
        "user_id",
        "question",
        "answer"
    ];
}
