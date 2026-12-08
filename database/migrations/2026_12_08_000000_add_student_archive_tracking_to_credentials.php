
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rfid_cards', function (Blueprint $table) {
            $table->boolean('student_archive_deactivated')
                ->default(false)
                ->after('deactivated_at');
        });

        Schema::table('fingerprint_templates', function (Blueprint $table) {
            $table->boolean('student_archive_deactivated')
                ->default(false)
                ->after('deactivated_at');
        });
    }

    public function down(): void
    {
        Schema::table('fingerprint_templates', function (Blueprint $table) {
            $table->dropColumn('student_archive_deactivated');
        });

        Schema::table('rfid_cards', function (Blueprint $table) {
            $table->dropColumn('student_archive_deactivated');
        });
    }
};
