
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
        /*
        |--------------------------------------------------------------------------
        | Add Program to Students
        |--------------------------------------------------------------------------
        |
        | The Students module stores the College / Academic Department.
        | Students will not be required to select a Course / Project.
        |
        */

        if (
            Schema::hasTable('students') &&
            ! Schema::hasColumn('students', 'program')
        ) {
            Schema::table('students', function (Blueprint $table) {
                $table->string('program', 150)
                    ->nullable()
                    ->after('student_id');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Add Program to Schedules
        |--------------------------------------------------------------------------
        |
        | The Schedule module stores:
        | - program: College / Academic Department
        | - course: Degree Program
        |
        | The existing course column is retained.
        |
        */

        if (
            Schema::hasTable('schedules') &&
            ! Schema::hasColumn('schedules', 'program')
        ) {
            Schema::table('schedules', function (Blueprint $table) {
                $table->string('program', 150)
                    ->nullable()
                    ->after('name');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Remove Program from Students
        |--------------------------------------------------------------------------
        */

        if (
            Schema::hasTable('students') &&
            Schema::hasColumn('students', 'program')
        ) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropColumn('program');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Remove Program from Schedules
        |--------------------------------------------------------------------------
        */

        if (
            Schema::hasTable('schedules') &&
            Schema::hasColumn('schedules', 'program')
        ) {
            Schema::table('schedules', function (Blueprint $table) {
                $table->dropColumn('program');
            });
        }
    }
};
