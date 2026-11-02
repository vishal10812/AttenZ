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
        Schema::create('leave_requests', function (Blueprint $table) {

            $table->id();

            $table->foreignId('leave_type_id')
                ->constrained('leave_types')
                ->cascadeOnDelete();


            $table->enum('duration', [
                'Full Day',
                'First Half',
                'Second Half',
            ])->default('Full Day');


            $table->date('start_date');

            $table->date('end_date');


            // Leave calculation
            $table->decimal('leave_days', 5, 2)
                ->default(0);

            $table->decimal('paid_days', 5, 2)
                ->default(0);

            $table->decimal('lwp_days', 5, 2)
                ->default(0);



            $table->text('remarks')
                ->nullable();


            $table->enum('status', [
                'submitted',
                'approved',
                'rejected',
                'cancelled'
            ])->default('submitted');


            $table->text('manager_remarks')
                ->nullable();


            $table->timestamp('manager_action_at')
                ->nullable();


            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();


            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();


            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
