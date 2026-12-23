<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['name' => 'required|string|max:100', 'email' => 'required|email|max:190|unique:users', 'password' => 'required|string|min:8|max:72|confirmed', 'currency' => 'sometimes|in:IDR,USD,MYR,SGD', 'default_cycle_type' => 'sometimes|in:weekly,monthly'];
    }
}
