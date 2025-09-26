<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layers extends Model
{
    protected $fillable = [
        "user_id",
        "collection_id",
        "layer_name",
        "brand_name",
        "image"

    ];
    public function getBrandsAttribute()
    {
        return json_decode($this->brand_name, true) ?? [];
    }
     public function collection()
    {
        return $this->belongsTo(Collections::class, 'collection_id');
    }
    
    
     public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    
    
    
    
}
