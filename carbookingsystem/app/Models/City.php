<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Car;
class City extends Model
{
    protected $fillable = ['name','state'];

    public function cars()
    {
        return $this->hasMany(Car::class);
    }
}
