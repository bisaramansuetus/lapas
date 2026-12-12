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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('section'); // berita, artikel-opini, rohani, motivasi, puisi, seni-lukis
            $table->string('category')->nullable();
            $table->string('author_name');
            $table->string('image_url')->nullable();
            $table->text('summary')->nullable();
            $table->longText('content');
            $table->string('status')->default('draft'); // draft, published
            $table->date('published_at')->nullable();
            $table->boolean('featured')->default(false);
            $table->string('medium')->nullable(); // Khusus seni lukis
            $table->string('dimensions')->nullable(); // Khusus seni lukis
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
