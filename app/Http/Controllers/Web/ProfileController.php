<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile');
    }

    public function update(ProfileRequest $r)
    {
        $data = $r->safe()->except('current_password');
        if (! $r->filled('password')) {
            unset($data['password']);
        } else {
            $r->user()->tokens()->delete();
        }
        $r->user()->update($data);

        return back()->with('message', 'Profil diperbarui.');
    }
}
