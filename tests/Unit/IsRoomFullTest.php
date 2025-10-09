<?php

namespace Tests\Unit;

use App\Models\Room;
use App\Models\Team;
use App\Rules\IsRoomFull;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IsRoomFullTest extends TestCase
{

    public function test_passes_when_room_not_full()
    {
        $room = Room::factory()->create(['max_capacity' => 5]);
        Team::factory()->count(2)->create(['room_id' => $room->id]);

        $rule = new IsRoomFull();

        $errorMessage = null;
        $rule->validate('room_id', $room->id, function ($message) use (&$errorMessage) {
            $errorMessage = $message;
        });

        $this->assertNull($errorMessage);
    }

    public function test_fails_when_room_full()
    {
        $room = Room::factory()->create(['max_capacity' => 3]);
        Team::factory()->count(3)->create(['room_id' => $room->id]);

        $rule = new IsRoomFull();

        $errorMessage = null;
        $rule->validate('room_id', $room->id, function ($message) use (&$errorMessage) {
            $errorMessage = $message;
        });

        $this->assertNotNull($errorMessage);
        $this->assertStringContainsString(
            'hat seine maximale Kapazität von 3 Teams erreicht',
            $errorMessage
        );
    }

    public function test_passes_when_room_not_found()
    {
        $rule = new IsRoomFull();

        $errorMessage = null;
        $rule->validate('room_id', 9999, function ($message) use (&$errorMessage) {
            $errorMessage = $message;
        });

        $this->assertNull($errorMessage);
    }
}
