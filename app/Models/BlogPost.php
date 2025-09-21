<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    protected $table = 'blog_posts';
    protected $guarded = [];

    public function comment(){
        return $this->hasMany(BlogComment::class);
    }
    public function category()
    {
        return $this->belongsTo(BlogCategory::class);
    }
    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function scopeActive($query){
        return $query->where('status',1);
    }

    public function scopePending($query){
        return $query->where('status',0);
    }

    public function scopeRejected($query){
        return $query->where('status',2);
    }

    public function scopeFilter($query, $filters)
    {
        if($month = @$filters['month']){
            $query->whereMonth('created_at',Carbon::parse($month)->month );
        }

        if($year = @$filters['year']){
            $query->whereYear('created_at',$year);
        }

        if($category = @$filters['category']){
            $query->whereHas('category',function($q) use ($category){
                $q->where('slug',$category);
            });
        }
    }

    public function getIsRejectedAttribute(){
        return $this->status == 2;
    }

    public function getIsPendingAttribute(){
        return $this->status == 0;
    }

    public function getIsActiveAttribute(){
        return $this->status == 1;
    }

    public function getShortTitleAttribute(){
        return Str::limit($this->title,30);
    }

    public function getStatusNameAttribute(){
        switch($this->status){
            case '0':
                return 'Pending';
                break;
            case '1':
                return 'Active';
                break;
            case '2':
                return 'Rejected';
                break;
        }
    }

    public function blogger(){
        return $this->belongsTo(User::class,'blogger_id');
    }
}
