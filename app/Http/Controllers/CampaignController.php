<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Donation;
use App\Models\ExtendCampaign;
use Carbon\Carbon;
use Carbon\Traits\Creator;
use Illuminate\Http\Request;

class CampaignController extends Controller
{

    public function __construct()
    {
        $this->activeTemplate = activeTemplate();
    }

    public function showAll(){


        $page_title = 'All Campaigns';

        $now = Carbon::now()->subDay()->format('Y-m-d');

        $nowDate = Carbon::now();
        $campaigns = Campaign::where('stop_status',0)->where('approval',1)->where('complete_status',0)->where('deadline','>',$nowDate)->latest()->filters(request('category'))->paginate(9);
        $categoryFilter = request('category') ?? '';
        $categories = Category::where('mode',1)->get();
        /*
        $category = Category::where('mode',1)->whereHas('campaigns',function($query) use ($nowDate){
            $query->where('approval',1)->where('complete_status',0)->where('deadline','>',$nowDate)->where('stop_status', 0);
        })->latest()->get();

        $featured = Campaign::where('stop_status', 0)->where('featured',1)->where('deadline','>',$nowDate)->where('complete_status',0)->latest()->filters(request('category'))->get();


        // Top fundrises
        $topcampaign = Donation::where('payment_status',1)->groupBy('campaign_id')->with('campaign')->whereHas('campaign',function($campaign) use($nowDate){
            $campaign->where('approval',1)
            ->where('complete_status',0)
            ->where('deadline','>',$nowDate)
            ->where('stop_status', 0)
            ->filters(request('category'));
        })->selectRaw('*,sum(donation) as donate')->orderBy('donate','desc')->take(3)->get()->map(function($campaign){
            return $campaign->campaign;
        });


        // Urgent Campaign
        $urgent = Campaign::where('stop_status', 0)->where('deadline','>',$nowDate)->where('complete_status',0)->where('rejected',0)->where('approval',1)->whereDate('deadline', '<=' , Carbon::now()->addDays(5))->latest()->get();

        $priceCampaign = Campaign::where('stop_status', 0)->where('approval',1)->where('deadline','>',$nowDate)->where('complete_status',0)->selectRaw('min(goal) as min , max(goal) as max')->first()->toArray();


        $date = Campaign::where('stop_status', 0)->where('deadline','>',$nowDate)->where('complete_status', 0)->where('rejected', 0)->where('approval', 1)->selectRaw('min(created_at) as minDate')->first()->toArray();

        $minDate = Carbon::parse($date['minDate'])->diffInDays($nowDate) + 1;

        return view($this->activeTemplate.'campaigns.all',compact('page_title','campaigns','topcampaign','urgent','featured','category','priceCampaign','minDate'));
        */
        return view($this->activeTemplate.'campaigns.all',compact('page_title','campaigns','categories','categoryFilter'));

    }

    public function filterCampaign(Request $request)
    {
        $nowDate = Carbon::now();
        $campaigns =  Campaign::where('category_id',$request->id)
                                ->where('approval',1)
                                ->where('deadline','>',$nowDate)
                                ->where('stop_status', 0)
                                ->latest()
                                ->get();

        return view(activeTemplate().'campaign', compact('campaigns'));
    }

    public function campaignStop(Request $request)
    {
        $campaign = Campaign::findOrFail($request->id);

        if($campaign->stop_status){
            $campaign->stop_status = 0;
            $campaign->save();
            $notify[] = ['success', 'Campaign Started Successfully'];
            return back()->withNotify($notify);
        }

        $campaign->stop_status = 1;
        $campaign->save();


        $notify[] = ['success', 'Campaign Stopped Successfully'];
        return back()->withNotify($notify);

    }
    public function campaignComplete(Request $request)
    {
        $campaign = Campaign::findOrFail($request->id);

        $campaign->complete_status = 1;
        $campaign->save();

        $notify[] = ['success', 'Campaign Completed Successfully'];
        return back()->withNotify($notify);
    }

    public function filterCampaignByPrice(Request $request)
    {
        $amount = $request->amount;
        $filterPrice = filter_var($amount, FILTER_SANITIZE_NUMBER_INT);
        $priceArray = explode('-', $filterPrice);
        $nowDate = Carbon::now();
        $campaigns = Campaign::where('stop_status', 0)
                            ->where('approval',1)
                            ->where('complete_status',0)
                            ->where('deadline','>',$nowDate)
                            ->whereBetween('goal',$priceArray)
                            ->get();
        return view(activeTemplate() . 'campaign', compact('campaigns'));
    }


