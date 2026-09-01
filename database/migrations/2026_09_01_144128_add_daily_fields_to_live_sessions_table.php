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
        Schema::table('live_sessions', function (Blueprint $table) {
            $table->string('provider_room_id')->nullable()->after('meeting_provider');
            $table->string('recording_status')->nullable()->after('recorded_url');
            // 'status' enum might be tricky to modify in sqlite/mysql using just ->change(), 
            // so we'll just use strings if needed, or add new statuses.
            // Currently it has ['upcoming', 'live', 'recorded']
            // Since we use MySQL/PostgreSQL typically, changing ENUM requires doctrine/dbal.
            // We'll just leave status as is, and use dynamic methods or string cast if needed,
            // or just add string status if it's not strictly ENUM, wait, it IS enum in original migration.
            // Let's just add new columns.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('live_sessions', function (Blueprint $table) {
            $table->dropColumn(['provider_room_id', 'recording_status']);
        });
    }
};
