<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'withdraw_information' => 'object'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function method()
    {
        return $this->belongsTo(WithdrawMethod::class, 'method_id');
    }

    public function getIsApprovedAttribute(){
        return $this->status == 1;
    }

    public function getIsPendingAttribute(){
        return $this->status == 2;
    }

    public function getIsRejectedAttribute(){
        return $this->status == 3;
    }

    public function getIsProcessingAttribute(){
        return $this->status == 4;
    }

    public function getIsCompletedAttribute(){
        return $this->status == 5;
    }

    public function scopeApproved()
    {
        return $this->where('status', 1);
    }

    public function scopePending()
    {
        return $this->where('status', 2);
    }

    public function scopeRejected()
    {
        return $this->where('status', 3);
    }

    public function scopeProcessing()
    {
        return $this->where('status', 4);
    }

    public function scopeCompleted()
    {
        return $this->where('status', 5);
    }



    public function getFormattedInfoAttribute()
    {
        $html = '';
        if ($this->withdraw_information != null){
            foreach ($this->withdraw_information as $k => $val) {
                if ($val->type == 'file') {
                    $html .= '<div class="row mt-4">
                                    <div class="col-md-8">
                                        <h6>{{inputTitle($k)}}</h6>
                                        <img src="' . getImage('assets/images/verify/withdraw/' . $val->field_name) . '" alt=".." >
                                    </div>
                                </div>';
                } else {
                    $html .= '<div class="row">
                                    <div class="col-md-12">
                                        ' . inputTitle($k) . ': ' . $val->field_name . '
                                    </div>
                                </div>';
                }
            }
        }
        return $html;
    }
}
