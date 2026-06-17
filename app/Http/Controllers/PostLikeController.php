<?php

namespace App\Http\Controllers;

use App\Models\postLike;
use App\Http\Requests\StorepostLikeRequest;
use App\Http\Requests\UpdatepostLikeRequest;

use Illuminate\Support\Facades\Redirect;

class PostLikeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $postLikes = postLike::all();
        return view('post_likes.index', ['postLikes' => $postLikes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = \App\Models\User::all();
        $posts = \App\Models\Post::all();
        return view('post_likes.create', ['users' => $users, 'posts' => $posts]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorepostLikeRequest $request)
    {
        postLike::create($request->all());
        return Redirect::route('post_likes.index')->with('success', 'Lượt thích đã được tạo');
    }

    /**
     * Display the specified resource.
     */
    public function show(postLike $postLike)
    {
//        return view('post_likes.show', ['postLike' => $postLike]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(postLike $postLike)
    {
        $users = \App\Models\User::all();
        $posts = \App\Models\Post::all();
        return view('post_likes.edit', ['postLike' => $postLike, 'users' => $users, 'posts' => $posts]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatepostLikeRequest $request, postLike $postLike)
    {
        $postLike->update($request->all());
        return Redirect::route('post_likes.index')->with('success', 'Lượt thích đã được cập nhật');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(postLike $postLike)
    {
        $postLike->delete();
        return Redirect::route('post_likes.index')->with('success', 'Lượt thích đã được xóa');
    }
}
