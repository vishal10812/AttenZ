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
        Schema::create('ticket_conversations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_id');
            $table->longText('message');
            $table->tinyInteger('is_public')->default(1);
            $table->unsignedBigInteger('posted_by')->nullable();
            $table->string('posted_by_name', 255)->nullable();
            $table->enum('communication_type', ['Comment', 'Email', 'Note', 'System'])->default('Comment');
            $table->timestamp('created_at')->useCurrent();

            $table->index('ticket_id', 'idx_ticket');
            $table->foreign('ticket_id')->references('id')->on('tickets')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_conversations');
    }
};
