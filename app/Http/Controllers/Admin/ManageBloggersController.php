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


class ManageBloggersController extends Controller
{
    public function allBloggers()
    {
        $page_title = 'Manage Bloggers';
        $empty_message = 'No blogger found';
        $bloggers = User::blogger()->latest()->paginate(getPaginate());
        return view('admin.bloggers.list', compact('page_title', 'empty_message', 'bloggers'));
    }

    public function activeBloggers()
    {
        $page_title = 'Manage Active Bloggers';
        $empty_message = 'No active blogger found';

        $bloggers = User::blogger()->active()->latest()->paginate(getPaginate());
        return view('admin.bloggers.list', compact('page_title', 'empty_message', 'bloggers'));
    }

    public function bannedBloggers()
    {
        $page_title = 'Banned Bloggers';
        $empty_message = 'No banned blogger found';
        $bloggers = User::blogger()->banned()->latest()->paginate(getPaginate());
        return view('admin.bloggers.list', compact('page_title', 'empty_message', 'bloggers'));
    }

    public function emailUnverifiedBloggers()
    {
        $page_title = 'Email Unverified Bloggers';
        $empty_message = 'No email unverified blogger found';
        $bloggers = User::blogger()->emailUnverified()->latest()->paginate(getPaginate());
        return view('admin.bloggers.list', compact('page_title', 'empty_message', 'bloggers'));
    }
    public function emailVerifiedBloggers()
    {
        $page_title = 'Email Verified Bloggers';
        $empty_message = 'No email verified blogger found';
        $bloggers = User::blogger()->emailVerified()->latest()->paginate(getPaginate());
        return view('admin.bloggers.list', compact('page_title', 'empty_message', 'bloggers'));
    }


    public function smsUnverifiedBloggers()
    {
        $page_title = 'SMS Unverified Bloggers';
        $empty_message = 'No sms unverified blogger found';
        $bloggers = User::blogger()->smsUnverified()->latest()->paginate(getPaginate());
        return view('admin.bloggers.list', compact('page_title', 'empty_message', 'bloggers'));
    }
    public function smsVerifiedBloggers()
    {
        $page_title = 'SMS Verified Bloggers';
        $empty_message = 'No sms verified blogger found';
        $bloggers = User::blogger()->smsVerified()->latest()->paginate(getPaginate());
        return view('admin.bloggers.list', compact('page_title', 'empty_message', 'bloggers'));
    }



