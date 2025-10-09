<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Room;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Response;
use LaravelIdea\Helper\App\Models\_IH_Room_C;

/**
 * @authenticated
 *
 * @header X-API-KEY required API key to access the endpoints
 */
class RoomApiController extends Controller
{
    public function index(): Collection
    {
        return Room::all();
    }

    public function store(CreateRoomRequest $request): Response
    {
        $room = Room::create($request->validated());

        return response($room, 201);
    }

    public function show(Room $room): Room
    {
        return $room;
    }

    public function update(UpdateRoomRequest $request, Room $room): Room
    {
        $room->update($request->validated());

        return $room;
    }

    public function destroy(Room $room): \Illuminate\Http\Response
    {
        $room->delete();

        return response()->noContent();
    }
}
