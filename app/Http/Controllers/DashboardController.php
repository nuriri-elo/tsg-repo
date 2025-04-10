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
        $leaders = User::where('role', 'leader')->count();
        $totalPosts = Post::count();
        $posts = Post::latest()->paginate(30);
        $details = Setting::first();
        return view('dashboard.admin', compact('totalMembers', 'posts', 'details', 'totalPosts', 'leaders'));
    }

    public function userDashboard()
    {
        $details = Setting::first();
        return view('dashboard.user', compact('details'));
    }
}
