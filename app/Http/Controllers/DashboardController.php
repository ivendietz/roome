<?php

namespace App\Http\Controllers;

use App\Http\Requests\TeamRoomUpdateRequest;
use App\Models\Room;
use App\Models\Team;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function viewMode()
    {
        return $this->generateOverviewResponse(false);
    }

    public function dashboardMode()
    {
        return $this->generateOverviewResponse(true);
    }

    public function update(TeamRoomUpdateRequest $request)
    {
        $teamId = $request->validated('team_id');
        $team = Team::findOrFail($teamId);
        $team->update($request->validated());
        return Inertia::location(route('dashboard'));
    }

    private function generateOverviewResponse(bool $isDashboardMode)
    {
        $rooms = Room::with('teams')->get();
        $teams = Team::all();

        return Inertia::render('RoomOverview', [
            'dashboardModus' => $isDashboardMode,
            'rooms' => $rooms,
            'teams' => $teams
        ]);
    }
}
