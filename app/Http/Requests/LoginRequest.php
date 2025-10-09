<?php

namespace App\Http\Requests;

use App\Rules\IsMasterPassword;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'password' => ['required',  'string', 'max:255', new IsMasterPassword()],
        ];
    }
}
