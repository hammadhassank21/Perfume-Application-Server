<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scents;
use App\Models\User;

class LikeDislike extends Model
{
     
    protected $table = "like_dislike_sents";
    protected $fillable = [
        'user_id',
        'scent_id',
        'like_dislike',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }    

    public function scent()
    {
        return $this->belongsTo(Scents::class);
    }
    
}
