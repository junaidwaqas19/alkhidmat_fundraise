<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Campaign;
use App\Models\Deposit;
use App\Models\Gateway;
use App\Models\GeneralSetting;
use App\Models\Region;
use App\Models\SupportTicket;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserLogin;
use App\Models\WithdrawMethod;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;


class ManageManagersController extends Controller
{
    public function allManagers()
    {
        $page_title = 'Manage Managers';
        $empty_message = 'No manager found';
        $managers = User::manager()->latest()->paginate(getPaginate());
        return view('admin.managers.list', compact('page_title', 'empty_message', 'managers'));
    }

    public function activeManagers()
    {
        $page_title = 'Manage Active Managers';
        $empty_message = 'No active manager found';

        $managers = User::manager()->active()->latest()->paginate(getPaginate());
        return view('admin.managers.list', compact('page_title', 'empty_message', 'managers'));
    }

    public function bannedManagers()
    {
        $page_title = 'Banned Managers';
        $empty_message = 'No banned manager found';
        $managers = User::manager()->banned()->latest()->paginate(getPaginate());
        return view('admin.managers.list', compact('page_title', 'empty_message', 'managers'));
    }

    public function emailUnverifiedManagers()
    {
        $page_title = 'Email Unverified Managers';
        $empty_message = 'No email unverified manager found';
        $managers = User::manager()->emailUnverified()->latest()->paginate(getPaginate());
        return view('admin.managers.list', compact('page_title', 'empty_message', 'managers'));
    }
    public function emailVerifiedManagers()
    {
        $page_title = 'Email Verified Managers';
        $empty_message = 'No email verified manager found';
        $managers = User::manager()->emailVerified()->latest()->paginate(getPaginate());
        return view('admin.managers.list', compact('page_title', 'empty_message', 'managers'));
    }


    public function smsUnverifiedManagers()
    {
        $page_title = 'SMS Unverified Managers';
        $empty_message = 'No sms unverified manager found';
        $managers = User::manager()->smsUnverified()->latest()->paginate(getPaginate());
        return view('admin.managers.list', compact('page_title', 'empty_message', 'managers'));
    }
    public function smsVerifiedManagers()
    {
        $page_title = 'SMS Verified Managers';
        $empty_message = 'No sms verified manager found';
        $managers = User::manager()->smsVerified()->latest()->paginate(getPaginate());
        return view('admin.managers.list', compact('page_title', 'empty_message', 'managers'));
    }



