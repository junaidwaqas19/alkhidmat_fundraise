<?php

namespace App\Http\Controllers\Admin;

use App\Models\Campaign;
use App\Models\Deposit;
use App\Models\Gateway;
use App\Models\GeneralSetting;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DepositController extends Controller
{

    public function pending()
    {
        $page_title = 'Pending Donations';
        $empty_message = 'No pending Donations.';
        $type = 'pending';
        $deposits = Deposit::where('method_code', '>=', 1000)->where('status', 2)->with(['user', 'gateway'])->latest()->paginate(getPaginate());
        return view('admin.deposit.log', compact('page_title', 'empty_message', 'deposits','type'));
    }


    public function approved()
    {
        $page_title = 'Approved Donations';
        $empty_message = 'No approved Donations.';
        $deposits = Deposit::where('method_code','>=',1000)->where('status', 1)->with(['user', 'gateway'])->latest()->paginate(getPaginate());
        $type = 'approved';
        return view('admin.deposit.log', compact('page_title', 'empty_message', 'deposits','type'));
    }

    public function successful()
    {
        $page_title = 'Successful Donations';
        $empty_message = 'No successful Donations.';
        $deposits = Deposit::where('status', 1)->with(['user', 'gateway'])->latest()->paginate(getPaginate());
        $type = 'successful';
        return view('admin.deposit.log', compact('page_title', 'empty_message', 'deposits','type'));
    }

    public function rejected()
    {
        $page_title = 'Rejected Donations';
        $empty_message = 'No rejected Donations.';
        $type = 'rejected';
        $deposits = Deposit::where('method_code', '>=', 1000)->where('status', 3)->with(['user', 'gateway'])->latest()->paginate(getPaginate());
        return view('admin.deposit.log', compact('page_title', 'empty_message', 'deposits','type'));
    }

    public function deposit()
    {
        $page_title = 'Donations History';
        $empty_message = 'No Donations history available.';
        $deposits = Deposit::with(['user', 'gateway'])->where('status','!=',0)->latest()->paginate(getPaginate());
        return view('admin.deposit.log', compact('page_title', 'empty_message', 'deposits'));
    }

    public function depViaMethod($method,$type = null){
        $method = Gateway::where('alias',$method)->firstOrFail();

        if ($type == 'approved') {
            $page_title = 'Approved Payment Via '.$method->name;
            $deposits = Deposit::where('method_code','>=',1000)->where('method_code',$method->code)->where('status', 1)->latest()->with(['user', 'gateway'])->paginate(getPaginate());
        }elseif($type == 'rejected'){
            $page_title = 'Rejected Payment Via '.$method->name;
            $deposits = Deposit::where('method_code','>=',1000)->where('method_code',$method->code)->where('status', 3)->latest()->with(['user', 'gateway'])->paginate(getPaginate());

        }elseif($type == 'successful'){
            $page_title = 'Successful Payment Via '.$method->name;
            $deposits = Deposit::where('status', 1)->where('method_code',$method->code)->latest()->with(['user', 'gateway'])->paginate(getPaginate());
        }elseif($type == 'pending'){
            $page_title = 'Pending Payment Via '.$method->name;
            $deposits = Deposit::where('method_code','>=',1000)->where('method_code',$method->code)->where('status', 2)->latest()->with(['user', 'gateway'])->paginate(getPaginate());
        }else{
            $page_title = 'Payment Via '.$method->name;
            $deposits = Deposit::where('status','!=',0)->where('method_code',$method->code)->latest()->with(['user', 'gateway'])->paginate(getPaginate());
        }
        $methodAlias = $method->alias;
        $empty_message = 'Deposit Log';
        return view('admin.deposit.log', compact('page_title', 'empty_message', 'deposits','methodAlias'));
    }

    public function search(Request $request, $scope)
    {
        $request->validate([
            'date' => 'required|regex:/\d{2}\/\d{2}\/\d{4}\s-\s\d{2}\/\d{2}\/\d{4}/',
        ]);

        $search = $request->search;
        $page_title = '';
        $empty_message = 'No search result was found.';
        $deposits = Deposit::with(['user', 'gateway', 'campaign'])->where('status','!=',0)->where(function ($q) use ($search) {
            $q->where('trx', 'like', "%$search%")
                ->orWhereHas('user', function ($user) use ($search) {
                    $user->where('username', 'like',"%$search%")
                        ->orWhere('email', 'like', "%$search%")
                        ->orWhere('mobile', 'like', "%$search%")
                        ->orWhere('firstname', 'like', "%$search%")
                        ->orWhere('lastname', 'like', "%$search%");
                })
                ->orWhereHas('donor', function ($donor) use ($search) {
                    $donor->where('username', 'like',"%$search%")
                        ->orWhere('email', 'like', "%$search%")
                        ->orWhere('mobile', 'like', "%$search%")
                        ->orWhere('firstname', 'like', "%$search%")
                        ->orWhere('lastname', 'like', "%$search%");
                });
        });
        $dateSearch = '';
        $start_date = $end_date = null;
        if($request->has('date') && !is_null($request->date)){
            $dateSearch = $request->date;
            $date = explode(' - ', $dateSearch);

            $start_date = new Carbon($date[0]);
            $end_date = new Carbon($date[1]);
            $deposits->where('created_at','>=',$start_date)
                ->where('created_at','<=',$end_date);
        }
        switch ($scope) {
            case 'pending':
                $page_title .= 'Pending Deposits Search';
                $deposits->where('method_code', '>=', 1000)->where('status', 2);
                break;
            case 'approved':
                $page_title .= 'Approved Deposits Search';
                $deposits->where('method_code', '>=', 1000)->where('status', 1);
                break;
            case 'rejected':
                $page_title .= 'Rejected Deposits Search';
                $deposits->where('method_code', '>=', 1000)->where('status', 3);
                break;
            case 'list':
                $page_title .= 'Deposits History Search';
                break;
        }
        if($request->has('export') && $request->export === '1'){
            return ExportsController::export($deposits->get(),$this->getExportColumns(),'donations.csv');
        }
        $deposits = $deposits->paginate(getPaginate());
        $page_title .= ' - ' . $search;

        return view('admin.deposit.log', compact('page_title', 'search', 'dateSearch', 'scope', 'empty_message', 'deposits'));
    }

    public function getExportColumns(){
        return [
            _('Date') => 'created_at',
            _('Trx Number') => 'trx',
            _('Campaign') => ['campaign'=>'short_title'],
            _('Donor UserName') => ['donor'=>'username'],
            _('Donor Mobile') => ['donor'=>'mobile'],
            _('Donor Email') => ['donor'=>'email'],
            _('Payment Method') => ['gateway'=>'name'],
            _('Amount') => 'amount',
            _('Charge') => 'charge',
            _('Rate') => 'rate',
            _('Currency') => 'method_currency',
            _('Payable') => 'final_amo',
            _('Status') => 'status',

        ];
    }

    public function dateSearch(Request $request,$scope = null){
        $search = $request->date;
        if (!$search) {
            return back();
        }
        $date = explode('-',$search);
        $start = @$date[0];
        $end = @$date[1];
        if ($start) {
            $deposits = Deposit::with(['user', 'gateway'])->where('status','!=',0)->where('created_at','>=',Carbon::parse($start));
        }
        if($end){
            $deposits = Deposit::with(['user', 'gateway'])->where('status','!=',0)->where('created_at','<=',Carbon::parse($end));
        }
        if ($request->method) {
            $method = Gateway::where('alias',$request->method)->firstOrFail();
            $deposits = $deposits->where('method_code',$method->code);
        }
        switch ($scope) {
            case 'pending':
                $deposits = $deposits->where('method_code', '>=', 1000)->where('status', 2);
                break;
            case 'approved':
                $deposits = $deposits->where('method_code', '>=', 1000)->where('status', 1);
                break;
            case 'rejected':
                $deposits = $deposits->where('method_code', '>=', 1000)->where('status', 3);
                break;
        }
        $deposits = $deposits->latest()->paginate(getPaginate());
        $page_title = ' Deposits Log';
        $empty_message = 'Deposit Not Found';
        $dateSearch = $search;
        return view('admin.deposit.log', compact('page_title', 'empty_message', 'deposits','dateSearch','scope'));
    }

    public function details($id)
    {
        $general = GeneralSetting::first();
        $deposit = Deposit::where('id', $id)->where('method_code', '>=', 1000)->with(['user', 'gateway'])->firstOrFail();
        $page_title = $deposit->user->username.' requested ' . getAmount($deposit->amount) . ' '.$general->cur_text;
        $details = ($deposit->detail != null) ? json_encode($deposit->detail) : null;
        return view('admin.deposit.detail', compact('page_title', 'deposit','details'));
    }


    public function approve(Request $request)
    {

        $request->validate(['id' => 'required|integer']);
        $dataDeposit = Deposit::where('id',$request->id)->where('status',2)->firstOrFail();
        $deposits = Deposit::where('trx',$dataDeposit->trx)->where('status',2)->get();
        if(count($deposits) > 0){
            $gnl = GeneralSetting::first();
            foreach($deposits as $deposit){
                $deposit->update(['status' => 1]);

                $deposit->donation->payment_status = 1;
                $deposit->donation->save();

                $user = User::find($deposit->user_id);
                $campaign = Campaign::find($deposit->campaign_id);


                $transaction = new Transaction();
                $transaction->user_id = $deposit->user_id;
                $transaction->donor_id = $deposit->donor_id;
                $transaction->campaign_id = $deposit->campaign_id;
                $transaction->amount = getAmount($deposit->amount);
                $transaction->post_balance = getAmount($campaign->balance);
                $transaction->charge = getAmount($deposit->charge);
                $transaction->trx_type = '+';
                $transaction->details = 'Deposit Via ' . $deposit->gateway_currency()->name;
                $transaction->trx =  $deposit->trx;
                $transaction->save();


                notify($deposit->donor, 'DEPOSIT_APPROVE', [
                    'method_name' => $deposit->gateway_currency()->name,
                    'method_currency' => $deposit->method_currency,
                    'method_amount' => getAmount($deposit->final_amo),
                    'amount' => getAmount($deposit->amount),
                    'charge' => getAmount($deposit->charge),
                    'currency' => $gnl->cur_text,
                    'rate' => getAmount($deposit->rate),
                    'trx' => $deposit->trx,
                    'post_balance' => $campaign->balance
                ]);
            }
        }

        $notify[] = ['success', 'Deposit has been approved.'];

        return redirect()->route('admin.deposit.pending')->withNotify($notify);
    }

    public function reject(Request $request)
    {

        $request->validate([
            'id' => 'required|integer',
            'message' => 'required|max:250'
        ]);
        $dataDeposit = Deposit::where('id',$request->id)->where('status',2)->firstOrFail();

        $deposits = Deposit::where('trx',$dataDeposit->trx)->where('status',2)->get();
        if(count($deposits) > 0){
            foreach($deposits as $deposit){
                $deposit->admin_feedback = $request->message;
                $deposit->status = 3;
                $deposit->save();

                $gnl = GeneralSetting::first();
                notify($deposit->donor, 'DEPOSIT_REJECT', [
                    'method_name' => $deposit->gateway_currency()->name,
                    'method_currency' => $deposit->method_currency,
                    'method_amount' => getAmount($deposit->final_amo),
                    'amount' => getAmount($deposit->amount),
                    'charge' => getAmount($deposit->charge),
                    'currency' => $gnl->cur_text,
                    'rate' => getAmount($deposit->rate),
                    'trx' => $deposit->trx,
                    'rejection_message' => $request->message
                ]);
            }

        }



        $notify[] = ['success', 'Deposit has been rejected.'];
        return  redirect()->route('admin.deposit.pending')->withNotify($notify);

    }
}
