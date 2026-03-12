<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{

        protected $fillable = ['name'];


    function doctors(){
        return $this->hasMany(Doctor::class);
    }

    function blogs(){
        return $this->hasMany(Post::class);
    }

    function orders(){
        return $this->hasMany(Order::class);
    }

    function image(){
        return $this->morphOne(Image::class, 'imageable');
    }

    function hospital(){
        return $this->belongsToMany(Hospital::class);
    }
    //
}
