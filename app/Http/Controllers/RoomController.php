<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Room;
use Inertia\Inertia;

class RoomController extends Controller
{
    public function index()
    {
        return Inertia::render('RoomAdminList', [
            'rooms' => Room::all(),
        ]);
    }

    public function store(CreateRoomRequest $request)
    {
        $request->validated();
        Room::create($request->all());

        return Inertia::location(route('room.index'));
    }

    public function show(int $id): \Inertia\Response
    {
        $room = Room::findOrFail($id);

        return Inertia::render('RoomAdminEdit', ['room' => $room]);
    }

    public function update(UpdateRoomRequest $request, int $id)
    {
        $request->validated();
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
