<?php

namespace App\Http\Requests;

use App\Models\Peserta;
use App\Support\IdMessages;
use Illuminate\Foundation\Http\FormRequest;

class RegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return Peserta::dataRules() + [
            'username' => ['required', 'alpha_dash:ascii', 'min:4', 'max:30', 'unique:users,username'],
            'password' => ['required', 'confirmed', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
        ];
    }

    public function messages(): array
    {
        return IdMessages::messages();
    }

    public function attributes(): array
    {
        return IdMessages::attributes();
    }
}