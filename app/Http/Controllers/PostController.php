<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Post;
use App\Models\Category;
use App\Models\Image;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::latest()->paginate(30);
        $postCategories = Category::orderBy('title', 'asc')->orderBy('type', 'asc')->get();
        $images = Image::orderBy('title', 'asc')->get();
        $details = Setting::first();
        return view('admin.posts', compact('posts', 'images', 'postCategories', 'details'));
    }

    public function store(Request $request)
    {
        $title = $request->post_title;

        $link = Str::slug($title);

        $description = $request->post_excerpt;

        $category = $request->post_category;

        $thumbnail = $request->thumbnail;

        $author = $request->author;

        $tag = $request->tag;

        $body = $request->myTextArea;

        $status = $request->post_status;

        if($status == "publish"){

            $status = '1';

        }else{

            $status = '0';

        }

        $date = date("Y-m-d H:i:s");

        if(empty($title) || empty($description) || empty($category) || empty($body) ) {
            return back()->with('error', 'All compulsory fields must be filled!');
        }else{

            $status = $request->post_status;

            if($status == "publish"){

                $status = '1';

            }else{

                $status = '0';

            }

            $post = new Post();
            $post->title = $title;
            $post->user_id = $author;
            $post->excerpt = $description;
            $post->category_id = $category;
            $post->content = $body;
            $post->thumbnail = $thumbnail;
            $post->tags = $tag;
            $post->status = $status;
            $post->link = $link;
            $post->type = $request->type;

            if($post->save()) {

                return back()->with('success', 'Post was made successfully!');

            }else{

                return back()->with('error', 'The server cannot handle your request at the moment. Please try again later.');

            }
        }
    }

    public function update(Request $request){

        $title = $request->post_title;

        $pid = $request->pid;

        $description = $request->post_excerpt;

        $category = $request->post_category;

        $thumbnail = $request->thumbnail;

        $tag = $request->tag;

        $body = $request->myTextArea;

        $status = $request->post_status;

        if($status == "publish"){

            $status = '1';

        }else{

            $status = '0';

        }

        if(empty($title) || empty($description) || empty($category) || empty($body) ) {
            return back()->with('error', 'All compulsory fields must be filled!');
        }else{

            $post = Post::find($pid);
            $post->title = $title;
            $post->excerpt = $description;
            $post->content = $body;
            $post->category_id = $category;
            $post->thumbnail = $thumbnail;
            $post->user_id = $post->user_id;
            $post->tags = $tag;
            $post->status = $status;

            if($post->save()) {

                return back()->with('success', 'Post edited successfully!');

            }else{

                return back()->with('error', 'The server cannot handle your request at the moment. Please try again later.');

            }

        }
    }

    public function edit(Request $request)
    {
        $pid = $request->post_id;
        $records = Post::find($pid);

        if($records){
            $categories = Category::all();
            $images = Image::all();
            $details = Setting::first();
            return view('admin.editPost', compact('records','categories','images', 'details'));
        }else{
            return back()->with('error', 'The server cannot handle your request at the moment. Please try again later.');
        }
    }

    public function deletePost(Request $request)
    {
        $pid = $request->pid;

	    $sql = "DELETE FROM blogs WHERE id = ?";
        $post = Post::find($pid);
	    if($post->delete()){
	        return back();
	    }else{
	        echo '<script>alert("The server was unable to handle your request!");history.back();</script>';
	    }
    }

    public function unpublishPost(Request $request)
    {
        $pid = $request->pid;

	    $sql = "UPDATE posts SET status = ? WHERE id = ?";
	    if(DB::update($sql,['0',$pid])){
	        return back();
	    }else{
	        echo '<script>alert("The server was unable to handle your request!");history.back();</script>';
	    }
    }

    public function publishPost(Request $request)
    {
        $pid = $request->pid;

	    $sql = "UPDATE posts SET status = ? WHERE id = ?";
	    if(DB::update($sql,['1',$pid])){
	        return back();
	    }else{
	        echo '<script>alert("The server was unable to handle your request!");history.back();</script>';
	    }
    }

    public function draft()
    {
        $blog = Post::where('status','0')->get();
        $details = Setting::first();
        return view('admin.draft', compact('blog'))->with('title', 'Drafts', 'details');
    }

    private function pages()
    {
        $pages = Page::where('title', '!=', 'About Us')->get();
        return $pages;
    }

    public function viewPost(Request $request)
    {
        $link = $request->slug;

        // Check if the post exists
        $post = Post::where('link', $link)->first();

        if (!$post) {
            abort(404);
        }

        $pages = $this->pages();
        // Increment views count
        $post->increment('views');

        $latest = Post::where('type', 'blog')->latest()->limit(12)->get();

        $previousPost = Post::where('type', 'blog')->where('id', '<', $post->id)->orderBy('id', 'desc')->first();
        $nextPost = Post::where('type', 'blog')->where('id', '>', $post->id)->orderBy('id')->first();

        $details = Setting::first();

        $postCategories = Category::where('type', 'blog')->orderBy('title', 'asc')->get();
        $info = Setting::first();
        return view('view-post', [
            'post' => $post,
            'latest' => $latest,
            'previousPost' => $previousPost,
            'nextPost' => $nextPost,
            'pages' => $pages,
            'details' => $details,
            'postCategories' => $postCategories,
            'info' => $info
        ]);
    }

    public function viewProperty(Request $request)
    {
        $link = $request->slug;

        // Check if the post exists
        $post = Post::where('link', $link)->first();

        if (!$post) {
            abort(404);
        }

        $pages = $this->pages();
        // Increment views count
        $post->increment('views');

        $posts = Post::orderBy('views', 'asc')->limit(12)->get();
        $latest = Post::latest()->limit(12)->get();
        $similarPosts = Post::where('category_id', $post->category_id)->latest()->limit(6)->get();

        $previousPost = Post::where('id', '<', $post->id)->orderBy('id', 'desc')->first();
        $nextPost = Post::where('id', '>', $post->id)->orderBy('id')->first();

        $info = Setting::first();

        return view('property', [
            'post' => $post,
            'posts' => $posts,
            'latest' => $latest,
            'previousPost' => $previousPost,
            'nextPost' => $nextPost,
            'pages' => $pages,
            'info' => $info,
            'similarPosts' => $similarPosts
        ]);
    }

    public function viewCategory(Request $request)
    {
        $categories = Category::all();

        // Fetch latest posts
        $latest = Post::orderBy('id', 'desc')->limit(12)->get();

        $link = $request->link;
        $category = Category::where('link', $link)->first();

        if (!$category) {
            abort(404);
        }

        $events = $category->posts()->latest()->paginate(12);

        $pages = $this->pages();

        $details = Setting::first();

        return view('category', compact('category', 'events', 'categories', 'latest', 'pages', 'details'));
    }

    public function blog(Request $request)
    {
        $postCategories = Category::where('type', 'blog')->get();
        // Fetch latest posts
        $latest = Post::where('type', 'blog')->orderBy('id', 'desc')->limit(12)->get();

        $popular = Post::where('type', 'blog')->orderBy('views', 'desc')->limit(12)->get();

        $posts = Post::where('type', 'blog')->latest()->paginate(30);

        $pages = $this->pages();

        $info = Setting::first();

        return view('blog', compact('posts', 'postCategories', 'latest', 'popular', 'pages', 'info'));
    }

    public function properties(Request $request)
    {
        $categories = Category::all();

        $latest = Post::orderBy('id', 'desc')->limit(12)->get();

        $properties = Post::latest()->paginate(30);

        $pages = $this->pages();

        $info = Setting::first();

        return view('listing', compact('categories', 'properties', 'categories', 'latest', 'pages', 'info'));
    }
}
