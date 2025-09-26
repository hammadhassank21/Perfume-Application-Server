<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answers extends Model
{
    public function question()
    {
        return $this->belongsTo(Questions::class, "question_id");
    }
}
