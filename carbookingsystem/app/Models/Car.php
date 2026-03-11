<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\City;
use App\Models\Booking;
class Car extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'model',
        'city_id',
        'price_per_day',
        'availability_status'
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
