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
        Schema::table('courses', function (Blueprint $table) {
            $table->text('requirements')->nullable()->after('full_description');
            $table->text('objectives')->nullable()->after('requirements');
            $table->string('level')->nullable()->default('all')->after('objectives');
            $table->string('language', 10)->default('ar')->after('level');
            $table->decimal('duration_hours', 6, 1)->nullable()->after('language');
            $table->string('meta_keywords')->nullable()->after('seo_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn([
                'requirements',
                'objectives',
                'level',
                'language',
                'duration_hours',
                'meta_keywords',
            ]);
        });
    }
};
