<?php

namespace App\Http\Controllers;

use App\Mail\Notification;
use App\Models\Profile;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function register(){
        $info = Setting::first();
        $orgs = Profile::whereNotNull('organization')
        ->distinct('organization')
        ->get();
        return view('auth.register', compact('info', 'orgs'));
    }

    public function handleRegistration(Request $request)
    {
        try{
            // Validate the incoming request data
            $validatedData = $request->validate([
                'email' => 'required|email|unique:users,email',
                'tel' => 'required|string|unique:users,phone',
                'password' => 'nullable|min:8|confirmed',
                'name' => 'required|min:3|max:50',
                'voter_card' => 'required|string',
            ]);

            $user = new User();
            $user->email = $validatedData['email'];
            $user->phone = $validatedData['tel'];
            $user->password = Hash::make($validatedData['password']);
            $user->name = $validatedData['name'];
            if($request->reg_type == 'leader')
            {
                $user->role = 'leader';
            }else{
                $user->role = 'member';
            }
            $user->isBlocked = true;

            // Upload voter's card
            // $image = $request->file('voter_card');
            // $imageName = uniqid() . '.' . $image->extension();

            // Store the image in public storage
            // if (!$image->storeAs('members_ids', $imageName, 'public')) {
            //     return back()->with('error', 'Image upload failed. Please try again.');
            // }

            if (!$user->save()) {
                return back()->with('error', 'Registration failed. Please try again.');
            }

            // Create profile after user is saved
            $profile = new Profile();
            $profile->user_id = $user->id;
            $profile->state = $request->state;
            // $profile->state_origin = $request->state_origin;
            $profile->lga = $request->lga;
            $profile->ward = $request->ward;
            $profile->vid = $request->voter_card;
            $profile->zone = $request->zone;
            $profile->position = $request->position;

            if($request->reg_type == 'leader')
            {
                $profile->organization = $request->orgName;
                $profile->headquarter = $request->orgHeadquarter;
                $profile->org_address = $request->orgAddress;
            }else{
                $profile->organization = $request->organization;
            }

            $profile->save();

            return back()->with('success', 'Registration successful!');
        }catch(Exception $e){
            return back()->with('error', 'Registration failed! Error: '.$e->getMessage());
        }
    }

    public function addAdmin(Request $request)
    {
        try{
            $validatedData = $request->validate([
                'email' => 'required|email|unique:users,email',
                'phone' => 'required|string|unique:users,phone',
                'name' => 'required|min:3|max:50',
            ]);
            $password = ucfirst(uniqid());
            $user = new User();
            $user->email = $validatedData['email'];
            $user->phone = $validatedData['phone'];
            $user->password = Hash::make($password);
            $user->name = $validatedData['name'];

            $user->role = 'admin';

            $user->save();
            $msg = '<p>Dear, '.$user->name.'</p>';
            $msg .= '<p>You have been made an <b>Admin</b> on TSG Website. On your next login, you will be accessing the Admin Dashboard Page.</p>';

            $msg .= '<p>Your login details are:</p>';
            $msg .= '<p>Email: '.$user->email.'</p>';
            $msg .= '<p>Password: '.$password.'</p>';

            $msg .= '<p>Regards,<br>TSG Team</p>';
            Mail::to($user->email)->send(new Notification($msg));
            return redirect()->back()->with('success', 'An invitation mail has been sent to the user.');
        }catch(Exception $e){
            return redirect()->back()->with('error', 'An unexpected error occured. Try again. '.$e->getMessage());
        }
    }

    public function login(){
        $info = Setting::first();
        return view('auth.login', compact('info'));
    }

    public function handleLogin(Request $request)
    {
        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if(!$request->email){
            return back()->with('error', 'You must provide your email address to continue...');
        }

        if(!$request->password){
            return back()->with('error', 'You must provide your password to continue...');
        }

        $user = User::where('email', $credentials['email'])->first();

        if($user){

            if($user->status == '1'){
                return back()->with('error', 'Your account has been suspended. Kindly contact support.');
            }

            if($user->isBlocked == true){
                return back()->with('error', 'Your account has not been verified. Kindly check your inbox or spam folder for the verification mail that was sent to you.');
            }

            if(Auth::attempt($credentials)){
                $request->session()->regenerate();
                return redirect()->intended('/dashboard');
            }

            return back()->with('error', 'Either the email or password is not correct. Try again...');
        }

        return back()->with('error', 'Account not found!');
    }

    public function forgotPassword(){
        return view('auth.forgot-pw');
    }

    public function logout(Request $request)
    {
        $user = User::find(Auth::user()->id);
        // $user->last_login = date('Y-m-d H:i:s');
        $user->save();

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');

    }

}
