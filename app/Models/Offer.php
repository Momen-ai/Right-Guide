<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{

    protected $fillable = [
        'title',
        'Original_price',
        'Discount_percentage',
        'hospitals_id',
        'doctors_id',
    ];

    function hospital(){
        return $this->belongsTo(Hospital::class, 'hospitals_id')->withDefault();
    }
    function doctor(){
        return $this->belongsTo(Doctor::class, 'doctors_id')->withDefault();
    }


    function image(){
        return $this->morphOne(Image::class, 'imageable');
    }

    //
}
