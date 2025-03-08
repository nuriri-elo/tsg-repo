<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\Image;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ImageController extends Controller
{

    public function index()
    {
        $images = Image::paginate(12);
        $details = Setting::first();
        return view('admin.images', compact('images', 'details'))->with('title', 'Upload Images');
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
        try {
            $validatedData = $request->validate([
                'pic' => 'required|image|max:2048',
                'title' => 'required|string',
                'description' => 'nullable|string',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errors = $e->validator->getMessageBag();
            $errorMessages = '';

            foreach ($errors->all() as $error) {
                $errorMessages .= $error . '.';
            }

            return back()->with('error', 'Validation failed:<br>' . $errorMessages);
        }

        $image = $request->file('pic');
        $extension = $image->extension();
        $imageName = Str::slug($validatedData['title']) . '.' . $extension;

        // Check if the image already exists
        if (Storage::disk('public')->exists('images/' . $imageName) || Image::where('link', $imageName)->exists()) {
            return redirect()->back()->with('error', 'Image already exists!');
        }

        // Store the image in the public disk and save the record
        if ($image->storeAs('images', $imageName, 'public')) {
            $newImage = new Image();
            $newImage->title = $validatedData['title'];
            $newImage->description = $validatedData['description'];
            $newImage->link = $imageName;

            if ($newImage->save()) {
                return redirect()->back()->with('success', 'Image uploaded successfully!');
            } else {
                Storage::disk('public')->delete('images/' . $imageName); // Delete the uploaded image if saving failed
                return redirect()->back()->with('error', 'Failed to save image.');
            }
        } else {
            return redirect()->back()->with('error', 'Failed to upload image.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Image $image)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Image $image)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Image $image)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $file = $request->file;

        // Find the image record in the database
        $loc = Image::where('link', $file)->first();

        if (!$loc) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Image not found in the database!',
            ]);
        }

        // Delete the database record
        $deleted = $loc->delete();

        if ($deleted) {
            // Attempt to delete the file from storage
            $filePath = "images/$file";
            if (Storage::exists($filePath)) {
                Storage::delete($filePath);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Image deleted successfully!',
            ]);
        } else {
            return response()->json([
                'status' => 'failed',
                'message' => 'Image record deletion failed!',
            ]);
        }
    }

}
