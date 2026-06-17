<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    /** @use HasFactory<\Database\Factories\CommentFactory> */
    use HasFactory;

<<<<<<< HEAD
    protected $fillable = [
        'content',
        'user_id',
        'post_id',
        'is_approved',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function post()
    {
=======
    protected $table = 'comments';

    protected $primaryKey = 'id';

    protected $fillable = ['content', 'status', 'user_id', 'post_id'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function post() {
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
        return $this->belongsTo(Post::class);
    }
}
