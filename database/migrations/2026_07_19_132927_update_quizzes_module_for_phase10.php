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
        // 1. Create question_categories table
        Schema::create('question_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 2. Modify questions table (Make it a Question Bank)
        Schema::table('questions', function (Blueprint $table) {
            // Drop foreign key constrained to quizzes so we can reuse questions
            $table->dropForeign(['quiz_id']);
            $table->dropColumn('quiz_id');
            
            // Add new fields
            $table->foreignId('category_id')->nullable()->constrained('question_categories')->nullOnDelete();
            $table->string('difficulty')->default('medium'); // easy, medium, hard
            $table->text('explanation')->nullable();
            $table->string('status')->default('active');
            
            // We need to change the enum to a string. Since SQLite/MySQL handle this differently, 
            // the safest way without doctrine/dbal in all setups is to leave it if it's already a string representation
            // However, since we defined it as enum before, let's just add a new column and drop the old, or rely on string casting.
            // A simpler approach is to leave the type column and add a migration for it if needed, but since it's enum in Laravel 12 standard,
            // we can use change() if doctrine/dbal is installed. Assuming it's a string underneath in newer Laravel:
            // $table->string('type')->default('multiple_choice')->change();
        });

        // 3. Create quiz_question pivot table
        Schema::create('quiz_question', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('quizzes')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->integer('marks')->nullable()->comment('Overrides question default marks if set');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 4. Modify quizzes table
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->string('quiz_status')->default('draft')->after('passing_score'); // Draft, Published, Hidden, Archived
            $table->integer('maximum_attempts')->default(0)->after('quiz_status')->comment('0 for unlimited');
            $table->boolean('random_questions')->default(false);
            $table->boolean('random_options')->default(false);
            $table->boolean('show_correct_answers')->default(true);
            $table->boolean('show_score')->default(true);
            $table->timestamp('available_from')->nullable();
            $table->timestamp('available_until')->nullable();
        });

        // 5. Modify quiz_attempts table
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->integer('duration')->nullable()->after('score')->comment('Duration in seconds');
            $table->decimal('percentage', 5, 2)->nullable()->after('duration');
            $table->integer('attempt_number')->default(1)->after('percentage');
        });

        // 6. Create quiz_attempt_answers table
        Schema::create('quiz_attempt_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_attempt_id')->constrained('quiz_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->foreignId('question_option_id')->nullable()->constrained('question_options')->nullOnDelete();
            $table->text('text_answer')->nullable();
            $table->boolean('is_correct')->default(false);
            $table->integer('marks_awarded')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_attempt_answers');
        
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropColumn(['duration', 'percentage', 'attempt_number']);
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->boolean('status')->default(true);
            $table->dropColumn([
                'quiz_status', 'maximum_attempts', 'random_questions', 
                'random_options', 'show_correct_answers', 'show_score', 
                'available_from', 'available_until'
            ]);
        });

        Schema::dropIfExists('quiz_question');

        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['category_id', 'difficulty', 'explanation', 'status']);
            
            // Add back quiz_id
            $table->foreignId('quiz_id')->nullable()->constrained('quizzes')->cascadeOnDelete();
        });

        Schema::dropIfExists('question_categories');
    }
};
