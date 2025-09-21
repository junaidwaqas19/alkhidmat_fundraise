<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $guarded=['id'];

    public function user(){
        return $this->hasOne(User::class);
    }

    public function campaigns(){
        return $this->hasMany(Campaign::class);
    }

    public function blog(){
        return $this->hasMany(BlogPost::class);
    }

    public function setSlugAttribute($value)
    {
        $this->attributes['slug'] = strtolower($value);
    }

    public function getRouteKeyName(){
        return 'slug';
    }
}
