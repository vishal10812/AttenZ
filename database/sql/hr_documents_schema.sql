SET FOREIGN_KEY_CHECKS = 0;
 
DROP TABLE IF EXISTS generated_documents;
DROP TABLE IF EXISTS document_type_fields;
DROP TABLE IF EXISTS document_templates;
DROP TABLE IF EXISTS document_placeholders;
DROP TABLE IF EXISTS document_types;
 
SET FOREIGN_KEY_CHECKS = 1;
 
 
/***************************************************************
  1. DOCUMENT TYPES
****************************************************************/
 
CREATE TABLE document_types (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 
    document_type_name VARCHAR(150) NOT NULL,
    document_code VARCHAR(50) NOT NULL UNIQUE,
 
    description TEXT NULL,
 
    approval_required TINYINT(1) DEFAULT 0,
    auto_numbering TINYINT(1) DEFAULT 1,
 
    numbering_prefix VARCHAR(20) NULL,
 
    status TINYINT(1) DEFAULT 1,
 
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
 
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL
);
 
 
/***************************************************************
  2. DOCUMENT PLACEHOLDERS
****************************************************************/
 
CREATE TABLE document_placeholders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 
    placeholder_name VARCHAR(150) NOT NULL,
 
    placeholder_code VARCHAR(150) NOT NULL UNIQUE,
 
    source_table VARCHAR(100) NULL,
    source_column VARCHAR(100) NULL,
 
    description TEXT NULL,
 
    status TINYINT(1) DEFAULT 1,
 
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL
);
 
 
/***************************************************************
  3. DOCUMENT TEMPLATES
****************************************************************/
 
CREATE TABLE document_templates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 
    document_type_id BIGINT UNSIGNED NOT NULL,
 
    template_name VARCHAR(255) NOT NULL,
 
    version_no VARCHAR(20) DEFAULT '1.0',
 
    is_default TINYINT(1) DEFAULT 0,
 
    template_body LONGTEXT NOT NULL,
 
    status TINYINT(1) DEFAULT 1,
 
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
 
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
 
    CONSTRAINT fk_template_type
        FOREIGN KEY (document_type_id)
        REFERENCES document_types(id)
        ON DELETE CASCADE
);
 
 
/***************************************************************
  4. DOCUMENT TYPE CUSTOM FIELDS
****************************************************************/
 
CREATE TABLE document_type_fields (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 
    document_type_id BIGINT UNSIGNED NOT NULL,
 
    field_label VARCHAR(150) NOT NULL,
 
    field_code VARCHAR(150) NOT NULL,
 
    field_type ENUM(
        'text',
        'textarea',
        'number',
        'date',
        'dropdown'
    ) DEFAULT 'text',
 
    dropdown_values TEXT NULL,
 
    is_required TINYINT(1) DEFAULT 0,
 
    display_order INT DEFAULT 1,
 
    status TINYINT(1) DEFAULT 1,
 
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
 
    CONSTRAINT fk_document_type_fields
        FOREIGN KEY(document_type_id)
        REFERENCES document_types(id)
        ON DELETE CASCADE
);
 
 
/***************************************************************
  5. GENERATED DOCUMENTS
****************************************************************/
 
CREATE TABLE generated_documents (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 
    document_number VARCHAR(100) NOT NULL,
 
    employee_id BIGINT UNSIGNED NOT NULL,
 
    document_type_id BIGINT UNSIGNED NOT NULL,
 
    template_id BIGINT UNSIGNED NOT NULL,
 
    document_title VARCHAR(255) NULL,
 
    generated_file VARCHAR(500) NULL,
 
    custom_field_values JSON NULL,
 
    document_status ENUM(
        'Draft',
        'Pending Approval',
        'Approved',
        'Rejected',
        'Generated',
        'Emailed'
    ) DEFAULT 'Generated',
 
    generated_by BIGINT UNSIGNED NOT NULL,
 
    generated_at DATETIME NOT NULL,
 
    emailed_at DATETIME NULL,
 
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
 
    CONSTRAINT fk_generated_doc_type
        FOREIGN KEY(document_type_id)
        REFERENCES document_types(id),
 
    CONSTRAINT fk_generated_template
        FOREIGN KEY(template_id)
        REFERENCES document_templates(id)
);
 
 
/***************************************************************
  6. SAMPLE DOCUMENT TYPES
****************************************************************/
 
INSERT INTO document_types
(
document_type_name,
document_code,
description,
approval_required,
auto_numbering,
numbering_prefix
)
VALUES
 
(
'Offer Letter',
'OFFER',
'Employee Offer Letter',
1,
1,
'OFF'
),
 
