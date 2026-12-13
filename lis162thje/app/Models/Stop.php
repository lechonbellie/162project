<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stop extends Model
{
    protected $fillable = [
        'route_id',
        'stop_name',
        'latitude',
        'longitude',
        'location_description',
        'stop_order',
    ];

    // A stop belongs to a route
    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    // A stop has many building distances
    public function stopDistances()
    {
        return $this->hasMany(StopDistance::class);
    }
}
