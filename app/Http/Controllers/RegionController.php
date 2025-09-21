<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Donation;
use App\Models\ExtendCampaign;
use App\Models\Region;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RegionController extends Controller
{

    public function __construct()
    {
        $this->activeTemplate = activeTemplate();
    }

    public function index(){
        $page_title = 'All Regions';
        $regions = Region::where(['mode'=>1])->whereHas('user')->get();

        return view($this->activeTemplate.'regions.index',compact('page_title','regions'));

    }

    public function regionCampaigns($slug,$id){

        $now = Carbon::now();
        $region = Region::where('mode',1)->where('slug',$slug)->where('id',$id)->first();
        $page_title = 'All Campaigns in ' . $region->name ;
        $campaigns = Campaign::whereHas('region',function($query) use ($slug){
            $query->where('mode','1')->where('slug',$slug);
        })->where('stop_status',0)->where('approval',1)->where('complete_status',0)->where('deadline','>',$now)->latest()->filters(request('category'))->paginate(9);
        $categoryFilter = request('category') ?? '';
        $categories = Category::where('mode',1)->get();

        return view($this->activeTemplate.'regions.campaigns',compact('region','campaigns','categories','categoryFilter','page_title'));
    }

    public function userCampaigns($region_slug,$region_id,$username,$user_id){
        $now = Carbon::now();
        $region = Region::where('mode',1)->where('slug',$region_slug)->where('id',$region_id)->first();
        $user = User::where('status',1)
            ->where('username',$username)
            ->where('id',$user_id)
            ->first();
        $page_title = 'All Campaigns in ' . $region->name ;
        $campaigns = Campaign::whereHas('region',function($query) use ($region_slug){
            $query->where('mode','1')->where('slug',$region_slug);
            })
            ->whereHas('user',function($query) use ($username, $user_id){
                $query->where('status','1')
                    ->where('id',$user_id)
                    ->where('username',$username);
            })
            ->where('stop_status',0)
            ->where('approval',1)
            ->where('complete_status',0)
            ->where('deadline','>',$now)
            ->latest()
            ->filters(request('category'))
            ->paginate(9);
        $categoryFilter = request('category') ?? '';
        $categories = Category::where('mode',1)->get();
        return view($this->activeTemplate.'regions.user.campaigns',compact('user','region','campaigns','categories','categoryFilter','page_title'));
    }
}
