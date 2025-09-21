<?php

namespace App\Http\Controllers\Admin;

use App\Models\BlogCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Str;

class BlogCategoryController extends Controller
{
    public function index(){
        $category = BlogCategory::latest()->paginate(10);
        $page_title = 'Blog Category Page';
        $empty_mesasage = 'No Category Has been Created Yet';
        $size = imagePath()['category']['size'];

        return view('admin.blog.category',compact('page_title','empty_mesasage','category','size'));
    }

    public function store(Request $request){

        $this->validate($request,[
            'name'=>'required|max:200|unique:blog_categories,name',
            'icon'=>'required|image|mimes:jpg,png,jpeg',
            'mode'=> 'required|integer'
        ]);


        if ($request->hasFile('icon')) {
            try {
                $path = imagePath()['category']['path'];
                $size = imagePath()['category']['size'];

                $filename = uploadImage($request->icon, $path, $size);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload icon.'];
                return back()->withNotify($notify);
            }
        }


        BlogCategory::create([
            'name'  =>    $request->name,
            'icon'  =>    $filename,
            'slug'  =>    $request->name,
            'mode'  =>    $request->mode
        ]);


        $notify[] = ['success', 'Category Created Successfully'];
        return back()->withNotify($notify);
    }

    public function updateCategory(BlogCategory $bc,Request $request){
        if($request->mode > 1 || $request->mode < 0){
            $notify[] = ['error', 'You cannot Modify The Value'];
            return back()->withNotify($notify);
        }

        $this->validate($request,[
            'name'=>'sometimes|required|max:200|unique:blog_categories,name,' . $bc->id,
            'icon'=>'sometimes|required|image|mimes:jpg,png,jpeg',
            'mode'=> 'sometimes|required|integer'
        ]);




        if ($request->hasFile('icon')) {
            try {



                $path = imagePath()['category']['path'];
                $size = imagePath()['category']['size'];



                removeFile(imagePath()['category']['path'] . '/' . $bc->icon);

                $filename = uploadImage($request->icon, $path, $size);

                $bc->icon = $filename;
                $bc->save();

            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload icon.'];
                return back()->withNotify($notify);
            }
        }

        BlogCategory::findOrFail($bc->id)->update([
            'name'  =>    $request->name,
            'slug'  =>    $request->name,
            'mode'  =>    $request->mode
        ]);
        // $bc->name = $request->name;
        // $bc->mode = $request->mode;
        // $bc->slug = $request->name;

        // $slug->save();

        $notify[] = ['success', 'Updated Successfull'];
        return back()->withNotify($notify);

    }

}
