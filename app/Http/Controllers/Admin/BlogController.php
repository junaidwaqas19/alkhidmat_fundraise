<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;

use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\User;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $success = BlogPost::with('category')->latest()->paginate();
        $page_title = "All Blog Posts";
        return view('admin.blog.post.list', compact('page_title', 'success'));
    }

    public function pending()
    {
        $success = BlogPost::pending()->with('category')->latest()->paginate();
        $page_title = "Pending Blog Posts";
        return view('admin.blog.post.list', compact('page_title', 'success'));
    }

    public function approved()
    {
        $success = BlogPost::active()->with('category')->latest()->paginate();
        $page_title = "Approved Blog Posts";
        return view('admin.blog.post.list', compact('page_title', 'success'));
    }

    public function rejected()
    {
        $success = BlogPost::rejected()->with('category')->latest()->paginate();
        $page_title = "Rejected Blog Posts";
        return view('admin.blog.post.list', compact('page_title', 'success'));
    }

    public function create()
    {
        $category = BlogCategory::where('mode', 1)->get();
        $bloggers = User::Blogger()->where('status', 1)->get();
        $page_title = "Create Blog Post";
        return view('admin.blog.post.create', compact('page_title', 'category','bloggers'));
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

                $path = imagePath()['success']['path'];
                $size = imagePath()['success']['size'];

                $filename = uploadImage($request->file, $path, '720x600');
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload icon.'];
                return back()->withNotify($notify);
            }
        }

        BlogPost::create([
            'category_id' => $request->category,
            'title' => $request->title,
            'short_description' => $request->short_description,
            'details' => $request->description,
            'image' => $filename,
            'status' => $request->status,
            'slug' => slug($request->title)
        ]);

        $notify[] = ['success', 'Created Successfully'];
        return back()->withNotify($notify);
    }

    public function details(Request $request)
    {
        $blog_post = BlogPost::with('category')->with('comment')->findOrFail($request->id);
        $page_title = "Blog Post Details";

        return view('admin.blog.post.details', compact('page_title', 'blog_post'));
    }


    public function edit($slug, Request $request)
    {
        $category = BlogCategory::where('mode', 1)->get();
        $blog_post = BlogPost::where('slug', $slug)->findOrFail($request->id);

        $page_title = "All Blog Posts";
        return view('admin.blog.post.edit', compact('page_title', 'blog_post', 'category'));
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'success' => 'required|numeric|min:1',
            'category' => 'sometimes|required|numeric|min:1',
            'title' => 'sometimes|min:5|max:300',
            'short_description'=> 'required|min:5|max:200',
            'description' => 'sometimes|required|min:100',
            'file' => 'image|mimes:jpg,png,jpeg',
        ]);

        $blog_post = BlogPost::find($request->success);
        if ($request->hasFile('file')) {
            try {

                $path = imagePath()['success']['path'];
                $size = imagePath()['success']['size'];
                removeFile(imagePath()['success']['path'] . '/' . $blog_post->image);

                $filename = uploadImage($request->file, $path, $size);

                $blog_post->image = $filename;
                $blog_post->save();
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload icon.'];
                return back()->withNotify($notify);
            }
        }

        $blog_post->category_id = $request->category;
        $blog_post->title = $request->title;
        $blog_post->details = $request->description;
        $blog_post->status = $request->status;
        $blog_post->short_description = $request->short_description;
        $blog_post->save();


        $notify[] = ['success', 'Updated Succesfully'];
        return back()->withNotify($notify);
    }

    public function delete($slug)
    {
        $blog_post = BlogPost::where('slug', $slug)->first();

        removeFile(imagePath()['success']['path'] . '/' . $blog_post->image);

        $blog_post->delete();

        $notify[] = ['success', 'Deleted Succesfully'];
        return back()->withNotify($notify);
    }


    public function review()
    {

        $page_title = "Campaign Review";
        $empty_message = "No review";
        $comment = BlogComment::with('blog')->whereHas('blog')->latest()->paginate(10);
        return view('admin.blog.post.review', compact('page_title', 'comment', 'empty_message'));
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
