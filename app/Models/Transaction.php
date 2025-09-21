<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = "transactions";

    protected  $guarded = ['id'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeDonor($query){
        return $query->whereHas('user', function ($q){
            $q->where('type','donor');
        });
    }

    public function scopeManager($query){
        return $query->whereHas('user', function ($q){
            $q->where('type','manager');
        });
    }

}
