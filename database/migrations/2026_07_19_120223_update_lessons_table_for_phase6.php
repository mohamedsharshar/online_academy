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
        Schema::table('lessons', function (Blueprint $table) {
            $table->foreignId('course_id')->after('id')->nullable()->constrained()->cascadeOnDelete();
            $table->text('description')->nullable()->after('slug');
            $table->text('short_description')->nullable()->after('description');
            
            // We need to drop the enum and recreate it as a string to avoid doctrine/dbal requirement issues
            $table->dropColumn('lesson_type');
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->string('lesson_type')->default('video')->after('slug');
            $table->string('status')->default('draft')->after('sort_order'); // draft, published, hidden, archived, scheduled
            $table->timestamp('published_at')->nullable()->after('status');
            $table->timestamp('scheduled_publish')->nullable()->after('published_at');
            $table->string('seo_title')->nullable()->after('scheduled_publish');
            $table->text('seo_description')->nullable()->after('seo_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropColumn([
                'course_id',
                'description',
                'short_description',
                'lesson_type',
                'status',
                'published_at',
                'scheduled_publish',
                'seo_title',
                'seo_description'
            ]);
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->enum('lesson_type', ['video', 'pdf', 'quiz', 'assignment', 'text'])->default('video');
        });
    }
};
