<?php

namespace App\Http\Controllers\Gateway\mcb;

use App\Models\Deposit;
use App\Models\GatewayCurrency;
use App\Models\GeneralSetting;
use App\Http\Controllers\Gateway\PaymentController;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Session;


class ProcessController extends Controller
{
    /*
     * MCB Gateway
     */
    public static function process($deposit)
    {
        // dd($deposit);
        // if(!$deposit)        {
        //     $notify[] = ['error', 'E-62: Error processing payment please try again later'];
        //     return redirect()->route('donor.checkout')->withNotify($notify);
        // }
        $McbAcc = json_decode($deposit->gateway_currency()->gateway_parameter);
        $alias = $deposit->gateway->alias;
        $depositAmount  = Deposit::where('trx',$deposit->trx)->sum('final_amo');

        $general =  GeneralSetting::first();

        $request  = json_encode([
            'apiOperation' => "CREATE_CHECKOUT_SESSION",
            'order' => [
                'id' => $deposit->trx,
                'amount' => $depositAmount,
                'currency' => $deposit->method_currency
            ],
            'interaction' => [
                'operation' => 'PURCHASE'
            ]
        ]);
        // {"secret_key":{"title":"Secret Key","global":true,"value":"049062445b19b8566d0eaa0f073610b9"},"publishable_key":{"title":"PUBLISHABLE KEY","global":true,"value":"839810228376"},"end_point":{"title":"End Point Secret","global":true,"value":"56"}}

        $gatewayUrl='https://mcbpk.gateway.mastercard.com/api/rest/version/56/merchant/' . $McbAcc->publishable_key . '/session';
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Length: " . strlen($request)));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: Application/json;charset=UTF-8"));
        curl_setopt($ch, CURLOPT_URL, $gatewayUrl);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_USERPWD, "merchant.". $McbAcc->publishable_key . ":" . $McbAcc->secret_key );
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);

        $responseJson = curl_exec($ch);

        if (curl_error($ch)){

            //die("cURL Error: " . curl_errno($ch) . " - " . curl_error($ch));
            $notify[] = ['error', 'E.51: Error processing payment. Please try later.'];
            return redirect()->route('donor.checkout')->withNotify($notify);

        }

        $response = json_decode($responseJson,true);

        if( $response['result'] == 'SUCCESS' && ! empty( $response['successIndicator'] ) ) {

            $deposits = Deposit::where('trx',$deposit->trx)->get();
            foreach ($deposits as $depositData){
                $depositData->gateway_indicator = $response['successIndicator'];
                $depositData->update();
            }
            //$response['successIndicator']
            //$response['session']['version']

        } else {
            $notify[] = ['error', $response['error']['explanation']];
            return redirect()->route('donor.checkout')->withNotify($notify);
        }

        session()->put('trx',$deposit->trx);
        $session = $response['session']['id'];

        $send['view'] = 'donor.payment.mcb';
        $send['sessionID'] = $session;
        $send['trx'] = $deposit->trx;
        $send['McbAcc'] = $McbAcc;
        $send['amount'] = $depositAmount;
        $send['track'] = $deposit->trx;
        $send['currency'] = $deposit->method_currency;

        return json_encode($send);
    }

    /*
     * Stripe V3 js ipn
     */
    public function ipn(Request $request)
    {

        try {
            $deposit = Deposit::where('trx',session('trx'))->first();


            if(!$deposit)        {
                $notify[] = ['error', 'E-62: Error processing payment please try again later'];
                return redirect()->route('donor.checkout')->withNotify($notify);
            }

            $McbAcc = json_decode($deposit->gateway_currency()->gateway_parameter);

            if( $request->resultIndicator ==  $deposit->gateway_indicator) {
                $gatewayUrl = 'https://mcbpk.gateway.mastercard.com/api/rest/version/56/merchant/' . $McbAcc->publishable_key . '/order/' . session('trx');
                $ch = curl_init();

                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
                curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Length: " . strlen($request)));
                curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: Application/json;charset=UTF-8"));
                curl_setopt($ch, CURLOPT_URL, $gatewayUrl);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_USERPWD, "merchant." . $McbAcc->publishable_key . ":" . $McbAcc->secret_key);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);

                $responseJson = curl_exec($ch);

                $response = json_decode($responseJson, true);
                //return response()->json($response);
                $transaction_index = count($response['transaction']) - 1;
                $transaction_result = $response['transaction'][$transaction_index]['result'];
                $transaction_receipt = $response['transaction'][$transaction_index]['transaction']['receipt'];

                if ($transaction_result == "SUCCESS" && !empty($transaction_receipt)) {
                    PaymentController::userDataUpdate(session('trx'));
                    $notify[] = ['success', 'Payment successful!'];
                    return redirect()->route('campaigns')->withNotify($notify);
                    exit;
                }
            }
            $notify[] = ['error', 'Payment declined!'];
            return redirect()->route('donor.checkout')->withNotify($notify);
        } catch (\Exception $e) {
            dd($e->getMessage());

        }


    }
}
