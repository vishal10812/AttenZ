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
        if (!Schema::hasTable('document_types')) {
            Schema::create('document_types', function (Blueprint $table) {
                $table->id();
                $table->string('document_type_name', 150);
                $table->string('document_code', 50)->unique();
                $table->text('description')->nullable();
                $table->boolean('approval_required')->default(false);
                $table->boolean('auto_numbering')->default(true);
                $table->string('numbering_prefix', 20)->nullable();
                $table->boolean('status')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('document_placeholders')) {
            Schema::create('document_placeholders', function (Blueprint $table) {
                $table->id();
                $table->string('placeholder_name', 150);
                $table->string('placeholder_code', 150)->unique();
                $table->string('source_table', 100)->nullable();
                $table->string('source_column', 100)->nullable();
                $table->text('description')->nullable();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('document_templates')) {
            Schema::create('document_templates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('document_type_id')->constrained('document_types')->cascadeOnDelete();
                $table->string('template_name', 255);
                $table->string('version_no', 20)->default('1.0');
                $table->boolean('is_default')->default(false);
                $table->longText('template_body');
                $table->boolean('status')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('document_type_fields')) {
            Schema::create('document_type_fields', function (Blueprint $table) {
                $table->id();
                $table->foreignId('document_type_id')->constrained('document_types')->cascadeOnDelete();
                $table->string('field_label', 150);
                $table->string('field_code', 150);
                $table->enum('field_type', ['text', 'textarea', 'number', 'date', 'dropdown'])->default('text');
                $table->text('dropdown_values')->nullable();
                $table->boolean('is_required')->default(false);
                $table->integer('display_order')->default(1);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('generated_documents')) {
            Schema::create('generated_documents', function (Blueprint $table) {
                $table->id();
                $table->string('document_number', 100);
                $table->unsignedBigInteger('employee_id');
                $table->foreignId('document_type_id')->constrained('document_types');
                $table->foreignId('template_id')->constrained('document_templates');
                $table->string('document_title', 255)->nullable();
                $table->string('generated_file', 500)->nullable();
                $table->json('custom_field_values')->nullable();
                $table->enum('document_status', [
                    'Draft',
                    'Pending Approval',
                    'Approved',
                    'Rejected',
                    'Generated',
                    'Emailed'
                ])->default('Generated');
                $table->unsignedBigInteger('generated_by');
                $table->dateTime('generated_at');
                $table->dateTime('emailed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generated_documents');
        Schema::dropIfExists('document_type_fields');
        Schema::dropIfExists('document_templates');
        Schema::dropIfExists('document_placeholders');
        Schema::dropIfExists('document_types');
    }
};
