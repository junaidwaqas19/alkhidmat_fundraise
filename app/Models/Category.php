<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // protected $guarded=['id'];

    protected $fillable=['name','icon','slug','mode'];

    public function campaigns(){
        return $this->hasMany(Campaign::class);
    }

    public function blog(){
        return $this->hasMany(BlogPost::class);
    }

    public function setSlugAttribute($value)
    {
        $this->attributes['slug'] = str_replace(" ","_",strtolower($value));
    }

    public function getRouteKeyName(){
        return 'slug';
    }



}