    public function filterCampaignByDate(Request $request)
    {
       $now= Carbon::now();
       $nowDate= Carbon::now();
       $previousDate = Carbon::parse($request->date);
       $date = [$previousDate,$now];
       $campaigns = Campaign::where('stop_status', 0)
                            ->where('approval', 1)
                            ->where('complete_status', 0)
                            ->where('deadline','>',$nowDate)
                            ->whereBetween('created_at',$date)
                            ->get();
       if($campaigns == null){
           return false;
       }
        return view(activeTemplate() . 'campaign', compact('campaigns'));

    }

    public function searchFilter(Request $request)
    {
        $nowDate = Carbon::now();
        $campaigns = Campaign::where('stop_status', 0)
                            ->where('approval',1)
                            ->where('complete_status',0)
                            ->where('deadline','>',$nowDate)
                            ->where('title','LIKE','%'.$request->search.'%')
                            ->get();
        return view(activeTemplate() . 'campaign', compact('campaigns'));
    }

    public function campaignFilterByCheckbox(Request $request)
    {
        $nowDate = Carbon::now();
       if($request->filter == 'urgent'){
            $campaigns = Campaign::where('stop_status', 0)->where('deadline','>',$nowDate)->where('complete_status', 0)->where('rejected', 0)->where('approval', 1)->whereDate('deadline', '<=', Carbon::now()->addDays(5))->latest()->get();
            $type="Urgent";
            return view(activeTemplate() . 'campaign', compact('campaigns','type'));
       }

       if($request->filter == 'feature'){
            $type = "Feature";
            $campaigns = Campaign::where('stop_status', 0)->where('featured', 1)->where('deadline','>',$nowDate)->where('complete_status', 0)->latest()->filters(request('category'))->get();
            return view(activeTemplate() . 'campaign', compact('campaigns','type'));
       }

       if($request->filter == 'top'){
            $campaigns = Donation::where('payment_status', 1)->groupBy('campaign_id')->with('campaign')->whereHas('campaign', function ($campaign) use($nowDate) {
                $campaign->where('approval', 1)
                ->where('complete_status', 0)
                ->where('deadline','>',$nowDate)
                    ->where('stop_status', 0)
                    ->filters(request('category'));
            })->selectRaw('*,sum(donation) as donate')->orderBy('donate', 'desc')->take(3)->get()->map(function ($campaign) {
                return $campaign->campaign;
            });
            $type = "Top";
            return view(activeTemplate() . 'campaign', compact('campaigns','type'));
       }
    }



    public function details(Request $request){
        $page_title = "Campaign Details";
        $campaign = Campaign::where('slug',$request->slug)->findOrFail($request->id);
        $faq_titles = json_decode($campaign->faq_title);
        $faq_answers = json_decode($campaign->faq_answer);
        $update_titles = json_decode($campaign->update_title);
        $update_dates = json_decode($campaign->update_date);
        $update_descriptions = json_decode($campaign->update_description);
        return view($this->activeTemplate.'sections.details',compact('page_title','campaign','faq_titles','faq_answers','update_titles','update_dates','update_descriptions'));
    }


    public function edit($slug,$id,Request $request){
        $page_title = 'Edit Campaign';
        $campaign = Campaign::where('id',$id)->where('approval',0)->where('rejected',0)->first();
        $category = Category::where('mode',1)->latest()->get();
        $faq_titles = json_decode($campaign->faq_title);
        $faq_answers = json_decode($campaign->faq_answer);
        $update_titles = json_decode($campaign->update_title);
        $update_dates = json_decode($campaign->update_date);
        $update_descriptions = json_decode($campaign->update_description);
        return view($this->activeTemplate.'user.campaign.edit',compact('page_title','faq_titles','faq_answers','update_descriptions','update_dates','update_titles','category','campaign'));
    }

    public function update($slug,$id,Request $request){
        $campaign = Campaign::where('id',$id)->where('approval',0)->where('rejected',0)->first();
        if(is_null($campaign)){
            $notify[] = ['error', 'Campaign not updatable'];
            return back()->withNotify($notify);
        }
        $filename = '';

        $this->validate($request,[
            'category_id' => 'sometimes|required|integer',
            'title' => 'sometimes|required|max:200',
            'description'=>'sometimes|required|min:200',
            'goal' =>'sometimes|required|integer',
            'deadline'=>'sometimes|required|after:today',
            'image' => 'sometimes|image|mimes:jpg,png,jpeg',
            //'faq_title.*'=>'sometimes|max:200',
            //'faq_answer.*'=>'sometimes|min:200',
            //'update_title.*'=>'sometimes|min:200',
            //'update_description.*'=>'sometimes|min:200',
            //'featured'=> 'integer',
        ]);


        // Data store for User

        if ($request->hasFile('image')) {
            try {
                $path = imagePath()['campaign']['path'];
                $size = imagePath()['campaign']['size'];
                $filename = uploadImage($request->image, $path, $size);

            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload Image.'];
                return back()->withNotify($notify);
            }
        } else {
            $filename = $campaign->image;
        }

        $campaign->update([
            'category_id' => $request->category_id,
            'campaign_id' =>$campaign->id,
            'user_id' =>auth()->user()->id,
            'title' => $request->title,
            'description' => $request->description,
            'goal' =>$request->goal,
            'deadline'=>$request->deadline,
            'image' => $filename,
            'faq_title'=> json_encode($request->faq_titles),
            'faq_answer'=> json_encode($request->faq_answers),
            'update_title'=> json_encode($request->update_title),
            'update_date'=> json_encode($request->update_date),
            'update_description'=> json_encode($request->update_description),
            'slug' => str_slug($request->title),
        ]);

        $notify[] = ['success', 'Campaign Updates  Successfully'];
        return redirect()->route('user.fundrise.all')->withNotify($notify);
    }

