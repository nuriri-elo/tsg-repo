<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Setting;
use App\Mail\Notification;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{

    public function updateProfile(Request $request)
    {
        $user = User::find(Auth::user()->id);

        $validatedData = $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|string|unique:users, email',
            'phone' => 'nullable|string|max:20'
        ]);

        $user->save($validatedData);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function updateProfilePic(Request $request)
    {
        $user = User::find(Auth::user()->id);

        $request->validate([
            'pic' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $imagePath = $request->file('pic')->store('public/images/user');

        $user->image_link = basename($imagePath);
        $user->save();

        return redirect()->back()->with('success', 'Image changed successfully!');
    }

    public function users(Request $request)
    {
        $users = User::where('role', 'admin')->paginate(30);

        $details = Setting::first();

        return view('admin.users', compact('users', 'details'))->with('title', 'users');
    }

    public function members(Request $request)
    {
        $users = User::where('role', 'member')->paginate(30);

        $details = Setting::first();

        $sub_title = "Members";

        return view('admin.members', compact('users', 'details', 'sub_title'))->with('title', 'users');
    }

    public function leaders(Request $request)
    {
        $users = User::where('role', 'leader')->paginate(30);

        $details = Setting::first();

        $sub_title = "Leaders";

        return view('admin.members', compact('users', 'details', 'sub_title'))->with('title', 'users');
    }

    public function approveMember(Request $request)
    {
        $user = User::findOrFail($request->id);
        $user->isBlocked = '0';
        $user->save();

        $message = '<p>Hello! We are pleased to inform you that your profile has been verified. You will now be able to access the members dashboard on your next login.<br>
        <br>
        <p><b>Click here to login:</b> <a href="'.$_ENV['APP_URL'].'/login">Login</a></p>';

        try{
            Mail::to($user->email)->send(new Notification($message));
            $response['status'] = 'success';
            $response['message'] = 'Approved successfully!';
        }catch(\Exception $e){
            $response['status'] = 'success';
            $response['message'] = $e->getMessage();
        }

        echo json_encode($response);
    }

    public function disapproveMember(Request $request)
    {
        $user = User::findOrFail($request->id);
        $user->isBlocked = '1';
        $user->save();

        $message = '<p>We regret to inform you that your account has been disapproved. You can contact us if you think this is an error.<br>';

        try{
            Mail::to($user->email)->send(new Notification($message));
            $response['status'] = 'success';
            $response['message'] = 'Account disapproved successfully!';
        }catch(\Exception $e){
            $response['status'] = 'success';
            $response['message'] = $e->getMessage();
        }

        echo json_encode($response);
    }

    public function profile(Request $request)
    {
        $member = User::findOrFail($request->id);
        $output = "";
        if($member)
        {
            $status = $member->isBlocked;
            if($status < 1){
                $stmt = "Approved";
            }else{
                $stmt = "Disapproved";
            }
            $output .= '<div class="card m-auto">
                <div class="card-header">
                    <h5 class="text-center">'.$member->name.'\'s Profile</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h5>Account Status: '.$stmt.'</h5>
                        </div>
                    </div>
                    <table class="table table-sm borderless">
                        <tr>
                            <th>Email:</th>
                            <td>'.$member->email.'</td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td>'.$member->phone.'</td>
                        </tr>
                        <tr>
                            <th>State:</th>
                            <td>'.($member->profile ? $member->profile->state : null).'</td>
                        </tr>
                        <tr>
                            <th>Role:</th>
                            <td>'.ucfirst($member->role).'</td>
                        </tr>
                        <tr>
                            <th>Organization:</th>
                            <td>'.ucfirst($member->profile ? $member->profile->organization : null).'</td>
                        </tr>
                        <tr>
                            <th>Position:</th>
                            <td>'.ucfirst($member->profile ? $member->profile->position : null).'</td>
                        </tr>
                        <tr>
                            <th>Date Joined:</th>
                            <td>'.$member->created_at.'</td>
                        </tr>
                    </table>
                    <div class="row d-flex">';
                        $output .= '<div class="col">
                            <button class="btn btn-warning" onclick="block('.$member->id.')">Deactivate</button>
                        </div>
                        <div class="col">
                            <button class="btn btn-danger" onclick="unblock('.$member->id.')">Activate</button>
                        </div>
                    </div>
                </div>
            </div>';

            echo $output;
        }else{
            echo '<p>Invalid profile</p>';
        }
    }

    public function memberProfile(Request $request)
    {
        $member = User::findOrFail($request->id);
        $output = "";
        if($member)
        {
            $status = $member->isBlocked;
            if($status < 1){
                $stmt = "Approved";
            }else{
                $stmt = "Disapproved";
            }
            $output .= '<div class="card m-auto">
                <div class="card-header">
                    <h5 class="text-center">'.$member->name.'\'s Profile</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h5>Account Status: '.$stmt.'</h5>
                        </div>
                    </div>
                    <table class="table table-sm borderless">
                        <tr>
                            <th>Email:</th>
                            <td>'.$member->email.'</td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td>'.$member->phone.'</td>
                        </tr>
                        <tr>
                        <tr>
                            <th>Role:</th>
                            <td>'.ucfirst($member->role).'</td>
                        </tr>
                        <tr>
                            <th>Organization:</th>
                            <td>'.ucfirst($member->profile->organization).'</td>
                        </tr>
                        <tr>
                            <th>Position:</th>
                            <td>'.ucfirst($member->profile->position).'</td>
                        </tr>
                        <tr>
                            <th>Date Joined:</th>
                            <td>'.$member->created_at.'</td>
                        </tr>
                        <tr>
                            <th>Zone:</th>
                            <td>'.$member->profile->zone.'</td>
                        </tr>
                        <tr>
                            <th>State:</th>
                            <td>'.$member->profile->state.'</td>
                        </tr>
                        <tr>
                            <th>LGA:</th>
                            <td>'.$member->profile->lga.'</td>
                        </tr>
                        <tr>
                            <th>Ward:</th>
                            <td>'.$member->profile->ward.'</td>
                        </tr>
                        <tr>
                            <th>Voter\'s Card ID:</th>
                            <td>'.$member->profile->vid.'</td>
                        </tr>
                    </table>
                    <div class="row d-flex">';
                        $output .= '<div class="col">
                            <button class="btn btn-warning" onclick="block('.$member->id.')">Deactivate</button>
                        </div>
                        <div class="col">
                            <button class="btn btn-danger" onclick="unblock('.$member->id.')">Activate</button>
                        </div>
                    </div>
                </div>
            </div>';

            echo $output;
        }else{
            echo '<p>Invalid profile</p>';
        }
    }

    public function makeAdmin(Request $request)
    {
        $user = User::findOrFail($request->id);
        $user->role = 'admin';
        $user->save();

        $message = '<p>Hello! We are pleased to inform you that you have been made a Super Admin on our platform. You will now be able to access the Super Admin dashboard on your next login.<br>
        <br>
        <p><b>Click here to login:</b> <a href="'.$_ENV['APP_URL'].'/login">Login</a></p>';

        try{
            Mail::to($user->email)->send(new Notification($message));
            $response['status'] = 'success';
            $response['message'] = 'Successful!';
        }catch(\Exception $e){
            $response['status'] = 'success';
            $response['message'] = $e->getMessage();
        }

        echo json_encode($response);
    }

    public function directory()
    {
        $members = User::where('verified', '1')->paginate(12);
        $details = Setting::first();
        return view('admin.directory', compact('members', 'details'))->with('title', 'Members Directory');
    }

    public function newMembers()
    {
        $members = User::where('verified', '0')->get();
        $details = Setting::first();
        return view('admin.newMembers', compact('members', 'details'));
    }

    public function admins()
    {
        $admins = User::where('role', 'admin')->get();
        $details = Setting::first();
        return view('admin.admins', compact('admins', 'details'))->with('title', 'View Admins');
    }

    public function addAdmin()
    {
        $members = User::orderBy('id', 'DESC')->get();
        $details = Setting::first();
        return view('admin.addAdmin', compact('members', 'details'));
    }

}
