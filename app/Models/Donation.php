<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $guarded = ['id'];


    public function campaign(){
        return $this->belongsTo(Campaign::class);
    }

    public function deposit(){
        return $this->hasOne(Deposit::class);
    }

    public function scopePending($query){
        return $query->where('payment_status','=',0);
    }

    public function scopeApproved($query){
        return $query->where('payment_status','=',1);
    }

    public function scopeFilter($query,$filters)
    {
        if($donor = @$filters){

            $query->whereHas('campaign',function($q) use ($donor){
                $q->where('id',$donor['counter']);
            });
        }
    }



}
