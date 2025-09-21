<?php

namespace App\Http\Controllers\API;

use App\Models\GeneralDonationTransaction;
use App\Models\RegionDeposit;
use App\Models\GatewayCurrency;
use App\Models\GeneralDonationProgram;
use App\Models\Region;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use PDF;

class RemoteCheckoutController extends Controller
{
    public $cart;

    public $mcb_key = '839810228376';
    public $mcb_pass = '049062445b19b8566d0eaa0f073610b9';
    public $mcb_server = 'https://mcbpk.gateway.mastercard.com';
    public $mcb_demo_key = '472210039829'; //demo
    public $mcb_demo_pass = 'af84a172233bf6ffbef929c0d604963a'; //demo
    public $mcb_demo_server = 'https://test-mcbpk.mtf.gateway.mastercard.com';
    public $mcb_demo = false;
    public $order_id;
    public $trx;
    public $session_id;
    public function __construct()
    //wwzbvovegagmsmur
    {
        $this->activeTemplate = activeTemplate();
    }

    public function getMCBKey(){
        if($this->mcb_demo) return $this->mcb_demo_key;
        else return $this->mcb_key;
    }

    public function getMCBServer(){
        if($this->mcb_demo) return $this->mcb_demo_server;
        else return $this->mcb_server;
    }
    public function getMCBPass(){
        if($this->mcb_demo) return $this->mcb_demo_pass;
        else return $this->mcb_pass;
    }
    public function getMCBURL(){
        return $this->getMCBServer() . '/api/rest/version/56/merchant/' . $this->getMCBKey() . '/session';
    }

    public function getMCBCheckoutURL(){
        return $this->getMCBServer() . '/checkout/version/56/checkout.js';
    }

    public function getMCBOrderURL(){
        return $this->getMCBServer() . '/api/rest/version/56/merchant/' . $this->getMCBKey() . '/order/';
    }
    public function index($domain)
    {
        //$region = Region::where('domain', $_SERVER['HTTP_REFERER'])->with('user')->first();
        $region = Region::where('domain', $domain)->with('user')->first();

        if(!$region)
            abort(404);
        $programs = GeneralDonationProgram::where('region_id',$region->id)->get([
            'id',
            'name',
            'price',
            'icon',
            'unit',
            'title',
            'placeholder',
            'month_placeholder',
            'factor',
            'enable_monthly'
        ]);
        $page_title = "General donations checkout";
        $mcb_checkout_url = $this->getMCBCheckoutURL();
        return view($this->activeTemplate . 'remote_checkout.index', compact('domain','page_title','programs','mcb_checkout_url'));
    }

