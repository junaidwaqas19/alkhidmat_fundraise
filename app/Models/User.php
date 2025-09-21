<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'address' => 'object',
        'ver_code_send_at' => 'datetime'
    ];

    public function blog_posts()
    {
        return $this->hasMany(BlogPost::class,'blogger_id');
    }

    public function cart()
    {
        return $this->hasMany(Cart::class,'blogger_id');
    }

    public function withdraw_settings()
    {
        return $this->hasOne(WithdrawSetting::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }
    public function login_logs()
    {
        return $this->hasMany(UserLogin::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class)->orderBy('id','desc');
    }

    public function deposits()
    {
        return $this->hasMany(Deposit::class)->where('status','!=',0);
    }

    public function donor_transactions()
    {
        return $this->hasMany(Transaction::class,'donor_id')->orderBy('id','desc');
    }

    public function donor_deposits()
    {
        return $this->hasMany(Deposit::class,'donor_id')->where('status','!=',0);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class)->where('status','!=',0);
    }

    public function complete_deposits()
    {
        return $this->hasMany(Deposit::class)->where('status','=',1);
    }

    public function complete_withdrawals()
    {
        return $this->hasMany(Withdrawal::class)->where('status','=',1);
    }


    // SCOPES

    public function getFullnameAttribute()
    {
        return $this->firstname . ' ' . $this->lastname;
    }

    public function isDonor()
    {
        return ($this->type == 'donor');
    }

    public function isManager()
    {
        return ($this->type == 'manager');
    }

    public function isBlogger()
    {
        return ($this->type == 'blogger');
    }

    public function isRmd()
    {
        return ($this->type == 'rmd');
    }

    public function scopeDonor($query)
    {
        return $query->where('type', 'donor');
    }

    public function scopeManager($query)
    {
        return $query->where('type', 'manager');
    }

    public function scopeBlogger($query)
    {
        return $query->where('type', 'blogger');
    }

    public function scopeRmd($query)
    {
        return $query->where('type', 'rmd');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeBanned($query)
    {
        return $query->where('status', 0);
    }

    public function scopeAllowedGeneralDonations($query)
    {
        return $query->where('allow_general_donations', 1);
    }

    public function scopeEmailUnverified($query)
    {
        return $query->where('ev', 0);
    }

    public function scopeSmsUnverified($query)
    {
        return $query->where('sv', 0);
    }
    public function scopeEmailVerified($query)
    {
        return $query->where('ev', 1);
    }

    public function scopeSmsVerified($query)
    {
        return $query->where('sv', 1);
    }

    public function getBalanceAttribute(){
        return ($this->complete_deposits->sum('amount') - $this->complete_withdrawals->sum('amount'));
    }

    public function getTotalDepositAttribute(){
        return $this->complete_deposits->sum('amount');
    }

    public function getDomainAttribute(){
        return $this->region->domain;
    }

    public function getTotalWithdrawnAttribute(){
        return $this->complete_withdrawals->sum('amount');
    }
}
