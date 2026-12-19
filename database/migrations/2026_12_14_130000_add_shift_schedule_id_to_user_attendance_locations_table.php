<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_attendance_locations', function (Blueprint $table) {
            $table->foreignId('shift_schedule_id')
                ->nullable()
                ->after('attendance_location_id')
                ->constrained('shift_schedules')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('user_attendance_locations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('shift_schedule_id');
        });
    }
};
