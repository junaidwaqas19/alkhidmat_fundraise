<?php
namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Cart;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct()
    {
        $this->activeTemplate = activeTemplate();
    }

    public static function getTotal(){
        return Cart::where('user_id','=',Auth::user()->id)->sum('amount');
    }

    public static function isEmpty(){
        self::saveCart();
        $cart = session()->get('cart');
        return count($cart) <= 0;
    }

    public static function saveCart(){
        if(auth()->check()){
            if(auth()->user()->isDonor()){
                $cart = session()->get('cart');
                $anonymous = session()->get('anonymous');

                if($cart && count($cart) > 0){
                    foreach ($cart as $campaignId => $cartItem){
                        if(!self::inCart($campaignId)){
                            $dbCartItem = new Cart();
                            $dbCartItem->user_id = auth()->user()->id;
                            $dbCartItem->session_id = session()->getId();
                            $dbCartItem->campaign_id = $campaignId;
                            $dbCartItem->amount = $cartItem['amount'];
                            $dbCartItem->photo = $cartItem['photo'];
                            $dbCartItem->anonymous = (int)$anonymous;
                            $dbCartItem->save();
                        }
                    }
                }

            } else {
                $notify[] = ['error', 'You are not registered as donor!'];
                return back()->withNotify($notify);
            }
        }
        //self::putCartInSession();
    }

    public static function putCartInSession(){
        $cart = null;
        $anonymous = 1;
        if(auth()->check()){
            if(auth()->user()->isDonor()){
                $loadCartItems = Cart::where('user_id','=',auth()->user()->id)->get();
            } else {
                $notify[] = ['error', 'You are not registered as donor!'];
                return back()->withNotify($notify);
            }
        } else {
            $loadCartItems = Cart::where('session_id','=',session()->getId())->get();
        }

        if($loadCartItems->count() > 0){

            foreach($loadCartItems as $loadCartItem){
                if($loadCartItem->campaign->is_donatable){
                    $anonymous = $loadCartItem->anonymous;
                    $cart[$loadCartItem->campaign->id] = [
                        "id" => $loadCartItem->campaign->id,
                        "name" => $loadCartItem->campaign->title,
                        "amount" => $loadCartItem->amount,
                        "photo" => $loadCartItem->campaign->image
                    ];
                }
            }

        }
        session()->put('cart', $cart);
        session()->put('anonymous', $anonymous);
    }

    public static function clearCart($removeFromSession=true){
        if(auth()->check() && auth()->user()->isDonor()){
            Cart::where('user_id','=',auth()->user()->id)->delete();
        }
        Cart::where('session_id','=',session()->getId())->delete();
        if($removeFromSession){
            $cart = null;
            $anonymous = null;
            session()->put('cart');
            session()->put('anonymous');
            session()->remove('cart');
            session()->remove('anonymous');
        }
    }

    public static function inCart($campaign_id){
        $cartCheck = 0;
        if(auth()->check()){
            if(auth()->user()->isDonor()){
               $cartCheck = Cart::where('user_id','=',auth()->user()->id)->where('campaign_id','=',$campaign_id)->count();
            }
        } else {
            $cartCheck = Cart::where('session_id','=',session()->getId())->where('campaign_id','=',$campaign_id)->count();
        }
        return $cartCheck >=1;
    }

    //Add to Cart
    public function add($id, Request $request)
    {
        $campaign = Campaign::find($id);

        if(!$campaign || !$campaign->is_donatable) {

            abort(404);

        }
        if(Auth::check()){
            $user = Auth::user();
            $cart = null;
            if($user->isDonor()){
                $cartItem = Cart::where('user_id','=',$user->id)->where('campaign_id','=',$campaign->id)->get();
                if($cartItem->count() > 0){
                    $cartItem[0]->amount += $request->amount;
                    $cartItem[0]->photo = $campaign->image;
                    $cartItem[0]->session_id = session()->getId();
                    $cartItem[0]->save();
                } else {

                    $cartItem = new Cart;
                    $cartItem->session_id = session()->getId();
                    $cartItem->user_id = $user->id;
                    $cartItem->amount = $request->amount;
                    $cartItem->campaign_id = $campaign->id;
                    $cartItem->photo = $campaign->image;
                    $cartItem->save();
                }
                self::putCartInSession();
                $notify[] = ['success', 'Campaign added to cart successfully!'];
                return back()->withNotify($notify);
            } else {
                $notify[] = ['error', 'You are not registered as donor!'];
                return back()->withNotify($notify);
            }

        } else {
            $cartItem = Cart::where('session_id','=',session()->getId())->where('campaign_id','=',$campaign->id)->get();
            if($cartItem->count() > 0){
                $cartItem[0]->amount += $request->amount;
                $cartItem[0]->photo = $campaign->image;
                $cartItem[0]->session_id = session()->getId();
                $cartItem[0]->save();
            } else {

                $cartItem = new Cart;
                $cartItem->session_id = session()->getId();
                $cartItem->amount = $request->amount;
                $cartItem->campaign_id = $campaign->id;
                $cartItem->photo = $campaign->image;
                $cartItem->save();
            }
            self::putCartInSession();
        }
        $notify[] = ['success', 'Campaign added to cart successfully!'];
        return back()->withNotify($notify);
    }

    public function update(Request $request)
    {
        if($request->id) {
            if (Auth::check()) {
                $user = Auth::user();
                $cart = null;
                if ($user->isDonor()) {
                    $cartItem = Cart::where('user_id', '=', $user->id)->where('campaign_id', '=', $request->id)->get();
                    if ($cartItem->count() > 0) {
                        $cartItem[0]->amount = $request->amount;
                        $cartItem[0]->save();
                    } else {
                        $notify[] = ['error', 'Campaign is not in cart!'];
                        return back()->withNotify($notify);
                    }
                    self::putCartInSession();
                    $notify[] = ['success', 'Cart updated successfully!'];
                    return back()->withNotify($notify);
                } else {
                    $notify[] = ['error', 'You are not registered as donor!'];
                    return back()->withNotify($notify);
                }
            } else {
                $cart = session()->get('cart');
                if (!isset($cart[$request->id])) {
                    $notify[] = ['error', 'Campaign is not in cart!'];
                    return back()->withNotify($notify);
                } else {
                    $cart[$request->id]["amount"] = $request->amount;

                    session()->put('cart', $cart);

                    $notify[] = ['success', 'Cart updated successfully!'];
                    return back()->withNotify($notify);
                }
            }
        }
    }

    public function remove(Request $request)
    {

        if($request->id) {
            if(Auth::check()) {
                $user = Auth::user();
                $cart = null;
                if ($user->isDonor()) {
                    $cartItem = Cart::where('user_id', '=', $user->id)->where('campaign_id', '=', $request->id)->get();
                    if ($cartItem->count() > 0) {
                        $cartItem[0]->delete();
                    }
                    self::putCartInSession();
                    $notify[] = ['success', 'Campaign removed successfully!'];
                    return back()->withNotify($notify);

                } else {
                    $notify[] = ['error', 'You are not registered as donor!'];
                    return back()->withNotify($notify);
                }
            } else {
                $cart = session()->get('cart');

                if(isset($cart[$request->id])) {

                    unset($cart[$request->id]);

                    session()->put('cart', $cart);
                }
                $notify[] = ['success', 'Campaign removed successfully!'];
                return back()->withNotify($notify);
            }
        }
    }
}