    public function create(){
        $page_title = 'Create Campaign';
        $category = Category::where('mode',1)->latest()->get();
        return view($this->activeTemplate.'user.campaign.create',compact('page_title','category'));
    }

    public function store(Request $request){
        $this->validate($request,[
            'category_id' => 'required|integer',
            'title' => 'required|max:200',
            'description'=>'required|min:200',
            'goal' =>'required|integer',
            'deadline'=>'required|after:today',
            'image' => 'required|image|mimes:jpg,png,jpeg',
            'video'=>'sometimes|max:500',
            //'faq_title.*'=>'sometimes|max:200',
            //'faq_answer.*'=>'sometimes|min:200',
            //'update_title.*'=>'sometimes|max:200',
            //'update_description.*'=>'sometimes|min:200',
            'featured'=> 'integer',
        ]);


        // Data store for User

        if ($request->hasFile('image')) {
            try {
                $path = imagePath()['campaign']['path'];
                $size = imagePath()['campaign']['size'];

                $filename = uploadImage($request->image, $path, $size);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload Image.'];
                return back()->withNotify($notify);
            }
        }
        Campaign::create([
            'category_id' => $request->category_id,
            'user_id' =>auth()->user()->id,
            'region_id' =>auth()->user()->region_id,
            'title' => $request->title,
            'description' => $request->description,
            'goal' =>$request->goal,
            'video' =>$request->video,
            'deadline'=>$request->deadline,
            'image' => $filename,
            'faq_title'=> json_encode($request->faq_titles),
            'faq_answer'=> json_encode($request->faq_answers),
            'update_title'=>json_encode($request->update_title),
            'update_date'=>json_encode($request->update_date),
            'update_description'=>json_encode($request->update_description),
            'slug' => str_slug($request->title ),
            'featured'=>$request->featured
        ]);

        $notify[] = ['success', 'Create Campaign Success'];
        return redirect()->route('user.fundrise.all')->withNotify($notify);
    }

    public function editRequest($slug, Request $request){
        $page_title = "Request Edit For Campaign ";
        $campaign = Campaign::where('slug',$slug)->where('deadline','<',Carbon::now())->where('user_id',auth()->id())->findOrFail($request->id);
        $faq_titles = json_decode($campaign->faq_title);
        $faq_answers = json_decode($campaign->faq_answer);
        $category = Category::where('mode',1)->get();
        return view($this->activeTemplate.'user.fundrise.editreq',compact('page_title','campaign','category','faq_titles','faq_answers'));
    }

    public function sendRequest( Request $request,$slug){
        $existing = ExtendCampaign::where('slug',$slug)->where('approval',0)->where('campaign_id',$request->id)->where('rejected',0)->first();

        if(!empty($existing)){
            $notify[] = ['error', 'Already Have a Pending Update Request'];
            return back()->withNotify($notify);
        }
        $filename = '';

        $this->validate($request,[
            'category_id' => 'sometimes|required|integer',
            'title' => 'sometimes|required|max:200',
            'description'=>'sometimes|required|min:200',
            'goal' =>'sometimes|required|integer',
            'deadline'=>'sometimes|required|after:today',
            'image' => 'sometimes|image|mimes:jpg,png,jpeg',
            'faq_title.*'=>'sometimes|max:200',
            'faq_answer.*'=>'sometimes|min:200',
            'featured'=> 'integer',
        ]);

        $campaign = Campaign::findOrFail($request->id);

        // Data store for User

        if ($request->hasFile('image')) {
            try {
                $path = imagePath()['campaign']['path'];
                $size = imagePath()['campaign']['size'];
                $filename = uploadImage($request->image, $path, $size);

            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload Image.'];
                return back()->withNotify($notify);
            }
        }

        ExtendCampaign::create([
            'category_id' => $request->category_id,
            'campaign_id' =>$campaign->id,
            'user_id' =>auth()->user()->id,
            'title' => $request->title,
            'description' => $request->description,
            'goal' =>$request->goal,
            'deadline'=>$request->deadline,
            'image' => $filename,
            'faq_title'=> json_encode($request->faq_title),
            'faq_answer'=> json_encode($request->faq_answer),
            'slug' => str_slug($request->title),
        ]);

        $notify[] = ['success', 'Campaign Update Request Send  Successfully'];
        return back()->withNotify($notify);
    }


