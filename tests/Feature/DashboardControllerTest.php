<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_view_mode_returns_inertia_response()
    {
        $room = Room::factory()->create();
        Team::factory()->create(['room_id' => $room->id]);

        $response = $this->get(route('dashboard'));

        $response->assertStatus(200)
            ->assertInertia(fn(AssertableInertia $page) =>
            $page->component('RoomOverview/RoomOverview')
                ->where('dashboardModus', false)
                ->has('rooms')
                ->has('teams')
            );
    }

    public function test_dashboard_mode_returns_inertia_response()
    {
        $response = $this->get(route('dashboard.dashboardMode'));

        $response->assertStatus(200)
            ->assertInertia(fn(AssertableInertia $page) => $page->component('RoomOverview/RoomOverview')
                ->where('dashboardModus', true)
            );
    }
}
