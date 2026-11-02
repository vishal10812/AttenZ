<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HrDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Document Types
        $documentTypes = [
            ['id' => 1, 'document_type_name' => 'Offer Letter', 'document_code' => 'OFFER', 'description' => 'Employee Offer Letter', 'approval_required' => 1, 'auto_numbering' => 1, 'numbering_prefix' => 'OFF'],
            ['id' => 2, 'document_type_name' => 'Appointment Letter', 'document_code' => 'APPOINT', 'description' => 'Appointment Letter', 'approval_required' => 1, 'auto_numbering' => 1, 'numbering_prefix' => 'APP'],
            ['id' => 3, 'document_type_name' => 'Confirmation Letter', 'document_code' => 'CONFIRM', 'description' => 'Employee Confirmation', 'approval_required' => 1, 'auto_numbering' => 1, 'numbering_prefix' => 'CONF'],
            ['id' => 4, 'document_type_name' => 'Salary Revision Letter', 'document_code' => 'SALREV', 'description' => 'Salary Hike / Increment Letter', 'approval_required' => 1, 'auto_numbering' => 1, 'numbering_prefix' => 'SAL'],
            ['id' => 5, 'document_type_name' => 'Promotion Letter', 'document_code' => 'PROMOTION', 'description' => 'Promotion Communication', 'approval_required' => 1, 'auto_numbering' => 1, 'numbering_prefix' => 'PRO'],
            ['id' => 6, 'document_type_name' => 'Warning Letter', 'document_code' => 'WARNING', 'description' => 'Disciplinary Warning', 'approval_required' => 1, 'auto_numbering' => 1, 'numbering_prefix' => 'WRN'],
            ['id' => 7, 'document_type_name' => 'Experience Letter', 'document_code' => 'EXPERIENCE', 'description' => 'Experience Certificate', 'approval_required' => 0, 'auto_numbering' => 1, 'numbering_prefix' => 'EXP'],
            ['id' => 8, 'document_type_name' => 'Relieving Letter', 'document_code' => 'RELIEVING', 'description' => 'Relieving Document', 'approval_required' => 0, 'auto_numbering' => 1, 'numbering_prefix' => 'REL'],
            ['id' => 9, 'document_type_name' => 'Internship Completion Letter', 'document_code' => 'INTERNCOMP', 'description' => 'Intern Completion Certificate', 'approval_required' => 0, 'auto_numbering' => 1, 'numbering_prefix' => 'INT'],
            ['id' => 10, 'document_type_name' => 'No Dues Certificate', 'document_code' => 'NODUES', 'description' => 'No Dues Clearance', 'approval_required' => 0, 'auto_numbering' => 1, 'numbering_prefix' => 'NDC'],
        ];

        foreach ($documentTypes as $type) {
            DB::table('document_types')->updateOrInsert(['id' => $type['id']], $type);
        }

        // 2. Placeholders
        $placeholders = [
            ['placeholder_name' => 'Employee Name', 'placeholder_code' => '{{employee_name}}', 'source_table' => 'employees', 'source_column' => 'employee_name'],
            ['placeholder_name' => 'Employee Code', 'placeholder_code' => '{{employee_code}}', 'source_table' => 'employees', 'source_column' => 'employee_code'],
            ['placeholder_name' => 'Designation', 'placeholder_code' => '{{designation}}', 'source_table' => 'employees', 'source_column' => 'designation'],
            ['placeholder_name' => 'Department', 'placeholder_code' => '{{department}}', 'source_table' => 'departments', 'source_column' => 'department_name'],
            ['placeholder_name' => 'Branch', 'placeholder_code' => '{{branch_name}}', 'source_table' => 'branches', 'source_column' => 'branch_name'],
            ['placeholder_name' => 'Manager Name', 'placeholder_code' => '{{manager_name}}', 'source_table' => 'employees', 'source_column' => 'reporting_manager'],
            ['placeholder_name' => 'Joining Date', 'placeholder_code' => '{{joining_date}}', 'source_table' => 'employees', 'source_column' => 'date_of_joining'],
            ['placeholder_name' => 'Employee Email', 'placeholder_code' => '{{email}}', 'source_table' => 'employees', 'source_column' => 'email'],
            ['placeholder_name' => 'Mobile Number', 'placeholder_code' => '{{mobile}}', 'source_table' => 'employees', 'source_column' => 'mobile'],
            ['placeholder_name' => 'Annual CTC', 'placeholder_code' => '{{annual_ctc}}', 'source_table' => 'employee_salary', 'source_column' => 'annual_ctc'],
            ['placeholder_name' => 'Monthly Salary', 'placeholder_code' => '{{monthly_salary}}', 'source_table' => 'employee_salary', 'source_column' => 'monthly_salary'],
            ['placeholder_name' => 'Company Name', 'placeholder_code' => '{{company_name}}', 'source_table' => 'settings', 'source_column' => 'company_name'],
            ['placeholder_name' => 'Company Address', 'placeholder_code' => '{{company_address}}', 'source_table' => 'settings', 'source_column' => 'company_address'],
            ['placeholder_name' => 'HR Name', 'placeholder_code' => '{{hr_name}}', 'source_table' => 'users', 'source_column' => 'name'],
            ['placeholder_name' => 'Current Date', 'placeholder_code' => '{{current_date}}', 'source_table' => null, 'source_column' => null],
            ['placeholder_name' => 'Effective Date', 'placeholder_code' => '{{effective_date}}', 'source_table' => null, 'source_column' => null],
        ];

        foreach ($placeholders as $placeholder) {
            DB::table('document_placeholders')->updateOrInsert(['placeholder_code' => $placeholder['placeholder_code']], $placeholder);
        }

        // 3. Custom Fields
        $fields = [
            ['document_type_id' => 4, 'field_label' => 'Old CTC', 'field_code' => 'old_ctc', 'field_type' => 'number', 'is_required' => 1, 'display_order' => 1],
            ['document_type_id' => 4, 'field_label' => 'New CTC', 'field_code' => 'new_ctc', 'field_type' => 'number', 'is_required' => 1, 'display_order' => 2],
            ['document_type_id' => 4, 'field_label' => 'Increment Percentage', 'field_code' => 'increment_percentage', 'field_type' => 'number', 'is_required' => 1, 'display_order' => 3],
            ['document_type_id' => 4, 'field_label' => 'Effective Date', 'field_code' => 'effective_date', 'field_type' => 'date', 'is_required' => 1, 'display_order' => 4],

            ['document_type_id' => 7, 'field_label' => 'Last Working Date', 'field_code' => 'last_working_date', 'field_type' => 'date', 'is_required' => 1, 'display_order' => 1],
            ['document_type_id' => 7, 'field_label' => 'Reporting Manager', 'field_code' => 'reporting_manager', 'field_type' => 'text', 'is_required' => 0, 'display_order' => 2],

            ['document_type_id' => 6, 'field_label' => 'Incident Date', 'field_code' => 'incident_date', 'field_type' => 'date', 'is_required' => 1, 'display_order' => 1],
            ['document_type_id' => 6, 'field_label' => 'Warning Reason', 'field_code' => 'warning_reason', 'field_type' => 'textarea', 'is_required' => 1, 'display_order' => 2],
            ['document_type_id' => 6, 'field_label' => 'Corrective Action', 'field_code' => 'corrective_action', 'field_type' => 'textarea', 'is_required' => 0, 'display_order' => 3],
        ];

        foreach ($fields as $field) {
            DB::table('document_type_fields')->updateOrInsert([
                'document_type_id' => $field['document_type_id'],
                'field_code' => $field['field_code'],
            ], $field);
        }
    }
}
