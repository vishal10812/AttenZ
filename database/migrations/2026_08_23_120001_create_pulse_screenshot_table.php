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
        Schema::create('pulse_screenshot', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('asset_id');
            $table->bigInteger('user_id');
            $table->dateTime('capture_time');
            $table->string('file_name', 255);
            $table->string('file_path', 1000);
            $table->bigInteger('file_size_kb')->nullable();
            $table->integer('image_width')->nullable();
            $table->integer('image_height')->nullable();
            $table->string('upload_status', 20)->default('UPLOADED');
            $table->dateTime('created_on')->useCurrent();

            // Indexes
            $table->index('capture_time', 'idx_capture_time');
            $table->index(['asset_id', 'capture_time'], 'idx_asset_capture');
            $table->index(['user_id', 'capture_time'], 'idx_user_capture');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pulse_screenshot');
    }
};
