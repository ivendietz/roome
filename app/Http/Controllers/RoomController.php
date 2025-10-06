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
        return Inertia::render('RoomAdminList', [
            'rooms' => Room::all(),
        ]);
    }

    public function store(Request $request)
    {
        $room = Room::create($request->only('name'));
        return redirect()->route('room.index');
    }

    public function show(int $id): \Inertia\Response
    {
        $room = Room::findOrFail($id);
        return Inertia::render('RoomAdminEdit', ['room' => $room]);
    }

    public function update(Request $request, int $id)
    {
        $room = Room::findOrFail($id);
        $room->update($request->all());
        return Inertia::render('RoomAdminEdit', [
            'room' => $room->fresh(),
        ]);
    }

    public function destroy(int $id)
    {
        $room = Room::findOrFail($id);
        $room->delete();
        return Inertia::location(route('room.index'));
    }
}
