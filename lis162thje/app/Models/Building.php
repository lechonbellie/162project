<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Building extends Model

{
    use SoftDeletes;

    protected $fillable = [
        'building_name',
        'building_type',
        'latitude',
        'longtitude',
        'description',
    ];

    public function stopDistances()
{
    return $this->hasMany(StopDistance::class);
}

}
