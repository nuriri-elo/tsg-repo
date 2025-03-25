<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Setting;
use App\Models\Post;

class DashboardController extends Controller
{
    public function admin(Request $request)
    {
        $totalMembers = User::count();
        $totalPosts = Post::count();
        $posts = Post::latest()->paginate(30);
        $details = Setting::first();
        return view('dashboard.admin', compact('totalMembers', 'posts', 'details', 'totalPosts'));
    }

    public function userDashboard()
    {
        $details = Setting::first();
        return view('dashboard.user', compact('details'));
    }
}
