<?php

namespace App\Http\Controllers\Blogger;

use App\Models\BlogComment;
use App\Models\BlogCategory;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function __construct()
    {
        $this->middleware('isBlogger');
        $this->middleware('checkStatus');
        $this->activeTemplate = activeTemplate();
    }
    public function index()
    {
        $blog_posts = BlogPost::where('blogger_id', auth()->user()->id)->with('category')->latest()->paginate();
        $page_title = "All Blog Posts";
        return view($this->activeTemplate . 'blogger.blog.post.list', compact('page_title', 'blog_posts'));
    }

    public function create()
    {
        $category = BlogCategory::where('mode', 1)->get();
        $page_title = "Create Blog Post";
        return view($this->activeTemplate . 'blogger.blog.post.create', compact('page_title', 'category'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'category' => 'required|numeric|min:1',
            'title' => 'required|min:5|max:300',
            'short_description' => 'required|min:5|max:200',
            'description' => 'required|min:100',
            'file' => 'required|image|mimes:jpg,png,jpeg',
        ]);

        if ($request->hasFile('file')) {
            try {

                $path = imagePath()['blogPost']['path'];
                $size = imagePath()['blogPost']['size'];

                $filename = uploadImage($request->file, $path, '720x600');
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload image.'];
                return back()->withNotify($notify);
            }
        }

        BlogPost::create([
            'category_id' => $request->category,
            'title' => $request->title,
            'blogger_id' => auth()->user()->id,
            'short_description' => $request->short_description,
            'details' => $request->description,
            'image' => $filename,
            'slug' => slug($request->title)
        ]);

        $notify[] = ['success', 'Created Successfully'];
        return back()->withNotify($notify);
    }

    public function details(Request $request)
    {
        $blog_post = BlogPost::with('category')->with('comment')->findOrFail($request->id);
        $page_title = "Blog Post Details";

        return view($this->activeTemplate . 'blogger.blog.post.details', compact('page_title', 'blog_post'));
    }


    public function edit($slug, Request $request)
    {
        $category = BlogCategory::where('mode', 1)->get();
        $blog_post = BlogPost::where('slug', '=',$slug)->where('blogger_id','=',auth()->user()->id)->findOrFail($request->id);

        $page_title = "All Blog Posts";
        return view($this->activeTemplate . 'blogger.blog.post.edit', compact('page_title', 'blog_post', 'category'));
    }

    public function update($id,Request $request)
    {
        $this->validate($request, [
            'success' => 'required|numeric|min:1',
            'category' => 'sometimes|required|numeric|min:1',
            'title' => 'sometimes|min:5|max:300',
            'short_description'=> 'required|min:5|max:200',
            'description' => 'sometimes|required|min:100',
            'file' => 'image|mimes:jpg,png,jpeg',
        ]);


        $blog_post = BlogPost::where('blogger_id','=',auth()->user()->id)->findOrFail($request->id);
        if ($request->hasFile('file')) {
            try {

                $path = imagePath()['blogPost']['path'];
                $size = imagePath()['blogPost']['size'];
                @removeFile(imagePath()['blogPost']['path'] . '/' . $blog_post->image);

                $filename = uploadImage($request->file, $path, $size);

                $blog_post->image = $filename;
                $blog_post->save();
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload image.'];
                return back()->withNotify($notify);
            }
        }

        $blog_post->category_id = $request->category;
        if($blog_post->is_rejected){
            $blog_post->status = 0;
        }
        $blog_post->title = $request->title;
        $blog_post->details = $request->description;
        $blog_post->short_description = $request->short_description;
        $blog_post->save();


        $notify[] = ['success', 'Updated Succesfully'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $blog_post = BlogPost::where('blogger_id','=',auth()->user()->id)->findOrFail($id);

        removeFile(imagePath()['blogPost']['path'] . '/' . $blog_post->image);

        $blog_post->delete();

        $notify[] = ['success', 'Deleted Succesfully'];
        return redirect()->route('blogger.blog.index')->withNotify($notify);
    }


    public function review()
    {

        $page_title = "Campaign Review";
        $empty_message = "No review";
        $comment = BlogComment::with('blog')->whereHas('blog')->latest()->paginate(10);
        return view($this->activeTemplate . 'blogger.blog.post.review', compact('page_title', 'comment', 'empty_message'));
    }


    public function reviewUpdate(Request $request)
    {
        if ($request->status > 2 || $request->status < 0) {
            $notify[] = ['error', 'You Can not Modify The Values'];
            return redirect()->back()->withNotify($notify);
        }

        $this->validate($request, [
            'id' => 'required|numeric|exists:blog_comments,id',
            'status' => 'required|numeric',
        ]);

        $comment = BlogComment::find($request->id);

        $comment->status = $request->status;
        $comment->save();

        $notify[] = ['success', 'Updated successfull'];
        return redirect()->back()->withNotify($notify);
    }
}
