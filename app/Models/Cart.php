<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $guarded = ['id'];
    protected $table = "cart";

    public function user()
    {
        return $this->belongsTo(User::class)->donor();
    }

    public function campaign(){
        return $this->belongsTo(Campaign::class);
    }
}
