<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScentsMeta extends Model
{

    protected $table = 'scents_meta';

    protected $fillable = ['scent_id', 'parent', 'key', 'value', 'value2'];

    public function scent()
    {
        return $this->belongsTo(Scents::class, 'scent_id');
    }
}
