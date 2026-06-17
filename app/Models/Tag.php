<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    /** @use HasFactory<\Database\Factories\TagFactory> */
    use HasFactory;

<<<<<<< HEAD
    protected $fillable = [
        'tag_name',
    ];

    public function posts()
    {
        return $this->belongsToMany(Post::class, 'post_tags');
=======
    protected $table = 'tags';

    protected $primaryKey = 'id';

    protected $fillable = ['name', 'slug' , 'created_at', 'updated_at'];

    public function postTag() {
        return $this->hasMany(PostTag::class);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }
}
