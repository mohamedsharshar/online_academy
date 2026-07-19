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
        // 1. Announcements
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Creator (Teacher/Admin)
            $table->foreignId('course_id')->nullable()->constrained()->cascadeOnDelete(); // Null for global announcements
            
            $table->string('title');
            $table->text('content');
            $table->string('type')->default('global'); // global, course, teacher
            
            $table->timestamp('scheduled_at')->nullable();
            $table->boolean('is_pinned')->default(false);
            
            $table->timestamps();
        });

        // 2. Messages (Internal Inbox)
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('receiver_id')->constrained('users')->cascadeOnDelete();
            
            $table->string('subject')->nullable();
            $table->text('body');
            
            $table->timestamp('read_at')->nullable();
            
            // Soft deletes that only affect one side of the conversation
            $table->boolean('deleted_by_sender')->default(false);
            $table->boolean('deleted_by_receiver')->default(false);
            
            $table->timestamps();
        });

        // 3. Notification Preferences
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            $table->string('notification_type'); // e.g., course_purchased, assignment_graded
            $table->string('channel'); // email, database (in-app)
            $table->boolean('is_enabled')->default(true);
            
            $table->unique(['user_id', 'notification_type', 'channel'], 'user_notif_pref_unique');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('announcements');
    }
};
