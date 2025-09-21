<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserLogin extends Model
{
    protected $guarded = ['id'];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeManager($query){
        $query->whereHas('user',function ($q){
            $q->manager();
        });

        return $query;
    }

    public function scopeDonor($query){
        $query->whereHas('user',function ($q){
            $q->donor();
        });

        return $query;
    }

    public function scopeBlogger($query){
        $query->whereHas('user',function ($q){
            $q->blogger();
        });

        return $query;
    }
}
