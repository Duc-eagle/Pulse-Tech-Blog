<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\SoftDeletes;
=======
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
<<<<<<< HEAD
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'thumbnail',
        'content',
        'view_count',
        'status',
        'created_by',
        'updated_by',
        'category_id',
        'is_featured',
    ];

//    public function updated()
//    {
//        return $this->belongsTo(User::class, 'updated_by');
//    }

    // TODO: Implement IP/Session-based tracking for `view_count` to prevent spamming page refreshes.

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->where('is_approved', true)->orderBy('created_at', 'desc');
    }

    public function postLikes()
    {
        return $this->hasMany(PostLike::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'post_tags', 'post_id', 'tag_id');
=======
    use HasFactory;

    protected $table = 'posts';

    protected $primaryKey = 'id';

    protected $fillable = ['title', 'slug', 'content', 'status', 'view_count', 'user_id', 'category_id'];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function postTag() {
        return $this->hasMany(PostTag::class);
    }

    public function comment() {
        return $this->hasMany(Comment::class);
    }

    public function like() {
        return $this->hasMany(Like::class);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }
}
