<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Deposit;
use App\Models\Donation;
use App\Models\GatewayCurrency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DonationController extends Controller
{
    public function __construct()
    {
        $this->activeTemplate = activeTemplate();
    }

    public function donation(Request $request){
        if(!auth()->check() || !auth()->user()->isDonor()){
            $notify[] = ['error', 'You are not registered as donor!'];
            return back()->withNotify($notify);
        }
        $page_title = "Select Payment Method";
        if(!session('cart')){
            $notify[] = ['error', 'You have not selected any campaign for donation!'];
            return back()->withNotify($notify);
        } else {
            $cart = session('cart');
            $anonymous = $request->anonymous;

            session()->put('anonymous',$anonymous) ;
            /*
            foreach($cart as $cartItem){
                $campaign = Campaign::find($cartItem['id']);
                if(Auth::check()){
                    if($campaign->user_id == auth()->user()->id){
                        $notify[] = ['error', 'You Can not Donate Your Own Campaign'];
                        return back()->withNotify($notify);
                    }
                }
            }
            */
            //Move this code to gateway section
            /*
            foreach($cart as $cartItem) {
                $campaign = Campaign::find($cartItem['id']);
                Donation::create([
                    'session_id' => session()->getId(),
                    'user_id' => $campaign->user_id,
                    'campaign_id' => $campaign->id,
                    'donor_id' => auth()->user()->id,
                    'anonymous' => session('anonymous'),
                    'fullname' => auth()->user()->fullname,
                    'email' => auth()->user()->email,
                    'mobile' => auth()->user()->mobile,
                    'country' => auth()->user()->address->country,
                    'donation' => $cartItem['amount']
                ]);
            }
            session()->remove('cart');
            */

            //$donations = Donation::where('session_id','=',session()->getId())->where('donor_id',auth()->user()->id)->get();
            //$donation_amount = Donation::where('session_id','=',session()->getId())->where('donor_id',auth()->user()->id)->sum('donation');
        }
        CartController::saveCart();

        $gatewayCurrency = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', 1);
        })->with('method')->orderby('method_code')->get();

        return  view($this->activeTemplate.'donor.payment.deposit',compact('page_title','gatewayCurrency'));
    }

    public function donationInsert(Request $request){
        if(auth()->check() && !auth()->user()->isDonor()){
            $notify[] = ['error', 'You are not registered as donor!'];
            return back()->withNotify($notify);
        }
        $request->validate([
            'method_code' => 'required',
            'currency' => 'required',
        ]);

        $now = \Carbon\Carbon::now();
        if (session()->has('req_time') && $now->diffInSeconds(\Carbon\Carbon::parse(session('req_time'))) <= 2) {
            $notify[] = ['error', 'Please wait a moment, processing your deposit'];
            return redirect()->route('payment.preview')->withNotify($notify);
        }
        session()->put('req_time', $now);

        $gate = GatewayCurrency::where('method_code', $request->method_code)->where('currency', $request->currency)->first();


        if (!$gate) {
            $notify[] = ['error', 'Invalid Gateway'];
            return back()->withNotify($notify);
        }
        //$donations = Donation::where('session_id','=',session()->getId())->where('donor_id',auth()->user()->id)->get();
        //$donation_amount = Donation::where('session_id','=',session()->getId())->where('donor_id',auth()->user()->id)->sum('donation');
        $donation_amount = CartController::getTotal();
        if ($gate->min_amount > $donation_amount || $gate->max_amount < $donation_amount) {
            $notify[] = ['error', 'Please Follow Deposit Limit'];
            return back()->withNotify($notify);
        }
        CartController::putCartInSession();
        $cart = session()->get('cart');
        $anonymous = session()->get('anonymous');
        $trx = getTrx();
        foreach($cart as $cartItem) {
            $campaign = Campaign::find($cartItem['id']);
            $donation = Donation::create([
                'session_id' => session()->getId(),
                'user_id' => $campaign->user_id,
                'campaign_id' => $campaign->id,
                'donor_id' => auth()->user()->id,
                'anonymous' => session('anonymous'),
                'fullname' => auth()->user()->fullname,
                'email' => auth()->user()->email,
                'mobile' => auth()->user()->mobile,
                'country' => auth()->user()->address->country,
                'donation' => $cartItem['amount']
            ]);
           $da = (int) (str_ireplace(',', '', getAmount($donation->donation)));
           $gr = (float) (str_ireplace(',', '', getAmount($gate->rate)));
            // dd($loan_amount);

            Deposit::create([
                'session_id' => session()->getId(),
                'user_id' => $campaign->user_id,
                'campaign_id' => $campaign->id,
                'donor_id' => auth()->user()->id,
                'donation_id' => $donation->id,
                'anonymous' => session('anonymous'),
                'method_code' => $gate->method_code,
                'method_currency' => strtoupper($gate->currency),
                'charge' => 0,
                'rate' => $gate->rate,
                'fullname' => auth()->user()->fullname,
                'email' => auth()->user()->email,
                'mobile' => auth()->user()->mobile,
                'country' => auth()->user()->address->country,
                'amount' => $cartItem['amount'],
                'btc_amo' => 0,
                'btc_wallet' => '',
                'final_amo' => $da * $gr ,
                'trx' => $trx,
                'try' => 0,
                'status' => 0,
            ]);
        }
        CartController::clearCart();
        Session::put('Track', $trx);
        return redirect()->route('donor.donation.preview');
    }

    public function preview(){
        if(auth()->check() && !auth()->user()->isDonor()){
            $notify[] = ['error', 'You are not registered as donor!'];
            return back()->withNotify($notify);
        }
        $track = Session::get('Track');
        $depositData = Deposit::where('trx', $track)->orderBy('id', 'DESC')->firstOrFail();
        $deposits = Deposit::where('trx', $track)->orderBy('id', 'DESC')->get();
        $donation_amount = Deposit::where('trx','=',$track)->where('donor_id',auth()->user()->id)->sum('amount');
        $donation_final_amo = Deposit::where('trx','=',$track)->where('donor_id',auth()->user()->id)->sum('final_amo');
        $donation_btc_amo = Deposit::where('trx','=',$track)->where('donor_id',auth()->user()->id)->sum('btc_amo');
        if (is_null($depositData)) {
            $notify[] = ['error', 'Invalid Deposit Request'];
            return redirect()->route('donor.deposit')->withNotify($notify);
        }
        if ($depositData->status != 0) {
            $notify[] = ['error', 'Invalid Deposit Request'];
            return redirect()->route('donor.deposit')->withNotify($notify);
        }
        $page_title = 'Payment Preview';
        return view($this->activeTemplate . 'donor.payment.preview', compact('depositData','deposits', 'page_title','donation_amount','donation_final_amo','donation_btc_amo'));
    }

    public function invoice($trx, Request $request){
        $deposit =  Deposit::where('trx',$trx)->where('donor_id',auth()->user()->id)->first();
        $deposits =  Deposit::where('trx',$trx)->where('donor_id',auth()->user()->id)->get();
        $donation_amount = Deposit::where('trx','=',$trx)->where('donor_id',auth()->user()->id)->sum('amount');
        $page_title ="Invoice";
        return view($this->activeTemplate.'donor.payment.invoice',compact('deposit','deposits','donation_amount','page_title'));
    }

    public function donationLog(Request $request){

        if($request->has('log')){

            $donation =  Deposit::where('user_id', auth()->user()->id)->where('campaign_id',$request->log)->where('status', 1)->orderBy('created_at','desc')->get();
            $page_title = "Donation Log";
            $empty_message = "No Donation have been Made";
            return view($this->activeTemplate . 'user.donation.log', compact('donation', 'page_title','empty_message'));
        }

        $donation =  Deposit::where('user_id',auth()->user()->id)->where('status',1)->get();
        $page_title ="Donation Log";
        return view($this->activeTemplate.'user.donation.log',compact('donation','page_title'));
    }


    public function donationDetails($id){

        $deposit = Deposit::findOrFail($id);

        $page_title = "Donation Information";
        return view($this->activeTemplate.'user.donation.details',compact('page_title','deposit'));

    }
}
