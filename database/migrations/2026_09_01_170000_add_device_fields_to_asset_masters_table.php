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
        Schema::table('asset_masters', function (Blueprint $table) {
            if (!Schema::hasColumn('asset_masters', 'policy_id')) {
                $table->foreignId('policy_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('policies')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('asset_masters', 'device_type')) {
                $table->enum('device_type', ['official', 'personal'])
                    ->default('official')
                    ->after('policy_id');
            }

            if (!Schema::hasColumn('asset_masters', 'device_uuid')) {
                $table->string('device_uuid', 255)->nullable()->after('device_type');
            }

            if (!Schema::hasColumn('asset_masters', 'device_imei')) {
                $table->string('device_imei', 255)->nullable()->after('device_uuid');
            }

            if (!Schema::hasColumn('asset_masters', 'android_version')) {
                $table->string('android_version', 50)->nullable()->after('device_imei');
            }

            if (!Schema::hasColumn('asset_masters', 'fcm_token')) {
                $table->longText('fcm_token')->nullable()->after('android_version');
            }

            if (!Schema::hasColumn('asset_masters', 'allowed_apps')) {
                $table->json('allowed_apps')->nullable()->after('fcm_token');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_masters', function (Blueprint $table) {
            if (Schema::hasColumn('asset_masters', 'policy_id')) {
                $table->dropForeign(['policy_id']);
                $table->dropColumn('policy_id');
            }

            $columnsToDrop = array_filter([
                Schema::hasColumn('asset_masters', 'device_type') ? 'device_type' : null,
                Schema::hasColumn('asset_masters', 'device_uuid') ? 'device_uuid' : null,
                Schema::hasColumn('asset_masters', 'device_imei') ? 'device_imei' : null,
                Schema::hasColumn('asset_masters', 'android_version') ? 'android_version' : null,
                Schema::hasColumn('asset_masters', 'fcm_token') ? 'fcm_token' : null,
                Schema::hasColumn('asset_masters', 'allowed_apps') ? 'allowed_apps' : null,
            ]);

            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
