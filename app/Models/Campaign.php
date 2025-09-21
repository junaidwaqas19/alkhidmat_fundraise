<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Campaign extends Model
{
    protected $guarded = ['id'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function region(){
        return $this->belongsTo(Region::class);
    }

    public function donation(){
        return $this->hasMany(Donation::class);
    }

    public function deposit(){
        return $this->hasMany(Deposit::class);
    }

    public function withdrawal(){
        return $this->hasMany(Withdrawal::class);
    }

    public function queued_withdrawal(){
        return $this->hasMany(Withdrawal::class)->where('status','<>',3);
    }

    public function complete_donation(){
        return $this->hasMany(Donation::class)->where('payment_status','=',1);
    }

    public function complete_deposit(){
        return $this->hasMany(Deposit::class)->where('status','=',1);
    }

    public function complete_withdrawal(){
        return $this->hasMany(Withdrawal::class)->where('status','=',1);
    }

    public function comments(){
        return $this->hasMany(Comment::class);
    }

    public function scopeFilters($query, $filters){
         if($category = @$filters){
            $query->whereHas('category',function($q) use($category){
                $q->where('name',$category);
         });
        }
    }

    public function scopeFinished($query){
        $query->where('approval',1)
            ->where('complete_status',0)
            ->whereDate('deadline', '<', Carbon::now())
            ->where('expired','0')
            ->where('rejected',0);
    }

    public function scopePending($query){
        $query->where('approval',0)->where('rejected',0);
    }

    public function scopeRejected($query){
        $query->where('rejected',1);
    }

    public function scopeApproved($query){
        $query->where('approval',1)->where('complete_status',0)->where('rejected',0)->where('expired',0)->where('stop_status',0);
    }

    public function scopePaused($query){
        $query->where('approval',1)->where('complete_status',0)->where('rejected',0)->where('expired',0)->where('stop_status',1);
    }

    public function scopeSuccessfull($query){
        $query->where('approval',1)->where('complete_status',1);
    }

    public function scopeExpired($query){
        $query->where('approval',1)->where('expired',1);
    }

    public function getShortTitleAttribute(){
        return Str::limit($this->title,30);
    }

    public function getRaisedAttribute(){
        return $this->complete_deposit->sum('amount');
    }

    public function getBalanceAttribute(){
        return ($this->complete_deposit->sum('amount') - $this->complete_withdrawal->sum('amount'));
    }

    public function getPercentAttribute(){
        $percent = $this->complete_deposit->sum('amount') * 100 / $this->goal;
        return ($percent > 100) ? 100 : $percent ;
    }

    public function getWithdrawnAttribute(){
        return $this->complete_withdrawal->sum('amount');
    }

    public function setSlugAttribute($value)
    {
        $this->attributes['slug'] = str_replace(" ", '-',$value);
    }

    public function getStatusTextAttribute(){
        if($this->is_rejected)
            return _('Un-Approved');
        if($this->is_completed)
            return _('Completed');
        if($this->is_expired && !$this->is_goal_achieved)
            return _('Expired');

        if($this->is_pending)
            return _('Pending');

        if($this->is_paused)
            return _('Paused');

        if($this->is_running)
            return _('Runing');
    }

    public function getIsApprovedAttribute(){
        return $this->rejected == 0 && $this->approval == 1;
    }

    public function getIsRejectedAttribute(){
        return $this->rejected == 1 && $this->approval == 0;
    }

    public function getIsCompletedAttribute(){

        return $this->complete_status == 1;
    }

    public function getIsGoalAchievedAttribute(){
        return ($this->complete_deposit->sum('amount') >= $this->goal);
    }

    public function getIsExpiredAttribute(){
        return $this->expired == 1;
    }

    public function getIsPendingAttribute(){
        return ($this->rejected !== 1 && $this->approval == 0);
    }

    public function getIsRunningAttribute(){
        return ($this->is_approved == 1 && $this->expired == 0 && $this->complete_status == 0 && $this->stop_status == 0);
    }

    public function getIsPausedAttribute(){
        return ($this->is_approved == 1 && $this->expired == 0 && $this->complete_status == 0 && $this->stop_status == 1);
    }

    public function getIsDonatableAttribute(){
        return $this->is_running;
    }

    public function getStatusClassAttribute(){

        if($this->is_rejected)
            return _('text-danger');
        if($this->is_completed)
            return _('text-success');
        if($this->is_expired && !$this->is_goal_achieved)
            return _('text-danger');

        if($this->is_pending)
            return _('text-warning');

        if($this->is_paused)
            return _('text-error');

        if($this->is_running)
            return _('text-success');
    }

    public function getEditableAttribute(){
        if(Carbon::now() > $this->dealine)
            return false;
        if($this->rejected)
            return false;
        if($this->approval !== 0)
            return false;

        return true;
    }

    public function getDeletableAttribute(){
        return false;
        if($this->rejected)
            return false;
        if($this->approval !== 0)
            return false;

        return true;
    }

    public function getWithdrawableAttribute(){
        if($this->is_completed && $this->balance >= 1){
            if($this->queued_withdrawal->count('id') <= 0){
                return true;
            }
        }
        return  false;
    }

    public function getPausableAttribute(){
        if($this->rejected){
            return false;
        } else {
            if($this->deadline < Carbon::now()){
                return false;
            }
            if($this->approval == 0){
                return false;
            } else {
                if($this->complete_status == 1){
                    return false;
                }
            }
        }
        return true;
    }

    public function getCompletableAttribute(){
        if($this->rejected){
            return false;
        } else {
            if($this->deadline < Carbon::now()){
                return false;
            }
            if($this->approval == 0){
                return false;
            } else {
                if($this->complete_status == 1){
                    return false;
                }
            }
        }

        return true;
    }

    public function getAddressAttribute()
    {
        return $this->user->address->address.' ,'. $this->user->address->city.', '. $this->user->address->state .', '. $this->user->address->zip.', '. $this->user->address->country.'.' ;
    }

    protected $casts = [
        'faq_title' => 'json',
        'faq_answer' => 'json',
        'update_title' => 'json',
        'update_description' => 'json',
    ];
}
