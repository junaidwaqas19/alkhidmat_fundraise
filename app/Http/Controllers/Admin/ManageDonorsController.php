<?php
namespace App\Http\Controllers\Admin;

use App\Models\Campaign;
use App\Models\Deposit;
use App\Models\Gateway;
use App\Models\GeneralSetting;
use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserLogin;
use App\Models\WithdrawMethod;
use App\Models\Withdrawal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class ManageDonorsController extends Controller
{
    public function allDonors()
    {
        $page_title = 'Manage Donors';
        $empty_message = 'No donor found';
        $donors = User::donor()->latest()->paginate(getPaginate());
        return view('admin.donors.list', compact('page_title', 'empty_message', 'donors'));
    }

    public function activeDonors()
    {
        $page_title = 'Manage Active Donors';
        $empty_message = 'No active donor found';
        $donors = User::donor()->active()->latest()->paginate(getPaginate());
        return view('admin.donors.list', compact('page_title', 'empty_message', 'donors'));
    }

    public function bannedDonors()
    {
        $page_title = 'Banned Donors';
        $empty_message = 'No banned donor found';
        $donors = User::donor()->banned()->latest()->paginate(getPaginate());
        return view('admin.donors.list', compact('page_title', 'empty_message', 'donors'));
    }

    public function emailUnverifiedDonors()
    {
        $page_title = 'Email Unverified Donors';
        $empty_message = 'No email unverified donor found';
        $donors = User::donor()->emailUnverified()->latest()->paginate(getPaginate());
        return view('admin.donors.list', compact('page_title', 'empty_message', 'donors'));
    }
    public function emailVerifiedDonors()
    {
        $page_title = 'Email Verified Donors';
        $empty_message = 'No email verified donor found';
        $donors = User::donor()->emailVerified()->latest()->paginate(getPaginate());
        return view('admin.donors.list', compact('page_title', 'empty_message', 'donors'));
    }


    public function smsUnverifiedDonors()
    {
        $page_title = 'SMS Unverified Donors';
        $empty_message = 'No sms unverified donor found';
        $donors = User::donor()->smsUnverified()->latest()->paginate(getPaginate());
        return view('admin.donors.list', compact('page_title', 'empty_message', 'donors'));
    }
    public function smsVerifiedDonors()
    {
        $page_title = 'SMS Verified Donors';
        $empty_message = 'No sms verified donor found';
        $donors = User::donor()->smsVerified()->latest()->paginate(getPaginate());
        return view('admin.donors.list', compact('page_title', 'empty_message', 'donors'));
    }



    public function search(Request $request, $scope)
    {
        $request->validate([
            'date' => 'required|regex:/\d{2}\/\d{2}\/\d{4}\s-\s\d{2}\/\d{2}\/\d{4}/',
        ]);
        $search = $request->search;
        $donors = User::donor()->where(function ($donor) use ($search) {
            $donor->where('username', 'like', "%$search%")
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
            $donors->where('created_at','>=',$start_date)
                ->where('created_at','<=',$end_date);
        }
        $page_title = '';
        switch ($scope) {
            case 'active':
                $page_title .= 'Active ';
                $donors = $donors->where('status', 1);
                break;
            case 'banned':
                $page_title .= 'Banned';
                $donors = $donors->where('status', 0);
                break;
            case 'emailUnverified':
                $page_title .= 'Email Unerified ';
                $donors = $donors->where('ev', 0);
                break;
            case 'smsUnverified':
                $page_title .= 'SMS Unverified ';
                $donors = $donors->where('sv', 0);
                break;
        }
        if($request->has('export') && $request->export === '1'){
            return ExportsController::export($donors->get(),$this->getExportColumns(),'donors.csv');
        }
        $donors = $donors->paginate(getPaginate());
        $page_title .= 'Donor Search - ' . $search;
        $empty_message = 'No search result found';
        return view('admin.donors.list', compact('page_title', 'search', 'dateSearch', 'scope', 'empty_message', 'donors'));
    }

    public function getExportColumns(){
        return [
            _('Date Joined') => 'created_at',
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
            _('Signup IP') => ['address'=>'ip'],
            _('Status') => 'status'

        ];
    }


    public function detail($id)
    {
        $page_title = 'Donor Detail';
        $donor = User::donor()->findOrFail($id);
        $totalDeposit = Deposit::where('donor_id',$donor->id)->where('status',1)->sum('amount');
        $totalTransaction = Transaction::where('donor_id',$donor->id)->count();
        return view('admin.donors.detail', compact('page_title', 'donor', 'totalDeposit', 'totalTransaction'));
    }


    public function update(Request $request, $id)
    {
        $donor = User::donor()->findOrFail($id);
        $request->validate([
            'firstname' => 'required|max:60',
            'lastname' => 'required|max:60',
            'email' => 'required|email|max:160|unique:users,email,' . $donor->id,
        ]);

        if ($request->email != $donor->email && User::donor()->whereEmail($request->email)->whereId('!=', $donor->id)->count() > 0) {
            $notify[] = ['error', 'Email already exists.'];
            return back()->withNotify($notify);
        }
        if ($request->mobile != $donor->mobile && User::donor()->where('mobile', $request->mobile)->whereId('!=', $donor->id)->count() > 0) {
            $notify[] = ['error', 'Phone number already exists.'];
            return back()->withNotify($notify);
        }

        $donor->update([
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
            'ev' => 1,
            'sv' => 1,
            'ts' => 1,
            'tv' => 1,
        ]);

        $notify[] = ['success', 'Donor detail has been updated'];
        return redirect()->back()->withNotify($notify);
    }

    public function donorLoginHistory($id)
    {
        $donor = User::donor()->findOrFail($id);
        $page_title = 'Donor Login History - ' . $donor->username;
        $empty_message = 'No donors login found.';
        $login_logs = $donor->login_logs()->latest()->paginate(getPaginate());
        return view('admin.donors.logins', compact('page_title', 'empty_message', 'login_logs'));
    }



    public function showEmailSingleForm($id)
    {
        $donor = User::donor()->findOrFail($id);
        $page_title = 'Send Email To: ' . $donor->username;
        return view('admin.donors.email_single', compact('page_title', 'donor'));
    }

    public function sendEmailSingle(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:65000',
            'subject' => 'required|string|max:190',
        ]);

        $donor = User::donor()->findOrFail($id);
        send_general_email('alkhidmat@localhost', $request->subject, $request->message, $donor->username);
        $notify[] = ['success', $donor->username . ' will receive an email shortly.'];
        return back()->withNotify($notify);
    }

    public function transactions(Request $request, $id)
    {
        $donor = User::donor()->findOrFail($id);
        if ($request->search) {
            $search = $request->search;
            $page_title = 'Search Donor Transactions : ' . $donor->username;
            $transactions = Transaction::where('donor_id',$id)->where('trx', $search)->latest()->with('donor')->paginate(getPaginate());
            $empty_message = 'No transactions';
            return view('admin.reports.donor.transactions', compact('page_title', 'search', 'donor', 'transactions', 'empty_message'));
        }
        $page_title = 'Donor Transactions : ' . $donor->username;
        $transactions = Transaction::where('donor_id',$id)->with('donor')->latest()->paginate(getPaginate());
        $empty_message = 'No transactions';
        return view('admin.reports.donor.transactions', compact('page_title', 'donor', 'transactions', 'empty_message'));
    }

    public function deposits(Request $request, $id)
    {
        $donor = User::donor()->findOrFail($id);
        $donorId = $donor->id;
        if ($request->search) {
            $search = $request->search;
            $page_title = 'Search Donor Deposits : ' . $donor->username;
            $deposits = Deposit::where('donor_id',$id)->with('donor')->where('trx', $search)->latest()->paginate(getPaginate());
            $empty_message = 'No deposits';
            return view('admin.deposit.log', compact('page_title', 'search', 'donor', 'deposits', 'empty_message','donorId'));
        }

        $page_title = 'Donor Deposit : ' . $donor->username;
        $deposits = Deposit::where('donor_id',$id)->with('donor')->latest()->paginate(getPaginate());
        $empty_message = 'No deposits';
        $scope = 'all';
        return view('admin.deposit.log', compact('page_title', 'donor', 'deposits', 'empty_message','donorId','scope'));
    }


    public function depViaMethod($method,$donorId,$type = null){
        $method = Gateway::where('alias',$method)->firstOrFail();
        $donor = User::donor()->findOrFail($donorId);
        if ($type == 'approved') {
            $page_title = 'Approved Payment Via '.$method->name;
            $deposits = Deposit::where('method_code','>=',1000)->where('donor_id',$donor->id)->where('method_code',$method->code)->where('status', 1)->latest()->with(['donor', 'gateway'])->paginate(getPaginate());
        }elseif($type == 'rejected'){
            $page_title = 'Rejected Payment Via '.$method->name;
            $deposits = Deposit::where('method_code','>=',1000)->where('donor_id',$donor->id)->where('method_code',$method->code)->where('status', 3)->latest()->with(['donor', 'gateway'])->paginate(getPaginate());
        }elseif($type == 'successful'){
            $page_title = 'Successful Payment Via '.$method->name;
            $deposits = Deposit::where('status', 1)->where('donor_id',$donor->id)->where('method_code',$method->code)->latest()->with(['donor', 'gateway'])->paginate(getPaginate());
        }elseif($type == 'pending'){
            $page_title = 'Pending Payment Via '.$method->name;
            $deposits = Deposit::where('method_code','>=',1000)->where('donor_id',$donor->id)->where('method_code',$method->code)->where('status', 2)->latest()->with(['donor', 'gateway'])->paginate(getPaginate());
        }else{
            $page_title = 'Payment Via '.$method->name;
            $deposits = Deposit::where('status','!=',0)->where('donor_id',$donor->id)->where('method_code',$method->code)->latest()->with(['donor', 'gateway'])->paginate(getPaginate());
        }
        $page_title = 'Deposit History: '.$donor->username.' Via '.$method->name;
        $methodAlias = $method->alias;
        $empty_message = 'Deposit Log';
        return view('admin.deposit.log', compact('page_title', 'empty_message', 'deposits','methodAlias','donorId'));
    }

    public function showEmailAllForm()
    {
        $page_title = 'Send Email To All Donors';
        return view('admin.donors.email_all', compact('page_title'));
    }

    public function sendEmailAll(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:65000',
            'subject' => 'required|string|max:190',
        ]);

        foreach (User::donor()->where('status', 1)->cursor() as $donor) {
            send_general_email($donor->email, $request->subject, $request->message, $donor->username);
        }

        $notify[] = ['success', 'All donors will receive an email shortly.'];
        return back()->withNotify($notify);
    }

}
