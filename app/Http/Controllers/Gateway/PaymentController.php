<?php

namespace App\Http\Controllers\Gateway;

use App\Models\Campaign;
use App\Models\GeneralSetting;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\GatewayCurrency;
use App\Models\Deposit;
use App\Models\Donation;
use Illuminate\Support\Facades\Auth;
use Session;
use App\Models\User;
use PDF;

class PaymentController extends Controller
{
    public function __construct()
    {
        return $this->activeTemplate = activeTemplate();
    }

    public function deposit()
    {
        if(auth()->check() && !auth()->user()->isDonor()){
            $notify[] = ['error', 'You are not registered as donor!'];
            return back()->withNotify($notify);
        }
        $gatewayCurrency = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', 1);
        })->with('method')->orderby('method_code')->get();
        $page_title = 'Deposit Methods';
        return view($this->activeTemplate . 'donor.payment.deposit', compact('gatewayCurrency', 'page_title'));
    }

    public function depositInsert(Request $request)
    {


        if(auth()->check() && !auth()->user()->isDonor()){
            $notify[] = ['error', 'You are not registered as donor!'];
            return back()->withNotify($notify);
        }
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'method_code' => 'required',
            'currency' => 'required',
        ]);


        $user = auth()->user();
        $gate = GatewayCurrency::where('method_code', $request->method_code)->where('currency', $request->currency)->first();
        if (!$gate) {
            $notify[] = ['error', 'Invalid Gateway'];
            return back()->withNotify($notify);
        }

        if ($gate->min_amount > $request->amount || $gate->max_amount < $request->amount) {
            $notify[] = ['error', 'Please Follow Deposit Limit'];
            return back()->withNotify($notify);
        }

        $charge = getAmount($gate->fixed_charge + ($request->amount * $gate->percent_charge / 100));
        $payable = getAmount($request->amount + $charge);
        $final_amo = getAmount($payable * $gate->rate);

        $depo['user_id'] = $user->id;
        $depo['method_code'] = $gate->method_code;
        $depo['method_currency'] = strtoupper($gate->currency);
        $depo['amount'] = $request->amount;
        $depo['charge'] = $charge;
        $depo['rate'] = $gate->rate;
        $depo['final_amo'] = getAmount($final_amo);
        $depo['btc_amo'] = 0;
        $depo['btc_wallet'] = "";
        $depo['trx'] = getTrx();
        $depo['try'] = 0;
        $depo['status'] = 0;
        $data = Deposit::create($depo);
        session()->put('Track', $data['trx']);
        return redirect()->route('donor.deposit.preview');
    }


    public function depositPreview()
    {
        if(auth()->check() && !auth()->user()->isDonor()){
            $notify[] = ['error', 'You are not registered as donor!'];
            return back()->withNotify($notify);
        }
        $track = session()->get('Track');
        $data = Deposit::where('trx', $track)->orderBy('id', 'DESC')->firstOrFail();
        if (is_null($data)) {
            $notify[] = ['error', 'Invalid Deposit Request'];
            return redirect()->route('campaigns')->withNotify($notify);
        }
        if ($data->status != 0) {
            $notify[] = ['error', 'Invalid Deposit Request'];
            return redirect()->route('campaigns')->withNotify($notify);
        }
        $page_title = 'Payment Preview';
        return view($this->activeTemplate . 'donor.payment.preview', compact('data', 'page_title'));
    }


    public function depositConfirm()
    {
        if(auth()->check() && !auth()->user()->isDonor()){
            $notify[] = ['error', 'You are not registered as donor!'];
            return back()->withNotify($notify);
        }
        $track = Session::get('Track');
        $deposit = Deposit::where('trx', $track)->orderBy('id', 'DESC')->with('gateway')->first();
        
        

        if (is_null($deposit)) {
            $notify[] = ['error', 'Invalid Deposit Request'];
            return redirect()->route('campaigns')->withNotify($notify);
        }
        if ($deposit->status != 0) {
            $notify[] = ['error', 'Invalid Deposit Request'];
            return redirect()->route('campaigns')->withNotify($notify);
        }

        if ($deposit->method_code >= 1000) {
           
            $this->userDataUpdate($deposit);
            $notify[] = ['success', 'Your deposit request is queued for approval.'];
            return back()->withNotify($notify);
        }


        $dirName = $deposit->gateway->alias;
        $new = __NAMESPACE__ . '\\' . $dirName . '\\ProcessController';

        $data = $new::process($deposit);
        $data = json_decode($data);


        if (isset($data->error)) {
            $notify[] = ['error', $data->message];
            return redirect()->route('campaigns')->withNotify($notify);
        }
        if (isset($data->redirect)) {
            return redirect($data->redirect_url);
        }

        // for Stripe V3
        /*
        if(@$data->session){
            $deposit->btc_wallet = $data->session->id;
            $deposit->save();
        }*/

        $page_title = 'Payment Confirm';
        return view($this->activeTemplate . $data->view, compact('data', 'page_title', 'deposit'));
    }


    public static function userDataUpdate($trx)
    {
        if(auth()->check() && !auth()->user()->isDonor()){
            $notify[] = ['error', 'You are not registered as donor!'];
            return back()->withNotify($notify);
        }
        $gnl = GeneralSetting::first();
        $depositData = Deposit::where('trx', $trx)->first();
        $deposits = Deposit::where('trx', $trx)->get();

        $donations = Donation::where('session_id','=',$depositData->session_id)->get();
        if(count($donations) > 0){
            foreach($donations as $donation){
                $donation->payment_status = 1;
                $donation->update();
            }
        }

        if(count($deposits) > 0){
            foreach($deposits as $deposit){
                $deposit->status = 1;
                $deposit->update();
                $user = User::find($deposit->user_id);
                $campaign = Campaign::find($deposit->campaign_id);
                $gateway = $deposit->gateway;

                $transaction = new Transaction();
                $transaction->user_id = $deposit->user_id;
                $transaction->donor_id = $deposit->donor_id;
                $transaction->anonymous = $deposit->anonymous;
                $transaction->campaign_id = $deposit->campaign_id;
                $transaction->amount = $deposit->amount;
                $transaction->post_balance = getAmount($campaign->balance);
                $transaction->charge = getAmount($deposit->charge);
                $transaction->trx_type = '+';
                $transaction->details = 'Deposit Via ' . $gateway->name;
                $transaction->trx = $deposit->trx;
                $transaction->save();
            }

            $pdf = self::getPdf($trx);

            notify($depositData->donor, 'DONATION_COMPLETE_SUCCESS', [
                'attachment' => $pdf->output(),
                'method_name' => $depositData->gateway_currency()->name,
                'method_currency' => $depositData->method_currency,
                'method_amount' => getAmount($depositData->final_amo),
                'amount' => getAmount($depositData->amount),
                'charge' => getAmount($depositData->charge),
                'currency' => $gnl->cur_text,
                'rate' => getAmount($depositData->rate),
                'trx' => $depositData->trx
            ]);
        }

    }

    public static function getPdf($trx){
        $deposit =  Deposit::where('trx',$trx)->first();
        $deposits =  Deposit::where('trx',$trx)->get();
        $donation_amount = Deposit::where('trx','=',$trx)->sum('amount');
        $page_title ="Invoice";
        $pdf = PDF::loadView(activeTemplate().'donor.payment.invoice', compact('deposit','deposits','donation_amount','page_title'));
        return $pdf;
    }

    public function getDepositAmount($track){
        return Deposit::where('trx','=',$track)->sum('amount');
    }

    public function getDepositFinalAmount($track){
        return Deposit::where('trx','=',$track)->sum('final_amo');
    }

    public function getChargeAmount($track){
        return Deposit::where('trx','=',$track)->sum('charge');
    }

    public function getDepositBtcAmount($track){
        return Deposit::where('trx','=',$track)->sum('btc_amo');
    }

    public function manualDepositConfirm()
    {
        if(auth()->check() && !auth()->user()->isDonor()){
            $notify[] = ['error', 'You are not registered as donor!'];
            return back()->withNotify($notify);
        }
        $track = session()->get('Track');
        $depositData = Deposit::with('gateway')->where('status', 0)->where('trx', $track)->first();
        $deposit_amount = $this->getDepositAmount($track);
        $deposit_final_amo = $this->getDepositFinalAmount($track);
        $deposit_btc_amo = $this->getDepositBtcAmount($track);
        if (!$depositData) {
            return redirect()->route('campaigns');
        }
        if ($depositData->status != 0) {
            return redirect()->route('campaigns');
        }
        if ($depositData->method_code > 999) {

            $page_title = 'Deposit Confirm';
            $method = $depositData->gateway_currency();
            return view($this->activeTemplate . 'donor.manual_payment.manual_confirm', compact('depositData','deposit_final_amo','deposit_btc_amo','deposit_amount', 'page_title', 'method'));
        }
        abort(404);
    }

    public function manualDepositUpdate(Request $request)
    {
        if(auth()->check() && !auth()->user()->isDonor()){
            $notify[] = ['error', 'You are not registered as donor!'];
            return back()->withNotify($notify);
        }
        $track = session()->get('Track');
        $depositData = Deposit::with('gateway')->where('status', 0)->where('trx', $track)->first();
        if (!$depositData) {
            return redirect()->route('campaigns');
        }
        if ($depositData->status != 0) {
            return redirect()->route('campaigns');
        }

        $params = json_decode($depositData->gateway_currency()->gateway_parameter);

        $rules = [];
        $inputField = [];
        $verifyImages = [];

        if ($params != null) {
            foreach ($params as $key => $cus) {
                $rules[$key] = [$cus->validation];
                if ($cus->type == 'file') {
                    array_push($rules[$key], 'image');
                    array_push($rules[$key], 'mimes:jpeg,jpg,png');
                    array_push($rules[$key], 'max:2048');

                    array_push($verifyImages, $key);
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


        $directory = date("Y")."/".date("m")."/".date("d");
        $path = imagePath()['verify']['deposit']['path'].'/'.$directory;
        $collection = collect($request);
        $reqField = [];
        if ($params != null) {
            foreach ($collection as $k => $v) {
                foreach ($params as $inKey => $inVal) {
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
                                    $notify[] = ['error', 'Could not upload your ' . $inKey];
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
            $detail = $reqField;
        } else {
            $detail = null;
        }
        $gnl = GeneralSetting::first();
        $deposits = Deposit::with('gateway')->where('status', 0)->where('trx', $track)->get();
        foreach($deposits as $deposit){
            $deposit->status = 2;
            $deposit->update();
            notify($deposit->donor, 'DEPOSIT_REQUEST', [
                'method_name' => $deposit->gateway_currency()->name,
                'method_currency' => $deposit->method_currency,
                'method_amount' => getAmount($deposit->final_amo),
                'amount' => getAmount($deposit->amount),
                'charge' => getAmount($deposit->charge),
                'currency' => $gnl->cur_text,
                'rate' => getAmount($deposit->rate),
                'trx' => $deposit->trx
            ]);
        }
        $notify[] = ['success', 'Your deposit request is received.'];
        return redirect()->route('campaigns')->withNotify($notify);
    }


}
