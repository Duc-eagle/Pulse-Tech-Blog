<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
<<<<<<< HEAD

=======
use App\Models\Post;
use App\Models\User;
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
use Illuminate\Support\Facades\Redirect;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
<<<<<<< HEAD
        $comments = Comment::paginate(10);
        return view('comments.index', ['comments' => $comments]);
=======
        $comments = Comment::all();

        return view('comments.index', [
            'comments' => $comments
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
<<<<<<< HEAD
        $users = \App\Models\User::all();
        $posts = \App\Models\Post::all();
        return view('comments.create', ['users' => $users, 'posts' => $posts]);
=======
        $users = User::all();
        $posts = Post::all();

        return view('comments.create', [
            'users' => $users,
            'posts' => $posts
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Store a newly created resource in storage.
     */
<<<<<<< HEAD
    public function store(\Illuminate\Http\Request $request, \App\Models\Post $post = null)
    {
        if ($post) {
            $request->validate(['content' => 'required|string|max:1000']);
            Comment::create([
                'post_id' => $post->id,
                'user_id' => auth()->id(),
                'content' => $request->content
            ]);
            return back()->with('success', 'Your comment has been posted.');
        }

        Comment::create($request->all());
        return Redirect::route('admin.comments.index')->with('success', 'Bình luận đã được tạo');
=======
    public function store(StoreCommentRequest $request)
    {
        Comment::create($request->all());

        return Redirect::route('comments.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
<<<<<<< HEAD
//        return view('comments.show', ['comment' => $comment]);
=======
        //
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
<<<<<<< HEAD
        $users = \App\Models\User::all();
        $posts = \App\Models\Post::all();
        return view('comments.edit', ['comment' => $comment, 'users' => $users, 'posts' => $posts]);
=======
        $users = User::all();
        $posts = Post::all();
        $comments = Comment::all();

        return view('comments.edit', [
            'comment' => $comment,
            'users' => $users,
            'posts' => $posts,
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        $comment->update($request->all());
<<<<<<< HEAD
        return Redirect::route('admin.comments.index')->with('success', 'Bình luận đã được cập nhật');
    }

    /**
     * Update the comment status.
     */
    public function updateStatus(\Illuminate\Http\Request $request, Comment $comment)
    {
        $status = $request->status;
        $is_approved = $status === 'approved' ? 1 : 0;
        $is_spam = $status === 'spam' ? 1 : 0;
        $comment->update(['is_approved' => $is_approved, 'is_spam' => $is_spam]);
        return back()->with('success', 'Comment status updated successfully.');
=======

        return Redirect::route('comments.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();
<<<<<<< HEAD
        return Redirect::route('admin.comments.index')->with('success', 'Bình luận đã được xóa');
=======
        return Redirect::route('comments.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }
}
