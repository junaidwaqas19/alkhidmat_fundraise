<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralDonationProgram extends Model
{
    // protected $guarded = ['id'];
    protected $fillable=['region_id','name','price','status','icon','unit', 'placeholder', 'month_placeholder','title' ,'factor', 'enable_monthly'];

    // protected $appends = ['image'];

    public function region(){
        return $this->belongsTo(Region::class);
    }

    public function general_donation_transaction(){
        return $this->hasMany(GeneralDonationTransaction::class);
    }

    public function getImageAttribute(){
        return imagePath()['generalDonationProgram']['path'] . $this->icon;
    }

    public function getFullnameAttribute(){
        return $this->first_name . ' ' . $this->last_name;
    }
}
