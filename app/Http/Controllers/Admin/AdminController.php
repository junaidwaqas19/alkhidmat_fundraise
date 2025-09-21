<?php

namespace App\Http\Controllers\Admin;

use App\Models\Campaign;
use App\Models\Deposit;
use App\Models\Donation;
use App\Models\Gateway;
use App\Models\User;
use App\Models\UserLogin;
use App\Models\Withdrawal;
use App\Models\WithdrawMethod;
use App\Models\Volunteer;
use App\Models\Admin;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;

use Illuminate\Validation\Rule;

class AdminController extends Controller
{

    public function dashboard(Request $request)
    {
        $page_title = 'Dashboard';

        if($request->has('searchDate')){
            $searchDate = $request->searchDate;
            $dates = explode(' - ',$searchDate);
            $start_date = new \Carbon\Carbon($dates[0]);
            $end_date = new \Carbon\Carbon($dates[1]);

        } else {
            $start_date = \Carbon\Carbon::now()->subDay(30);
            $end_date = new \Carbon\Carbon($request->end_date);

            //$start_date->toFormattedDateString('m/d/Y');
            $searchDate = $start_date->format('m/d/Y') . ' - ' . $end_date->format('m/d/Y');
        }

        return view('admin.dashboard', compact('start_date','end_date','page_title', 'searchDate'));
    }

    public function profile()
    {
        $page_title = 'Profile';
        $admin = Auth::guard('admin')->user();
        return view('admin.profile', compact('page_title', 'admin'));
    }

    public function profileUpdate(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email',
            'image' => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        $user = Admin::find(Auth::guard('admin')->user()->id);

        // dd($user);
        if ($request->hasFile('image')) {
            try {
                $old = $user->image ?: null;
                $user->image = uploadImage($request->image, 'assets/admin/images/profile/', '400X400', $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Image could not be uploaded.'];
                return back()->withNotify($notify);
            }
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();
        $notify[] = ['success', 'Your profile has been updated.'];
        return redirect()->route('admin.profile')->withNotify($notify);
    }


    public function password()
    {
        $page_title = 'Password Setting';
        $admin = Auth::guard('admin')->user();
        return view('admin.password', compact('page_title', 'admin'));
    }

    public function passwordUpdate(Request $request)
    {
        $this->validate($request, [
            'old_password' => 'required',
            'password' => 'required|min:5|confirmed',
        ]);

        $user = Admin::find(Auth::guard('admin')->user()->id);
        if (!Hash::check($request->old_password, $user->password)) {
            $notify[] = ['error', 'Password Do not match !!'];
            return back()->withErrors(['Invalid old password.']);
        }
        $user->update([
            'password' => bcrypt($request->password)
        ]);
        $notify[] = ['success', 'Password Changed Successfully.'];
        return redirect()->route('admin.password')->withNotify($notify);
    }

    public function volunteer()
    {
        $page_title = "All Volunteers";

        $volunteers = Volunteer::latest()->paginate(getPaginate());

        return view('admin.volunteer', compact('page_title', 'volunteers'));
    }

    public function volunteerEdit(Request $request)
    {
        $page_title = "Edit Volunteer";

        $volunteer = Volunteer::findOrFail($request->id);

        return view('admin.details_volunteer', compact('page_title', 'volunteer'));
    }

    public function volunteerUpdate(Request $request)
    {
        $volunteer = Volunteer::findOrFail($request->id);
        $request->validate([
            'firstname' => 'required|max:200',
            'lastname' => 'required|max:200',
            'email' => ['required', 'email', Rule::unique('volunteers')->ignore($volunteer->id)],
            'country' => 'required|max:200',
            'mobile' => ['required', 'max:100', Rule::unique('volunteers', 'phone')->ignore($volunteer->id)],
            'state' => 'required|max:100',
            'zip' => 'required|max:50',
            'city' => 'required|max:100',
            'address' => 'required',
            'status' => 'sometimes'
        ]);

        if ($volunteer->status == 0) {

            if ($request->status == 'on') {

                notify($volunteer, 'VOLUNTEER_APPROVED', [
                    'time' => now()
                ]);
            } else {

                notify($request, 'VOLUNTEER_REJECTED', [
                    'time' => now()
                ]);
            }
        }



        $volunteer->firstname = $request->firstname;
        $volunteer->lastname = $request->lastname;
        $volunteer->email = $request->email;
        $volunteer->phone = $request->mobile;
        $volunteer->participated = $request->participation;
        $volunteer->country = $request->country;
        $volunteer->address = [
            'address' => $request->address,
            'state' => $request->state,
            'zip' => $request->zip,
            'city' => $request->city
        ];
        $volunteer->status = $request->status ? 1 : 2;
        $volunteer->save();

        $notify[] = ['success', 'Update Volunteer'];
        return back()->withNotify($notify);
    }

    public function showEmailSingleForm($id)
    {
        $user = Volunteer::findOrFail($id);
        $page_title = 'Send Email To: ' . $user->username;
        return view('admin.volunteer_email', compact('page_title', 'user'));
    }

    public function sendEmailSingle(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:65000',
            'subject' => 'required|string|max:190',
        ]);

        $user = Volunteer::findOrFail($id);
        send_general_email($user->email, $request->subject, $request->message, $user->username);
        $notify[] = ['success', $user->username . ' will receive an email shortly.'];
        return back()->withNotify($notify);
    }

    public function searchVolunteer(Request $request)
    {
        $search = $request->search;
        $volunteers = Volunteer::where(function ($user) use ($search) {
            $user->where('email', 'like', "%$search%")
                ->orWhere('phone', 'like', "%$search%");
        })->paginate(getPaginate());

        $page_title = 'Volunteer Search - ' . $search;
        $empty_message = 'No search result found';
        return view('admin.volunteer', compact('page_title', 'search', 'empty_message', 'volunteers'));
    }
}
