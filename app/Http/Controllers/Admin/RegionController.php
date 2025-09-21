<?php

namespace App\Http\Controllers\Admin;

use App\Models\Region;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RegionController extends Controller
{
    public function index(){
        $regions = Region::latest()->paginate(10);
        $page_title = 'Region Page';
        $empty_mesasage = 'No Region Has been Created Yet';
        $size = imagePath()['region']['size'];

        return view('admin.regions.index',compact('page_title','empty_mesasage','regions','size'));
    }

    public function store(Request $request){

        $this->validate($request,[
            'name'=>'required|max:200|unique:regions,name',
            'phone'=>'required|max:15',
            'address'=>'required|max:200',
            'icon'=>'required|image|mimes:jpg,png,jpeg',
            'mode'=> 'required|integer'
        ]);


        if ($request->hasFile('icon')) {
            try {
                $path = imagePath()['region']['path'];
                $size = imagePath()['region']['size'];

                $filename = uploadImage($request->icon, $path, $size);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload icon.'];
                return back()->withNotify($notify);
            }
        }


        Region::create([
            'name'  =>    $request->name,
            'phone'  =>    $request->phone,
            'address'  =>    $request->address,
            'icon'  =>    $filename,
            'slug'  =>    $request->name,
            'mode'  =>    $request->mode
        ]);


        $notify[] = ['success', 'Region Created Successfully'];
        return back()->withNotify($notify);
    }

    public function updateRegion(Region $slug,Request $request){
        if($request->mode > 1 || $request->mode < 0){
            $notify[] = ['error', 'You cannot Modify The Value'];
            return back()->withNotify($notify);
        }

        $this->validate($request,[
            'name'=>'sometimes|required|max:200|unique:regions,name,' . $slug->id,
            'phone'=>'sometimes|required|max:15',
            'address'=>'sometimes|required|max:200',
            'icon'=>'sometimes|required|image|mimes:jpg,png,jpeg',
            'mode'=> 'sometimes|required|integer'
        ]);




        if ($request->hasFile('icon')) {
            try {



                $path = imagePath()['region']['path'];
                $size = imagePath()['region']['size'];



                removeFile(imagePath()['region']['path'] . '/' . $slug->icon);

                $filename = uploadImage($request->icon, $path, $size);

                $slug->icon = $filename;
                $slug->save();

            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload icon.'];
                return back()->withNotify($notify);
            }
        }


        $slug->name = $request->name;
        $slug->phone = $request->phone;
        $slug->address = $request->address;
        $slug->mode = $request->mode;
        $slug->save();

        $notify[] = ['success', 'Updated Successfull'];
        return back()->withNotify($notify);

    }

}
