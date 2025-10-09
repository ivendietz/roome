<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use App\Models\Team;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * @authenticated
 *
 * @header X-API-KEY required API key to access the endpoints
 */
class TeamApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Team::with('room')->get());
    }

    public function store(CreateTeamRequest $request): JsonResponse
    {
        $team = Team::create($request->validated());

        return response()->json($team, 201);
    }

    public function show(int $id): JsonResponse
    {
        $team = Team::findOrFail($id);

        return response()->json($team);
    }

    public function update(UpdateTeamRequest $request, int $id): JsonResponse
    {
        $team = Team::findOrFail($id);
        $team->update($request->validated());

        return response()->json($team->fresh());
    }

    public function destroy(int $id): Response
    {
        $team = Team::findOrFail($id);
        $team->delete();

        return response()->noContent();
    }
}
