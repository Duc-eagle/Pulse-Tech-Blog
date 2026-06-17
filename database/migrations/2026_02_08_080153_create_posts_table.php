<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content'); // Nội dung bài viết dài
            $table->string('thumbnail')->nullable();
            // status: 0-Ẩn, 1-Hiện (hoặc dùng enum 'published', 'draft')
            $table->enum('status', ['published', 'draft', 'archived'])->default('draft');
            $table->unsignedBigInteger('view_count')->default(0);

            // Khóa ngoại
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Người đăng
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Thuộc danh mục nào

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
