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
        Schema::create('personal_infos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->date('dob')->nullable();

            $table->enum('gender', [
                'Male',
                'Female',
                'Other'
            ])->nullable();

            $table->date('date_of_join')->nullable();

            $table->date('marriage_anniversary')->nullable();

            $table->enum('marital_status', [
                'Single',
                'Married',
                'Divorced',
                'Widowed'
            ])->nullable();

            $table->string('aadhar_no', 20)->nullable();
            $table->string('pan_no', 20)->nullable();

            $table->string('esic_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('acc_number')->nullable();
            $table->string('ifsc_number')->nullable();
            $table->string('toc')->nullable();
            $table->string('qualification')->nullable();

            $table->string('blood_group')->nullable();
            $table->string('category')->nullable();
            $table->string('passport_no', 20)->nullable();
            $table->date('passport_issue_date')->nullable();
            $table->date('passport_expiry_date')->nullable();
            $table->string('place_issue', 50)->nullable();
            $table->string('remarks', 50)->nullable();






            // $table->string('emergency_contact_number')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_infos');
    }
};
