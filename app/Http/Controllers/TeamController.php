<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use App\Models\Team;
use Artisan;
use Illuminate\Console\Command;
use Inertia\Inertia;

class TeamController extends Controller
{
    public function index()
    {
        return Inertia::render('TeamAdminList', [
            'teams' => Team::with('room')->get(),
        ]);
    }

    public function store(CreateTeamRequest $request)
    {
        $request->validated();
        Team::create($request->only('name'));

        return Inertia::location(route('team.index'));
    }

    public function show(int $id): \Inertia\Response
    {
        $room = Team::findOrFail($id);

        return Inertia::render('TeamAdminEdit', ['team' => $room]);
    }

    public function update(UpdateTeamRequest $request, int $id)
    {
        $request->validated();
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

    public function reset(): void
    {
        Artisan::call('rooms:reset');
    }
}
