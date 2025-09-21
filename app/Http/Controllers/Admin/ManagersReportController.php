<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\UserLogin;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ManagersReportController extends Controller
{
    public function transaction()
    {
        $page_title = 'Transaction Logs';
        $transactions = Transaction::manager()->with('user')->latest()->paginate(getPaginate());
        $empty_message = 'No transactions.';
        return view('admin.reports.manager.transactions', compact('page_title', 'transactions', 'empty_message'));
    }

    public function transactionSearch(Request $request)
    {
        $request->validate(['search' => 'required']);
        $search = $request->search;
        $page_title = 'Transactions Search - ' . $search;
        $empty_message = 'No transactions.';

        $transactions = Transaction::manager()->with('user')->whereHas('user', function ($user) use ($search) {
            $user->where('username', 'like',"%$search%");
        })->orWhere('trx', $search)->paginate(getPaginate());

        return view('admin.reports.manager.transactions', compact('page_title', 'transactions', 'empty_message'));
    }

    public function loginHistory(Request $request)
    {

        if ($request->search) {
            $search = $request->search;
            $page_title = 'User Login History Search - ' . $search;
            $empty_message = 'No search result found.';
            $login_logs = UserLogin::manager()->whereHas('user', function ($query) use ($search) {
                $query->where('username', $search);
            })->latest()->paginate(getPaginate());
            return view('admin.reports.manager.logins', compact('page_title', 'empty_message', 'search', 'login_logs'));
        }
        $page_title = 'User Login History';
        $empty_message = 'No users login found.';
        $login_logs = UserLogin::manager()->latest()->paginate(getPaginate());
        return view('admin.reports.manager.logins', compact('page_title', 'empty_message', 'login_logs'));
    }

    public function loginHistorySearch(Request $request, $scope)
    {
        $request->validate([
            'date' => 'required|regex:/\d{2}\/\d{2}\/\d{4}\s-\s\d{2}\/\d{2}\/\d{4}/',
        ]);
        $search = $request->search;
        $page_title = '';
        $empty_message = 'No search result found.';

        $login_logs = UserLogin::manager()->with(['user']);

        $dateSearch = '';
        $start_date = $end_date = null;
        if($request->has('date') && !is_null($request->date)){
            $dateSearch = $request->date;
            $date = explode(' - ', $dateSearch);

            $start_date = new Carbon($date[0]);
            $end_date = new Carbon($date[1]);
            $login_logs->where('created_at','>=',$start_date)
                ->where('created_at','<=',$end_date);
        }
        $login_logs->whereHas('user', function ($user) use ($search) {
            $user->where('username', 'like',"%$search%");
            $user->where('email', 'like',"%$search%");
            $user->where('mobile', 'like',"%$search%");
        });

        if($request->has('export') && $request->export === '1'){
            return ExportsController::export($login_logs->get(),$this->getExportColumns(),'loginHistory.csv');
        }
        $login_logs = $login_logs->paginate(getPaginate());
        $page_title .= ' - ' . $search;

        return view('admin.reports.manager.logins', compact('page_title', 'empty_message', 'search', 'dateSearch', 'scope', 'login_logs'));
    }

    public function getExportColumns(){
        return [
            _('Date') => 'created_at',
            _('IP') => 'user_ip',
            _('Location') => 'location',
            _('Browser') => 'browser',
            _('OS') => 'os',
            _('UserName') => ['user'=>'username'],
            _('Name') => ['user'=>'fullname'],
            _('Mobile') => ['user'=>'mobile'],
            _('Email') => ['user'=>'email'],
        ];
    }

    public function loginIpHistory($ip)
    {
        $page_title = 'Login By - ' . $ip;
        $login_logs = UserLogin::manager()->where('user_ip',$ip)->latest()->paginate(getPaginate());
        $empty_message = 'No users login found.';
        return view('admin.reports.manager.logins', compact('page_title', 'empty_message', 'login_logs'));

    }
}
