<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class SavedPostController extends Controller
{
    public function toggle(Post $post)
    {
        auth()->user()->savedPosts()->toggle($post->id);
        return back()->with('success', 'Saved status updated.');
    }

    public function index()
    {
        $posts = auth()->user()->savedPosts()->with(['category', 'creator'])->orderBy('saved_posts.created_at', 'desc')->paginate(6);
        return view('posts.saved', ['posts' => $posts]);
    }
}
