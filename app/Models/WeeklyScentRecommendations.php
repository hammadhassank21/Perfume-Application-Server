<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyScentRecommendations extends Model
{

    protected $fillable = [
        'user_id',
        'week_number',
        'recommended_collection_ids',
    ];

    protected $casts = [
        'recommended_collection_ids' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function collection()
    {
        return $this->belongsTo(Collections::class, 'collection_id');
    }
}
