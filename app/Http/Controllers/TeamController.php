<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TeamController extends Controller
{
    public function index()
    {
        return Inertia::render('TeamAdminList', [
            'teams' => Team::with('room')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Team::create($request->only('name'));

        return Inertia::location(route('team.index'));
    }

    public function show(int $id): \Inertia\Response
    {
        $room = Team::findOrFail($id);

        return Inertia::render('TeamAdminEdit', ['team' => $room]);
    }

    public function update(Request $request, int $id)
    {
        $room = Team::findOrFail($id);
        $room->update($request->only('name'));

        return Inertia::render('TeamAdminEdit', [
            'team' => $room->fresh(),
        ]);
    }

    public function destroy(int $id)
    {
        $room = Team::findOrFail($id);
        $room->delete();

        return Inertia::location(route('team.index'));
    }
}
