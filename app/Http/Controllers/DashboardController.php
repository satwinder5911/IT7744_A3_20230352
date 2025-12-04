<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Define the pagination limit for user posts
        $paginationLimit = 6;

        // Retrieve the authenticated user's latest posts with pagination
        $userPosts = Auth::user()->posts()->latest()->paginate($paginationLimit);

        // Return the dashboard view with the user's posts
        return view('users.dashboard', ['posts' => $userPosts]);
    }

    public function userPosts(User $user)
    {
        // Define the pagination limit for the specific user's posts
        $paginationLimit = 6;

        // Retrieve the specified user's latest posts with pagination
        $retrievedUserPosts = $user->posts()->latest()->paginate($paginationLimit);

        // Return the view for displaying a user's posts
        return view('users.posts', [
            'posts' => $retrievedUserPosts,
            'user' => $user
        ]);
    }
}
