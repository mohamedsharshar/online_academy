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
        // Drop legacy pdfs and files tables from Phase 2
        Schema::dropIfExists('pdfs');
        Schema::dropIfExists('files');

        // Create the new consolidated attachments table
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type')->default('document'); // pdf, document, image, archive
            $table->integer('sort_order')->default(0);
            $table->boolean('is_downloadable')->default(true);
            $table->string('visibility')->default('public'); // public, students_only, teachers_only, admins_only, hidden
            
            // File metadata
            $table->string('original_name');
            $table->string('generated_name');
            $table->string('extension')->nullable();
            $table->string('mime_type')->nullable();
            $table->string('disk')->default('local');
            $table->string('file_path');
            $table->string('checksum')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
