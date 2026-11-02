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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no', 30)->unique();
            $table->string('subject', 500);
            $table->longText('description')->nullable();
            
            $table->unsignedBigInteger('requester_id')->nullable();
            $table->string('requester_name', 255)->nullable();
            $table->string('requester_email', 255)->nullable();
            $table->string('requester_mobile', 50)->nullable();
            
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('location_id')->nullable();
            
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('subcategory_id')->nullable();
            $table->unsignedBigInteger('service_id')->nullable();
            
            $table->enum('ticket_type', ['Incident', 'Service Request', 'Problem', 'Change Request', 'Task'])->default('Incident');
            $table->enum('source', ['Portal', 'Email', 'Phone', 'API', 'WhatsApp', 'Teams', 'Manual'])->default('Portal');
            $table->enum('priority', ['Low', 'Medium', 'High', 'Critical'])->default('Medium');
            $table->enum('impact', ['Low', 'Medium', 'High'])->default('Low');
            $table->enum('urgency', ['Low', 'Medium', 'High'])->default('Low');
            $table->enum('status', ['Open', 'Assigned', 'In Progress', 'On Hold', 'Pending User Input', 'Pending Vendor Input', 'Resolved', 'Closed', 'Cancelled'])->default('Open');
            
            $table->string('sub_status', 100)->nullable();
            
            $table->unsignedBigInteger('assigned_group_id')->nullable();
            $table->unsignedBigInteger('assigned_group_type_id')->nullable();
            $table->unsignedBigInteger('assigned_to')->nullable();
            
            $table->unsignedBigInteger('sla_id')->nullable();
            $table->boolean('sla_warning_sent')->default(0);
            
            $table->dateTime('response_due_at')->nullable();
            $table->dateTime('resolution_due_at')->nullable();
            
            $table->dateTime('first_response_at')->nullable();
            $table->dateTime('resolved_at')->nullable();
            $table->dateTime('closed_at')->nullable();
            
            $table->decimal('estimated_hours', 10, 2)->nullable();
            $table->decimal('actual_hours', 10, 2)->nullable();
            
            $table->string('email_message_id', 500)->nullable();
            $table->string('email_thread_id', 500)->nullable();
            
            $table->string('resolution_code', 100)->nullable();
            $table->longText('resolution_notes')->nullable();
            
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
