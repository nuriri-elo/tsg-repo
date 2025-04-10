<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::all();
        return view('admin.event', compact('events'));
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
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'start' => 'required|date',
            'end' => 'required|date',
            'status' => 'boolean',
        ]);

        $event = new Event();
        $event->name = ucfirst($validatedData['name']);
        $event->start = $validatedData['start'];
        $event->end = $validatedData['end'];
        $event->description = $validatedData['description'];
        $event->status = $validatedData['status'];

        if ($event->save()) {
            return back()->with('success', 'Event added');
        }

        return back()->with('error', 'The server is unable to handle your request at the moment!');
    }

    public function getEvent(Request $request)
    {
        $id = $request->id;
        $data = Event::find($id);
        return response()->json(['status'=>'success', 'data'=>$data]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'start' => 'required|date',
            'end' => 'required|date',
            'status' => 'boolean',
        ]);

        $event = Event::find($request->id);
        $event->name = ucfirst($validatedData['name']);
        $event->start = $validatedData['start'];
        $event->end = $validatedData['end'];
        $event->description = $validatedData['description'];
        $event->status = $validatedData['status'];

        if ($event->save()) {
            return back()->with('success', 'Event updated');
        }

        return back()->with('error', 'The server is unable to handle your request at the moment!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $event = Event::find($request->id);
        $event->delete();
        return back()->with('success', 'Event deleted');
    }
}