    public function orderUpdate(Request $request){
        $generalDonationTransaction = GeneralDonationTransaction::where('success_indicator','=',$request->resultIndicator)->first();
        //dd($generalDonationTransaction);
        if( !is_null($generalDonationTransaction)) {
            if($generalDonationTransaction->order_id == ''){
                $generalDonationTransaction->order_id = $generalDonationTransaction->cart['trx'];
                $generalDonationTransaction->save();
            }

            $ch = curl_init();

            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Length: " . strlen($request)));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: Application/json;charset=UTF-8"));
            curl_setopt($ch, CURLOPT_URL, $this->getMCBOrderURL() . $generalDonationTransaction->cart['trx']);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_USERPWD, "merchant." . $this->mcb_key . ":" . $this->getMCBPass());
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);

            $responseJson = curl_exec($ch);

            $response = json_decode($responseJson, true);
            //return response()->json($response);
            $transaction_index = count($response['transaction']) - 1;
            $transaction_result = $response['transaction'][$transaction_index]['result'];
            $transaction_receipt = $response['transaction'][$transaction_index]['transaction']['receipt'];

            if ($transaction_result == "SUCCESS" && !empty($transaction_receipt)) {
                $generalDonationTransaction->update(['status'=> 1, 'receipt' => $transaction_receipt]);
                $this->notify($generalDonationTransaction);
                return redirect(route('remote_checkout.order_success',['trx'=>$generalDonationTransaction->order_id]));
            }
        }
        return redirect(route('remote_checkout.order_fail'));
    }
    public function orderSuccess(Request $request){
        $page_title = 'Payment successful!';
        $generalDonationTransaction = GeneralDonationTransaction::where('order_id','=',$request->trx)->first();
        return view($this->activeTemplate . 'remote_checkout.success', compact('page_title','generalDonationTransaction'));
    }
    public function orderFail(Request $request){
        $page_title = 'Payment failed!';
        return view($this->activeTemplate . 'remote_checkout.fail', compact('page_title'));
    }
    public function orderCreate($domain,Request $request){
        $region = Region::where('domain', '=',$domain)->first();
        if(!$region)
            abort('419');
        $this->order_id = getTrx();
        $this->cart = $request->cart;
        if(is_array($session_response = $this->create_mcb_session())){
            return response()->json($session_response);
        }
        $this->validate($request,[
            'cart.person.first_name'=>'required|max:50',
            'cart.person.last_name'=>'required|max:50',
            'cart.person.email'=>'required|email|max:190',
            'cart.person.phone'=>'required|max:14',
        ]);
        $generalDonationTransaction = new GeneralDonationTransaction([
            'cart' => $this->cart,
            'region_id' => $region->id,
            'order_id' => $this->order_id,
            'session_id' => $this->cart['mcb']['session_id'],
            'first_name' => $this->cart['person']['first_name'],
            'last_name' => $this->cart['person']['last_name'],
            'email' => $this->cart['person']['email'],
            'address' => $this->cart['person']['address'],
            'phone' => $this->cart['person']['phone'],
            'city' => $this->cart['person']['city'],
            'country' => $this->cart['person']['country']['iso'],
            'message' => $this->cart['person']['message'],
            'total' => $this->getTotal(),
            'success_indicator' => $this->cart['mcb']['success_indicator'],
            'status' => 0,
            ]);
        $generalDonationTransaction->save();
        return response()->json($this->cart);
    }

    public function notify($generalDonationTransaction){
        $pdf = self::getPdf($generalDonationTransaction);
        $user = new \stdClass();
        $user->firstname = $generalDonationTransaction->firstname;
        $user->last_name = $generalDonationTransaction->last_name;
        $user->email = $generalDonationTransaction->email;
        $user->phone = $generalDonationTransaction->phone;
        $user->address = $generalDonationTransaction->address;
        $user->city = $generalDonationTransaction->city;
        $user->country = $generalDonationTransaction->country;
        $user->username = $generalDonationTransaction->last_name;
        send_email($user, 'GENERAL_DONATION_COMPLETE_SUCCESS', [
            'attachment' => $pdf->output(),
            'method_name' => 'MCB',
            'method_currency' => 'PKR',
            'amount' => getAmount($generalDonationTransaction->total),
            'currency' => 'PKR',
            'trx' => $generalDonationTransaction->order_id
        ]);
    }

    public static function getPdf($generalDonationTransaction){
        $page_title ="Invoice";
        $purpose = self::getCartPurpose($generalDonationTransaction);
        $pdf = PDF::loadView(activeTemplate().'remote_checkout.invoice', compact('purpose','generalDonationTransaction','page_title'));
        return $pdf;
    }

    public function create_mcb_session(){

        $order = [
            'id' => $this->order_id,
            'amount' => $this->getTotal(),
            'currency' => 'PKR'
        ];

        $request  = json_encode([
            'apiOperation' => "CREATE_CHECKOUT_SESSION",
            'order' => $order,
            'interaction' => [
                'operation' => 'PURCHASE'
            ]
        ]);
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Length: " . strlen($request)));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: Application/json;charset=UTF-8"));
        curl_setopt($ch, CURLOPT_URL, $this->getMCBURL());
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_USERPWD, "merchant.". $this->getMCBKey(). ":" . $this->getMCBPass());
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);

        $response = curl_exec($ch);
        if (curl_error($ch)){
            return ['error', 'E.51: Error processing payment. Please try later.'];
        }
        $response = json_decode($response,true);
        if( $response['result'] == 'SUCCESS' && ! empty( $response['successIndicator'] ) ) {
            $this->cart['trx'] = $order['id'];
            $this->cart['mcb'] = [
                'session_id' => $response['session']['id'],
                'success_indicator' => $response['successIndicator'],
                'order' => $order,
            ];
            return true;
        } else {
            return ['error', 'E.52: ' . $response['error']['explanation']];
        }
    }

    public function getTotal(){
        $total = 0;
        foreach($this->cart['items'] as $cartItem){
            $total += getItemTotal($cartItem);
        }
        return $total;
    }



    public static function getCartPurpose($generalDonationTransaction){
        return view(activeTemplate() . 'remote_checkout.purpose', compact('generalDonationTransaction'));
    }
}
