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
        Schema::create('lessons', function (Blueprint $table) {

            $table->id();
            $table->foreignId('section_id')->constrained('course_sections')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('lesson_type', ['video', 'pdf', 'quiz', 'assignment', 'text'])->default('video');
            $table->integer('duration')->nullable()->comment('Duration in seconds');
            $table->boolean('preview')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
    
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
