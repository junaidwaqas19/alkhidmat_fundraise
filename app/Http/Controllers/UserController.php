<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Deposit;
use App\Models\Donation;
use App\Models\GeneralSetting;
use App\Lib\GoogleAuthenticator;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Withdrawal;
use App\Models\WithdrawMethod;
use App\Models\WithdrawSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Validator;
use Image;

class UserController extends Controller
{
    public function __construct()
    {

        $this->activeTemplate = activeTemplate();
    }
    public function home()
    {
        $now = Carbon::now();
        $page_title = 'Dashboard';
        $campaign['pending'] = Campaign::pending()->where('user_id', auth()->user()->id)->count();
        $campaign['completed'] = Campaign::where('complete_status', 1)->where('user_id', auth()->user()->id)->count();
        $campaign['requested'] = Campaign::where('user_id', auth()->user()->id)->count();
        $campaign['collectedFund'] =  Deposit::where('user_id', auth()->user()->id)->where('status', 1)->sum('amount');
        $campaign['donateLog'] =  Donation::where('user_id', auth()->user()->id)->where('payment_status', 1)->count();
        $campaign['rejectLog'] =  Campaign::where('user_id', auth()->user()->id)->where('rejected', 1)->count();
        $campaign['withdraw'] =  Withdrawal::where('user_id', auth()->user()->id)->where('status', 1)->sum('amount');
        $campaign['expired'] = Campaign::where('user_id', auth()->id())->where('deadline', '<', $now)->count();


        $donation = Donation::where('user_id', auth()->user()->id)->where('payment_status', 1)
        ->select(array(DB::Raw('sum(donation)   as totalAmount'), DB::Raw('monthname(created_at) month'), DB::Raw('month(created_at) monthNumber')))
        ->groupBy('month')->orderBy('monthNumber','asc')->get();
        $donations['per_day'] = collect([]);
        $donations['per_day_amount'] = collect([]);
        $donation->map(function ($a) use ($donations) {
            $donations['per_day']->push($a->month);
            $donations['per_day_amount']->push($a->totalAmount + 0);
        });

        $withdraw = Withdrawal::where('user_id', auth()->user()->id)->where('status', 1)
            ->select(array(DB::Raw('sum(amount)   as totalAmount'), DB::Raw('monthname(created_at) month'), DB::Raw('month(created_at) monthNumber')))
            ->groupBy('month')->orderBy('monthNumber')->get();

        $withdraws['per_day'] = collect([]);
        $withdraws['per_day_amount'] = collect([]);

        $withdraw->map(function ($a) use ($withdraws) {
            $withdraws['per_day']->push($a->month);
            $withdraws['per_day_amount']->push($a->totalAmount + 0);
        });

        $pendingCampaignsData = Campaign::pending()->where('user_id', auth()->user()->id)
            ->select(array(DB::Raw('count(id) as pendingCampaings'), DB::Raw('monthname(created_at) month'), DB::Raw('month(created_at) monthNumber')))
            ->groupBy('month')->orderBy('monthNumber')->get();

        $pendingCampaigns['per_day'] = collect([]);
        $pendingCampaigns['per_day_pending'] = collect([]);

        $pendingCampaignsData->map(function ($a) use ($pendingCampaigns) {
            $pendingCampaigns['per_day']->push($a->month);
            $pendingCampaigns['per_day_pending']->push($a->pendingCampaings);
        });

        $completedCampaignsData = Campaign::successfull()->where('user_id', auth()->user()->id)
            ->select(array(DB::Raw('count(id) as completedCampaigns'), DB::Raw('monthname(created_at) month'), DB::Raw('month(created_at) monthNumber')))
            ->groupBy('month')->orderBy('monthNumber')->get();

        $completedCampaigns['per_day'] = collect([]);
        $completedCampaigns['per_day_completed'] = collect([]);

        $completedCampaignsData->map(function ($a) use ($completedCampaigns) {
            $completedCampaigns['per_day']->push($a->month);
            $completedCampaigns['per_day_completed']->push($a->completedCampaigns);
        });

        $runningCampaignsData = Campaign::approved()->where('user_id', auth()->user()->id)
            ->select(array(DB::Raw('count(id) as runningCampaigns'), DB::Raw('monthname(created_at) month'), DB::Raw('month(created_at) monthNumber')))
            ->groupBy('month')->orderBy('monthNumber')->get();

        $runningCampaigns['per_day'] = collect([]);
        $runningCampaigns['per_day_running'] = collect([]);

        $runningCampaignsData->map(function ($a) use ($runningCampaigns) {
            $runningCampaigns['per_day']->push($a->month);
            $runningCampaigns['per_day_running']->push($a->runningCampaigns);
        });

        $rejectedCampaignsData = Campaign::rejected()->where('user_id', auth()->user()->id)
            ->select(array(DB::Raw('count(id) as rejectedCampaigns'), DB::Raw('monthname(created_at) month'), DB::Raw('month(created_at) monthNumber')))
            ->groupBy('month')->orderBy('monthNumber')->get();

        $rejectedCampaigns['per_day'] = collect([]);
        $rejectedCampaigns['per_day_rejected'] = collect([]);

        $rejectedCampaignsData->map(function ($a) use ($rejectedCampaigns) {
            $rejectedCampaigns['per_day']->push($a->month);
            $rejectedCampaigns['per_day_rejected']->push($a->rejectedCampaigns);
        });

        return view($this->activeTemplate . 'user.dashboard', compact(
            'page_title',
            'campaign',
            'donations',
            'withdraws',
            'pendingCampaigns',
            'completedCampaigns',
            'runningCampaigns',
            'rejectedCampaigns'
        ));
    }

