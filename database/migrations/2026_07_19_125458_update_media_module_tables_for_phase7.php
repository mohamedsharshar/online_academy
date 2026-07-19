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
        // 1. Update videos table
        Schema::table('videos', function (Blueprint $table) {
            $table->foreignId('course_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->string('title')->nullable()->after('lesson_id');
            $table->string('resolution')->nullable()->after('duration');
            $table->integer('file_size')->nullable()->after('resolution');
            $table->string('thumbnail')->nullable()->after('file_size');
            $table->string('language')->default('ar')->after('thumbnail');
            $table->string('visibility')->default('public')->after('language'); // public, private, students_only
            $table->string('status')->default('draft')->after('visibility'); // draft, processing, published, failed
            $table->string('type')->default('primary')->after('status'); // primary, trailer, additional, preview
            $table->boolean('allow_download')->default(false)->after('watermark');
            $table->boolean('require_watermark')->default(false)->after('allow_download');
        });

        // Make lesson_id nullable since videos can belong directly to a course (e.g. trailer)
        Schema::table('videos', function (Blueprint $table) {
            $table->unsignedBigInteger('lesson_id')->nullable()->change();
        });

        // 2. Create subtitles table
        Schema::create('subtitles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_id')->constrained('videos')->cascadeOnDelete();
            $table->string('language');
            $table->string('file_path');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        // 3. Update lesson_progress table
        Schema::table('lesson_progress', function (Blueprint $table) {
            $table->integer('completion_percentage')->default(0)->after('completed');
            $table->timestamp('started_at')->nullable()->after('last_position');
            $table->timestamp('completed_at')->nullable()->after('started_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lesson_progress', function (Blueprint $table) {
            $table->dropColumn(['completion_percentage', 'started_at', 'completed_at']);
        });

        Schema::dropIfExists('subtitles');

        Schema::table('videos', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropColumn([
                'course_id', 'title', 'resolution', 'file_size', 'thumbnail', 
                'language', 'visibility', 'status', 'type', 'allow_download', 'require_watermark'
            ]);
        });
    }
};
