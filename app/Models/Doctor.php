<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{

    protected $fillable = [
        'name',
        'specialty_id',
        'bio'
    ];

    function specialty(){
        return $this->belongsTo(Specialty::class);
    }

    function offers(){
        return $this->hasMany(Offer::class);
    }

    function rate(){
        return $this->morphOne(Rate::class, 'rateable');
    }

    function image(){
        return $this->morphOne(Image::class, 'imageable');
    }

    function hospital(){
        return $this->belongsToMany(Hospital::class);
    }

    //
}
