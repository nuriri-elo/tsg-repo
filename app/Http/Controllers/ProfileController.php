<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Setting;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profile = Profile::where('user_id', auth()->user()->id)->first();
        $details = Setting::first();
        return view('admin.profile', compact('profile', 'details'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        try {
            // Validate incoming request data
            $validatedData = $request->validate([
                'phone' => 'required|string|unique:users,phone,' . $request->user_id,
                'name' => 'required|min:3|max:50',
                'voter_card' => 'required|string',
            ]);

            // Get the user
            $user = User::findOrFail($request->user_id);
            $user->phone = $validatedData['phone'];
            $user->name = $validatedData['name'];
            $user->save();

            // Initialize image name
            $imageName = null;

            // Handle optional voter card upload
            // if ($request->hasFile('voter_card')) {
            //     $image = $request->file('voter_card');
            //     $imageName = uniqid() . '.' . $image->extension();

            //     // Store the image
            //     if (!$image->storeAs('members_ids', $imageName, 'public')) {
            //         return back()->with('error', 'Image upload failed. Please try again.');
            //     }
            // }

            // Get or create the profile
            $profile = Profile::firstOrNew(['user_id' => $user->id]);

            $profile->state = $request->state;
            $profile->lga = $request->lga;
            $profile->ward = $request->ward;
            $profile->zone = $request->zone;

            $profile->vid = $request->voter_card;
            $profile->position = $request->position;

            // $profile->organization = $request->orgName;
            // $profile->headquarter = $request->orgHeadquarter;
            // $profile->org_address = $request->orgAddress;

            $profile->save();

            return back()->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Profile update failed! Error: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
