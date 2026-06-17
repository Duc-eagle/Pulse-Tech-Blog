<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
<<<<<<< HEAD

=======
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
use Illuminate\Support\Facades\Redirect;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
<<<<<<< HEAD
        $tags = Tag::paginate(10);
        return view('tags.index', ['tags' => $tags]);
=======
        $tags = Tag::all();

        return view('tags.index', [
            'tags' => $tags
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tags.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTagRequest $request)
    {
        Tag::create($request->all());
<<<<<<< HEAD
        return Redirect::route('admin.tags.index')->with('success', 'Thẻ đã được tạo');
=======

        return Redirect::route('tags.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Display the specified resource.
     */
    public function show(Tag $tag)
    {
<<<<<<< HEAD
//        return view('tags.show', ['tag' => $tag]);
=======
        //
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tag $tag)
    {
<<<<<<< HEAD
        return view('tags.edit', ['tag' => $tag]);
=======
        return view('tags.edit', [
            'tag' => $tag
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTagRequest $request, Tag $tag)
    {
        $tag->update($request->all());
<<<<<<< HEAD
        return Redirect::route('admin.tags.index')->with('success', 'Thẻ đã được cập nhật');
=======

        return Redirect::route('tags.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag)
    {
        $tag->delete();
<<<<<<< HEAD
        return Redirect::route('admin.tags.index')->with('success', 'Thẻ đã được xóa');
=======

        return Redirect::route('tags.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }
}
