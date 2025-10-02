<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Room::all());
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
        $room = Room::create($request->only('name'));
        return response()->json($room, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $room = Room::findOrFail($id);
        return response()->json($room);
    }

    public function editName(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        $newName = $request->query('name');
        if ($newName) {
            $room->name = $newName;
            $room->save();
            return response()->json(['success' => true, 'room' => $room]);
        }
        return response()->json(['success' => false, 'message' => 'No name provided'], 400);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room $room)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $room = Room::findOrFail($id);
        $room->update($request->only('name'));
        return Inertia::render('GroupAdminEdit', ['room' =>  $room]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $room = Room::findOrFail($id);
        $room->delete();
        return response()->json(['success' => true]);
    }
}
