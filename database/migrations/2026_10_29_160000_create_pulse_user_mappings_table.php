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
        $createTableCallback = function (Blueprint $table) {
            $table->id();
            $table->string('asset_user_id', 191)->unique()->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('hostname', 191)->nullable();
            $table->string('status', 50)->default('unmapped')->index(); // 'mapped', 'unmapped'
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign key to users table if exists
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        };

        if (config()->has('database.connections.unione')) {
            try {
                if (!Schema::connection('unione')->hasTable('pulse_user_mappings')) {
                    Schema::connection('unione')->create('pulse_user_mappings', $createTableCallback);
                }
            } catch (\Throwable $e) {
                // Ignore if unione connection is unreachable
            }
        }

        if (!Schema::hasTable('pulse_user_mappings')) {
            Schema::create('pulse_user_mappings', $createTableCallback);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (config()->has('database.connections.unione')) {
            try {
                if (Schema::connection('unione')->hasTable('pulse_user_mappings')) {
                    Schema::connection('unione')->dropIfExists('pulse_user_mappings');
                }
            } catch (\Throwable $e) {
                // Ignore
            }
        }
        Schema::dropIfExists('pulse_user_mappings');
    }
};