    public function search(Request $request, $scope)
    {
        $request->validate([
            'date' => 'required|regex:/\d{2}\/\d{2}\/\d{4}\s-\s\d{2}\/\d{2}\/\d{4}/',
        ]);
        $search = $request->search;
        $bloggers = User::blogger()->where(function ($blogger) use ($search) {
            $blogger->where('username', 'like', "%$search%")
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
            $bloggers->where('created_at','>=',$start_date)
                ->where('created_at','<=',$end_date);
        }
        $page_title = '';
        switch ($scope) {
            case 'active':
                $page_title .= 'Active ';
                $bloggers = $bloggers->where('status', 1);
                break;
            case 'banned':
                $page_title .= 'Banned';
                $bloggers = $bloggers->where('status', 0);
                break;
            case 'emailUnverified':
                $page_title .= 'Email Unerified ';
                $bloggers = $bloggers->where('ev', 0);
                break;
            case 'smsUnverified':
                $page_title .= 'SMS Unverified ';
                $bloggers = $bloggers->where('sv', 0);
                break;
        }
        if($request->has('export') && $request->export === '1'){
            return ExportsController::export($bloggers->get(),$this->getExportColumns(),'donors.csv');
        }
        $bloggers = $bloggers->paginate(getPaginate());
        $page_title .= 'Blogger Search - ' . $search;
        $empty_message = 'No search result found';
        return view('admin.bloggers.list', compact('page_title', 'search', 'dateSearch', 'scope', 'empty_message', 'bloggers'));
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
        $page_title = 'Blogger Detail';
        $blogger = User::blogger()->find($id);
        if(is_null($blogger)){
            $notify[] = ['error', 'User does not exit.'];
            return back()->withNotify($notify);
        }


        $totalDeposit = Deposit::where('user_id',$blogger->id)->where('status',1)->sum('amount');
        $totalWithdraw = Withdrawal::where('user_id',$blogger->id)->where('status',1)->sum('amount');
        $totalTransaction = Transaction::where('user_id',$blogger->id)->count();
        $totalCampaign = Campaign::where('user_id', $id)->count();
        return view('admin.bloggers.detail', compact('page_title', 'blogger', 'totalDeposit', 'totalWithdraw', 'totalTransaction', 'totalCampaign'));
    }

    public function create()
    {
        $page_title = 'Create blogger';
        return view('admin.bloggers.create', compact('page_title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'firstname' => 'required|max:60',
            'lastname' => 'required|max:60',
            'image' => 'required|image|mimes:jpg,png,jpeg',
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
        if (User::blogger()->whereUsername($request->username)->count() > 0) {
            $notify[] = ['error', 'Username already exists.'];
            return back()->withNotify($notify);
        }
        if (User::blogger()->whereEmail($request->email)->count() > 0) {
            $notify[] = ['error', 'Email already exists.'];
            return back()->withNotify($notify);
        }
        if (User::blogger()->where('mobile', $request->mobile)->count() > 0) {
            $notify[] = ['error', 'Phone number already exists.'];
            return back()->withNotify($notify);
        }
        User::create([
            'type' => 'blogger',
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
            'ev' => 1,
            'sv' => 1,
            'ts' => 1,
            'tv' => 1,
        ]);
        $notify[] = ['success', 'Blogger created successfully!'];
        return redirect()->back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $blogger = User::blogger()->findOrFail($id);
        $request->validate([
            'firstname' => 'required|max:60',
            'lastname' => 'required|max:60',
            'email' => 'required|email|max:160|unique:users,email,' . $blogger->id,
            'mobile' => 'required|string|max:160|unique:users,mobile,' . $blogger->id,
        ]);

        if ($request->email != $blogger->email && User::blogger()->whereEmail($request->email)->whereId('!=', $blogger->id)->count() > 0) {
            $notify[] = ['error', 'Email already exists.'];
            return back()->withNotify($notify);
        }
        if ($request->mobile != $blogger->mobile && User::blogger()->where('mobile', $request->mobile)->whereId('!=', $blogger->id)->count() > 0) {
            $notify[] = ['error', 'Phone number already exists.'];
            return back()->withNotify($notify);
        }
        if(isset($request->password) && !empty($request->password)){
            $blogger->update(['password' => Hash::make($request->password)]);
        }
        $blogger->update([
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

        $notify[] = ['success', 'Blogger detail has been updated'];
        return redirect()->back()->withNotify($notify);
    }

    public function bloggerLoginHistory($id)
    {
        $blogger = User::blogger()->findOrFail($id);
        $page_title = 'Blogger Login History - ' . $blogger->username;
        $empty_message = 'No bloggers login found.';
        $login_logs = $blogger->login_logs()->latest()->paginate(getPaginate());
        return view('admin.bloggers.logins', compact('page_title', 'empty_message', 'login_logs'));
    }



    public function showEmailSingleForm($id)
    {
        $blogger = User::blogger()->findOrFail($id);
        $page_title = 'Send Email To: ' . $blogger->username;
        return view('admin.bloggers.email_single', compact('page_title', 'blogger'));
    }

    public function sendEmailSingle(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:65000',
            'subject' => 'required|string|max:190',
        ]);

        $blogger = User::blogger()->findOrFail($id);
        // send_general_email('wqqas@localhost', $request->subject, $request->message, $blogger->username);
        send_general_email($blogger->email, $request->subject, $request->message, $blogger->username);
        $notify[] = ['success', $blogger->username . ' will receive an email shortly.'];
        return back()->withNotify($notify);
    }

    public function showEmailAllForm()
    {
        $page_title = 'Send Email To All Bloggers';
        return view('admin.bloggers.email_all', compact('page_title'));
    }

    public function sendEmailAll(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:65000',
            'subject' => 'required|string|max:190',
        ]);

        foreach (User::blogger()->where('status', 1)->cursor() as $blogger) {
            send_general_email($blogger->email, $request->subject, $request->message, $blogger->username);
        }

        $notify[] = ['success', 'All bloggers will receive an email shortly.'];
        return back()->withNotify($notify);
    }

}
