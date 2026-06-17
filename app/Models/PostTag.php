<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostTag extends Model
{
    /** @use HasFactory<\Database\Factories\PostTagFactory> */
    use HasFactory;

<<<<<<< HEAD
    protected $fillable = [
        'post_id',
        'tag_id',
    ];

    protected $table = 'post_tags';

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }
=======
    protected $table = 'post_tags';

    protected $primaryKey = 'id';

    protected $fillable = ['post_id', 'tag_id', 'display_order'];

    public function tag() {
        return $this->belongsTo(Tag::class);
    }

    public function post() {
        return $this->belongsTo(Post::class);
    }
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
}
