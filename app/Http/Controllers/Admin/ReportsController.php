<?php

namespace App\Http\Controllers\Admin;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Deposit;
use App\Models\UserLogin;
use App\Models\Withdrawal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public static function approvedCampaignsCount($start_date=null, $end_date=null){
        $campaigns = Campaign::where('approval', 1);
        if(!is_null($start_date))
            $campaigns->where('created_at', '>=', $start_date->toDateString());
        if(!is_null($end_date))
            $campaigns->where('created_at', '<=', $end_date->toDateString());
        return $campaigns->count();
    }

    public static function donations_amount($start_date=null, $end_date=null){
        $deposits = Deposit::where('status', 1);

        if(!is_null($start_date))
            $deposits->where('created_at', '>=', $start_date->toDateString());
        if(!is_null($end_date))
            $deposits->where('created_at', '<=', $end_date->toDateString());

        return getAmount($deposits->sum('amount'));
    }

    public static function active_donors_count($start_date=null, $end_date=null){
        $donors = User::donor()->active();

        if(!is_null($start_date))
            $donors->where('created_at', '>=', $start_date->toDateString());
        if(!is_null($end_date))
            $donors->where('created_at', '<=', $end_date->toDateString());

        return $donors->count();
    }

    public static function active_managers_count($start_date=null, $end_date=null){
        $managers = User::manager()->active();

        if(!is_null($start_date))
            $managers->where('created_at', '>=', $start_date->toDateString());
        if(!is_null($end_date))
            $managers->where('created_at', '<=', $end_date->toDateString());

        return $managers->count();
    }

    public static function donations_charged($start_date=null, $end_date=null){
        $deposits = Deposit::where('status', 1);

        if(!is_null($start_date))
            $deposits->where('created_at', '>=', $start_date->toDateString());
        if(!is_null($end_date))
            $deposits->where('created_at', '<=', $end_date->toDateString());

        return getAmount($deposits->sum('charge'));
    }

    public static function donations_count($start_date=null, $end_date=null){
        $deposits = Deposit::where('status', 1);

        if(!is_null($start_date))
            $deposits->where('created_at', '>=', $start_date->toDateString());
        if(!is_null($end_date))
            $deposits->where('created_at', '<=', $end_date->toDateString());

        return $deposits->count();
    }

    public static function donations_pending_count($start_date=null, $end_date=null){
        $deposits = Deposit::where('status', 2);

        if(!is_null($start_date))
            $deposits->where('created_at', '>=', $start_date->toDateString());
        if(!is_null($end_date))
            $deposits->where('created_at', '<=', $end_date->toDateString());

        return $deposits->count();
    }

    public static function withdrawals_amount($start_date=null, $end_date=null){
        $withdrawals = Withdrawal::where('status', 1);

        if(!is_null($start_date))
            $withdrawals->where('created_at', '>=', $start_date->toDateString());
        if(!is_null($end_date))
            $withdrawals->where('created_at', '<=', $end_date->toDateString());

        return getAmount($withdrawals->sum('amount'));
    }

    public static function withdrawals_charged($start_date=null, $end_date=null){
        $withdrawals = Withdrawal::where('status', 1);

        if(!is_null($start_date))
            $withdrawals->where('created_at', '>=', $start_date->toDateString());
        if(!is_null($end_date))
            $withdrawals->where('created_at', '<=', $end_date->toDateString());

        return getAmount($withdrawals->sum('charge'));
    }

    public static function withdrawals_count($start_date=null, $end_date=null){
        $withdrawals = Withdrawal::where('status', 1);

        if(!is_null($start_date))
            $withdrawals->where('created_at', '>=', $start_date->toDateString());
        if(!is_null($end_date))
            $withdrawals->where('created_at', '<=', $end_date->toDateString());

        return $withdrawals->count();
    }

    public static function withdrawals_pending_count($start_date=null, $end_date=null){
        $withdrawals = Withdrawal::where('status', 2);

        if(!is_null($start_date))
            $withdrawals->where('created_at', '>=', $start_date->toDateString());
        if(!is_null($end_date))
            $withdrawals->where('created_at', '<=', $end_date->toDateString());

        return $withdrawals->count();
    }

    public static function latest_donors($start_date=null, $end_date=null){
        $latestDonors = User::donor()->active()->latest();

        if(!is_null($start_date))
            $latestDonors->where('created_at', '>=', $start_date->toDateString());
        if(!is_null($end_date))
            $latestDonors->where('created_at', '<=', $end_date->toDateString());

        return $latestDonors->limit(6)->get();
    }
}
