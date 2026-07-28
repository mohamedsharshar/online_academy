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
        Schema::create('live_sessions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('thumbnail')->nullable();
            
            $table->enum('status', ['upcoming', 'live', 'recorded'])->default('upcoming');
            $table->timestamp('starts_at');
            $table->timestamp('ended_at')->nullable();
            
            $table->string('meeting_provider')->default('jitsi')->comment('jitsi, zoom, custom');
            $table->string('meeting_url')->nullable();
            $table->string('recorded_url')->nullable();
            
            $table->integer('viewers_count')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('live_sessions');
    }
};