(
'Appointment Letter',
'APPOINT',
'Appointment Letter',
1,
1,
'APP'
),
 
(
'Confirmation Letter',
'CONFIRM',
'Employee Confirmation',
1,
1,
'CONF'
),
 
(
'Salary Revision Letter',
'SALREV',
'Salary Hike / Increment Letter',
1,
1,
'SAL'
),
 
(
'Promotion Letter',
'PROMOTION',
'Promotion Communication',
1,
1,
'PRO'
),
 
(
'Warning Letter',
'WARNING',
'Disciplinary Warning',
1,
1,
'WRN'
),
 
(
'Experience Letter',
'EXPERIENCE',
'Experience Certificate',
0,
1,
'EXP'
),
 
(
'Relieving Letter',
'RELIEVING',
'Relieving Document',
0,
1,
'REL'
),
 
(
'Internship Completion Letter',
'INTERNCOMP',
'Intern Completion Certificate',
0,
1,
'INT'
),
 
(
'No Dues Certificate',
'NODUES',
'No Dues Clearance',
0,
1,
'NDC'
);
 
 
/***************************************************************
  7. SAMPLE PLACEHOLDERS
****************************************************************/
 
INSERT INTO document_placeholders
(
placeholder_name,
placeholder_code,
source_table,
source_column
)
VALUES
 
('Employee Name','{{employee_name}}','employees','employee_name'),
('Employee Code','{{employee_code}}','employees','employee_code'),
('Designation','{{designation}}','employees','designation'),
('Department','{{department}}','departments','department_name'),
('Branch','{{branch_name}}','branches','branch_name'),
('Manager Name','{{manager_name}}','employees','reporting_manager'),
('Joining Date','{{joining_date}}','employees','date_of_joining'),
('Employee Email','{{email}}','employees','email'),
('Mobile Number','{{mobile}}','employees','mobile'),
 
('Annual CTC','{{annual_ctc}}','employee_salary','annual_ctc'),
('Monthly Salary','{{monthly_salary}}','employee_salary','monthly_salary'),
 
('Company Name','{{company_name}}','settings','company_name'),
('Company Address','{{company_address}}','settings','company_address'),
 
('HR Name','{{hr_name}}','users','name'),
('Current Date','{{current_date}}',NULL,NULL),
('Effective Date','{{effective_date}}',NULL,NULL);
 
 
/***************************************************************
  8. SAMPLE OFFER LETTER TEMPLATE
****************************************************************/
 
INSERT INTO document_templates
(
document_type_id,
template_name,
version_no,
is_default,
template_body
)
VALUES
(
1,
'Standard Offer Letter',
'1.0',
1,
 
'<p>Date: {{current_date}}</p>
 
<p>Dear {{employee_name}},</p>
 
<p>
We are pleased to offer you the position of
{{designation}} with {{company_name}}.
</p>
 
<p>
Your annual CTC will be ₹{{annual_ctc}}.
</p>
 
<p>
Your joining date shall be {{joining_date}}.
</p>
 
<p>
Regards,<br>
{{hr_name}}
</p>'
);
 
 
/***************************************************************
  9. SAMPLE SALARY REVISION FIELDS
****************************************************************/
 
INSERT INTO document_type_fields
(
document_type_id,
field_label,
field_code,
field_type,
is_required,
display_order
)
VALUES
 
(
4,
'Old CTC',
'old_ctc',
'number',
1,
1
),
 
(
4,
'New CTC',
'new_ctc',
'number',
1,
2
),
 
(
4,
'Increment Percentage',
'increment_percentage',
'number',
1,
3
),
 
(
4,
'Effective Date',
'effective_date',
'date',
1,
4
);
 
 
/***************************************************************
  10. SAMPLE EXPERIENCE LETTER FIELDS
****************************************************************/
 
INSERT INTO document_type_fields
(
document_type_id,
field_label,
field_code,
field_type,
is_required,
display_order
)
VALUES
 
(
7,
'Last Working Date',
'last_working_date',
'date',
1,
1
),
 
(
7,
'Reporting Manager',
'reporting_manager',
'text',
0,
2
);
 
 
/***************************************************************
  11. SAMPLE WARNING LETTER FIELDS
****************************************************************/
 
INSERT INTO document_type_fields
(
document_type_id,
field_label,
field_code,
field_type,
is_required,
display_order
)
VALUES
 
(
6,
'Incident Date',
'incident_date',
'date',
1,
1
),
 
(
6,
'Warning Reason',
'warning_reason',
'textarea',
1,
2
),
 
(
6,
'Corrective Action',
'corrective_action',
'textarea',
0,
3
);
