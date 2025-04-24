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
        $nexco = User::whereHas('profile', function ($query) {
            $query->where('position', 'National Exco');
        })->count();
        $snexco = User::whereHas('profile', function ($query) {
            $query->where('position', 'Sub-National Exco');
        })->count();
        $regexco = User::whereHas('profile', function ($query) {
            $query->where('position', 'Regional Exco');
        })->count();
        $totalPosts = Post::count();
        $posts = Post::latest()->paginate(30);
        $details = Setting::first();
        return view('dashboard.admin', compact('totalMembers', 'posts', 'details', 'totalPosts', 'leaders', 'nexco', 'snexco', 'regexco'));
    }

    public function userDashboard()
    {
        $details = Setting::first();
        return view('dashboard.user', compact('details'));
    }
}
