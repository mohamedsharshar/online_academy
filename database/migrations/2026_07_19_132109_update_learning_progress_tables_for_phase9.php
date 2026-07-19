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
        // 1. Update enrollments table
        Schema::table('enrollments', function (Blueprint $table) {
            $table->foreignId('current_lesson_id')->nullable()->after('course_id');
            $table->integer('total_learning_time')->default(0)->after('progress')->comment('In seconds');
            $table->timestamp('started_at')->nullable()->after('status');
        });

        // 2. Recreate favorites table to be polymorphic
        Schema::dropIfExists('favorites');
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->morphs('favorable'); // favorable_id, favorable_type
            $table->timestamps();
            
            // Prevent duplicate favorites for the same item by the same student
            $table->unique(['student_id', 'favorable_id', 'favorable_type']);
        });

        // 3. Create bookmarks table
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->morphs('bookmarkable'); // bookmarkable_id, bookmarkable_type (e.g. course, lesson)
            $table->string('title');
            $table->string('url_or_timestamp')->nullable(); // Can store a route or a video timestamp (e.g. 12:45)
            $table->timestamps();
        });

        // 4. Create notes table
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->text('content');
            $table->string('timestamp_reference')->nullable(); // For video timestamps
            $table->boolean('is_private')->default(true);
            $table->timestamps();
        });

        // 5. Create recently_viewed table
        Schema::create('recently_viewed', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->morphs('viewable'); // viewable_id, viewable_type
            $table->timestamp('last_viewed_at');
            
            $table->unique(['student_id', 'viewable_id', 'viewable_type']);
        });

        // 6. Create learning_sessions table (History & Streaks)
        Schema::create('learning_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->date('session_date');
            $table->integer('duration_seconds')->default(0);
            $table->integer('current_streak')->default(1);
            $table->timestamps();
            
            $table->unique(['student_id', 'session_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learning_sessions');
        Schema::dropIfExists('recently_viewed');
        Schema::dropIfExists('notes');
        Schema::dropIfExists('bookmarks');
        
        Schema::dropIfExists('favorites');
        // Recreate old favorites
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropColumn(['current_lesson_id', 'total_learning_time', 'started_at']);
        });
    }
};
