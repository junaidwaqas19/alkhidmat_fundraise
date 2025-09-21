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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;


class ManageRmdsController extends Controller
{
    public function allRmds()
    {
        $page_title = 'Manage Rmds';
        $empty_message = 'No rmd found';
        $rmds = User::rmd()->latest()->paginate(getPaginate());
        return view('admin.rmds.list', compact('page_title', 'empty_message', 'rmds'));
    }

    public function activeRmds()
    {
        $page_title = 'Manage Active Rmds';
        $empty_message = 'No active rmd found';

        $rmds = User::rmd()->active()->latest()->paginate(getPaginate());
        return view('admin.rmds.list', compact('page_title', 'empty_message', 'rmds'));
    }

    public function bannedRmds()
    {
        $page_title = 'Banned Rmds';
        $empty_message = 'No banned rmd found';
        $rmds = User::rmd()->banned()->latest()->paginate(getPaginate());
        return view('admin.rmds.list', compact('page_title', 'empty_message', 'rmds'));
    }

    public function emailUnverifiedRmds()
    {
        $page_title = 'Email Unverified Rmds';
        $empty_message = 'No email unverified rmd found';
        $rmds = User::rmd()->emailUnverified()->latest()->paginate(getPaginate());
        return view('admin.rmds.list', compact('page_title', 'empty_message', 'rmds'));
    }
    public function emailVerifiedRmds()
    {
        $page_title = 'Email Verified Rmds';
        $empty_message = 'No email verified rmd found';
        $rmds = User::rmd()->emailVerified()->latest()->paginate(getPaginate());
        return view('admin.rmds.list', compact('page_title', 'empty_message', 'rmds'));
    }


    public function smsUnverifiedRmds()
    {
        $page_title = 'SMS Unverified Rmds';
        $empty_message = 'No sms unverified rmd found';
        $rmds = User::rmd()->smsUnverified()->latest()->paginate(getPaginate());
        return view('admin.rmds.list', compact('page_title', 'empty_message', 'rmds'));
    }
    public function smsVerifiedRmds()
    {
        $page_title = 'SMS Verified Rmds';
        $empty_message = 'No sms verified rmd found';
        $rmds = User::rmd()->smsVerified()->latest()->paginate(getPaginate());
        return view('admin.rmds.list', compact('page_title', 'empty_message', 'rmds'));
    }