    public function delete($slug, Request $request){

        $delete = Campaign::where('slug',$slug)->findOrFail($request->id);

        removeFile(imagePath()['campaign']['path'] . '/' . $delete->image);

        $delete->delete();

        $notify[] = ['success', 'Deleted Campaign Successfully'];
        return back()->withNotify($notify);

    }

    public function showAllFundrise(){

        $page_title="All Campaigns";
        $campaign = Campaign::where('user_id',auth()->user()->id)->latest()->paginate(10);
        return view($this->activeTemplate.'user.fundrise.list',compact('page_title','campaign'));
    }

    public function search(Request $request, $scope)
    {
        $search = $request->search;
        $campaigns = Campaign::where(function ($campaign) use ($search) {
            $campaign->where('title', 'like', "%$search%")
                ->orWhere('description', 'like', "%$search%")
                ->orWhereHas('category', function ($category) use ($search) {
                    $category->where('name', 'like',"%$search%");
                });
        });
        $dateSearch = '';
        $page_title = '';
        switch ($scope) {
            case 'success':
                $page_title .= 'Successfull';
                $campaigns = $campaigns->successfull();
                break;
            case 'approved':
                $page_title .= 'Approved';
                $campaigns = $campaigns->approved();
                break;
            case 'pending':
                $page_title .= 'Pending';
                $campaigns = $campaigns->pending();
                break;
            case 'rejected':
                $page_title .= 'Rejected';
                $campaigns = $campaigns->rejected();
                break;
            case 'expired':
                $page_title .= 'Expired';
                $campaigns = $campaigns->expired();
                break;
        }
        $campaign = $campaigns->paginate(getPaginate());
        $page_title .= ' Campaign Search - ' . $search;
        $empty_message = 'No search result found';
        return view($this->activeTemplate.'user.fundrise.list', compact('page_title', 'search', 'dateSearch', 'scope', 'empty_message', 'campaign'));
    }

    public function approvedCampaign()
    {
        $page_title = "Approved Campaigns";
        $campaign = Campaign::approved()->where('user_id',auth()->id())->paginate(getPaginate());
        $category = Category::where('mode', 1)->get();
        return view($this->activeTemplate . 'user.fundrise.list', compact('campaign', 'category', 'page_title'));
    }

    public function paused()
    {
        $page_title = "Paused Campaigns";
        $campaign = Campaign::paused()->where('user_id',auth()->id())->paginate(getPaginate());
        $category = Category::where('mode', 1)->get();
        return view($this->activeTemplate . 'user.fundrise.list', compact('campaign', 'category', 'page_title'));
    }


    public function rejectedCampaign(){
        $page_title = "Unapproved Campaigns";
        $campaign = Campaign::rejected()->where('user_id',auth()->user()->id)->paginate(getPaginate());
        $category = Category::where('mode',1)->get();
        return view($this->activeTemplate.'user.fundrise.list',compact('campaign','category','page_title'));
    }

    public function pending(){

        $page_title = 'Pending Campaigns';
        $campaign = Campaign::pending()->where('user_id',auth()->user()->id)->paginate(getPaginate());

        return view($this->activeTemplate.'user.fundrise.list',compact('page_title','campaign'));
    }

    public function complete()
    {
        $page_title = 'Success Campaigns';
        $campaign = Campaign::successfull()->where('user_id',auth()->user()->id)->paginate(getPaginate());

        return view($this->activeTemplate.'user.fundrise.list',compact('page_title','campaign'));
    }

    public function expired()
    {

        $page_title = "Expired Campaigns";
        $now = Carbon::now();

        $campaign = Campaign::expired()->where('user_id', auth()->id())->paginate(getPaginate());
        $category = Category::where('mode', 1)->get();

        return view($this->activeTemplate . 'user.fundrise.list', compact('campaign', 'category', 'page_title'));
    }

    public function detailsSingleCampaign(Request $request)
    {
        $page_title = "Campaign Details";
        $campaign = Campaign::where('slug', $request->slug)->findOrFail($request->id);

        $faq_titles = json_decode($campaign->faq_title);
        $faq_answers = json_decode($campaign->faq_answer);

        $update_titles = json_decode($campaign->update_title);
        $update_dates = json_decode($campaign->update_date);
        $update_descriptions = json_decode($campaign->update_description);

        return view($this->activeTemplate.'user.fundrise.campaigndetails',compact('page_title','campaign','faq_answers','faq_titles','update_descriptions','update_titles','update_dates'));
    }
}
