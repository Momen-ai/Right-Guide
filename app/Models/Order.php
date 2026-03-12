<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{

    protected $fillable = [
            'user_id',
            'hospitals_id'  ,
            'specialties_id',
            'next_step' ,
            'visit_date',
            'file_path'

    ];

    function user(){
        return $this->belongsTo(User::class)->withDefault();
    }

    function hospital(){
        return $this->belongsTo(Hospital::class, 'hospitals_id')->withDefault();
    }

    function specialty(){
        return $this->belongsTo(Specialty::class, 'specialties_id')->withDefault();
    }


    //
}
