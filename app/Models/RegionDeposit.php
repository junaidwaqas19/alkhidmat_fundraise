<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegionDeposit extends Model
{
    protected $table = 'region_deposits';
    protected $guarded = ['id'];

    protected $casts = [
        'detail' => 'object'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function gateway()
    {
        return $this->belongsTo(Gateway::class, 'method_code', 'code');
    }

    // scope
    public function scopeGateway_currency()
    {
        return GatewayCurrency::where('method_code', $this->method_code)->where('currency', $this->method_currency)->first();
    }

    public function scopeBaseCurrency()
    {
        return $this->gateway->crypto == 1 ? 'USD' : $this->method_currency;
    }

    public function scopePending($query)
    {
        return $query->where('status', 2);
    }

    public function scopeSuccess($query)
    {
        return $query->where('status', 1);
    }

    public function scopeCancel($query)
    {
        return $query->where('status', 3);
    }

    public function purpose()
    {
        return $this->belongsTo(GeneralDonationProgram::class);
    }

    public function userId()
    {
        return $this->hasManyThrough(User::class, GeneralDonationProgram::class, 'user_id', 'general_donation_program_id', 'id', 'id');
    }
}
