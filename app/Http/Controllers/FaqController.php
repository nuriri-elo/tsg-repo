<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faqs = Faq::latest()->get();
        return view('admin.faq', compact('faqs'));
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
        $validatedData = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:255',
        ]);
        $faq = new Faq();
        $faq->question = $request->question;
        $faq->answer = $request->answer;

        if($faq->save())
        {
            return back()->with('success', 'Faq added successfully!');
        }
        return back()->with('error', 'Faq failed to add!');
    }

    public function getFaq(Request $request)
    {
        $id = $request->id;
        $data = Faq::find($id);
        return response()->json(['status'=>'success', 'data'=>$data]);
    }
    /**
     * Display the specified resource.
     */
    public function show(Faq $faq)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Faq $faq)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:255',
        ]);
        $faq = Faq::find($request->id);
        $faq->question = $request->question;
        $faq->answer = $request->answer;

        if($faq->save())
        {
            return back()->with('success', 'Faq updated successfully!');
        }
        return back()->with('error', 'Faq failed to update!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Faq $faq)
    {
        if(!$faq){
            return back()->with('error', 'Faq not found!');
        }
        if ($faq->delete()) {
            return back()->with('success', 'Faq deleted');
        }

        return back()->with('error', 'The server is unable to handle your request at the moment!');
    }
}
