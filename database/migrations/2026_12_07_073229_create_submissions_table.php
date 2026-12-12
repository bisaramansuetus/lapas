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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->string('submitter_name');
            $table->string('submitter_email');
            $table->string('city')->nullable();
            $table->string('type'); // puisi, seni-lukis, tulisan, salam-kenal
            $table->string('title');
            $table->string('category')->nullable();
            $table->longText('content');
            $table->string('image_url')->nullable();
            $table->text('bio')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->text('moderator_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
