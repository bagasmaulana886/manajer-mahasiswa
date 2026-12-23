<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(RegisterRequest $r)
    {
        return $this->issue(User::create($r->validated())->refresh(), 201);
    }

    public function login(LoginRequest $r)
    {
        $user = User::where('email', $r->email)->first();
        if (! $user || ! Hash::check($r->password, $user->password)) {
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi tidak sesuai.']);
        }

        return $this->issue($user, 200);
    }

    private function issue(User $user, $code)
    {
        return response()->json(['user' => $user, 'token' => $user->createToken('api', ['*'], now()->addDays(30))->plainTextToken], $code);
    }

    public function me(Request $r)
    {
        return $r->user();
    }

    public function logout(Request $r)
    {
        $r->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
