<?php

namespace App\Http\Controllers\Admin;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Deposit;
use App\Models\UserLogin;
use App\Models\Withdrawal;
use App\Models\user;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class GraphsController extends Controller
{
    public static function campaigns($start_date, $end_date){
        $campaign_query = Campaign::where('approval', 1);
        if(is_null($start_date)){
            $campaign_query->where('created_at', '>=', \Carbon\Carbon::now()->subDays(30));
        } else {
            $campaign_query->where('created_at','>=', $start_date);
        }

        if(!is_null($end_date)){
            $campaign_query->where('created_at','<=', $end_date);
        }
        $campaign = $campaign_query->select(array(DB::Raw('count(id) as total'), DB::Raw('DATE(created_at) day')))
            ->groupBy('day')->get();
        $campaigns['per_day'] = collect([]);
        $campaigns['per_day_count'] = collect([]);
        $campaign->map(function ($a) use ($campaigns) {
            $campaigns['per_day']->push(date('d M', strtotime($a->day)));
            $campaigns['per_day_count']->push($a->total + 0);
        });

        return $campaigns;
    }

    public static function donors($start_date, $end_date){
        $donor_query = User::donor()->where('status', 1);
        if(is_null($start_date)){
            $donor_query->where('created_at', '>=', \Carbon\Carbon::now()->subDays(30));
        } else {
            $donor_query->where('created_at','>=', $start_date);
        }

        if(!is_null($end_date)){
            $donor_query->where('created_at','<=', $end_date);
        }
        $donor = $donor_query->select(array(DB::Raw('count(id) as total'), DB::Raw('DATE(created_at) day')))
            ->groupBy('day')->get();
        $donors['per_day'] = collect([]);
        $donors['per_day_count'] = collect([]);
        $donor->map(function ($a) use ($donors) {
            $donors['per_day']->push(date('d M', strtotime($a->day)));
            $donors['per_day_count']->push($a->total + 0);
        });

        return $donors;
    }

    public static function withdrawals($start_date, $end_date){
        $withdrawal_query = Withdrawal::where('status', 1);
        if(is_null($start_date)){
            $withdrawal_query->where('created_at', '>=', \Carbon\Carbon::now()->subDays(30));
        } else {
            $withdrawal_query->where('created_at','>=', $start_date);
        }

        if(!is_null($end_date)){
            $withdrawal_query->where('created_at','<=', $end_date);
        }
        $withdrawal = $withdrawal_query->select(array(DB::Raw('sum(amount)   as totalAmount'), DB::Raw('DATE(created_at) day')))
            ->groupBy('day')->get();
        $withdrawals['per_day'] = collect([]);
        $withdrawals['per_day_amount'] = collect([]);
        $withdrawal->map(function ($a) use ($withdrawals) {
            $withdrawals['per_day']->push(date('d M', strtotime($a->day)));
            $withdrawals['per_day_amount']->push($a->totalAmount + 0);
        });
        return $withdrawals;
    }

    public static function donations($start_date, $end_date){
        $deposit_query = Deposit::select(array(DB::Raw('sum(amount)   as totalAmount'), DB::Raw('DATE(created_at) day')))
            ->where('status', 1);

        if(is_null($start_date)){
            $deposit_query->where('created_at', '>=', \Carbon\Carbon::now()->subDays(30));
        } else {
            $deposit_query->where('created_at','>=', $start_date);
        }

        if(!is_null($end_date)){
            $deposit_query->where('created_at','<=', $end_date);
        }
        $deposit = $deposit_query->groupBy('day')->get();
        $deposits['per_day'] = collect([]);
        $deposits['per_day_amount'] = collect([]);
        $deposit->map(function ($a) use ($deposits) {
            $deposits['per_day']->push(date('d M', strtotime($a->day)));
            $deposits['per_day_amount']->push($a->totalAmount + 0);
        });
        return $deposits;
    }

    public static function donations_vs_withdrawals($start_date, $end_date){
        $deposit_query = Deposit::where('status', 1);
        if(is_null($start_date)){
            $deposit_query->whereYear('created_at', '>=', \Carbon\Carbon::now()->subDays(30));
        } else {
            $deposit_query->whereYear('created_at','>=', $start_date);
        }

        if(!is_null($end_date)){
            $deposit_query->where('created_at','<=', $end_date);
        }
        $deposit = $deposit_query->select(array(DB::Raw('sum(amount)   as totalAmount'), DB::Raw('DATE(created_at) day')))
            ->groupBy('day')->get();
        $deposits['per_day'] = collect([]);
        $deposits['per_day_amount'] = collect([]);
        $deposit->map(function ($a) use ($deposits) {
            $deposits['per_day']->push(date('d M', strtotime($a->day)));
            $deposits['per_day_amount']->push($a->totalAmount + 0);
        });
        return $deposits;
    }

    public static function donor_country($start_date, $end_date){
        $donor_login = UserLogin::donor();
        if(is_null($start_date)){
            $donor_login->whereDate('created_at', '>=', \Carbon\Carbon::now()->subDays(30));
        } else {
            $donor_login->whereDate('created_at','>=', $start_date);
        }

        if(!is_null($end_date)){
            $donor_login->where('created_at','<=', $end_date);
        }
        $donor_login_data = $donor_login->get('country');
        $donor['country_counter'] = $donor_login_data->groupBy('country')->map(function ($item, $key) {
            return collect($item)->count();
        })->sort()->reverse()->take(50);
        return $donor;
    }

    public static function donor_browser($start_date, $end_date){
        $donor_login = UserLogin::donor();

        if(is_null($start_date)){
            $donor_login->whereDate('created_at', '>=', \Carbon\Carbon::now()->subDays(30));
        } else {
            $donor_login->whereDate('created_at','>=', $start_date);
        }

        if(!is_null($end_date)){
            $donor_login->where('created_at','<=', $end_date);
        }
        $donor_login_data = $donor_login->get('browser');
        $donor['browser_counter'] = $donor_login_data->groupBy('browser')->map(function ($item, $key) {
            return collect($item)->count();
        })->sort()->reverse()->take(50);
        return $donor;
    }

    public static function donor_os($start_date, $end_date){
        $donor_login = UserLogin::donor();

        if(is_null($start_date)){
            $donor_login->whereDate('created_at', '>=', \Carbon\Carbon::now()->subDays(30));
        } else {
            $donor_login->whereDate('created_at','>=', $start_date);
        }

        if(!is_null($end_date)){
            $donor_login->where('created_at','<=', $end_date);
        }
        $donor_login_data = $donor_login->get('os');

        $donor['os_counter'] = $donor_login_data->groupBy('os')->map(function ($item, $key) {
            return collect($item)->count();
        })->sort()->reverse()->take(50);
        return $donor;
    }
}
