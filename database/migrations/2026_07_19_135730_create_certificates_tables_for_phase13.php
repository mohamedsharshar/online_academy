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
        Schema::create('certificate_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            
            $table->string('type')->default('course_completion'); // course_completion, exam_completion, participation, custom
            $table->string('orientation')->default('landscape'); // landscape, portrait
            $table->string('direction')->default('rtl'); // rtl, ltr
            
            $table->string('background_image')->nullable();
            $table->string('logo')->nullable();
            $table->string('signature')->nullable();
            $table->string('stamp')->nullable();
            
            $table->longText('content')->nullable(); // HTML content with variables like {student_name}
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            
            $table->string('certificate_number')->unique();
            $table->uuid('uuid')->unique(); // For secure public verification URL
            
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            // exam_id nullable depending on if the certificate is tied to an exam or just a course
            $table->foreignId('exam_id')->nullable()->constrained('exams')->nullOnDelete();
            
            $table->foreignId('certificate_template_id')->constrained()->cascadeOnDelete();
            
            $table->timestamp('issue_date');
            $table->timestamp('expiration_date')->nullable();
            
            $table->string('grade')->nullable();
            $table->string('score')->nullable();
            
            $table->string('status')->default('valid'); // valid, revoked, pending
            
            $table->string('qr_code_path')->nullable();
            $table->string('pdf_path')->nullable(); // Cached PDF link
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('certificate_templates');
    }
};
