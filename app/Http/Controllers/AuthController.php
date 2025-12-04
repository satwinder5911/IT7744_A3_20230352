<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'username' => ['required', 'max:255'],
            'email' => ['required', 'max:255', 'email', 'unique:users'],
            'password' => ['required', 'min:3', 'confirmed'],
        ]);

        // Create a new user with the validated data
        $newUser = User::create($validatedData);

        // Log in the newly created user
        Auth::login($newUser);

        // Redirect the user to the dashboard after successful registration
        return redirect()->route('dashboard');
    }


    public function login(Request $request)
    {
        // Validate the incoming login credentials
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt to authenticate the user
        if (Auth::attempt($credentials, $request->remember)) {
            // Regenerate the session to prevent session fixation attacks
            $request->session()->regenerate();

            // Redirect the user to their intended destination or the dashboard
            return redirect()->intended('dashboard');
        } else {
            // If authentication fails, redirect back with an error message
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email'); // Only flash the email input
        }
    }

    public function logout(Request $request)
    {
        // Log out the currently authenticated user
        Auth::logout();

        // Invalidate the user's session
        $request->session()->invalidate();

        // Regenerate the CSRF token to prevent token reuse
        $request->session()->regenerateToken();

        // Redirect the user to the home page after logout
        return redirect('/');
    }
}
