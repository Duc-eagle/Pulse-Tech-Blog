<?php

use Illuminate\Support\Facades\Route;
<<<<<<< HEAD
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TagController;

use App\Http\Controllers\HomeController;

// PUBLIC ROUTES (Viewer)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/posts/{slug}', [HomeController::class, 'show'])->name('posts.show_public');

// ADMIN LOGIN ROUTE
Route::get('/admin/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'createAdmin'])
    ->middleware('guest')
    ->name('admin.login');

// SHARED WORKSPACE ROUTES (Admin & Author)
Route::middleware(['auth:admin', 'role:admin,author'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [\App\Http\Controllers\AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\AdminProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\AdminProfileController::class, 'updatePassword'])->name('profile.password');

    Route::post('/upload-image', [\App\Http\Controllers\PostController::class, 'uploadImage'])->name('uploadImage');
    
    Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroyAdmin'])->name('logout');
    
    Route::patch('/posts/{post}/status', [\App\Http\Controllers\PostController::class, 'updateStatus'])->name('posts.updateStatus');
    Route::resource('posts', PostController::class);
    Route::patch('/comments/{comment}/status', [\App\Http\Controllers\CommentController::class, 'updateStatus'])->name('comments.status');
    Route::resource('comments', CommentController::class);
});

// ADMIN ONLY ROUTES
Route::middleware(['auth:admin', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('tags', TagController::class);
    Route::resource('users', UserController::class);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
    
    Route::post('/posts/{post}/comments', [\App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
    
    Route::post('/posts/{post}/save', [\App\Http\Controllers\SavedPostController::class, 'toggle'])->name('posts.save');
    Route::get('/saved-posts', [\App\Http\Controllers\SavedPostController::class, 'index'])->name('posts.saved');
});

require __DIR__.'/auth.php';
=======

Route::get('/', function () {
    return view('welcome');
});

// category
Route::get('/categories', [\App\Http\Controllers\CategoryController::class, 'index'])
    ->name('categories.index');
Route::get('/categories/create', [\App\Http\Controllers\CategoryController::class, 'create'])
    ->name('categories.create');
Route::post('/categories/create', [\App\Http\Controllers\CategoryController::class, 'store'])
    ->name('categories.store');
Route::get('/categories/{category}/edit', [\App\Http\Controllers\CategoryController::class, 'edit'])
    ->name('categories.edit');
Route::put('/categories/{category}/edit', [\App\Http\Controllers\CategoryController::class, 'update'])
    ->name('categories.update');
Route::delete('/categories/{category}', [\App\Http\Controllers\CategoryController::class, 'destroy'])
    ->name('categories.destroy');

// tag
//Hiển thị
Route::get('/tags', [\App\Http\Controllers\TagController::class, 'index'])
    ->name('tags.index');
//Tạo
Route::get('/tags/create', [\App\Http\Controllers\TagController::class, 'create'])
    ->name('tags.create');
//Lưu
Route::post('/tags/create', [\App\Http\Controllers\TagController::class, 'store'])
    ->name('tags.store');
//Hiển thị form sửa
Route::get('/tags/{tag}/edit', [\App\Http\Controllers\TagController::class, 'edit'])
    ->name('tags.edit');
//Cập nhật
Route::put('/tags/{tag}/edit', [\App\Http\Controllers\TagController::class, 'update'])
    ->name('tags.update');
//Xóa
Route::delete('/tags/{tag}', [\App\Http\Controllers\TagController::class, 'destroy'])
    ->name('tags.destroy');

// User
Route::get('/users', [\App\Http\Controllers\UserController::class, 'index'])
    ->name('users.index');
//Tạo
Route::get('/users/register', [\App\Http\Controllers\UserController::class, 'create'])
    ->name('tags.register');
//Lưu
Route::post('/users/register', [\App\Http\Controllers\UserController::class, 'store'])
    ->name('users.store');
Route::delete('users/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])
    ->name('users.destroy');

Route::get('/posts', [\App\Http\Controllers\PostController::class, 'index'])
    ->name('posts.index');
Route::get('/posts/create', [\App\Http\Controllers\PostController::class, 'create'])
    ->name('posts.create');
Route::post('/posts/create', [\App\Http\Controllers\PostController::class, 'store'])
    ->name('posts.store');
Route::get('/posts/{post}/edit', [\App\Http\Controllers\PostController::class, 'edit'])
    ->name('posts.edit');
Route::put('/posts/{post}/edit', [\App\Http\Controllers\PostController::class, 'update'])
    ->name('posts.update');
Route::delete('/posts/{post}', [\App\Http\Controllers\PostController::class, 'destroy'])
    ->name('posts.destroy');

Route::get('/postTags', [\App\Http\Controllers\PostTagController::class, 'index'])
    ->name('postTags.index');
Route::get('/postTags/create', [\App\Http\Controllers\PostTagController::class, 'create'])
    ->name('postTags.create');
Route::post('/postTags/create', [\App\Http\Controllers\PostTagController::class, 'store'])
    ->name('postTags.store');
Route::get('/postTags/{postTag}/edit', [\App\Http\Controllers\PostTagController::class, 'edit'])
    ->name('postTags.edit');
Route::put('/postTags/{postTag}/edit', [\App\Http\Controllers\PostTagController::class, 'update'])
    ->name('postTags.update');
Route::delete('/postTags/{postTag}', [\App\Http\Controllers\PostTagController::class, 'destroy'])
    ->name('postTags.destroy');

Route::get('/comments', [\App\Http\Controllers\CommentController::class, 'index'])
    ->name('comments.index');
Route::get('/comments/create', [\App\Http\Controllers\CommentController::class, 'create'])
    ->name('comments.create');
Route::post('/comments/create', [\App\Http\Controllers\CommentController::class, 'store'])
    ->name('comments.store');
Route::get('/comments/{comment}/edit', [\App\Http\Controllers\CommentController::class, 'edit'])
    ->name('comments.edit');
Route::put('/comments/{comment}/edit', [\App\Http\Controllers\CommentController::class, 'update'])
    ->name('comments.update');
Route::delete('/comments/{comment}', [\App\Http\Controllers\CommentController::class, 'destroy'])
    ->name('comments.destroy');

Route::get('/likes', [\App\Http\Controllers\LikeController::class, 'index'])
    ->name('likes.index');
Route::get('/likes/create', [\App\Http\Controllers\LikeController::class, 'create'])
    ->name('likes.create');
Route::post('/likes/create', [\App\Http\Controllers\LikeController::class, 'store'])
    ->name('likes.store');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
