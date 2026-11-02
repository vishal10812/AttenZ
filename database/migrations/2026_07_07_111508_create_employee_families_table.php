<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_families', function (Blueprint $table) {

            $table->id();

            $table->foreignId('employee_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('relationship_id')->constrained('family_relationships');

            $table->string('member_name', 200);
            $table->string('gender', 20)->nullable();
            $table->date('date_of_birth')->nullable();

            $table->string('mobile_no', 20)->nullable();
            $table->string('occupation', 100)->nullable();

            $table->boolean('is_dependent')->default(true);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_families');
    }
};
