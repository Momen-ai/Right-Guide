<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{

    protected $fillable = [
        'name',
        'address',
        'bio',
        'builder_year',
        'beds',
    ];

    function offers(){
        return $this->hasMany(Offer::class);
    }

    function orders(){
        return $this->hasMany(Order::class);
    }

    function rate(){
        return $this->morphOne(Rate::class, 'rateable');
    }

    function image(){
        return $this->morphOne(Image::class, 'imageable');
    }

    function specialty(){
        return $this->belongsToMany(Specialty::class);
    }

    function doctors(){
        return $this->belongsToMany(Doctor::class);
    }
    //
}
