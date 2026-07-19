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
        // 1. Modify assignments table
        Schema::table('assignments', function (Blueprint $table) {
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete()->after('lesson_id');
            $table->text('instructions')->nullable()->after('description');
            $table->string('status')->default('draft')->after('instructions'); // draft, published, closed, archived, hidden
            
            // Rename deadline to due_date and add available_from
            $table->renameColumn('deadline', 'due_date');
            $table->timestamp('available_from')->nullable()->after('status');
            
            $table->integer('passing_grade')->default(50)->after('max_grade');
            $table->boolean('allow_late_submission')->default(false)->after('passing_grade');
            $table->boolean('allow_resubmission')->default(false)->after('allow_late_submission');
            $table->integer('maximum_attempts')->default(1)->after('allow_resubmission');
            $table->string('visibility')->default('public')->after('maximum_attempts'); // public, private
        });

        // 2. Modify assignment_submissions table
        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->text('text_content')->nullable()->after('student_id');
            $table->integer('attempt_number')->default(1)->after('text_content');
            $table->string('submission_status')->default('draft')->after('attempt_number'); // draft, submitted, graded, returned
            $table->string('pass_fail_status')->nullable()->after('submission_status'); // passed, failed
            $table->boolean('private_feedback')->default(false)->after('feedback');
            
            // We keep the old 'file' column just in case for legacy data, but we'll mainly use polymorphic Attachments
            // So we don't necessarily drop it. Let's just make sure it's nullable (which it already is).
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->dropColumn(['text_content', 'attempt_number', 'submission_status', 'pass_fail_status', 'private_feedback']);
        });

        Schema::table('assignments', function (Blueprint $table) {
            $table->dropForeign(['teacher_id']);
            $table->dropColumn([
                'teacher_id', 'instructions', 'status', 'available_from', 
                'passing_grade', 'allow_late_submission', 'allow_resubmission', 
                'maximum_attempts', 'visibility'
            ]);
            $table->renameColumn('due_date', 'deadline');
        });
    }
};
