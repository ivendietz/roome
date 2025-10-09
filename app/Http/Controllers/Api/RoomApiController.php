<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Room;

/**
 * @authenticated
 *
 * @header X-API-KEY required API key to access the endpoints
 */
class RoomApiController extends Controller
{
    public function index()
    {
        return Room::all();
    }

    public function store(CreateRoomRequest $request)
    {
        $room = Room::create($request->validated());

        return response($room, 201);
    }

    public function show(Room $room)
    {
        return $room;
    }

    public function update(UpdateRoomRequest $request, Room $room)
    {
        $room->update($request->validated());

        return $room;
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return response()->noContent();
    }
}
