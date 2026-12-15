<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classroom_implementations', function (Blueprint $table) {
            $table->decimal('total_score', 8, 2)->default(100)->after('implementation_date');
            $table->unsignedInteger('total_questions')->default(100)->after('total_score');
            $table->decimal('passing_percentage', 5, 2)->default(70)->after('total_questions');
        });

        $implementations = DB::table('classroom_implementations')->select('id')->get();

        foreach ($implementations as $implementation) {
            $legacyMaximum = DB::table('student_results')
                ->where('classroom_implementation_id', $implementation->id)
                ->max('total_questions');

            if ($legacyMaximum) {
                DB::table('classroom_implementations')
                    ->where('id', $implementation->id)
                    ->update([
                        'total_score' => $legacyMaximum,
                        'total_questions' => $legacyMaximum,
                    ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('classroom_implementations', function (Blueprint $table) {
            $table->dropColumn(['total_score', 'total_questions', 'passing_percentage']);
        });
    }
};
