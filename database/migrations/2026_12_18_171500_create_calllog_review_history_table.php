<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $connection = Schema::getConnection()->getName();

        if (!Schema::connection($connection)->hasTable('calllog_review_history')) {
            Schema::connection($connection)->create('calllog_review_history', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('review_id');
                $table->unsignedBigInteger('reviwed_by')->nullable();
                $table->timestamp('reviwed_at')->nullable();
                $table->timestamps();

                $table->index('review_id', 'calllog_review_history_review_id_index');
                $table->index('reviwed_by', 'calllog_review_history_reviwed_by_index');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('calllog_review_history');
    }
};
