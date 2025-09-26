<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admins extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    public function metaData()
    {
        return $this->hasMany(adminMeta::class, "admin_id");
    }
}
