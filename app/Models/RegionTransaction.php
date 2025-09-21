<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegionTransaction extends Model
{
    protected $table = "region_transactions";

    protected  $guarded = ['id'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeManager($query){
        return $query->whereHas('user', function ($q){
            $q->where('type','manager');
        });
    }

}
