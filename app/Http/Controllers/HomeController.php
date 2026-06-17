<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    /**
     * Display the public homepage with published posts.
     */
    public function index(Request $request)
    {
        $query = Post::where('status', 'published')->with(['category', 'creator'])->withCount('comments');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $categorySlug = $request->category;
            $query->whereHas('category', function($q) use ($categorySlug) {
                $q->where('categories.cate_name', $categorySlug)->orWhere('categories.id', $categorySlug);
            });
        }

        if ($request->filled('tag')) {
            $tagParam = $request->tag;
            $query->whereHas('tags', function($q) use ($tagParam) {
                $q->where('tags.tag_name', $tagParam)->orWhere('tags.id', $tagParam);
            });
        }

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('content', 'like', '%' . $searchTerm . '%');
            });
        }

        $posts = $query->orderBy('is_featured', 'desc')->orderBy('created_at', 'desc')->paginate(5);

        $recentPosts = Post::where('status', 'published')->orderBy('created_at', 'desc')->take(5)->get();
        $categories = Category::all();

        return view('welcome', compact('posts', 'recentPosts', 'categories'));
    }

    /**
     * Display a single published post based on slug.
     */
    public function show($slug)
    {
        $post = Post::with(['category', 'creator'])
            ->where('status', 'published')
            ->where('slug', $slug)
            ->firstOrFail();

        // Increment the view counter
        $post->increment('view_count');

        return view('posts.show', compact('post'));
    }
}
