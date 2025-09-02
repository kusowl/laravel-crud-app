<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
            'profile_image' => 'required',
        ]);

        if ($request->hasFile('profile_image')) {
            $validatedData['profile_image'] = User::uploadImage($request->file('profile_image'));
        }

        User::create($validatedData);

        // log in the user
        Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
        ]);

        return to_route('record.index');
    }

    public function login() {}
}