    public function search(Request $request, $scope)
    {
        $request->validate([
            'date' => 'required|regex:/\d{2}\/\d{2}\/\d{4}\s-\s\d{2}\/\d{2}\/\d{4}/',
        ]);
        $search = $request->search;
        $managers = User::manager()->where(function ($manager) use ($search) {
            $manager->where('username', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%")
                ->orWhere('mobile', 'like', "%$search%")
                ->orWhere('firstname', 'like', "%$search%")
                ->orWhere('lastname', 'like', "%$search%");
        });
        $dateSearch = '';
        $start_date = $end_date = null;
        if($request->has('date') && !is_null($request->date)){
            $dateSearch = $request->date;
            $date = explode(' - ', $dateSearch);

            $start_date = new Carbon($date[0]);
            $end_date = new Carbon($date[1]);
            $managers->where('created_at','>=',$start_date)
                ->where('created_at','<=',$end_date);
        }
        $page_title = '';
        switch ($scope) {
            case 'active':
                $page_title .= 'Active ';
                $managers = $managers->where('status', 1);
                break;
            case 'banned':
                $page_title .= 'Banned';
                $managers = $managers->where('status', 0);
                break;
            case 'emailUnverified':
                $page_title .= 'Email Unerified ';
                $managers = $managers->where('ev', 0);
                break;
            case 'smsUnverified':
                $page_title .= 'SMS Unverified ';
                $managers = $managers->where('sv', 0);
                break;
        }
        if($request->has('export') && $request->export === '1'){
            return ExportsController::export($managers->get(),$this->getExportColumns(),'donors.csv');
        }
        $managers = $managers->paginate(getPaginate());
        $page_title .= 'Manager Search - ' . $search;
        $empty_message = 'No search result found';
        return view('admin.managers.list', compact('page_title', 'search', 'dateSearch', 'scope', 'empty_message', 'managers'));
    }

    public function getExportColumns(){
        return [
            _('Date created') => 'created_at',
            _('Region') => ['region'=>'name'],
            _('Title') => 'title',
            _('First Name') => 'firstname',
            _('Last Name') => 'lastname',
            _('Name') => 'fullname',
            _('username') => 'username',
            _('Email') => 'email',
            _('Mobile') => 'mobile',
            _('Address') => ['address'=>'address'],
            _('City') => ['address'=>'city'],
            _('State') => ['address'=>'state'],
            _('Country') => ['address'=>'country'],
            _('Status') => 'status'

        ];
    }

    public function detail($id)
    {
        $page_title = 'Manager Detail';
        $manager = User::manager()->find($id);
        $regions = Region::where('mode',1)->latest()->get();
        if(is_null($manager)){
            $notify[] = ['error', 'User does not exit.'];
            return back()->withNotify($notify);
        }


        $totalDeposit = Deposit::where('user_id',$manager->id)->where('status',1)->sum('amount');
        $totalWithdraw = Withdrawal::where('user_id',$manager->id)->where('status',1)->sum('amount');
        $totalTransaction = Transaction::where('user_id',$manager->id)->count();
        $totalCampaign = Campaign::where('user_id', $id)->count();
        return view('admin.managers.detail', compact('page_title', 'regions','manager', 'totalDeposit', 'totalWithdraw', 'totalTransaction', 'totalCampaign'));
    }


    public function campaigns(Request $request, $id)
    {
        $page_title = 'Fundrise Request';
        $empty_message = "No data Found";
        $campaign = Campaign::where('user_id', $id)->latest()->with('category')->paginate(10);
        $size = imagePath()['category']['size'];

        return view('admin.fundrise.fundreq', compact('campaign', 'page_title', 'empty_message', 'size'));
    }

    public function create()
    {
        $page_title = 'Create manager';
        $regions = Region::where('mode',1)->latest()->get();
        return view('admin.managers.create', compact('page_title','regions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'region_id' => 'required|integer',
            'firstname' => 'required|max:60',
            'lastname' => 'required|max:60',
            'image' => 'required|image|mimes:jpg,png,jpeg',
            'password' => 'required',
            'email' => 'required|email|max:160|unique:users,email',
            'mobile' => 'required|string|max:160|unique:users,mobile',
            'username' => 'required|string|max:160|unique:users,username',
        ]);
        if ($request->hasFile('image')) {
            try {
                $path = imagePath()['prof']['path'];
                $size = imagePath()['prof']['size'];

                $filename = uploadImage($request->image, $path, $size);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload Image.'];
                return back()->withNotify($notify);
            }
        }
        if (User::manager()->whereUsername($request->username)->count() > 0) {
            $notify[] = ['error', 'Username already exists.'];
            return back()->withNotify($notify);
        }
        if (User::manager()->whereEmail($request->email)->count() > 0) {
            $notify[] = ['error', 'Email already exists.'];
            return back()->withNotify($notify);
        }
        if (User::manager()->where('mobile', $request->mobile)->count() > 0) {
            $notify[] = ['error', 'Phone number already exists.'];
            return back()->withNotify($notify);
        }
        $manager = User::create([
            'region_id' => $request->region_id,
            'title' => 'Mr',
            'type' => 'manager',
            'mobile' => $request->mobile,
            'firstname' => $request->firstname,
            'password' => Hash::make($request->password),
            'lastname' => $request->lastname,
            'username' => $request->username,
            'image' => $filename,
            'email' => $request->email,
            'address' => [
                'address' => $request->address,
                'city' => $request->city,
                'state' => $request->state,
                'zip' => $request->zip,
                'country' => $request->country,
            ],
            'status' => $request->status ? 1 : 0,
            'allow_general_donations' => $request->allow_general_donations ? 1 : 0,
            'ev' => 1,
            'sv' => 1,
            'ts' => 1,
            'tv' => 1,
        ]);
        $manager->createToken('php_mailer')->accessToken;
        $manager->region->update(['domain' => $request->domain]);
        $notify[] = ['success', 'Manager created successfully!'];
        return redirect()->back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $manager = User::manager()->findOrFail($id);
        $request->validate([
            'region_id' => 'required|integer',
            'firstname' => 'required|max:60',
            'lastname' => 'require  d|max:60',
            'email' => 'required|email|max:160|unique:users,email,' . $manager->id,
            'mobile' => 'required|string|max:160|unique:users,mobile,' . $manager->id,
        ]);

        if ($request->email != $manager->email && User::manager()->whereEmail($request->email)->whereId('!=', $manager->id)->count() > 0) {
            $notify[] = ['error', 'Email already exists.'];
            return back()->withNotify($notify);
        }
        if ($request->mobile != $manager->mobile && User::manager()->where('mobile', $request->mobile)->whereId('!=', $manager->id)->count() > 0) {
            $notify[] = ['error', 'Phone number already exists.'];
            return back()->withNotify($notify);
        }
        if(isset($request->password) && !empty($request->password)){
            $manager->update(['password' => Hash::make($request->password)]);
        }
        $manager->update([
            'region_id' => $request->region_id,
            'mobile' => $request->mobile,
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'address' => [
                'address' => $request->address,
                'city' => $request->city,
                'state' => $request->state,
                'zip' => $request->zip,
                'country' => $request->country,
            ],
            'status' => $request->status ? 1 : 0,
            'allow_general_donations' => $request->allow_general_donations ? 1 : 0,
            'ev' => $request->ev ? 1 : 0,
            'sv' => $request->sv ? 1 : 0,
            'ts' => $request->ts ? 1 : 0,
            'tv' => $request->tv ? 1 : 0,
        ]);
        $manager->region->update(['domain' => $request->domain]);

        $notify[] = ['success', 'Manager detail has been updated'];
        return redirect()->back()->withNotify($notify);
    }

    public function addSubBalance(Request $request, $id)
    {
        $request->validate(['amount' => 'required|numeric|gt:0']);

        $manager = User::manager()->findOrFail($id);
        //  dd($manager->balance);

        $amount = getAmount($request->amount);


        $general = GeneralSetting::first(['cur_text','cur_sym']);
        $trx = getTrx();

        if ($request->act) {
            $manager->balance = bcadd((float)$manager->balance, $amount);
            $manager->save();
            $notify[] = ['success', $general->cur_sym . $amount . ' has been added to ' . $manager->username . ' balance'];
            $transaction = new Transaction();
            $transaction->user_id = $manager->id;
            $transaction->amount = $amount;
            $transaction->post_balance = getAmount($manager->balance);
            $transaction->charge = 0;
            $transaction->trx_type = '+';
            $transaction->details = 'Added Balance Via Admin';
            $transaction->trx =  $trx;
            $transaction->save();


            notify($manager, 'BAL_ADD', [
                'trx' => $trx,
                'amount' => $amount,
                'currency' => $general->cur_text,
                'post_balance' => getAmount($manager->balance),
            ]);

        } else {
            if ($amount > $manager->balance) {
                $notify[] = ['error', $manager->username . ' has insufficient balance.'];
                return back()->withNotify($notify);
            }
            $manager->balance = bcsub($manager->balance, $amount);
            $manager->save();



            $transaction = new Transaction();
            $transaction->user_id = $manager->id;
            $transaction->amount = $amount;
            $transaction->post_balance = getAmount($manager->balance);
            $transaction->charge = 0;
            $transaction->trx_type = '-';
            $transaction->details = 'Subtract Balance Via Admin';
            $transaction->trx =  $trx;
            $transaction->save();


            notify($manager, 'BAL_SUB', [
                'trx' => $trx,
                'amount' => $amount,
                'currency' => $general->cur_text,
                'post_balance' => getAmount($manager->balance)
            ]);
            $notify[] = ['success', $general->cur_sym . $amount . ' has been subtracted from ' . $manager->username . ' balance'];
        }
        return back()->withNotify($notify);
    }


    public function managerLoginHistory($id)
    {
        $manager = User::manager()->findOrFail($id);
        $page_title = 'Manager Login History - ' . $manager->username;
        $empty_message = 'No managers login found.';
        $login_logs = $manager->login_logs()->latest()->paginate(getPaginate());
        return view('admin.managers.logins', compact('page_title', 'empty_message', 'login_logs'));
    }



    public function showEmailSingleForm($id)
    {
        $manager = User::manager()->findOrFail($id);
        $page_title = 'Send Email To: ' . $manager->username;
        return view('admin.managers.email_single', compact('page_title', 'manager'));
    }

    public function sendEmailSingle(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:65000',
            'subject' => 'required|string|max:190',
        ]);

