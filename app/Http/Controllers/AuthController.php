<?php

namespace App\Http\Controllers;

use App\Mail\Notification;
use App\Mail\OtpMail;
use App\Models\Profile;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function register(){
        $info = Setting::first();
        $orgs = Profile::whereNotNull('organization')
        ->select('organization')
        ->distinct()
        ->get();
        return view('auth.register', compact('info', 'orgs'));
    }

    public function handleRegistration(Request $request)
    {
        try{
            if(!$request->has('g-recaptcha-response')) {
                return back()->withErrors('error', 'reCAPTCHA verification is required.');
            }
            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]);

            $body = $response->json();

            if (!$body['success']) {
                return back()->withErrors('error', 'reCAPTCHA verification failed. Please try again.');
            }

            $user = new User();

            if($request->reg_type == 'leader')
            {
                $validatedData = $request->validate([
                    'email' => 'required|email|unique:users,email',
                    'tel' => 'required|string|unique:users,phone',
                    'password' => 'nullable|min:8|confirmed',
                    'name' => 'required|min:3|max:50',
                    'voter_card' => 'required|string|min:19|max:21',
                    'g-recaptcha-response' => 'required',
                ]);

                $user->role = 'leader';
            }else{
                $validatedData = $request->validate([
                    'email' => 'required|email|unique:users,email',
                    'tel' => 'required|string|unique:users,phone',
                    'name' => 'required|min:3|max:50',
                    'voter_card' => 'required|string|min:19|max:21',
                    'g-recaptcha-response' => 'required',
                ]);
                $user->role = 'member';
            }

            if($request->reg_type == 'leader')
            {
                if(!Profile::where('organization', trim($request->orgName))->exists()){

                }else{
                    return back()->with('error', 'Registration failed. Organization leader already exists!');
                }
            }

            $user->email = $validatedData['email'];
            $user->phone = $validatedData['tel'];
            if($request->reg_type == 'leader')
            {
                $user->password = Hash::make($validatedData['password']);
            }else{
                $user->password = Hash::make(ucfirst(uniqid()));
            }
            $user->name = $validatedData['name'];

            $user->isBlocked = true;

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
                $profile->organization = trim($request->orgName);
                $profile->headquarter = $request->orgHeadquarter;
                $profile->org_address = $request->orgAddress;
            }else{
                $profile->organization = trim($request->organization);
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
        return view('auth.passwords.email');
    }

    public function handleForgotPassword(Request $request)
    {
        $email = $request->email;
        $user = User::where('email', $email)->first();

        if ($user) {
            $token = mt_rand(100000, 999999);
            $date = now();
            $sql = ("SELECT email FROM password_reset_tokens WHERE email = ?");
            if(DB::select($sql, [$email])){
                $sql = "DELETE FROM password_reset_tokens WHERE email = ?";
                DB::delete($sql, [$email]);
            }

            try {
                $create = DB::insert(
                    "INSERT INTO password_reset_tokens (email, token, created_at) VALUES (?, ?, ?)",
                    [$email, $token, $date]
                );

                if ($create) {
                    Mail::to($user->email)->send(new OtpMail($user, $token));
                    return redirect('/secure-otp')->with('success', 'If the email exists on our system, an OTP has been sent to it. Kindly check your SPAM if not found in the inbox.');
                }
            } catch (Exception $e) {
                return back()->with('error', 'Error sending email. Please try again later.');
            }
        }

        return redirect('/secure-otp')->with('success', 'If the email exists on our system, an OTP has been sent to it. Kindly check your SPAM if not found in the inbox.');
    }

    public function validateOtp(Request $request)
    {
        return view('auth.passwords.reset');
    }

    public function handleValidateOtp(Request $request)
    {
        $otp = $request->otp;
        $sql = "SELECT email FROM password_reset_tokens WHERE token = ?";
        $check = DB::select($sql, [$otp]);

        if ($check) {
            foreach ($check as $rec) {
                $email = $rec->email;
            }

            return view('auth.passwords.confirm', compact('email', 'otp'));
        }

        return back()->with('error', 'The OTP provided has either expired or does not exist.');
    }

    public function newPassword(Request $request)
    {
        return view('auth.passwords.confirm');
    }

    public function handleNewPassword(Request $request)
    {
        $email = $request->email;

        $user = User::where('email', $email)->first();

        if($request->password != $request->cpassword){
            return back()->with('error', 'The password entered does not match!');
        }

        if(strlen($request->password) < 8){
            return back()->with('error', 'New password should not be less than 8 characters long!');
        }

        $token = $request->otp;

        if(DB::select("SELECT email FROM password_reset_tokens WHERE token = ?", [$token])){
            if($user->update(['password' => Hash::make($request->password)])){
                DB::delete("DELETE FROM password_reset_tokens WHERE email = ?", [$email]);
                return redirect('/login')->with('success', 'Password changed successfully. You can login now with your new password');
            }
        }

        return back()->with('error', 'Either the OTP has expired or does not exist!');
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
