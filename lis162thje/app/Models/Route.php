<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = [
        'user_id',
        'route_name',
        'route_type',
        'description',
    ];

    // A route has many stops
    public function stops()
    {
        return $this->hasMany(Stop::class)->orderBy('stop_order')->orderBy('id');
    }

    // A route belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
