<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('schedules', 'classroom')) {
                $table->string('classroom', 20)->nullable()->after('year_level');
            }

            if (!Schema::hasColumn('schedules', 'class_end_month')) {
                $table->string('class_end_month', 20)->nullable()->after('semester');
            }
        });

        Schema::create('schedule_student', function (Blueprint $table) {
            $table->id();

            $table->foreignId('schedule_id')
                ->constrained('schedules')
                ->cascadeOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(
                ['schedule_id', 'student_id'],
                'schedule_student_unique'
            );

            $table->index('student_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_student');

        Schema::table('schedules', function (Blueprint $table) {
            if (Schema::hasColumn('schedules', 'classroom')) {
                $table->dropColumn('classroom');
            }

            if (Schema::hasColumn('schedules', 'class_end_month')) {
                $table->dropColumn('class_end_month');
            }
        });
    }
};