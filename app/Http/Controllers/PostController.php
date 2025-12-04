<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
// use Illuminate\Routing\Controllers\HasMiddleware;
//use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $paginationLimit = 6;
        $retrievedPosts = Post::latest()->paginate($paginationLimit);
        return view('posts.index', ['posts' => $retrievedPosts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => ['required', 'max:255'],
            'body' => ['required'],
            'image' => ['nullable', 'file', 'max:5000', 'mimes:png,jpg,webp']
        ]);

        $imagePath = $this->handleImageUpload($request);

        Auth::user()->posts()->create([
            'title' => $validatedData['title'],
            'body' => $validatedData['body'],
            'image' => $imagePath
        ]);

        return back()->with('success', "Your post was created");
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
        return view('posts.show', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
        Gate::authorize('modify', $post);

        return view('posts.edit', ['post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        Gate::authorize('modify', $post);

        $validatedData = $request->validate([
            'title' => ['required', 'max:255'],
            'body' => ['required'],
            'image' => ['nullable', 'file', 'max:5000', 'mimes:png,jpg,webp']
        ]);

        $imagePath = $this->updatePostImage($request, $post);

        $post->update([
            'title' => $validatedData['title'],
            'body' => $validatedData['body'],
            'image' => $imagePath
        ]);

        return redirect()->route('dashboard')->with('success', "Your post was updated");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        Gate::authorize('modify', $post);

        $this->deletePostImage($post);

        $post->delete();

        return back()->with('delete', 'Your post was Deleted!!');
    }

    private function handleImageUpload(Request $request)
    {
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = Storage::disk('public')->put('post_images', $request->image);
        }
        return $imagePath;
    }

    private function updatePostImage(Request $request, Post $post)
    {
        $imagePath = $post->image; // Start with existing image path

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            // Store new image
            $imagePath = Storage::disk('public')->put('post_images', $request->image);
        }
        return $imagePath;
    }

    private function deletePostImage(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
    }
}
