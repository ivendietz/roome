<?php

namespace App\Rules;

use App\Models\Room;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class IsRoomFull implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $room = Room::find($value);
        if (! $room) {
            return;
        }
        $maxCapacity = $room->max_capacity;
        $currentTeamsCount = $room->teams()->count();

        if ($currentTeamsCount >= $maxCapacity) {
            $fail('Der Raum "'.$room->name.'" hat seine maximale Kapazität von '.$maxCapacity.' Teams erreicht. Bitte wählen Sie einen anderen Raum.');
        }

    }
}
