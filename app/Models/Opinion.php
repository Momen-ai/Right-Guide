<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opinion extends Model
{

        protected $fillable = [
            'user_name',
            'message'
        ];

    function rate(){
        return $this->morphOne(Rate::class, 'rateable');
    }
    //
}
