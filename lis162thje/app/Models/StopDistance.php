<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StopDistance extends Model
{
    protected $fillable = [
        'stop_id',
        'building_id',
        'walking_distance_m',
        'walking_time_minutes',
    ];

    // A stop distance belongs to a stop
    public function stop()
    {
        return $this->belongsTo(Stop::class);
    }

    // A stop distance belongs to a building
    public function building()
    {
        return $this->belongsTo(Building::class);
    }
}