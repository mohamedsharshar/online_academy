<?php

$dir = __DIR__ . '/database/migrations';
$files = scandir($dir);

$schemas = [
    'users' => "
            \$table->id();
            \$table->uuid('uuid')->unique();
            \$table->string('name');
            \$table->string('email')->unique();
            \$table->string('phone')->nullable()->unique();
            \$table->string('password');
            \$table->string('avatar')->nullable();
            \$table->enum('gender', ['male', 'female', 'other'])->nullable();
            \$table->date('birth_date')->nullable();
            \$table->enum('status', ['active', 'inactive', 'banned'])->default('active');
            \$table->string('language')->default('en');
            \$table->string('theme')->default('light');
            \$table->timestamp('last_login_at')->nullable();
            \$table->timestamp('email_verified_at')->nullable();
            \$table->rememberToken();
            \$table->timestamps();
            \$table->softDeletes();
            
            \$table->index('status');
    ",
    'roles' => "
            \$table->id();
            \$table->string('name');
            \$table->string('slug')->unique();
            \$table->text('description')->nullable();
            \$table->timestamps();
    ",
    'permissions' => "
            \$table->id();
            \$table->string('name');
            \$table->string('slug')->unique();
            \$table->text('description')->nullable();
            \$table->timestamps();
    ",
    'role_user' => "
            \$table->foreignId('role_id')->constrained()->cascadeOnDelete();
            \$table->foreignId('user_id')->constrained()->cascadeOnDelete();
            \$table->primary(['role_id', 'user_id']);
    ",
    'permission_role' => "
            \$table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            \$table->foreignId('role_id')->constrained()->cascadeOnDelete();
            \$table->primary(['permission_id', 'role_id']);
    ",
    'grades' => "
            \$table->id();
            \$table->string('name');
            \$table->string('slug')->unique();
            \$table->text('description')->nullable();
            \$table->integer('sort_order')->default(0);
            \$table->boolean('status')->default(true);
            \$table->timestamps();
    ",
    'subjects' => "
            \$table->id();
            \$table->foreignId('grade_id')->constrained('grades')->restrictOnDelete();
            \$table->string('name');
            \$table->string('slug')->unique();
            \$table->string('icon')->nullable();
            \$table->string('color')->nullable();
            \$table->text('description')->nullable();
            \$table->boolean('status')->default(true);
            \$table->timestamps();
    ",
    'categories' => "
            \$table->id();
            \$table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            \$table->string('name');
            \$table->string('slug')->unique();
            \$table->string('icon')->nullable();
            \$table->string('image')->nullable();
            \$table->text('description')->nullable();
            \$table->boolean('status')->default(true);
            \$table->timestamps();
    ",
    'teachers' => "
            \$table->id();
            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            \$table->text('bio')->nullable();
            \$table->integer('experience')->default(0);
            \$table->string('specialization')->nullable();
            \$table->string('nationality')->nullable();
            \$table->decimal('rating', 3, 2)->default(0.00);
            \$table->integer('students_count')->default(0);
            \$table->integer('courses_count')->default(0);
            \$table->json('social_links')->nullable();
            \$table->boolean('status')->default(true);
            \$table->timestamps();
    ",
    'students' => "
            \$table->id();
            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            \$table->foreignId('grade_id')->nullable()->constrained('grades')->nullOnDelete();
            \$table->string('school')->nullable();
            \$table->string('parent_name')->nullable();
            \$table->string('parent_phone')->nullable();
            \$table->integer('points')->default(0);
            \$table->integer('level')->default(1);
            \$table->timestamps();
    ",
    'courses' => "
            \$table->id();
            \$table->foreignId('teacher_id')->constrained('teachers')->restrictOnDelete();
            \$table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            \$table->foreignId('grade_id')->nullable()->constrained('grades')->nullOnDelete();
            \$table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            \$table->string('title');
            \$table->string('slug')->unique();
            \$table->text('short_description')->nullable();
            \$table->longText('description')->nullable();
            \$table->string('thumbnail')->nullable();
            \$table->string('cover')->nullable();
            \$table->decimal('price', 10, 2)->default(0.00);
            \$table->decimal('discount', 10, 2)->default(0.00);
            \$table->boolean('is_free')->default(false);
            \$table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            \$table->timestamp('published_at')->nullable();
            \$table->timestamps();
            \$table->softDeletes();
            
            \$table->index('title');
            \$table->index('status');
            \$table->index('published_at');
    ",
    'course_sections' => "
            \$table->id();
            \$table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            \$table->string('title');
            \$table->integer('sort_order')->default(0);
            \$table->timestamps();
    ",
    'lessons' => "
            \$table->id();
            \$table->foreignId('section_id')->constrained('course_sections')->cascadeOnDelete();
            \$table->string('title');
            \$table->string('slug')->unique();
            \$table->enum('lesson_type', ['video', 'pdf', 'quiz', 'assignment', 'text'])->default('video');
            \$table->integer('duration')->nullable()->comment('Duration in seconds');
            \$table->boolean('preview')->default(false);
            \$table->integer('sort_order')->default(0);
            \$table->timestamps();
    ",
    'videos' => "
            \$table->id();
            \$table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            \$table->string('provider')->default('local');
            \$table->string('video_url');
            \$table->string('video_key')->nullable();
            \$table->integer('duration')->nullable();
            \$table->boolean('watermark')->default(false);
            \$table->timestamps();
    ",
    'pdfs' => "
            \$table->id();
            \$table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            \$table->string('title')->nullable();
            \$table->string('file');
            \$table->integer('pages')->nullable();
            \$table->integer('size')->nullable()->comment('Size in KB');
            \$table->timestamps();
    ",
    'files' => "
            \$table->id();
            \$table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            \$table->string('title');
            \$table->string('path');
            \$table->string('type')->nullable();
            \$table->integer('size')->nullable();
            \$table->timestamps();
    ",
    'enrollments' => "
            \$table->id();
            \$table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            \$table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            \$table->foreignId('order_id')->nullable(); // Created later, omit constraints to prevent circular reference or constraint failures if not created yet. Actually we can do constrained later or just integer.
            \$table->enum('status', ['active', 'completed', 'cancelled', 'expired'])->default('active');
            \$table->decimal('progress', 5, 2)->default(0.00);
            \$table->timestamp('completed_at')->nullable();
            \$table->timestamps();
            
            \$table->index('status');
    ",
    'lesson_progress' => "
            \$table->id();
            \$table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            \$table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            \$table->boolean('completed')->default(false);
            \$table->integer('watch_time')->default(0);
            \$table->integer('last_position')->default(0);
            \$table->timestamps();
    ",
    'quizzes' => "
            \$table->id();
            \$table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            \$table->foreignId('lesson_id')->nullable()->constrained('lessons')->cascadeOnDelete();
            \$table->string('title');
            \$table->text('description')->nullable();
            \$table->integer('duration')->nullable()->comment('Duration in minutes');
            \$table->integer('passing_score')->default(50);
            \$table->boolean('status')->default(true);
            \$table->timestamps();
    ",
    'questions' => "
            \$table->id();
            \$table->foreignId('quiz_id')->constrained('quizzes')->cascadeOnDelete();
            \$table->enum('type', ['multiple_choice', 'true_false', 'short_answer'])->default('multiple_choice');
            \$table->text('question');
            \$table->integer('points')->default(1);
            \$table->integer('sort_order')->default(0);
            \$table->timestamps();
    ",
    'question_options' => "
            \$table->id();
            \$table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            \$table->text('option');
            \$table->boolean('is_correct')->default(false);
            \$table->timestamps();
    ",
    'quiz_attempts' => "
            \$table->id();
            \$table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            \$table->foreignId('quiz_id')->constrained('quizzes')->cascadeOnDelete();
            \$table->integer('score')->default(0);
            \$table->enum('status', ['in_progress', 'completed', 'failed', 'passed'])->default('in_progress');
            \$table->timestamp('started_at')->nullable();
            \$table->timestamp('finished_at')->nullable();
            \$table->timestamps();
    ",
    'assignments' => "
            \$table->id();
            \$table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            \$table->foreignId('lesson_id')->nullable()->constrained('lessons')->cascadeOnDelete();
            \$table->string('title');
            \$table->text('description')->nullable();
            \$table->timestamp('deadline')->nullable();
            \$table->integer('max_grade')->default(100);
            \$table->timestamps();
    ",
    'assignment_submissions' => "
            \$table->id();
            \$table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            \$table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            \$table->string('file')->nullable();
            \$table->integer('grade')->nullable();
            \$table->text('feedback')->nullable();
            \$table->timestamp('submitted_at')->nullable();
            \$table->timestamps();
    ",
    'orders' => "
            \$table->id();
            \$table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            \$table->decimal('subtotal', 10, 2)->default(0.00);
            \$table->decimal('discount', 10, 2)->default(0.00);
            \$table->decimal('tax', 10, 2)->default(0.00);
            \$table->decimal('total', 10, 2)->default(0.00);
            \$table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending');
            \$table->timestamps();
            
            \$table->index('status');
    ",
    'order_items' => "
            \$table->id();
            \$table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            \$table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
            \$table->decimal('price', 10, 2)->default(0.00);
            \$table->decimal('discount', 10, 2)->default(0.00);
            \$table->timestamps();
    ",
    'payments' => "
            \$table->id();
            \$table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            \$table->string('method');
            \$table->string('transaction_id')->nullable()->unique();
            \$table->enum('status', ['pending', 'successful', 'failed', 'refunded'])->default('pending');
            \$table->timestamp('paid_at')->nullable();
            \$table->timestamps();
    ",
    'coupons' => "
            \$table->id();
            \$table->string('code')->unique();
            \$table->enum('type', ['percentage', 'fixed'])->default('percentage');
            \$table->decimal('value', 10, 2);
            \$table->integer('usage_limit')->nullable();
            \$table->timestamp('expires_at')->nullable();
            \$table->boolean('status')->default(true);
            \$table->timestamps();
            
            \$table->index('status');
    ",
    'certificates' => "
            \$table->id();
            \$table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            \$table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            \$table->string('certificate_number')->unique();
            \$table->string('verification_code')->unique();
            \$table->string('pdf')->nullable();
            \$table->timestamp('issued_at')->nullable();
            \$table->timestamps();
    ",
    'reviews' => "
            \$table->id();
            \$table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            \$table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            \$table->integer('rating')->default(5);
            \$table->text('comment')->nullable();
            \$table->timestamps();
    ",
    'wishlists' => "
            \$table->id();
            \$table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            \$table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            \$table->timestamps();
    ",
    'favorites' => "
            \$table->id();
            \$table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            \$table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            \$table->timestamps();
    ",
    'messages' => "
            \$table->id();
            \$table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            \$table->foreignId('receiver_id')->constrained('users')->cascadeOnDelete();
            \$table->text('message');
            \$table->timestamp('read_at')->nullable();
            \$table->timestamps();
    ",
    'notifications' => "
            \$table->id();
            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            \$table->string('title');
            \$table->text('body');
            \$table->string('type')->nullable();
            \$table->timestamp('read_at')->nullable();
            \$table->timestamps();
    ",
    'announcements' => "
            \$table->id();
            \$table->string('title');
            \$table->longText('content');
            \$table->timestamp('start_date')->nullable();
            \$table->timestamp('end_date')->nullable();
            \$table->boolean('status')->default(true);
            \$table->timestamps();
            
            \$table->index('status');
    ",
    'blogs' => "
            \$table->id();
            \$table->string('title');
            \$table->string('slug')->unique();
            \$table->string('image')->nullable();
            \$table->longText('content');
            \$table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            \$table->enum('status', ['draft', 'published'])->default('draft');
            \$table->timestamp('published_at')->nullable();
            \$table->timestamps();
            
            \$table->index('title');
            \$table->index('status');
            \$table->index('published_at');
    ",
    'faqs' => "
            \$table->id();
            \$table->text('question');
            \$table->text('answer');
            \$table->integer('sort_order')->default(0);
            \$table->boolean('status')->default(true);
            \$table->timestamps();
    ",
    'settings' => "
            \$table->id();
            \$table->string('key')->unique();
            \$table->longText('value')->nullable();
            \$table->string('type')->default('string');
            \$table->string('group')->default('general');
            \$table->timestamps();
            
            \$table->index('group');
    ",
    'banners' => "
            \$table->id();
            \$table->string('title')->nullable();
            \$table->string('image');
            \$table->string('link')->nullable();
            \$table->string('position')->default('home');
            \$table->boolean('status')->default(true);
            \$table->timestamps();
    ",
    'activity_logs' => "
            \$table->id();
            \$table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            \$table->string('action');
            \$table->string('model')->nullable();
            \$table->unsignedBigInteger('model_id')->nullable();
            \$table->string('ip')->nullable();
            \$table->string('device')->nullable();
            \$table->string('browser')->nullable();
            \$table->string('platform')->nullable();
            \$table->timestamps();
            
            \$table->index(['model', 'model_id']);
    "
];

foreach ($files as $file) {
    if (str_ends_with($file, '.php')) {
        foreach ($schemas as $tableName => $schema) {
            if (str_contains($file, "create_{$tableName}_table")) {
                $path = $dir . '/' . $file;
                $content = file_get_contents($path);
                
                // Extract the class name or anonymous class definition
                // We just need to replace the contents of the up() method
                
                $pattern = '/(public function up\(\)(?:.*?)\{\s*Schema::create\(\'(.*?)\', function \(Blueprint \$table\) \{\n)(.*?)(\s*\}\);\s*\})/s';
                
                $replacement = "\$1$schema\$4";
                
                $newContent = preg_replace($pattern, $replacement, $content);
                file_put_contents($path, $newContent);
                echo "Updated $tableName schema in $file\n";
            }
        }
    }
}

// Ensure enrollments table references orders correctly now that orders is defined after enrollments
// Wait, we need to alter enrollments table to add order_id foreign key if it's created before orders.
// Actually, `order_id` in enrollments is just an integer to avoid circular dependencies in migration runs.
echo "Done replacing schemas.\n";