    public function search(Request $request, $scope)
    {
        $request->validate([
            'date' => 'required|regex:/\d{2}\/\d{2}\/\d{4}\s-\s\d{2}\/\d{2}\/\d{4}/',
        ]);
        $search = $request->search;
        $rmds = User::rmd()->where(function ($rmd) use ($search) {
            $rmd->where('username', 'like', "%$search%")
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
            $rmds->where('created_at','>=',$start_date)
                ->where('created_at','<=',$end_date);
        }
        $page_title = '';
        switch ($scope) {
            case 'active':
                $page_title .= 'Active ';
                $rmds = $rmds->where('status', 1);
                break;
            case 'banned':
                $page_title .= 'Banned';
                $rmds = $rmds->where('status', 0);
                break;
            case 'emailUnverified':
                $page_title .= 'Email Unerified ';
                $rmds = $rmds->where('ev', 0);
                break;
            case 'smsUnverified':
                $page_title .= 'SMS Unverified ';
                $rmds = $rmds->where('sv', 0);
                break;
        }
        if($request->has('export') && $request->export === '1'){
            return ExportsController::export($rmds->get(),$this->getExportColumns(),'donors.csv');
        }
        $rmds = $rmds->paginate(getPaginate());
        $page_title .= 'Rmd Search - ' . $search;
        $empty_message = 'No search result found';
        return view('admin.rmds.list', compact('page_title', 'search', 'dateSearch', 'scope', 'empty_message', 'rmds'));
    }

    public function getExportColumns(){
        return [
            _('Date created') => 'created_at',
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
            _('Status') => 'status'

        ];
    }

    public function detail($id)
    {
        $page_title = 'Rmd Detail';
        $rmd = User::rmd()->find($id);
        if(is_null($rmd)){
            $notify[] = ['error', 'Rmd does not exit.'];
            return back()->withNotify($notify);
        }
        return view('admin.rmds.detail', compact('page_title', 'rmd'));
    }

    public function create()
    {
        $page_title = 'Create rmd';
        return view('admin.rmds.create', compact('page_title'));
    }

    public function store(Request $request)
    {
        $filename = null;
        $request->validate([
            'firstname' => 'required|max:60',
            'lastname' => 'required|max:60',
            'image' => 'image|mimes:jpg,png,jpeg',
            'password' => 'required',
            'email' => 'required|email|max:160|unique:users,email',
            'mobile' => 'required|string|max:160|unique:users,mobile',
            'username' => 'required|string|max:160|unique:users,username',
        ]);
        if ($request->hasFile('image')) {
            try {
                $path = imagePath()['prof']['path'];
                $size = imagePath()['prof']['size'];

                $filename = uploadImage($request->image, $path, $size);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload Image.'];
                return back()->withNotify($notify);
            }
        }
        if (User::rmd()->whereUsername($request->username)->count() > 0) {
            $notify[] = ['error', 'Username already exists.'];
            return back()->withNotify($notify);
        }
        if (User::rmd()->whereEmail($request->email)->count() > 0) {
            $notify[] = ['error', 'Email already exists.'];
            return back()->withNotify($notify);
        }
        if (User::rmd()->where('mobile', $request->mobile)->count() > 0) {
            $notify[] = ['error', 'Phone number already exists.'];
            return back()->withNotify($notify);
        }
        User::create([
            'type' => 'rmd',
            'mobile' => $request->mobile,
            'firstname' => $request->firstname,
            'password' => Hash::make($request->password),
            'lastname' => $request->lastname,
            'username' => $request->username,
            'image' => $filename,
            'email' => $request->email,
            'address' => [
                'address' => $request->address,
                'city' => $request->city,
                'state' => $request->state,
                'zip' => $request->zip,
                'country' => $request->country,
            ],
            'status' => $request->status ? 1 : 0,
            'ev' => $request->ev ? 1 : 0,
            'sv' => $request->sv ? 1 : 0,
            'ts' => $request->ts ? 1 : 0,
            'tv' => $request->tv ? 1 : 0,
        ]);
        $notify[] = ['success', 'Rmd created successfully!'];
        return redirect()->back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $rmd = User::rmd()->findOrFail($id);
        $request->validate([
            'firstname' => 'required|max:60',
            'lastname' => 'required|max:60',
            'email' => 'required|email|max:160|unique:users,email,' . $rmd->id,
            'mobile' => 'required|string|max:160|unique:users,mobile,' . $rmd->id,
        ]);

        if ($request->email != $rmd->email && User::rmd()->whereEmail($request->email)->whereId('!=', $rmd->id)->count() > 0) {
            $notify[] = ['error', 'Email already exists.'];
            return back()->withNotify($notify);
        }
        if ($request->mobile != $rmd->mobile && User::rmd()->where('mobile', $request->mobile)->whereId('!=', $rmd->id)->count() > 0) {
            $notify[] = ['error', 'Phone number already exists.'];
            return back()->withNotify($notify);
        }
        if(isset($request->password) && !empty($request->password)){
            $rmd->update(['password' => Hash::make($request->password)]);
        }
        $rmd->update([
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
            'ev' => $request->ev ? 1 : 0,
            'sv' => $request->sv ? 1 : 0,
            'ts' => $request->ts ? 1 : 0,
            'tv' => $request->tv ? 1 : 0,
        ]);

        $notify[] = ['success', 'Rmd detail has been updated'];
        return redirect()->back()->withNotify($notify);
    }

    public function rmdLoginHistory($id)
    {
        $rmd = User::rmd()->findOrFail($id);
        $page_title = 'Rmd Login History - ' . $rmd->username;
        $empty_message = 'No rmds login found.';
        $login_logs = $rmd->login_logs()->latest()->paginate(getPaginate());
        return view('admin.rmds.logins', compact('page_title', 'empty_message', 'login_logs'));
    }



    public function showEmailSingleForm($id)
    {
        $rmd = User::rmd()->findOrFail($id);
        $page_title = 'Send Email To: ' . $rmd->username;
        return view('admin.rmds.email_single', compact('page_title', 'rmd'));
    }

    public function sendEmailSingle(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:65000',
            'subject' => 'required|string|max:190',
        ]);

        $rmd = User::rmd()->findOrFail($id);
        send_general_email($rmd->email, $request->subject, $request->message, $rmd->username);
        $notify[] = ['success', $rmd->username . ' will receive an email shortly.'];
        return back()->withNotify($notify);
    }

    public function showEmailAllForm()
    {
        $page_title = 'Send Email To All Rmds';
        return view('admin.rmds.email_all', compact('page_title'));
    }

    public function sendEmailAll(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:65000',
            'subject' => 'required|string|max:190',
        ]);

        foreach (User::rmd()->where('status', 1)->cursor() as $rmd) {
            send_general_email($rmd->email, $request->subject, $request->message, $rmd->username);
        }

        $notify[] = ['success', 'All rmds will receive an email shortly.'];
        return back()->withNotify($notify);
    }

}
