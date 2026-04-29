<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->text('description');
            $table->string('isbn')->unique();
            $table->string('cover_image')->nullable();
            $table->string('file_path')->nullable();
            $table->enum('status', ['available', 'borrowed'])->default('available');
            $table->integer('stock')->default(1);
            $table->date('publish_date');
            $table->string('category');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};