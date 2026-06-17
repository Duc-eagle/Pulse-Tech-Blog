<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\SoftDeletes;
=======
use Illuminate\Support\Facades\DB;
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
<<<<<<< HEAD
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'cate_name',
    ];

    public function posts()
=======
    use HasFactory;

    public function index() {
        $categories = DB::table('categories')->get();
        return $categories;
    }

    public function createCategory() {
        DB::table('categories')->insert([
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ]);
    }

    public function updateCategory() {
        DB::table('categories')
            ->where('id', $this->id)
            ->update([
                'name' => $this->name,
                'slug' => $this->slug,
                'description' => $this->description,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at
            ]);
    }

    public function deleteCategory() {
        DB::table('categories')
            ->where('id', $this->id)
            ->delete();
    }

    protected $table = 'categories';

    protected $primaryKey = 'id';

    public function post()
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    {
        return $this->hasMany(Post::class);
    }
}
