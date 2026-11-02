<?php

namespace App\Services;

use App\Models\DocumentTemplate;
use App\Models\DocumentType;
use App\Models\EmployeeSalary;
use App\Models\GeneratedDocument;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HrDocumentService
{
    /**
     * Resolve all system and custom placeholders for an employee.
     */
    public function resolvePlaceholders(User $employee, array $customValues = []): array
    {
        $employee->loadMissing(['personalInfo', 'designation', 'team', 'manager']);

        // Fetch active salary if exists
        $salary = EmployeeSalary::where('employee_id', $employee->id)
            ->latest('effective_from')
            ->first();

        $annualCtc = $salary?->ctc_annual
            ? number_format((float) $salary->ctc_annual, 2)
            : ($customValues['annual_ctc'] ?? '0.00');

        $monthlySalary = $salary?->ctc_monthly
            ? number_format((float) $salary->ctc_monthly, 2)
            : ($customValues['monthly_salary'] ?? '0.00');

        $joiningDate = $employee->personalInfo?->date_of_join
            ? Carbon::parse($employee->personalInfo->date_of_join)->format('d-M-Y')
            : ($employee->created_at ? $employee->created_at->format('d-M-Y') : now()->format('d-M-Y'));

        $placeholders = [
            '{{employee_name}}' => $employee->name ?? 'Employee',
            '{{employee_code}}' => $employee->personalInfo?->emp_id ?? ('EMP-' . str_pad($employee->id, 4, '0', STR_PAD_LEFT)),
            '{{designation}}' => $employee->designation?->designation_name ?? 'Associate',
            '{{department}}' => $employee->team?->name ?? 'General',
            '{{branch_name}}' => 'Headquarters',
            '{{manager_name}}' => $employee->manager?->name ?? 'Management',
            '{{joining_date}}' => $joiningDate,
            '{{email}}' => $employee->email ?? '',
            '{{mobile}}' => $employee->offical_mobile ?? $employee->personal_mobile ?? '-',
            '{{annual_ctc}}' => $annualCtc,
            '{{monthly_salary}}' => $monthlySalary,
            '{{company_name}}' => config('app.name', 'AttenZ HR'),
            '{{company_address}}' => 'Corporate Tower, Business Park, Tech City',
            '{{hr_name}}' => Auth::check() ? Auth::user()->name : 'Human Resources Team',
            '{{current_date}}' => now()->format('d-M-Y'),
            '{{effective_date}}' => isset($customValues['effective_date'])
                ? Carbon::parse($customValues['effective_date'])->format('d-M-Y')
                : now()->format('d-M-Y'),
        ];

        // Merge any custom field values passed from form (wrap key in {{key}})
        foreach ($customValues as $key => $val) {
            $formattedKey = '{{' . trim($key, '{}') . '}}';
            $placeholders[$formattedKey] = is_null($val) ? '' : (string) $val;
        }

        return $placeholders;
    }

    /**
     * Replace placeholders in template body.
     */
    public function compileTemplate(string $templateBody, array $placeholders): string
    {
        return str_replace(array_keys($placeholders), array_values($placeholders), $templateBody);
    }

    /**
     * Generate unique document number using prefix and sequence.
     */
    public function generateDocumentNumber(DocumentType $documentType): string
    {
        $prefix = $documentType->numbering_prefix ?: 'DOC';
        $year = date('Y');

        $latest = GeneratedDocument::where('document_type_id', $documentType->id)
            ->where('document_number', 'LIKE', "{$prefix}-{$year}-%")
            ->latest('id')
            ->first();

        $nextSeq = 1;
        if ($latest && preg_match('/-(\d+)$/', $latest->document_number, $matches)) {
            $nextSeq = ((int) $matches[1]) + 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $year, $nextSeq);
    }

    /**
     * Generate PDF from compiled HTML content.
     */
    public function generatePdf(string $htmlContent, string $title, string $docNumber): string
    {
        $styledHtml = view('hr_corner.hr_documents.pdf_template', [
            'content' => $htmlContent,
            'title' => $title,
            'docNumber' => $docNumber,
        ])->render();

        $pdf = Pdf::loadHTML($styledHtml)
            ->setPaper('a4', 'portrait')
            ->setOption([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'sans-serif',
            ]);

        $fileName = 'hr_docs/' . Str::slug($docNumber) . '_' . time() . '.pdf';

        Storage::disk('public')->put($fileName, $pdf->output());

        return $fileName;
    }

    /**
     * Create a complete generated document.
     */
    public function createGeneratedDocument(
        User $employee,
        DocumentType $documentType,
        DocumentTemplate $template,
        array $customValues = [],
        ?string $customTitle = null,
        string $status = 'Generated'
    ): GeneratedDocument {
        $placeholders = $this->resolvePlaceholders($employee, $customValues);
        $compiledBody = $this->compileTemplate($template->template_body, $placeholders);

        $docNumber = $this->generateDocumentNumber($documentType);
        $title = $customTitle ?: ($documentType->document_type_name . ' - ' . $employee->name);

        $filePath = $this->generatePdf($compiledBody, $title, $docNumber);

        return GeneratedDocument::create([
            'document_number' => $docNumber,
            'employee_id' => $employee->id,
            'document_type_id' => $documentType->id,
            'template_id' => $template->id,
            'document_title' => $title,
            'generated_file' => $filePath,
            'custom_field_values' => $customValues,
            'document_status' => $status,
            'generated_by' => Auth::id() ?: $employee->id,
            'generated_at' => now(),
        ]);
    }
}
