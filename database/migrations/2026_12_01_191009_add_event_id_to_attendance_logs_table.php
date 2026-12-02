
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('attendance_logs', 'event_id')) {
            Schema::table('attendance_logs', function (Blueprint $table) {
                $table->uuid('event_id')->nullable()->unique();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('attendance_logs', 'event_id')) {
            Schema::table('attendance_logs', function (Blueprint $table) {
                $table->dropUnique(['event_id']);
                $table->dropColumn('event_id');
            });
        }
    }
};
