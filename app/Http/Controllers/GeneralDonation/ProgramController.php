<?php

namespace App\Http\Controllers\GeneralDonation;

use App\Models\GeneralDonationProgram;
use App\Models\GeneralDonationTransaction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProgramController extends Controller
{
    public function __construct()
    {
        $this->activeTemplate = activeTemplate();
    }
    public function index(){
        $generalDonationPrograms = GeneralDonationProgram::where('region_id','=',auth()->user()->region_id)->paginate(10);

        $page_title = 'General Donation Programs';
        $empty_mesasage = 'No program is created yet';
        $size = imagePath()['generalDonationProgram']['size'];

        return view($this->activeTemplate.'user.general_donation.program',compact('generalDonationPrograms','page_title','empty_mesasage','size'));
    }

    public function store(Request $request){
       

        $this->validate($request,[
            'name'=>'required|max:200',
            'icon'=>'required|image|mimes:jpg,png,jpeg',
            'price'=>'sometimes|required|numeric|min:0',
            'unit'=>'nullable|string|max:50',
            'title'=>'nullable|string|max:50',
            'placeholder'=>'nullable|string|max:50',
            'month_placeholder'=>'nullable|string|max:50',
            //'factor'=>'sometimes|required|numeric',
            'enable_monthly'=> 'sometimes|required|integer',
            'status'=> 'required|integer'
        ]);
       

        if ($request->hasFile('icon')) {
            try {
                $path = imagePath()['generalDonationProgram']['path'];
                $size = imagePath()['generalDonationProgram']['size'];

                $filename = uploadImage($request->icon, $path, $size);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload icon.'];
                return back()->withNotify($notify);
            }
        }
 

        GeneralDonationProgram::create([
            'name'  =>    $request->name,
            'icon'  =>    $filename,
            'region_id' => auth()->user()->region_id,
            'price'  =>    $request->price,
            'unit'  =>     $request->unit,
            'title'  =>    $request->title,
            'placeholder'  =>    $request->placeholder,
            'month_placeholder'  =>    $request->month_placeholder,
            'factor'  =>    1,//$request->factor,
            'enable_monthly'  =>    $request->enable_monthly,
            'status'  =>    $request->status
        ]);

   
        $notify[] = ['success', 'Program created successfully'];
        return back()->withNotify($notify);
    }

    public function update($id,Request $request){
        $generalDonationProgram = GeneralDonationProgram::where('region_id','=',auth()->user()->region_id)->where('id','=',$id)->first();
        if(!$generalDonationProgram){
            $notify[] = ['error', 'Program does not exist'];
            return back()->withNotify($notify);
        }

        $this->validate($request,[
            'name'=>'sometimes|required|max:200',
            'price'=>'sometimes|required|numeric|min:0',
            'unit'=>'nullable|string|max:50',
            'title'=>'nullable|string|max:50',
            'placeholder'=>'nullable|string|max:50',
            'month_placeholder'=>'nullable|string|max:50',
            //'factor'=>'sometimes|required|numeric',
            'enable_monthly'=> 'sometimes|required|integer',
            'icon'=>'sometimes|required|image|mimes:jpg,png,jpeg',
            'status'=> 'sometimes|required|integer'
        ]);
        if ($request->hasFile('icon')) {
            try {
                $path = imagePath()['generalDonationProgram']['path'];
                $size = imagePath()['generalDonationProgram']['size'];
                removeFile(imagePath()['generalDonationProgram']['path'] . '/' . $generalDonationProgram->icon);

                $filename = uploadImage($request->icon, $path, $size);

                $generalDonationProgram->icon = $filename;
                $generalDonationProgram->save();

            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload icon.'];
                return back()->withNotify($notify);
            }
        }


        $generalDonationProgram->name = $request->name;
        $generalDonationProgram->price = $request->price;
        $generalDonationProgram->unit = $request->unit;
        $generalDonationProgram->title = $request->title;
        $generalDonationProgram->placeholder = $request->placeholder;
        $generalDonationProgram->month_placeholder = $request->month_placeholder;
        $generalDonationProgram->factor = 1;//$request->factor;
        $generalDonationProgram->enable_monthly = $request->enable_monthly;
        $generalDonationProgram->status = $request->status;
        $generalDonationProgram->save();

        $notify[] = ['success', 'Updated Successfull'];
        return back()->withNotify($notify);

    }

    public function destroy($id)
    {
        $generalDonationProgram = GeneralDonationProgram::where('region_id','=',auth()->user()->region_id)->where('id','=',$id)->first();
        removeFile(imagePath()['generalDonationProgram']['path'] . '/' . $generalDonationProgram->icon);

        $generalDonationProgram->delete();

        $notify[] = ['success', 'Deleted Succesfully'];
        return back()->withNotify($notify);
    }

    public function logs(Request $request){
        $page_title = 'General Donation Logs';
        $generalDonationTransactions = GeneralDonationTransaction::where('region_id','=',auth()->user()->region_id);
        $status = '-1';
        if($request->has('status')){
            $status = $request->get('status');
        }
        switch($status){
            case GeneralDonationTransaction::$SUCCESS:
                $generalDonationTransactions->success();
                break;
            case GeneralDonationTransaction::$PENDING:
                $generalDonationTransactions->pending();
                break;
            case GeneralDonationTransaction::$CANCELLED:
                $generalDonationTransactions->cancel();
                break;
            case GeneralDonationTransaction::$INCOMPLETE:
                $generalDonationTransactions->incomplete();
                break;
        }

        $generalDonationTransactions = $generalDonationTransactions->paginate(10);
        return view($this->activeTemplate.'user.general_donation.log',compact('page_title','generalDonationTransactions','status'));
    }

    public function logDetails($id, Request $request){
        $page_title = " Log Details";
        $generalDonationTransaction = GeneralDonationTransaction::where("id","=",$id)->where('region_id','=',auth()->user()->region_id)->first();

        return view($this->activeTemplate.'user.general_donation.log_details',compact('page_title','generalDonationTransaction'));
    }
}
