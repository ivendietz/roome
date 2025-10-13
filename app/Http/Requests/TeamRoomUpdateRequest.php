<?php

namespace App\Http\Requests;

use App\Models\Room;
use App\Rules\IsRoomFull;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeamRoomUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $roomId = $this->input('room_id');

        return [
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'room_id' => ['nullable', 'integer', 'exists:rooms,id', new IsRoomFull],
            'place' => ['nullable', 'string', 'max:255', Rule::requiredIf(function () use ($roomId) {
                if ($roomId) {
                    $room = Room::find($roomId);

                    return $room && $room->can_set_custom_place;
                }

                return false;
            }), ],
        ];
    }
}
