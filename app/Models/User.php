<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Layers;

class User extends Model
{


    protected $fillable = [
        "identity_report"
    ];



    public function favourites()
{
    return $this->belongsToMany(Scents::class, 'favourites', 'user_id', 'scent_id');
}

public function layers()
{
    return $this->hasMany(Layers::class, 'user_id');
}

public function collection()
{
    return $this->belongsTo(Collections::class, 'user_id', 'id');
}
public function scentOfTheDays()
{
    return $this->hasMany(ScentOfTheDays::class, 'user_id');
}
 
    // public function subjectInfo()
    // {
    //     return $this->belongsTo(Subjects::class, 'subject_id');
    // }

    // public function frequencyInfo()
    // {
    //     return $this->belongsTo(Frequencies::class, 'frequency_id');
    // }

    // public function subscriptionInfo()
    // {
    //     return $this->belongsTo(Subscriptions::class, 'subscription_id');
    // }
}
