<?php

namespace App\Http\Controllers\Rmd;

use App\Models\BlogPost;
use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use App\Lib\GoogleAuthenticator;
use App\Models\User;
use App\Models\Withdrawal;
use Carbon\Carbon;
use Carbon\Traits\Creator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Validator;
use Image;

class RmdController extends Controller
{
    public function __construct()
    {
        $this->middleware('isRmd');
        $this->activeTemplate = activeTemplate();
    }

    public function index()
    {
        $approvedWithdrawRequests =  Withdrawal::approved()->count('amount');
        $processingWithdrawRequests =  Withdrawal::processing()->count('amount');
        $completedWithdrawRequests =  Withdrawal::completed()->count('amount');

        $withdrawals = Withdrawal::where('status','>','2')->paginate(getPaginate());
        $page_title = "Dashboard";
        $empty_message = "no withdrawal requests found";
        return view($this->activeTemplate . 'rmd.dashboard', compact(
            'page_title',
            'processingWithdrawRequests',
            'completedWithdrawRequests',
            'approvedWithdrawRequests'
        ));
    }

    public function all()
    {
        $page_title = 'All Withdrawals';
        $withdrawals = Withdrawal::whereIN('status',[1,4,5])->with(['user','method'])->paginate(getPaginate());
        $empty_message = 'No withdrawals found';
        $type = 'all';
        return view($this->activeTemplate . 'rmd.withdrawals', compact('page_title', 'withdrawals', 'empty_message','type'));
    }

    public function approved()
    {
        $page_title = 'Pending Withdrawals';
        $withdrawals = Withdrawal::approved()->with(['user','method'])->latest()->paginate(getPaginate());
        $empty_message = 'No withdrawal is pending';
        $type = 'pending';
        return view($this->activeTemplate . 'rmd.withdrawals', compact('page_title', 'withdrawals', 'empty_message','type'));
    }

    public function processing()
    {
        $page_title = 'Processing Withdrawals';
        $withdrawals = Withdrawal::processing()->with(['user','method'])->latest()->paginate(getPaginate());
        $empty_message = 'No withdrawal is processing';
        $type = 'processing';
        return view($this->activeTemplate . 'rmd.withdrawals', compact('page_title', 'withdrawals', 'empty_message','type'));
    }

    public function completed()
    {
        $page_title = 'Completed Withdrawals';
        $withdrawals = Withdrawal::completed()->with(['user','method'])->latest()->paginate(getPaginate());
        $empty_message = 'No withdrawal is completed';
        $type = 'completed';
        return view($this->activeTemplate . 'rmd.withdrawals', compact('page_title', 'withdrawals', 'empty_message','type'));
    }

    public function search(Request $request, $scope)
    {
        $search = $request->search;
        $page_title = '';
        $empty_message = 'No search result found.';

        $withdrawals = Withdrawal::with(['user', 'method']);




        switch ($scope) {
            case 'pending':
                $page_title .= 'Pending Withdrawal Search';
                $withdrawals = $withdrawals->approved();
                break;
            case 'processing':
                $page_title .= 'Processing Withdrawal Search';
                $withdrawals = $withdrawals->processing();
                break;
            case 'completed':
                $page_title .= 'Completed Withdrawal Search';
                $withdrawals = $withdrawals->completed();
                break;
            case 'all':
                $page_title .= 'All Withdrawal Search';
                $withdrawals = $withdrawals->processing()->approved()->completed();
                break;
        }
        $dateSearch = '';
        $start_date = $end_date = null;
        if($request->has('date') && !is_null($request->date)){
            $dateSearch = $request->date;
            $date = explode(' - ', $dateSearch);

            $start_date = new Carbon($date[0]);
            $end_date = new Carbon($date[1]);
            $withdrawals = $withdrawals->where('created_at','>=',$start_date)
                ->where('created_at','<=',$end_date);
        }
        $withdrawals = $withdrawals->where('status','!=',0)->where(function ($q) use ($search) {
            $q->where('trx', 'like',"%$search%");
        })->orWhereHas('campaign', function ($campaign) use ($search) {
            $campaign->where('title', 'like',"%$search%");
        })->orWhereHas('user', function ($user) use ($search) {
            $user->where('username', 'like',"%$search%");
        });
        $withdrawals = $withdrawals->paginate(getPaginate());
        $page_title .= ' - ' . $search;

        return view($this->activeTemplate . 'rmd.withdrawals', compact('page_title', 'empty_message', 'search', 'dateSearch', 'scope', 'withdrawals'));
    }

    public function setStatus($id,Request $request){
        $request->validate(['status' => 'required|integer|min:1|max:5']);
        $withdrawal = Withdrawal::findOrFail($id);
        $withdrawal->update(['status' => $request->status]);
        $notify[] = ['success', 'Status Updated successfully.'];
        return back()->withNotify($notify);
    }

    public function profile()
    {
        $data['page_title'] = "Profile Setting";
        $data['user'] = Auth::user();
        return view($this->activeTemplate. 'rmd.profile-setting', $data);
    }

