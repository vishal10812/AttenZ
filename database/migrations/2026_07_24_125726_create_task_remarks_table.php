<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('task_remarks', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('task_id');

            $table->string('remark_type')->default('Task Update');

            $table->text('remarks');

            $table->text('task_update')->nullable();

            $table->unsignedBigInteger('created_by');

            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_remarks');
    }
};
