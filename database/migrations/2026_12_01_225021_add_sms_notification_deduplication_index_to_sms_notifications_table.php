<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sms_notifications', function (Blueprint $table) {
            $table->unique(
                ['attendance_id', 'guardian_id', 'event_type'],
                'sms_notifications_attendance_guardian_event_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('sms_notifications', function (Blueprint $table) {
            $table->dropUnique(
                'sms_notifications_attendance_guardian_event_unique'
            );
        });
    }
};