    public function submitProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'about' => 'required|string|max:250',
            'address' => "sometimes|required|max:80",
            'state' => 'sometimes|required|max:80',
            'zip' => 'max:40',
            'city' => 'sometimes|required|max:50',
            'image' => 'mimes:png,jpg,jpeg'
        ],[
            'firstname.required'=>'First Name Field is required',
            'lastname.required'=>'Last Name Field is required'
        ]);


        $in['firstname'] = $request->firstname;
        $in['lastname'] = $request->lastname;
        $in['about'] = $request->about;

        $in['address'] = [
            'address' => $request->address,
            'state' => $request->state,
            'zip' => $request->zip,
            'country' => $request->country,
            'city' => $request->city,
        ];


        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $user->username . '.jpg';
            $location = imagePath()['prof']['path'] . $filename;
            $in['image'] = $filename;

            $path = imagePath()['prof']['path'];
            $link = $path . $user->image;
            if (file_exists($link)) {
                @unlink($link);
            }
            $size = '350x300';
            $image = Image::make($image);
            $size = explode('x', strtolower($size));
            $image->resize($size[0], $size[1]);
            $image->save($location);
        }
        $user->fill($in)->save();
        $notify[] = ['success', 'Profile Updated successfully.'];
        return back()->withNotify($notify);
    }

    public function changePassword()
    {
        $data['page_title'] = "CHANGE PASSWORD";
        return view($this->activeTemplate . 'rmd.password', $data);
    }

    public function submitPassword(Request $request)
    {

        $this->validate($request, [
            'current_password' => 'required',
            'password' => 'required|min:5|confirmed'
        ]);
        try {
            $user = auth()->user();
            if (Hash::check($request->current_password, $user->password)) {
                $password = Hash::make($request->password);
                $user->password = $password;
                $user->save();
                $notify[] = ['success', 'Password Changes successfully.'];
                return back()->withNotify($notify);
            } else {
                $notify[] = ['error', 'Current password not match.'];
                return back()->withNotify($notify);
            }
        } catch (\PDOException $e) {
            $notify[] = ['error', $e->getMessage()];
            return back()->withNotify($notify);
        }
    }

    public function show2faForm()
    {
        $gnl = GeneralSetting::first();
        $ga = new GoogleAuthenticator();
        $user = auth()->user();
        $secret = $ga->createSecret();
        $qrCodeUrl = $ga->getQRCodeGoogleUrl($user->username . '@' . $gnl->sitename, $secret);
        $prevcode = $user->tsc;
        $prevqr = $ga->getQRCodeGoogleUrl($user->username . '@' . $gnl->sitename, $prevcode);
        $page_title = 'Two Factor';
        return view($this->activeTemplate.'rmd.twofactor', compact('page_title', 'secret', 'qrCodeUrl', 'prevcode', 'prevqr'));
    }

    public function create2fa(Request $request)
    {
        $user = auth()->user();
        $this->validate($request, [
            'key' => 'required',
            'code' => 'required',
        ]);

        $ga = new GoogleAuthenticator();
        $secret = $request->key;
        $oneCode = $ga->getCode($secret);

        if ($oneCode === $request->code) {
            $user->tsc = $request->key;
            $user->ts = 1;
            $user->tv = 1;
            $user->save();


            $userAgent = getIpInfo();
            $osBrowser = osBrowser();
            send_email($user, '2FA_ENABLE', [
                'operating_system' => $osBrowser['os_platform'],
                'browser' => $osBrowser['browser'],
                'ip' => $userAgent['ip'],
                'time' => $userAgent['time']
            ]);
            send_sms($user, '2FA_ENABLE', [
                'operating_system' => $osBrowser['os_platform'],
                'browser' => $osBrowser['browser'],
                'ip' => $userAgent['ip'],
                'time' => $userAgent['time']
            ]);


            $notify[] = ['success', 'Google Authenticator Enabled Successfully'];
            return back()->withNotify($notify);
        } else {
            $notify[] = ['error', 'Wrong Verification Code'];
            return back()->withNotify($notify);
        }
    }


    public function disable2fa(Request $request)
    {
        $this->validate($request, [
            'code' => 'required',
        ]);

        $user = auth()->user();
        $ga = new GoogleAuthenticator();

        $secret = $user->tsc;

        $oneCode = $ga->getCode($secret);
        $userCode = $request->code;

        if ($oneCode == $userCode) {

            $user->tsc = null;
            $user->ts = 0;
            $user->tv = 1;
            $user->save();


            $userAgent = getIpInfo();
            $osBrowser = osBrowser();
            send_email($user, '2FA_ENABLE', [
                'operating_system' => $osBrowser['os_platform'],
                'browser' => $osBrowser['browser'],
                'ip' => $userAgent['ip'],
                'time' => $userAgent['time']
            ]);
            send_sms($user, '2FA_ENABLE', [
                'operating_system' => $osBrowser['os_platform'],
                'browser' => $osBrowser['browser'],
                'ip' => $userAgent['ip'],
                'time' => $userAgent['time']
            ]);


            $notify[] = ['success', 'Two Factor Authenticator Disable Successfully'];
            return back()->withNotify($notify);
        } else {
            $notify[] = ['error', 'Wrong Verification Code'];
            return back()->with($notify);
        }
    }
}
