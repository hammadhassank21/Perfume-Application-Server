<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Collections extends Model
{
    public function fragranceFamily()
    {
        return $this->belongsTo(FragranceFamilies::class, 'fragrance_family');
    }

    public function noteDetails()
    {
        return $this->belongsToMany(Notes::class, 'collection_note', 'collection_id', '');
    }
    
     public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
