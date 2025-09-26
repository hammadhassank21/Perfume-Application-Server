<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScentOfTheDays extends Model
{


    protected $table = 'scent_of_the_days';



    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scent()
    {
        return $this->belongsTo(Scents::class);
    }


    public function collection()
    {
        return $this->belongsTo(Collections::class, 'collection_id');
    }

    public function layer()
    {
        return $this->belongsTo(Layers::class, 'layer_id');
    }
}
