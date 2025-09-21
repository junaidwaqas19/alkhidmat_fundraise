<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BlogPostController extends Controller
{
    public function __construct()
    {
        $this->activeTemplate = activeTemplate();
    }
    public function index(Request $request)
    {

        $page_title = 'All Blog Posts';
        $category = BlogCategory::where('mode',1)->get();
        $blog = BlogPost::active()->latest()->with('category')->filter(request(['month','year','category']))->paginate(6);

        $archive = BlogPost::active()->selectRaw('year(created_at) Year, monthname(created_at) Month , count(*)')->groupBy('year','month')->get();
        $recent = BlogPost::active()->latest()->take(4)->get();

        return view($this->activeTemplate.'blog.all',compact('page_title','blog','category','archive','recent'));

    }
    public function search($slug,Request $request)
    {
        $category = BlogCategory::where('mode',1)->where('slug',$slug)->first();
        $page_title = 'Blog Posts in ' . $category->short_title;
        $categories = BlogCategory::where('mode',1)->get();
        $blog = BlogPost::active()->latest()->with('category')->filter(['category'=>$slug])->paginate(6);

        $archive = BlogPost::active()->active()->selectRaw('year(created_at) Year, monthname(created_at) Month , count(*)')->groupBy('year','month')->get();
        $recent = BlogPost::active()->latest()->take(4)->get();

        return view($this->activeTemplate.'blog.all',compact('page_title','blog','categories','archive','recent'));

    }

    public function userPosts($username,Request $request)
    {

        $user = User::where('username',$username)->blogger()->active()->first();

        if(is_null($user))
           return abort(404);

        $page_title = 'Blog Posts by ' . $user->username;
        $categories = BlogCategory::where('mode',1)->get();
        $blog = BlogPost::active()->latest()->where('blogger_id',$user->id)->paginate(6);

        $archive = BlogPost::active()->selectRaw('year(created_at) Year, monthname(created_at) Month , count(*)')->groupBy('year','month')->get();
        $recent = BlogPost::active()->latest()->take(4)->get();

        return view($this->activeTemplate.'blog.user.posts',compact('page_title','user','blog','categories','archive','recent'));

    }
     public function showBlog($slug , Request $request)
     {

         $page_title = 'Blog Post Details';
         $blog = BlogPost::active()->where('slug',$slug)->findOrFail($request->id);

         if($blog == null){
            abort(404);
         }

         $blog->view += 1;
         $blog->save();

         $category = BlogCategory::where('mode',1)->get();
         $archive = BlogPost::active()->selectRaw('year(created_at) Year, monthname(created_at) Month , count(*)')->groupBy('year','month')->get();
         $recent = BlogPost::active()->latest()->take(4)->get();

        $comment = BlogComment::with('blog')->where('blog_post_id' , $request->id)->where('status',1)->latest()->get();

         return view($this->activeTemplate.'blog.details',compact('page_title','blog','category','archive','recent','comment'));
     }


     public function ajax(Request $request){

         $this->validate($request,[
            'search__field'=>'required',
         ]);

        $page_title = 'Search Blog post';

        $category = Category::where('mode',1)->whereHas('blog')->get();

        $blog = BlogPost::active()->where('title','LIKE','%'. $request->search__field .'%')->paginate(10);
        if($blog->count() <= 0){
            $notify[] = ['error', 'No Matching Blog post Found.'];
            return back()->withNotify($notify);
        }
        $archive = BlogPost::active()->selectRaw('year(created_at) Year, monthname(created_at) Month , count(*)')->groupBy('year','month')->get();

        $recent = BlogPost::active()->latest()->take(4)->get();

        return view($this->activeTemplate.'blog.all',compact('page_title','blog','category','archive','recent'));

     }

     public function leaveComment(Request $request)
     {

         $this->validate($request,[
            'name' => 'required',
            'email' => 'required',
            'message' => 'required|max:500'
         ]);

         BlogComment::create([
             'blog_post_id' => $request->id,
             'name' => $request->name,
             'email' => $request->email,
             'messages' => $request->message
         ]);


         $notify[] = ['success', 'Your Comment Has been Reviwed'];
         return back()->withNotify($notify)->withInput();
     }
}
