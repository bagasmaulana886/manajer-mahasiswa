<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['name' => 'required|string|max:100', 'email' => ['required', 'email', 'max:190', Rule::unique('users')->ignore($this->user())], 'currency' => 'required|in:IDR,USD,MYR,SGD', 'default_cycle_type' => 'required|in:weekly,monthly', 'password' => 'nullable|string|min:8|max:72|confirmed', 'current_password' => 'required_with:password|nullable|current_password'];
    }
}
