<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
<<<<<<< HEAD

=======
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
use Illuminate\Support\Facades\Redirect;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
<<<<<<< HEAD
        $categories = Category::paginate(10);
        return view('categories.index', ['categories' => $categories]);
=======
        $objCategories = new Category();
        $categories = $objCategories->index();
        return view('categories.index' , [
            'categories' => $categories
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
<<<<<<< HEAD
        Category::create($request->all());
        return Redirect::route('admin.categories.index')->with('success', 'Danh mục đã được tạo');
=======
        $obj = new Category();
        $obj->name = $request->name;
        $obj->slug = $request->slug;
        $obj->description = $request->description;
        $obj->created_at = $request->created_at;
        $obj->updated_at = $request->updated_at;
        $obj->createCategory();
        return Redirect::route('categories.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
<<<<<<< HEAD
//        return view('categories.show', ['category' => $category]);
=======
        //
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
<<<<<<< HEAD
        return view('categories.edit', ['category' => $category]);
=======
        return view('categories.edit', [
            'category' => $category
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
<<<<<<< HEAD
        $category->update($request->all());
        return Redirect::route('admin.categories.index')->with('success', 'Danh mục đã được cập nhật');
=======
        $obj = new Category();
        $obj -> id = $request->id;
        $obj -> name = $request->name;
        $obj -> slug = $request->slug;
        $obj -> description = $request->description;
        $obj->created_at = $request->created_at;
        $obj->updated_at = $request->updated_at;
        $obj -> updateCategory();
        return Redirect::route('categories.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
<<<<<<< HEAD
        $category->delete();
        return Redirect::route('admin.categories.index')->with('success', 'Danh mục đã được xóa');
=======
        $category -> delete();
        return Redirect::route('categories.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }
}
