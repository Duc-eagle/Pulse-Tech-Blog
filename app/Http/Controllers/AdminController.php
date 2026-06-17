<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use App\Models\Comment;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'posts' => Post::count(),
            'views' => Post::sum('view_count') ?? 0,
            'users' => User::count(),
            'comments' => Comment::count(),
        ];

        $recentPosts = Post::with(['creator', 'category'])->orderBy('created_at', 'desc')->take(5)->get();
        $topViewed = Post::orderBy('view_count', 'desc')->take(5)->get();
        $topCommented = Post::withCount('comments')->orderBy('comments_count', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentPosts', 'topViewed', 'topCommented'));
    }
}
