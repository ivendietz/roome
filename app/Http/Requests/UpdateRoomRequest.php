<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:rooms,name,' . $this->route('id'),
            'max_capacity' => 'integer|min:1',
            'is_active' => 'boolean',
            'can_set_custom_place' => 'boolean',
        ];
    }
}
