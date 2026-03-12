<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{

    protected $fillable = [
            'title',
            'excerpt',
            'body',
            'specialty_id',
            'category_id'
    ];



    function specialty(){
        return $this->belongsTo(Specialty::class)->withDefault();
    }

    function category(){
        return $this->belongsTo(Category::class)->withDefault();
    }

    function image(){
        return $this->morphOne(Image::class, 'imageable');
    }


    //
}
