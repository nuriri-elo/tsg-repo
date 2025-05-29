<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Team;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authProfile = auth()->user()->profile;
        $teams = User::whereHas('profile', function ($query) use ($authProfile) {
            $query->where('organization', $authProfile->organization)
                ->where('headquarter', $authProfile->headquarter);
        })->get();
        return view('admin.team', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            // Validate the incoming request data
            $validatedData = $request->validate([
                'email' => 'required|email|unique:users,email',
                'tel' => 'required|string|unique:users,phone',
                'name' => 'required|min:3|max:50',
                'voter_card' => 'required|string|min:19|max:19',
            ]);

            $password = ucfirst(strtoupper(uniqid()));

            $user = new User();
            $user->email = $validatedData['email'];
            $user->phone = $validatedData['tel'];
            $user->password = Hash::make($password);
            $user->name = $validatedData['name'];

            $user->role = 'member';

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
            $profile->lga = $request->lga;
            $profile->ward = $request->ward;
            $profile->vid = $request->voter_card;
            $profile->zone = $request->zone;

            $profile->organization = $request->orgName;
            $profile->headquarter = $request->orgHeadquarter;
            $profile->org_address = $request->orgAddress;
            $profile->position = $request->position;

            $profile->save();

            return back()->with('success', 'Registration successful!');
        } catch(Exception $e) {
            return back()->with('error', 'Registration failed! Error: '.$e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $profile = Profile::where('user_id', $request->team_id)->first();
        return view('admin.editTeam', compact('profile'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $team = Team::where('id', $request->id);
        try{

        } catch(Exception $e) {

        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        //
    }
}