        $manager = User::manager()->findOrFail($id);

        send_general_email($manager->email, $request->subject, $request->message, $manager->username);
        $notify[] = ['success', $manager->username . ' will receive an email shortly.'];
        return back()->withNotify($notify);
    }

    public function transactions(Request $request, $id)
    {
        $manager = User::manager()->findOrFail($id);
        if ($request->search) {
            $search = $request->search;
            $page_title = 'Search Manager Transactions : ' . $manager->username;
            $transactions = $manager->transactions()->where('trx', $search)->with('manager')->latest()->paginate(getPaginate());
            $empty_message = 'No transactions';
            return view('admin.reports.transactions', compact('page_title', 'search', 'manager', 'transactions', 'empty_message'));
        }
        $page_title = 'Manager Transactions : ' . $manager->username;
        $transactions = $manager->transactions()->with('manager')->latest()->paginate(getPaginate());
        $empty_message = 'No transactions';
        return view('admin.reports.transactions', compact('page_title', 'manager', 'transactions', 'empty_message'));
    }

    public function deposits(Request $request, $id)
    {
        $manager = User::manager()->findOrFail($id);
        $managerId = $manager->id;
        if ($request->search) {
            $search = $request->search;
            $page_title = 'Search Manager Deposits : ' . $manager->username;
            $deposits = $manager->deposits()->where('trx', $search)->latest()->paginate(getPaginate());
            $empty_message = 'No deposits';
            return view('admin.deposit.log', compact('page_title', 'search', 'manager', 'deposits', 'empty_message','managerId'));
        }

        $page_title = 'Manager Deposit : ' . $manager->username;
        $deposits = $manager->deposits()->latest()->paginate(getPaginate());
        $empty_message = 'No deposits';
        $scope = 'all';
        return view('admin.deposit.log', compact('page_title', 'manager', 'deposits', 'empty_message','managerId','scope'));
    }


    public function depViaMethod($managerId,$method,$type = null){
        $method = Gateway::where('alias',$method)->firstOrFail();
        $manager = User::manager()->findOrFail($managerId);
        if ($type == 'approved') {
            $page_title = 'Approved Payment Via '.$method->name;
            $deposits = Deposit::where('method_code','>=',1000)->where('user_id',$manager->id)->where('method_code',$method->code)->where('status', 1)->latest()->with(['manager', 'gateway'])->paginate(getPaginate());
        }elseif($type == 'rejected'){
            $page_title = 'Rejected Payment Via '.$method->name;
            $deposits = Deposit::where('method_code','>=',1000)->where('user_id',$manager->id)->where('method_code',$method->code)->where('status', 3)->latest()->with(['manager', 'gateway'])->paginate(getPaginate());
        }elseif($type == 'successful'){
            $page_title = 'Successful Payment Via '.$method->name;
            $deposits = Deposit::where('status', 1)->where('user_id',$manager->id)->where('method_code',$method->code)->latest()->with(['manager', 'gateway'])->paginate(getPaginate());
        }elseif($type == 'pending'){
            $page_title = 'Pending Payment Via '.$method->name;
            $deposits = Deposit::where('method_code','>=',1000)->where('user_id',$manager->id)->where('method_code',$method->code)->where('status', 2)->latest()->with(['manager', 'gateway'])->paginate(getPaginate());
        }else{
            $page_title = 'Payment Via '.$method->name;
            $deposits = Deposit::where('status','!=',0)->where('user_id',$manager->id)->where('method_code',$method->code)->latest()->with(['manager', 'gateway'])->paginate(getPaginate());
        }
        $page_title = 'Deposit History: '.$manager->username.' Via '.$method->name;
        $methodAlias = $method->alias;
        $empty_message = 'Deposit Log';
        return view('admin.deposit.log', compact('page_title', 'empty_message', 'deposits','methodAlias','managerId'));
    }



    public function withdrawals(Request $request, $id)
    {
        $manager = User::manager()->findOrFail($id);
        if ($request->search) {
            $search = $request->search;
            $page_title = 'Search Manager Withdrawals : ' . $manager->username;
            $withdrawals = $manager->withdrawals()->where('trx', 'like',"%$search%")->latest()->paginate(getPaginate());
            $empty_message = 'No withdrawals';
            return view('admin.withdraw.withdrawals', compact('page_title', 'manager', 'search', 'withdrawals', 'empty_message'));
        }
        $page_title = 'Manager Withdrawals : ' . $manager->username;
        $withdrawals = $manager->withdrawals()->latest()->paginate(getPaginate());
        $empty_message = 'No withdrawals';
        $managerId = $manager->id;
        return view('admin.withdraw.withdrawals', compact('page_title', 'manager', 'withdrawals', 'empty_message','managerId'));
    }

    public  function withdrawalsViaMethod($method,$type,$managerId){
        $method = WithdrawMethod::findOrFail($method);
        $manager = User::manager()->findOrFail($managerId);
        if ($type == 'approved') {
            $page_title = 'Approved Withdrawal of '.$manager->username.' Via '.$method->name;
            $withdrawals = Withdrawal::where('status', 1)->where('user_id',$manager->id)->with(['manager','method'])->latest()->paginate(getPaginate());
        }elseif($type == 'rejected'){
            $page_title = 'Rejected Withdrawals of '.$manager->username.' Via '.$method->name;
            $withdrawals = Withdrawal::where('status', 3)->where('user_id',$manager->id)->with(['manager','method'])->latest()->paginate(getPaginate());

        }elseif($type == 'pending'){
            $page_title = 'Pending Withdrawals of '.$manager->username.' Via '.$method->name;
            $withdrawals = Withdrawal::where('status', 2)->where('user_id',$manager->id)->with(['manager','method'])->latest()->paginate(getPaginate());
        }else{
            $page_title = 'Withdrawals of '.$manager->username.' Via '.$method->name;
            $withdrawals = Withdrawal::where('status', '!=', 0)->where('user_id',$manager->id)->with(['manager','method'])->latest()->paginate(getPaginate());
        }
        $empty_message = 'Withdraw Log Not Found';
        return view('admin.withdraw.withdrawals', compact('page_title', 'withdrawals', 'empty_message','method'));
    }

    public function showEmailAllForm()
    {
        $page_title = 'Send Email To All Managers';
        return view('admin.managers.email_all', compact('page_title'));
    }

    public function sendEmailAll(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:65000',
            'subject' => 'required|string|max:190',
        ]);

        foreach (User::manager()->where('status', 1)->cursor() as $manager) {
            send_general_email($manager->email, $request->subject, $request->message, $manager->username);
        }

        $notify[] = ['success', 'All managers will receive an email shortly.'];
        return back()->withNotify($notify);
    }

}
