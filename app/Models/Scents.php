<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\LikeDislike;

class Scents extends Model
{
    protected $fillable = [
        'name',
        'brand_name',
        'description',
        'winter',
        'summer',
        'autumn',
        'spring'
    ];

    public function metas()
    {
        return $this->hasMany(ScentsMeta::class, 'scent_id');
    }

    public function images()
    {
        return $this->metas()->where('parent', 'image');
    }

    public function notesMeta()
    {
        return $this->metas()->where('parent', 'note');
    }


    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favourites', 'scent_id', 'user_id');
    }
    public function reactions()
{
    return $this->hasMany(LikeDislike::class, 'scent_id');
}
public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

}
