<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $connection = Schema::getConnection()->getName();

        if (!Schema::connection($connection)->hasTable('user_attendance_settings')) {
            Schema::connection($connection)->create('user_attendance_settings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('param_id');
                $table->string('param_value', 255);
                $table->text('remarks')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'param_id'], 'user_attendance_settings_user_param_unique');
                $table->index('user_id');
                $table->index('param_id');
            });
        }
    }

    public function down(): void
    {
        // Preserve existing tenant data on rollback unless explicitly dropped manually
    }
};
