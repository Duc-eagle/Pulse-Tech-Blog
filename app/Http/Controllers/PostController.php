<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;

=======
use App\Models\Category;
use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\User;
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
use Illuminate\Support\Facades\Redirect;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
<<<<<<< HEAD
        $query = Post::orderBy('created_at', 'desc');
        
        if (auth()->user()->role === 'author') {
            $query->where('created_by', auth()->id());
        }
        
        $posts = $query->paginate(10);
        return view('posts.index', ['posts' => $posts]);
=======
        $posts = Post::all();

        return view('posts.index', [
            'posts' => $posts
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
<<<<<<< HEAD
        $categories = \App\Models\Category::all();
        $users = \App\Models\User::all();
        $tags = \App\Models\Tag::all();
        return view('posts.create', ['categories' => $categories, 'users' => $users, 'tags' => $tags]);
=======
        $users = User::all();
        $categories = Category::all();

        return view('posts.create' , [
            'users' => $users,
            'categories' => $categories
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
<<<<<<< HEAD
        $data = $request->except(['tags', 'thumbnail']);
        $data['slug'] = \Illuminate\Support\Str::slug($data['title']);
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();
        $data['is_featured'] = $request->boolean('is_featured');
        
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $data['thumbnail'] = $path;
        }
        
        $post = Post::create($data);
        $post->tags()->sync($request->input('tags', []));
        return Redirect::route('admin.posts.index')->with('success', 'Post published successfully.');
=======
        Post::create($request->all());

        return Redirect::route('posts.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
<<<<<<< HEAD
        return view('posts.show', ['post' => $post]);
=======
        //
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
<<<<<<< HEAD
        if (auth()->user()->role === 'author' && $post->created_by !== auth()->id()) {
            abort(403, 'Unauthorized action. You can only manage your own posts.');
        }

        $categories = \App\Models\Category::all();
        $tags = \App\Models\Tag::all();
        return view('posts.edit', ['post' => $post, 'categories' => $categories, 'tags' => $tags]);
=======
        $users = User::all();
        $categories = Category::all();

        return view('posts.edit', [
            'post' => $post,
            'users' => $users,
            'categories' => $categories
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
<<<<<<< HEAD
        if (auth()->user()->role === 'author' && $post->created_by !== auth()->id()) {
            abort(403, 'Unauthorized action. You can only manage your own posts.');
        }

        $data = $request->except(['tags', 'thumbnail']);
        $data['slug'] = \Illuminate\Support\Str::slug($data['title']);
        unset($data['created_by']); // Prevent changing the original creator
        $data['updated_by'] = auth()->id();
        $data['is_featured'] = $request->boolean('is_featured');
        
        if ($request->hasFile('thumbnail')) {
            if ($post->thumbnail) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($post->thumbnail);
            }
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $data['thumbnail'] = $path;
        }
        
        $post->update($data);
        $post->tags()->sync($request->input('tags', []));
        return Redirect::route('admin.posts.index')->with('success', 'Post published successfully.');
=======
        $post->update($request->all());

        return Redirect::route('posts.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
<<<<<<< HEAD
        if (auth()->user()->role === 'author' && $post->created_by !== auth()->id()) {
            abort(403, 'Unauthorized action. You can only manage your own posts.');
        }

        $post->delete();
        return Redirect::route('admin.posts.index')->with('success', 'Bài viết đã được xóa');
    }

    /**
     * Update the status of the specified post.
     */
    public function updateStatus(\Illuminate\Http\Request $request, Post $post)
    {
        if (auth()->user()->role === 'author' && $post->created_by !== auth()->id()) {
            abort(403, 'Unauthorized action. You can only manage your own posts.');
        }

        $request->validate(['status' => 'required|in:draft,published']);
        $post->update(['status' => $request->status, 'updated_by' => auth()->id()]);
        return Redirect::back()->with('success', 'Post status updated successfully.');
    }

    /**
     * Upload image from TinyMCE editor.
     */
    public function uploadImage(\Illuminate\Http\Request $request)
    {
        $request->validate(['file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048']);
        $path = $request->file('file')->store('posts', 'public');
        return response()->json(['location' => asset('storage/' . $path)]);
=======
        $post->delete();

        return Redirect::route('posts.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }
}
