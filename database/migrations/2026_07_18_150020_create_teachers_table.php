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
        Schema::create('teachers', function (Blueprint $table) {

            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('bio')->nullable();
            $table->integer('experience')->default(0);
            $table->string('specialization')->nullable();
            $table->string('nationality')->nullable();
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->integer('students_count')->default(0);
            $table->integer('courses_count')->default(0);
            $table->json('social_links')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
    
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
