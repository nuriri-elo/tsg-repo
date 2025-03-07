<?php

namespace App\Http\Controllers;

use App\Mail\Notification;
use App\Models\Category;
use App\Models\Faq;
use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\HousingOption;
use App\Models\Page;
use App\Models\Slider;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Team;
use App\Models\Testimonial;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    private function pages()
    {
        $pages = Page::where('title', '!=', 'About Us')->get();
        return $pages;
    }

    public function updateSiteViews(){
        $sql = "SELECT count FROM site_views";
        $gc = DB::select($sql);
        if(count($gc) > 0){
            foreach($gc as $r){
                $cc = $r->count;
                $nc = ($cc+1);
                $sql = "UPDATE site_views SET count = '$nc'";
                DB::update($sql);
            }
        }else{
            $sql = "INSERT INTO site_views (count) VALUES ('1')";
            DB::insert($sql);
        }
    }

    public function index()
    {
        $this->updateSiteViews();
        $sliders = Slider::all();
        $gallery = Gallery::all();
        $pages = $this->pages();
        $about = Page::where('title','About Us')->first();

        $latestPosts = Post::where('type', 'blog')->latest()->limit(12)->get();

        $info = Setting::first();
        $teams = Team::all();
        $faqs = Faq::all();
        $testimonials = Testimonial::all();
        return view('welcome', compact('sliders','gallery','about', 'latestPosts', 'info','pages', 'teams', 'faqs', 'testimonials'));
    }

    public function search(Request $request)
    {
        $q = trim($request->query('query'));
        if (!$q) {
            return redirect()->back()->with('error', 'Please enter a search term.');
        }

        $matches = Post::where('title', 'LIKE', "%{$q}%")
            ->orWhere('tags', 'LIKE', "%{$q}%")
            ->paginate(12);

        $postCategories = Category::where('type', 'blog')->get();
        $latest = Post::where('type', 'blog')->latest()->limit(12)->get();

        $info = Setting::first();

        return view('search', compact('q', 'matches', 'postCategories', 'latest', 'info'));
    }

    public function maintenance()
    {
        return view('errors.503');
    }

    public function services()
    {
        $info = Setting::first();
        $services = Post::where('type', 'service')->latest()->paginate(12);
        $postCategories = Category::where('type', 'blog')->get();
        $latest = Post::where('type', 'blog')->latest()->limit(12)->get();
        return view('services', compact('info', 'services', 'latest', 'postCategories'));
    }

    public function housingOption()
    {
        $info = Setting::first();
        $housingOptions = HousingOption::paginate(15);
        $postCategories = Category::where('type', 'blog')->get();
        $latest = Post::where('type', 'blog')->latest()->limit(12)->get();
        return view('housing-options', compact('info', 'housingOptions', 'latest', 'postCategories'));
    }

    public function apply()
    {
        $info = Setting::first();
        return view('apply', compact('info'));
    }

    public function refer()
    {
        $info = Setting::first();
        return view('referral', compact('info'));
    }

    public function page(Request $request)
    {
        $this->updateSiteViews();

        $link = $request->slug;

        $latest = Post::latest()->limit(12)->get();

        $page = Page::where('link', $link)->first();
        if (!$page) {
            abort(404);
        }
        $pages = $this->pages();
        $info = Setting::first();
        return view('page', compact('page', 'pages', 'latest', 'info'));
    }

    public function contact(){
        $this->updateSiteViews();
        $pages = $this->pages();
        $latest = Post::latest()->limit(12)->get();
        $info = Setting::first();
        return view('contact', compact('pages', 'latest', 'info'));
    }

    public function submitContactForm(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string',
            'subject' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        $validated['type'] = 'Contact';

        // Send email
        try{
            Mail::to('info@havencresthousing.co.uk')->send(new Notification($validated));
        }catch(\Exception $e){
            return back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Your message has been sent!');
    }

    public function about(){
        $this->updateSiteViews();
        $pages = $this->pages();
        $latest = Post::latest()->limit(12)->get();
        $info = Setting::first();
        return view('about', compact('pages', 'latest', 'info'));
    }

    public function submitApplyForm(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|string',
            'phone' => 'required|string|max:15',
            'email' => 'required|email',
            'address' => 'required|string',
            'reason' => 'required|string',
            'care' => 'required|string',
            'doc' => 'required|string',
            'doc_phone' => 'required|string|max:15',
            'move_in_date' => 'required|date',
            'san' => 'required|string',
            'comment' => 'required|string',
        ]);

        $validated['type'] = 'Application';

        // Send email
        try{
            Mail::to('info@havencresthousing.co.uk')->send(new Notification($validated));
        }catch(\Exception $e){
            return back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Your message has been sent!');
    }

    public function submitReferralForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'organization' => 'nullable|string',
            'phone' => 'required|string',
            'email' => 'required|email',
            'referral_address' => 'required|string',
            'person_name' => 'nullable|string',
            'relationship_to_referrer' => 'required|string',
            'care_type' => 'required|string|in:Residential Care,Homecare,Supported Accommodation,Extra Supported accommodation',
            'source' => 'required|string|in:Job board,Indeed,Website,Friend,Family,Social media',
            'agree_to_policy' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();
        $validated['type'] = 'Referral';
        // Send email
        try{
            Mail::to('info@havencresthousing.co.uk')->send(new Notification($validated));
        }catch(\Exception $e){
            Log::error('Mail sending failed: ' . $e->getMessage());
            return back()->with('error', 'The server was unable to handle your request. Try again!');
        }

        return redirect()->back()->with('success', 'Your message has been sent!');
    }

    private function randString($length)
    {
        $chars = "12abcdefgh34567ij65547898978967376756klmnop89qrstuvwxyz";
        $chars = str_shuffle($chars);
        $chars = substr($chars, 0, $length);
        return $chars;
    }
}
