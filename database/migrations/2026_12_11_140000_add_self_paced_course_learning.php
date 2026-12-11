<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workshops', function (Blueprint $table) {
            $table->foreignId('self_paced_course_id')->nullable()->unique()->constrained('courses')->cascadeOnDelete();
        });
        Schema::table('module_progress', function (Blueprint $table) {
            $table->json('checkpoint_answers')->nullable();
            $table->json('reviewed_material_ids')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('module_progress', function (Blueprint $table) {
            $table->dropColumn(['checkpoint_answers', 'reviewed_material_ids']);
        });
        Schema::table('workshops', function (Blueprint $table) {
            $table->dropForeign(['self_paced_course_id']);
            $table->dropUnique(['self_paced_course_id']);
            $table->dropColumn('self_paced_course_id');
        });
    }
};
