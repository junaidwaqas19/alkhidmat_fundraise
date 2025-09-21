<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WithdrawSetting extends Model
{
    protected $guarded = ['id'];
    protected $table = "withdraw_settings";

    protected $casts = [
        'user_data' => 'object',
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->where('type','=','manager');
    }
}
