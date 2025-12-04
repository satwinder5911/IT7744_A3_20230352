<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    //
    public function edit()
    {
        // Retrieve the currently authenticated user
        $authenticatedUser = Auth::user();

        // Return the edit profile view, passing the user data
        return view('auth.edit-profile', compact('authenticatedUser'));
    }

    public function update(Request $request)
    {
        $authenticatedUser = Auth::user();

        $validatedData = $request->validate([
            'username' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $authenticatedUser->id,
            'password' => 'nullable|min:3|confirmed',
            'avatar' => 'nullable|image|mimes:png,jpg,webp,svg|max:2048',
        ]);

        $authenticatedUser->username = $validatedData['username'];
        $authenticatedUser->email = $validatedData['email'];

        $this->updateUserPassword($authenticatedUser, $validatedData);

        $authenticatedUser->avatar = $this->handleAvatarUpload($request, $authenticatedUser);

        $authenticatedUser->save();

        return back()->with('success', 'Profile updated successfully!');
    }

    private function handleAvatarUpload(Request $request, \App\Models\User $user)
    {
        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            return $request->file('avatar')->store('avatars', 'public');
        }
        return $user->avatar; // Return existing avatar if no new one is uploaded
    }

    private function updateUserPassword(\App\Models\User $user, array $validatedData)
    {
        if (isset($validatedData['password']) && $validatedData['password']) {
            $user->password = Hash::make($validatedData['password']);
        }
    }
}
