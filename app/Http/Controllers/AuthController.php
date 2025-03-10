<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(){
        $info = Setting::first();
        return view('auth.register', compact('info'));
    }

    public function handleRegistration(Request $request)
    {

        if(User::where('email', $request->email)->first()){
            return back()->with('error', 'Account already exists!');
        }
        // Validate the incoming request data
        $validatedData = $request->validate([
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|email|unique:users,phone',
            'password' => 'required|min:8',
            'name' => 'required|min:3|max:50',
            'role' => 'required|min:3|max:25'
        ]);

        if($request->password != $request->confirmPassword){
            return back()->with('error', 'The password you provided does not match!');
        }

        $user = new User();

        $user->email = $validatedData['email'];
        $user->phone = $validatedData['phone'];
        $user->password = Hash::make($validatedData['password']);
        $user->name = $validatedData['name'];

        $account_type = $request->account_type;
        $user->role = $account_type;

        if ($user->save()) {
            return back()->with('success', 'Registration successful!');
        } else {
            return back()->with('error', 'Registration failed. Please try again.');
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

        // $validator = Validator::make($request->all(), [
        //     'g-recaptcha-response' => 'required|captcha',
        // ]);

        // if ($validator->fails()) {
        //     return back()->with('error', 'You need to prove that you are a human!');
        // }

        $user = User::where('email', $credentials['email'])->first();

        if($user){

            if($user->status == '1'){
                return back()->with('error', 'Your account has been suspended. Kindly contact support.');
            }

            if($user->verified == '0'){
                return back()->with('error', 'Your account has not been verified. Kindly check your inbox or spam folder for the verification mail that was sent to you.');
            }

            if(Auth::attempt($credentials)){
                $request->session()->regenerate();
                if($user->role == 'admin'){
                    return redirect()->intended('admin');
                }else{
                    return redirect()->intended('/dashboard');
                }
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
