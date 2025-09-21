<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralDonationTransaction extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['cart' => 'json'];
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'message',
        'cart',
        'total',
        'status',
        'success_indicator',
        'region_id',
        'order_id',
        'receipt'
    ];
    public static $INCOMPLETE = 0;
    public static $PENDING = 2;
    public static $SUCCESS = 1;
    public static $CANCELLED = 3;
    public function region(){
        return $this->belongsTo(Region::class);
    }

    public function getFullnameAttribute(){
        return $this->first_name . ' ' . $this->last_name;
    }

    public function scopePending($query)
    {
        return $query->where('status', self::$PENDING);
    }

    public function scopeSuccess($query)
    {
        return $query->where('status', self::$SUCCESS);
    }

    public function scopeCancel($query)
    {
        return $query->where('status', self::$CANCELLED);
    }

    public function scopeIncomplete($query)
    {
        return $query->where('status', self::$INCOMPLETE);
    }

    public function getStatusTextAttribute(){
        switch($this->status){
            case self::$SUCCESS:
                return 'Successfull';
                break;
            case self::$PENDING:
                return 'Pending';
                break;
            case self::$CANCELLED:
                return 'Cancelled';
                break;
            case self::$INCOMPLETE:
                return 'Incomplete';
                break;
        }
    }
}
