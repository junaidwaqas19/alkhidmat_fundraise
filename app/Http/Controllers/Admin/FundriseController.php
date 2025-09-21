<?php

namespace App\Http\Controllers\Admin;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Region;
use App\Models\Comment;
use App\Models\User;
use App\Models\Donation;
use App\Models\ExtendCampaign;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FundriseController extends Controller
{
    public function create(){
        $page_title = 'Create Fundrise';
        $category = Category::where('mode',1)->latest()->get();
        $managers = User::manager()->active()->latest()->get();
        $regions = Region::where('mode',1)->latest()->get();
        $size = imagePath()['campaign']['size'];
        return view('admin.fundrise.create',compact('page_title','category','regions','managers','size'));
    }

    public function storeCampaign(Request $request){
        $this->validate($request,[
            'category_id' => 'required|integer',
            'user_id' => 'required|integer',
            'title' => 'required|max:200',
            'description'=>'required|min:200',
            'goal' =>'required|integer',
            'deadline'=>'required|after:today',
            'image' => 'required|image|mimes:jpg,png,jpeg',
            //'faq_title.*'=>'required|max:200',
            //'faq_answer.*'=>'required|min:200',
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
        $user = User::where('id',$request->user_id)->first();
        Campaign::create([
            'category_id' => $request->category_id,
            'region_id' => $user->region_id,
            'user_id' =>$request->user_id,
            'title' => $request->title,
            'video' => $request->video,
            'description' => $request->description,
            'goal' =>$request->goal,
            'deadline'=>$request->deadline,
            'image' => $filename,
            'faq_title'=>($request->faq_title!='value' || $request->faq_title !=Null)? json_encode($request->faq_title):Null,
            'faq_answer'=>($request->faq_answer!='value' || $request->faq_answer!=Null)? json_encode($request->faq_answer):Null,
            'slug' => str_slug($request->title ),
            'featured'=>$request->featured
        ]);

        $notify[] = ['success', 'Create Campaign Success'];
        return back()->withNotify($notify);
    }
    public function showAllFundReq(){

        $page_title = 'New Campaign Request';
        $empty_message = "No data Found";
        $campaign = Campaign::with('user')->with('category')->where('approval',0)->where('rejected',0)->latest()->paginate(10);
        $size = imagePath()['category']['size'];

        return view('admin.fundrise.fundreq',compact('campaign','page_title','empty_message','size'));
    }

    public function search(Request $request, $scope)
    {
        $request->validate([
            'date' => 'required|regex:/\d{2}\/\d{2}\/\d{4}\s-\s\d{2}\/\d{2}\/\d{4}/',
        ]);
        $search = $request->search;
        $campaigns = Campaign::where(function ($campaign) use ($search) {
            $campaign->where('title', 'like', "%$search%")
                ->orWhere('description', 'like', "%$search%")
                ->orWhereHas('user', function ($user) use ($search) {
                    $user->where('username', 'like',"%$search%")
                        ->orWhere('email', 'like', "%$search%")
                        ->orWhere('mobile', 'like', "%$search%")
                        ->orWhere('firstname', 'like', "%$search%")
                        ->orWhere('lastname', 'like', "%$search%");
                })
                ->orWhereHas('category', function ($user) use ($search) {
                    $user->where('name', 'like',"%$search%");
                });
        });
        $dateSearch = '';
        $start_date = $end_date = null;
        if($request->has('date') && !is_null($request->date)){
            $dateSearch = $request->date;
            $date = explode(' - ', $dateSearch);

            $start_date = new Carbon($date[0]);
            $end_date = new Carbon($date[1]);
            //dd($end_date->toDateString());
            $campaigns->where('created_at','>=',$start_date->toDateString())
                ->where('created_at','<=',$end_date->toDateString());

        }
        $page_title = '';
        switch ($scope) {
            case 'admin.fundrise.running':
                $page_title .= 'Active ';
                $campaigns->running();
                break;
            case 'admin.fundrise.success':
                $page_title .= 'Successfull';
                $campaigns->success();
                break;
            case 'admin.fundrise.approved':
                $page_title .= 'Approved';
                $campaigns->approved();
                break;
            case 'admin.fundrise.pending':
                $page_title .= 'Pending';
                $campaigns->pending();
                break;
            case 'admin.fundrise.rejected':
                $page_title .= 'Rejected';
                $campaigns->rejected();
                break;
            case 'admin.fundrise.expired':
                $page_title .= 'Expired';
                $campaigns->expired();
                break;
        }
        if($request->has('export') && $request->export === '1'){
            return ExportsController::export($campaigns->get(),$this->getExportColumns(),'campaigns.csv');
        }
        $campaign = $campaigns->paginate(getPaginate());
        $page_title .= ' Campaign Search - ' . $search;
        $empty_message = 'No search result found';
        return view('admin.fundrise.fundreq', compact('page_title', 'search', 'dateSearch', 'scope', 'empty_message', 'campaign'));
    }
    public function getExportColumns(){
        return [
            _('Date Created') => 'created_at',
            _('Category') => ['category'=>'name'],
            _('Name') => 'title',
            _('Goal') => 'goal',
            _('Manager username') => ['user'=>'username'],
            _('Manager Email') => ['user'=>'email'],
            _('Manager Mobile') => ['user'=>'mobile'],
            _('Manager Name') => ['user'=>'fullname'],
            _('Deadline') => 'deadline',
            _('Approved') => 'approval',
            _('Rejected') => 'rejected',
            _('Complete') => 'complete_status'

        ];
    }
    public function editApprove($slug,$id){
        $page_title = "Edit Campaign";
        $campaign = Campaign::findOrFail($id);

        $faq_titles = json_decode($campaign->faq_title);
        $faq_answers = json_decode($campaign->faq_answer);

        $donate = $campaign->donation->where('payment_status', 1)->sum('donation');
        $donor = $campaign->donation->where('payment_status', 1)->count();
        $donorList = $campaign->donation->where('payment_status', 1);

        $percent  = ($donate * 100) / $campaign->goal;
        return view('admin.fundrise.editfund',compact('page_title','campaign','faq_titles','faq_answers','donate','donor','donorList','percent'));
    }

    public function edit($slug,$id){
        $page_title = "Edit Campaign";
        $campaign = Campaign::findOrFail($id);
        $category = Category::where('mode',1)->latest()->get();
        $regions = Region::where('mode',1)->latest()->get();
        $managers = User::manager()->active()->latest()->get();
        $size = imagePath()['campaign']['size'];

        $faq_titles = json_decode($campaign->faq_title);
        $faq_answers = json_decode($campaign->faq_answer);
        $update_titles = json_decode($campaign->update_title);
        $update_dates = json_decode($campaign->update_date);
        $update_descriptions = json_decode($campaign->update_description);
        return view('admin.fundrise.edit',compact('page_title','campaign','faq_titles','faq_answers','update_dates','update_titles','update_descriptions','category','regions','managers','size'));
    }

    public function update(Request $request,$id,$slug){
        $campaign = Campaign::findOrFail($request->id);
        $user = User::where('id',$request->user_id)->first();
        $this->validate($request,[
            'category_id' => 'required|integer',
            'user_id' => 'required|integer',
            'title' => 'required|max:200',
            'description'=>'required|min:200',
            'goal' =>'required|integer',
            'deadline'=>'required|after:today',
            'image' => 'sometimes|image|mimes:jpg,png,jpeg',
            //'faq_title.*'=>'required|max:200',
            //'faq_answer.*'=>'required|min:200',
            //'featured'=> 'integer',
        ]);


        // Data store for User

        if ($request->hasFile('image')) {
            try {
                $path = imagePath()['campaign']['path'];
                $size = imagePath()['campaign']['size'];
                $old_image = $path . $campaign->image;
                $filename = uploadImage($request->image, $path, $size);
                if (file_exists($old_image)) {
                    @unlink($old_image);
                }

            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload Image.'];
                return back()->withNotify($notify);
            }
        } else {
            $filename = $campaign->image;
        }
        $campaign->update([
            'category_id' => $request->category_id,
            'region_id' => $user->region_id,
            'user_id' =>$request->user_id,
            'title' => $request->title,
            'video' => $request->video,
            'description' => $request->description,
            'goal' =>$request->goal,
            'deadline'=>$request->deadline,
            'image' => $filename,
            'faq_title'=>($request->faq_title!='value' || $request->faq_title !=Null)? json_encode($request->faq_title):Null,
            'faq_answer'=>($request->faq_answer!='value' || $request->faq_answer!=Null)? json_encode($request->faq_answer):Null,
            'slug' => str_slug($request->title ),
            //'featured'=>$request->featured
        ]);

        $notify[] = ['success', 'Create Campaign Success'];
        return back()->withNotify($notify);
    }

    public function approve(Request $request){

        $campaign = Campaign::findOrFail($request->id);

        $campaign->approval = 1;
        $campaign->rejected = 0;

        $campaign->save();

        $notify[] = ['success', 'Approve Successfully'];
        return redirect()->route('admin.fundrise.approved')->withNotify($notify);
    }

    public function reject(Request $request){
        $campaign = Campaign::findOrFail($request->id);
        $campaign->rejected = 1;
        $campaign->reject_reason = $request->reject_reason;
        $campaign->approval = 0;
        $campaign->save();

        $notify[] = ['success', 'Rejected Successfully'];
        return redirect()->route('admin.fundrise.rejected')->withNotify($notify);
    }




    public function delete(Request $request){

        $delete = Campaign::findOrFail($request->id);

        $path2 = imagePath()['campaign']['path'];
        if(file_exists($path2.'/'.$delete->image)){
            @unlink($path2.'/'.$delete->image);
        }



        $delete->delete();

        $notify[] = ['success', 'Deleted Successfully'];
        return back()->withNotify($notify);



    }

    public function fundRequest(){
        $update = ExtendCampaign::whereHas('campaign')->where('approval',0)->latest()->paginate(10);
        $page_title = 'Campaign Updated Request';
        $empty_message = "No data Found";

        return view('admin.fundrise.reqapproval',compact('update','page_title','empty_message'));

    }

    public function fundRequestEdit($slug,Request $request){

        $update = ExtendCampaign::where('slug',$slug)->where('approval',0)->where('rejected',0)->findOrFail($request->id);
        $page_title = 'Campaign Update Request';
        $empty_message = "No data Found";

        return view('admin.fundrise.editupdaterequest',compact('update','page_title','empty_message'));
    }

    public function fundRequestDelete(Request $request ,$slug)
    {


        $delete = ExtendCampaign::where('slug',$slug)->where('rejected',1)->findOrFail($request->id);

        $delete->delete();

        $notify[] = ['success', 'Successfully Deleted'];
        return redirect()->route('admin.fundrise.request')->withNotify($notify);
    }

    public function fundRequestEditApproved(Request $request, $slug){

        $extend = ExtendCampaign::where('slug',$slug)->where('approval',0)->where('rejected',0)->findOrFail($request->id);

        $campaign = Campaign::findOrFail($extend->campaign_id);





        if($extend->image != null){
            $campaign->image = $extend->image;
        }

        $faq_old_titles = json_decode($campaign->faq_title,true);
        if($extend->faq_title != null){
            $faq_new_titles = json_decode($extend->faq_title,true);
            $faq_titles = array_merge($faq_old_titles,$faq_new_titles);
        }
        if($extend->faq_title != null){
            $campaign->faq_title = json_encode($faq_titles);
        }

        $faq_old_answers = json_decode($campaign->faq_answer,true);
        if($extend->faq_answer != null){
            $faq_new_answers = json_decode($extend->faq_answer,true);
            $faq_answers = array_merge($faq_old_answers,$faq_new_answers);
        }
        if($extend->faq_answer != null){
            $campaign->faq_answer = json_encode($faq_answers);
        }

        $campaign->category_id = $extend->category_id;
        $campaign->title = $extend->title;
        $campaign->description = $extend->description;
        $campaign->goal = $extend->goal;
        $campaign->deadline = $extend->deadline;
        $campaign->expired = 0;
        $campaign->save();

        $extend->approval = 1;
        $extend->save();

        $notify[] = ['success', 'Successfully Accepted'];
        return redirect()->route('admin.fundrise.request')->withNotify($notify);

    }

    public function fundRequestEditrejected($slug,$id)
    {
        $extend = ExtendCampaign::where('slug',$slug)->where('approval',0)->findOrFail($id);
        $extend->rejected = 1;

        $extend->save();
        $notify[] = ['success', 'Rejected Update Request'];
        return redirect()->route('admin.fundrise.request')->withNotify($notify);
    }

    public function approved()
    {
        $page_title = 'Approved Campaign';
        $empty_message = "No data Found";
        $campaign = Campaign::approved()->with('user')->with('category')->latest()->paginate(10);
        $size = imagePath()['category']['size'];

        return view('admin.fundrise.fundreq',compact('campaign','page_title','empty_message','size'));

    }

    public function pending()
    {
        $page_title = 'Pending Campaign';
        $empty_message = "No data Found";
        $campaign = Campaign::pending()->with('user')->with('category')->latest()->paginate(10);
        $size = imagePath()['category']['size'];

        return view('admin.fundrise.fundreq',compact('campaign','page_title','empty_message','size'));

    }


    public function rejected()
    {
        $page_title = 'Rejected Campaign';
        $empty_message = "No data Found";
        $campaign = Campaign::rejected()->with('user')->with('category')->latest()->paginate(10);
        $size = imagePath()['category']['size'];

        return view('admin.fundrise.fundreq',compact('campaign','page_title','empty_message','size'));

    }

    // Donation

    public function allDonor(Request $request)
    {

        $page_title = "Donation List";
        $donor = Donation::latest()->with('campaign')->whereHas('campaign')->filter(request(['counter','campaign']))->paginate(10);

        $empty_message = 'No Donation Found';

        return view('admin.donation.donation',compact('page_title','donor', 'empty_message'));
    }


    public function success(){
        $page_title = 'Successfull Campaign';
        $empty_message = "No data Found";
        $campaign = Campaign::successfull()->with('user')->with('category')->latest()->paginate(10);
        $size = imagePath()['category']['size'];

        return view('admin.fundrise.fundreq',compact('campaign','page_title','empty_message','size'));
    }

    public function expired(){
        $page_title = 'Expired Campaign';
        $empty_message = "No data Found";
        $campaign = Campaign::expired()->with('user')->with('category')->latest()->paginate(10);
        $size = imagePath()['category']['size'];

        return view('admin.fundrise.fundreq',compact('campaign','page_title','empty_message','size'));
    }


    public function featured(Request $request)
    {
        $campaign = Campaign::findOrFail($request->id);

        $campaign->featured = $request->status;

        $campaign->save();

    }
}
