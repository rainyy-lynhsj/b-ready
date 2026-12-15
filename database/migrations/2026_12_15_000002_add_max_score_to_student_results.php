<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_results', function (Blueprint $table) {
            $table->decimal('max_score', 8, 2)->default(100)->after('score');
        });

        DB::table('student_results')
            ->select(['id', 'total_questions'])
            ->orderBy('id')
            ->get()
            ->each(function ($result): void {
                DB::table('student_results')
                    ->where('id', $result->id)
                    ->update(['max_score' => $result->total_questions ?: 100]);
            });
    }

    public function down(): void
    {
        Schema::table('student_results', function (Blueprint $table) {
            $table->dropColumn('max_score');
        });
    }
};
