<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\postTag;
use App\Http\Requests\StorepostTagRequest;
use App\Http\Requests\UpdatepostTagRequest;

=======
use App\Models\Post;
use App\Models\PostTag;
use App\Http\Requests\StorePostTagRequest;
use App\Http\Requests\UpdatePostTagRequest;
use App\Models\Tag;
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
use Illuminate\Support\Facades\Redirect;

class PostTagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
<<<<<<< HEAD
        $postTags = postTag::all();
        return view('post_tags.index', ['postTags' => $postTags]);
=======
        $postTags = PostTag::all();

        return view('postTags.index', [
            'postTags' => $postTags
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
<<<<<<< HEAD
        $posts = \App\Models\Post::all();
        $tags = \App\Models\Tag::all();
        return view('post_tags.create', ['posts' => $posts, 'tags' => $tags]);
=======
        $posts = Post::all();
        $tags = Tag::all();
        return view('postTags.create', [
            'posts' => $posts,
            'tags' => $tags
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Store a newly created resource in storage.
     */
<<<<<<< HEAD
    public function store(StorepostTagRequest $request)
    {
        postTag::create($request->all());
        return Redirect::route('post_tags.index')->with('success', 'Thẻ bài viết đã được tạo');
=======
    public function store(StorePostTagRequest $request)
    {
        PostTag::create($request->all());

        return Redirect::route('postTags.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Display the specified resource.
     */
<<<<<<< HEAD
    public function show(postTag $postTag)
    {
//        return view('post_tags.show', ['postTag' => $postTag]);
=======
    public function show(PostTag $postTag)
    {
        //
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Show the form for editing the specified resource.
     */
<<<<<<< HEAD
    public function edit(postTag $postTag)
    {
        $posts = \App\Models\Post::all();
        $tags = \App\Models\Tag::all();
        return view('post_tags.edit', ['postTag' => $postTag, 'posts' => $posts, 'tags' => $tags]);
=======
    public function edit(PostTag $postTag)
    {
        $posts = Post::all();
        $tags = Tag::all();

        return view('postTags.edit', [
            'postTag' => $postTag,
            'posts' => $posts,
            'tags' => $tags
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Update the specified resource in storage.
     */
<<<<<<< HEAD
    public function update(UpdatepostTagRequest $request, postTag $postTag)
    {
        $postTag->update($request->all());
        return Redirect::route('post_tags.index')->with('success', 'Thẻ bài viết đã được cập nhật');
=======
    public function update(UpdatePostTagRequest $request, PostTag $postTag)
    {
        $postTag->update($request->all());

        return Redirect::route('postTags.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Remove the specified resource from storage.
     */
<<<<<<< HEAD
    public function destroy(postTag $postTag)
    {
        $postTag->delete();
        return Redirect::route('post_tags.index')->with('success', 'Thẻ bài viết đã được xóa');
=======
    public function destroy(PostTag $postTag)
    {
        $postTag->delete();

        return Redirect::route('postTags.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }
}