    public function profile()
    {
        $data['page_title'] = "Profile Setting";
        $data['user'] = Auth::user();
        return view($this->activeTemplate. 'user.profile-setting', $data);
    }

    public function submitProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'address' => "sometimes|required|max:80",
            'state' => 'sometimes|required|max:80',
            'zip' => 'sometimes|required|max:40',
            'city' => 'sometimes|required|max:50',
            'image' => 'mimes:png,jpg,jpeg'
        ],[
            'firstname.required'=>'First Name Field is required',
            'lastname.required'=>'Last Name Field is required'
        ]);


        $in['firstname'] = $request->firstname;
        $in['lastname'] = $request->lastname;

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
        return view($this->activeTemplate . 'user.password', $data);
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

    /*
     * Deposit History
     */
    public function depositHistory()
    {
        $page_title = 'Deposit History';
        $empty_message = 'No history found.';
        $logs = auth()->user()->deposits()->with(['gateway'])->latest()->paginate(getPaginate());
        return view($this->activeTemplate . 'user.deposit_history', compact('page_title', 'empty_message', 'logs'));
    }

    /*
     * Withdraw Operation
     */

    public function withdrawMoney($campaign_id)
    {

        $method = WithdrawMethod::whereStatus(1)->first();
        $withdrawSettings = WithdrawSetting::where('user_id','=',auth()->user()->id)->where('method_id','=',$method->id);
        if(!$withdrawSettings){
            $notify[] = ['error', 'Please complete withdraw information before you can request withdraw.'];
            return view($this->activeTemplate . 'user.withdraw.settings', compact('withdrawMethod','withdrawSettings','page_title'))->with($notify);
        }

        $user = auth()->user();
        $campaign = Campaign::findOrFail($campaign_id);

        if (auth()->user()->id !== $campaign->user_id) {
            $notify[] = ['error', 'Sorry invalid campaign!'];
            return back()->withNotify($notify);
        }

        if ($campaign->balance < $method->min_limit) {
            $notify[] = ['error', 'Your Requested Amount is Smaller Than Minimum Amount.'];
            return back()->withNotify($notify);
        }
        if ($campaign->balance > $method->max_limit) {
            $notify[] = ['error', 'Your Requested Amount is Larger Than Maximum Amount.'];
            return back()->withNotify($notify);
        }


        $charge = $method->fixed_charge + ($campaign->balance * $method->percent_charge / 100);
        $afterCharge = $campaign->balance - $charge;
        $finalAmount = getAmount($afterCharge * $method->rate);

        if ($finalAmount > $campaign->balance) {
            $notify[] = ['error', 'Your do not have Sufficient Balance For Withdraw.'];
            return redirect()->route('user.withdraw.settings')->withNotify($notify);
        }

        $w['method_id'] = $method->id; // wallet method ID
        $w['user_id'] = $user->id;
        $w['campaign_id'] = $campaign->id;
        $w['amount'] = getAmount($campaign->balance);
        $w['currency'] = $method->currency;
        $w['rate'] = $method->rate;
        $w['charge'] = $charge;
        $w['final_amount'] = $finalAmount;
        $w['after_charge'] = $afterCharge;
        $w['trx'] = getTrx();
        $result = Withdrawal::create($w);
        session()->put('wtrx', $result->trx);
        return redirect()->route('user.withdraw.preview',['campaign_id' => $campaign->id]);
    }

    public function withdrawPreview($campaign_id)
    {
        $withdraw = Withdrawal::with('method','user')->where('trx', session()->get('wtrx'))->where('status', 0)->latest()->firstOrFail();
        $page_title = "Withdraw Preview";
        $campaign = Campaign::findOrFail($campaign_id);
        return view($this->activeTemplate . 'user.withdraw.preview', compact('withdraw','page_title','campaign'));
    }

    public function withdrawalSettings(){
        $withdrawMethod = WithdrawMethod::firstOrFail();

        // dd($withdrawMethod->user_data);
                $withdrawSettings = WithdrawSetting::where('user_id',auth()->user()->id)->where('method_id',$withdrawMethod->id)->first();

        if(!$withdrawSettings){
            $withdrawSettings = new WithdrawSetting(['user_id' => auth()->user()->id, 'method_id' => $withdrawMethod->id, 'user_data' => $withdrawMethod->user_data]);

            $withdrawSettings->save();
            // dd($withdrawSettings);
        }
                $page_title = "Withdrawal Settings";
        return view($this->activeTemplate . 'user.withdraw.settings', compact('withdrawMethod','withdrawSettings','page_title'));
    }

    public function storeWithdrawalSettings(Request $request){
        $withdrawMethod = WithdrawMethod::firstOrFail();
        $withdrawSettings = WithdrawSetting::firstOrCreate(['user_id' => auth()->user()->id]);
        $rules = [];
        $inputField = [];
        if ($withdrawMethod->user_data != null) {
            foreach ($withdrawMethod->user_data as $key => $cus) {
                $rules[$key] = [$cus->validation];
                if ($cus->type == 'file') {
                    array_push($rules[$key], 'image');
                    array_push($rules[$key], 'mimes:jpeg,jpg,png');
                    array_push($rules[$key], 'max:2048');
                }
                if ($cus->type == 'text') {
                    array_push($rules[$key], 'max:191');
                }
                if ($cus->type == 'textarea') {
                    array_push($rules[$key], 'max:300');
                }
                $inputField[] = $key;
            }
        }
        $this->validate($request, $rules);
        $user = auth()->user();

        $directory = date("Y")."/".date("m")."/".date("d");
        $path = imagePath()['verify']['withdraw']['path'].'/'.$directory;
        $collection = collect($request);
        $reqField = [];
        if ($withdrawMethod->user_data != null) {
            foreach ($collection as $k => $v) {
                foreach ($withdrawMethod->user_data as $inKey => $inVal) {
                    if ($k != $inKey) {
                        continue;
                    } else {
                        if ($inVal->type == 'file') {
                            if ($request->hasFile($inKey)) {
                                try {
                                    $reqField[$inKey] = [
                                        'field_name' => $directory.'/'.uploadImage($request[$inKey], $path),
                                        'type' => $inVal->type,
                                    ];
                                } catch (\Exception $exp) {
                                    $notify[] = ['error', 'Could not upload your ' . $request[$inKey]];
                                    return back()->withNotify($notify)->withInput();
                                }
                            }
                        } else {
                            $reqField[$inKey] = $v;
                            $reqField[$inKey] = [
                                'field_name' => $v,
                                'type' => $inVal->type,
                            ];
                        }
                    }
                }
            }
            $withdrawSettings['user_data'] = $reqField;
        } else {
            $withdrawSettings['user_data'] = null;
        }
        $withdrawSettings->save();
        $notify[] = ['success', 'Withdraw settings successfully saved'];
        return redirect()->route('user.withdraw.settings')->withNotify($notify);
    }

    public function withdrawSubmit($campaign_id,Request $request)
    {
        $user = auth()->user();
        $general = GeneralSetting::first();
        $withdraw = Withdrawal::with('method','user')->where('trx', session()->get('wtrx'))->where('status', 0)->latest()->firstOrFail();
        $campaign = Campaign::findOrFail($campaign_id);
        $withdrawSettings = WithdrawSetting::where('user_id','=',auth()->user()->id)->where('method_id','=',$withdraw->method_id)->first();
        if(!$withdrawSettings){
            $notify[] = ['error', 'Please complete withdraw information before you can request withdraw.'];
            return back()->withNotify($notify);
        }
        $withdraw['withdraw_information'] = $withdrawSettings->user_data;
        $withdraw->status = 2;
        $withdraw->save();


        $transaction = new Transaction();
        $transaction->user_id = $withdraw->user_id;
        $transaction->campaign_id = $withdraw->campaign_id;
        $transaction->amount = getAmount($withdraw->amount);
        $transaction->post_balance = getAmount($campaign->balance);
        $transaction->charge = getAmount($withdraw->charge);
        $transaction->trx_type = '-';
        $transaction->details = getAmount($withdraw->final_amount) . ' ' . $withdraw->currency . ' Withdraw Via ' . $withdraw->method->name;
        $transaction->trx =  $withdraw->trx;
        $transaction->save();

        notify($user, 'WITHDRAW_REQUEST', [
            'method_name' => $withdraw->method->name,
            'method_currency' => $withdraw->currency,
            'method_amount' => getAmount($withdraw->final_amount),
            'amount' => getAmount($withdraw->amount),
            'charge' => getAmount($withdraw->charge),
            'currency' => $general->cur_text,
            'rate' => getAmount($withdraw->rate),
            'trx' => $withdraw->trx,
            'post_balance' => getAmount($campaign->balance),
            'delay' => $withdraw->method->delay
        ]);

        $notify[] = ['success', 'Withdraw Request Successfully Send'];
        return redirect()->route('user.withdraw.history',['campaign_id' => $campaign->id])->withNotify($notify);
    }

    public function withdrawLog($campaign_id)
    {
        $page_title = "Withdraw Log";
        $withdraws = Withdrawal::where('user_id', Auth::id())->where('campaign_id',$campaign_id)->where('status', '!=', 0)->with('method')->latest()->paginate(getPaginate());
        $empty_message = "No Data Found!";

        return view($this->activeTemplate.'user.withdraw.log', compact('page_title','withdraws','empty_message'));
    }

    public function withdrawLogAll()
    {
        $page_title = "All withdrawals";
        $withdraws = Withdrawal::where('user_id', Auth::id())->where('status', '!=', 0)->with('method')->latest()->paginate(getPaginate());
        $empty_message = "No Data Found!";

        return view($this->activeTemplate.'user.withdraw.log', compact('page_title','withdraws','empty_message'));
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
        return view($this->activeTemplate.'user.twofactor', compact('page_title', 'secret', 'qrCodeUrl', 'prevcode', 'prevqr'));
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

    public function about(){
        $page_title = "About Page";
        return view($this->activeTemplate . 'about.about', compact('page_title'));
    }


}
