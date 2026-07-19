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
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('instructions')->nullable();
            
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            // Assuming section_id might be needed but we'll leave it nullable if the course doesn't use sections
            $table->unsignedBigInteger('section_id')->nullable();
            $table->foreignId('lesson_id')->nullable()->constrained()->cascadeOnDelete();
            
            $table->string('exam_type')->default('final'); // final, midterm, practice, placement, mock
            $table->string('status')->default('draft'); // draft, published, hidden, archived
            
            $table->integer('duration')->nullable(); // in minutes
            $table->integer('passing_score')->default(50);
            $table->integer('max_grade')->default(100);
            $table->integer('maximum_attempts')->default(1);
            
            $table->timestamp('available_from')->nullable();
            $table->timestamp('available_until')->nullable();
            
            // Settings
            $table->boolean('random_questions')->default(false);
            $table->boolean('random_answers')->default(false);
            $table->boolean('auto_submit')->default(true);
            $table->boolean('show_results')->default(true);
            $table->boolean('show_correct_answers')->default(false);
            $table->boolean('show_score')->default(true);
            $table->boolean('show_feedback')->default(true);
            
            $table->timestamps();
        });

        Schema::create('exam_question', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->integer('marks')->nullable(); // Override bank marks
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->integer('attempt_number')->default(1);
            
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            $table->integer('duration')->nullable(); // in seconds
            
            $table->decimal('score', 8, 2)->nullable();
            $table->decimal('percentage', 5, 2)->nullable();
            $table->string('grade')->nullable(); // A, B, C...
            $table->string('status')->default('in_progress'); // in_progress, completed, graded, failed, passed
            
            // Anti-cheat
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            
            $table->timestamps();
        });

        Schema::create('exam_attempt_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_option_id')->nullable()->constrained()->nullOnDelete();
            
            $table->text('text_answer')->nullable(); // For fill-in or essay
            
            $table->boolean('is_correct')->nullable();
            $table->decimal('marks_awarded', 8, 2)->nullable();
            $table->text('teacher_feedback')->nullable();
            
            $table->timestamps();
        });

        Schema::create('exam_suspicious_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_attempt_id')->constrained()->cascadeOnDelete();
            $table->string('activity_type'); // tab_switch, window_blur, fullscreen_exit, copy, paste, right_click
            $table->timestamp('recorded_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_suspicious_activities');
        Schema::dropIfExists('exam_attempt_answers');
        Schema::dropIfExists('exam_attempts');
        Schema::dropIfExists('exam_question');
        Schema::dropIfExists('exams');
    }
};
