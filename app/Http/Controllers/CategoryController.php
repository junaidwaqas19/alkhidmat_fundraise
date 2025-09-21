<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Donation;
use App\Models\ExtendCampaign;
use App\Models\Region;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function __construct()
    {
        $this->activeTemplate = activeTemplate();
    }

    public function index(){/*
        $page_title = 'All Categorys';

        $categories = Category::where(['mode'=>1])->get();

        return view($this->activeTemplate.'categorys.index',compact('page_title','categories'));
        */
    }

    public function categoryCampaigns($name){


        $now = Carbon::now();
        $category = Category::where('mode',1)->where('name',$name)->first();

        if(!$category)
            abort('404');
        $page_title = 'All Campaigns in ' . $category->name;
        $campaigns = Campaign::where('stop_status',0)->where('approval',1)->where('complete_status',0)->where('deadline','>',$now)->latest()->filters($category->name)->paginate(9);
        $categoryFilter =$category->slug;

        return view($this->activeTemplate.'categories.campaigns',compact('campaigns','category','categoryFilter','page_title'));
    }
}
