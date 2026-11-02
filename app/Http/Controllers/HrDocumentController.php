<?php

namespace App\Http\Controllers;

use App\Models\DocumentPlaceholder;
use App\Models\DocumentTemplate;
use App\Models\DocumentType;
use App\Models\GeneratedDocument;
use App\Models\User;
use App\Services\HrDocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HrDocumentController extends Controller
{
    protected HrDocumentService $documentService;

    public function __construct(HrDocumentService $documentService)
    {
        $this->documentService = $documentService;
    }

    /**
     * Display a listing of generated HR documents.
     */
    public function index(Request $request)
    {
        $query = GeneratedDocument::with([
            'employee.designation',
            'employee.team',
            'documentType',
            'template',
            'generator'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('document_number', 'like', "%{$search}%")
                    ->orWhere('document_title', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('document_type_id')) {
            $query->where('document_type_id', $request->document_type_id);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('document_status')) {
            $query->where('document_status', $request->document_status);
        }

        $documents = $query->latest('id')->paginate(15)->withQueryString();

        $documentTypes = DocumentType::where('status', true)->orderBy('document_type_name')->get();
        $employees = User::where('status', 1)->orderBy('name')->get(['id', 'name', 'email']);

        // Stats summary
        $stats = [
            'total' => GeneratedDocument::count(),
            'offers' => GeneratedDocument::whereHas('documentType', fn ($q) => $q->where('document_code', 'OFFER'))->count(),
            'appointments' => GeneratedDocument::whereHas('documentType', fn ($q) => $q->where('document_code', 'APPOINT'))->count(),
            'experience' => GeneratedDocument::whereHas('documentType', fn ($q) => $q->where('document_code', 'EXPERIENCE'))->count(),
            'warnings' => GeneratedDocument::whereHas('documentType', fn ($q) => $q->where('document_code', 'WARNING'))->count(),
        ];

        return view('hr_corner.hr_documents.index', compact('documents', 'documentTypes', 'employees', 'stats'));
    }

    /**
     * Show form to generate a new HR document.
     */
    public function create(Request $request)
    {
        $employees = User::where('status', 1)->orderBy('name')->get(['id', 'name', 'email']);
        $documentTypes = DocumentType::with(['customFields', 'templates'])
            ->where('status', true)
            ->orderBy('document_type_name')
            ->get();
        $placeholders = DocumentPlaceholder::where('status', true)->get();

        $selectedEmployeeId = $request->query('employee_id');
        $selectedTypeId = $request->query('document_type_id');

        return view('hr_corner.hr_documents.create', compact('employees', 'documentTypes', 'placeholders', 'selectedEmployeeId', 'selectedTypeId'));
    }

    /**
     * AJAX endpoint to fetch type metadata (custom fields, default templates, resolved placeholders).
     */
    public function getTypeData(DocumentType $documentType, Request $request)
    {
        $documentType->load(['customFields', 'templates']);

        $previewPlaceholders = [];
        if ($request->filled('employee_id')) {
            $employee = User::find($request->employee_id);
            if ($employee) {
                $previewPlaceholders = $this->documentService->resolvePlaceholders($employee);
            }
        }

        return response()->json([
            'document_type' => $documentType,
            'custom_fields' => $documentType->customFields,
            'templates' => $documentType->templates,
            'default_template_id' => $documentType->defaultTemplate?->id ?? $documentType->templates->first()?->id,
            'resolved_placeholders' => $previewPlaceholders,
        ]);
    }

    /**
     * AJAX endpoint to preview compiled HTML document.
     */
    public function preview(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:users,id',
            'template_id' => 'required|exists:document_templates,id',
        ]);

        $employee = User::findOrFail($request->employee_id);
        $template = DocumentTemplate::findOrFail($request->template_id);
        $customValues = $request->input('custom_fields', []);

        $placeholders = $this->documentService->resolvePlaceholders($employee, $customValues);
        $compiledHtml = $this->documentService->compileTemplate($template->template_body, $placeholders);

        return response()->json([
            'html' => $compiledHtml,
            'placeholders' => $placeholders,
        ]);
    }

    /**
     * Store and generate the official HR document.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'document_type_id' => 'required|exists:document_types,id',
            'template_id' => 'required|exists:document_templates,id',
            'document_title' => 'nullable|string|max:255',
            'document_status' => 'required|in:Draft,Pending Approval,Approved,Rejected,Generated,Emailed',
            'custom_fields' => 'nullable|array',
        ]);

        $employee = User::findOrFail($validated['employee_id']);
        $documentType = DocumentType::findOrFail($validated['document_type_id']);
        $template = DocumentTemplate::findOrFail($validated['template_id']);
        $customValues = $request->input('custom_fields', []);

        // Validate required custom fields for this document type
        $requiredFields = $documentType->customFields()->where('is_required', true)->get();
        foreach ($requiredFields as $field) {
            if (!isset($customValues[$field->field_code]) || trim((string) $customValues[$field->field_code]) === '') {
                return back()->withInput()->withErrors([
                    "custom_fields.{$field->field_code}" => "{$field->field_label} is required.",
                ]);
            }
        }

        $generatedDoc = $this->documentService->createGeneratedDocument(
            $employee,
            $documentType,
            $template,
            $customValues,
            $validated['document_title'] ?? null,
            $validated['document_status']
        );

        return redirect()->route('hr-documents.show', $generatedDoc)
            ->with('success', "Document {$generatedDoc->document_number} generated successfully.");
    }

    /**
     * Display a specific generated document.
     */
    public function show(GeneratedDocument $hr_document)
    {
        $hr_document->load(['employee.designation', 'employee.team', 'documentType', 'template', 'generator']);

        // Check if file exists
        $hasFile = $hr_document->generated_file && Storage::disk('public')->exists($hr_document->generated_file);

        return view('hr_corner.hr_documents.show', [
            'document' => $hr_document,
            'hasFile' => $hasFile,
        ]);
    }

    /**
     * Download or stream the generated PDF.
     */
    public function download(GeneratedDocument $hr_document)
    {
        if (!$hr_document->generated_file || !Storage::disk('public')->exists($hr_document->generated_file)) {
            return back()->with('error', 'The generated document file was not found.');
        }

        return Storage::disk('public')->download(
            $hr_document->generated_file,
            $hr_document->document_number . '.pdf'
        );
    }

    /**
     * View PDF inline in browser.
     */
    public function viewFile(GeneratedDocument $hr_document)
    {
        if (!$hr_document->generated_file || !Storage::disk('public')->exists($hr_document->generated_file)) {
            abort(404, 'File not found');
        }

        $file = Storage::disk('public')->get($hr_document->generated_file);

        return response($file, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $hr_document->document_number . '.pdf"',
        ]);
    }

    /**
     * Delete generated document.
     */
    public function destroy(GeneratedDocument $hr_document)
    {
        if ($hr_document->generated_file && Storage::disk('public')->exists($hr_document->generated_file)) {
            Storage::disk('public')->delete($hr_document->generated_file);
        }

        $hr_document->delete();

        return redirect()->route('hr-documents.index')
            ->with('success', 'Document deleted successfully.');
    }

    /**
     * Manage Document Templates.
     */
    public function templates()
    {
        $templates = DocumentTemplate::with('documentType')->orderBy('document_type_id')->get();
        $documentTypes = DocumentType::where('status', true)->get();
        $placeholders = DocumentPlaceholder::where('status', true)->get();

        return view('hr_corner.hr_documents.templates', compact('templates', 'documentTypes', 'placeholders'));
    }

    /**
     * Show form to create a new Document Template.
     */
    public function createTemplate()
    {
        $documentTypes = DocumentType::where('status', true)->orderBy('document_type_name')->get();
        $placeholders = DocumentPlaceholder::where('status', true)->get();

        return view('hr_corner.hr_documents.create_template', compact('documentTypes', 'placeholders'));
    }

    /**
     * Store a newly created Document Template.
     */
    public function storeTemplate(Request $request)
    {
        $validated = $request->validate([
            'document_type_id' => 'required|exists:document_types,id',
            'template_name' => 'required|string|max:255',
            'version_no' => 'required|string|max:20',
            'is_default' => 'nullable|boolean',
            'template_body' => 'required|string',
        ]);

        $validated['is_default'] = $request->boolean('is_default');
        $validated['status'] = true;
        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        if ($validated['is_default']) {
            DocumentTemplate::where('document_type_id', $validated['document_type_id'])
                ->update(['is_default' => false]);
        }

        DocumentTemplate::create($validated);

        return redirect()->route('hr-documents.templates')
            ->with('success', 'New document template created successfully.');
    }

    /**
     * Edit a Document Template.
     */
    public function editTemplate(DocumentTemplate $template)
    {
        $template->load('documentType');
        $placeholders = DocumentPlaceholder::where('status', true)->get();

        return view('hr_corner.hr_documents.edit_template', compact('template', 'placeholders'));
    }

    /**
     * Update a Document Template.
     */
    public function updateTemplate(Request $request, DocumentTemplate $template)
    {
        $validated = $request->validate([
            'template_name' => 'required|string|max:255',
            'version_no' => 'required|string|max:20',
            'is_default' => 'nullable|boolean',
            'template_body' => 'required|string',
        ]);

        $validated['is_default'] = $request->boolean('is_default');
        $validated['updated_by'] = Auth::id();

        if ($validated['is_default']) {
            DocumentTemplate::where('document_type_id', $template->document_type_id)
                ->where('id', '!=', $template->id)
                ->update(['is_default' => false]);
        }

        $template->update($validated);

        return redirect()->route('hr-documents.templates')
            ->with('success', 'Document template updated successfully.');
    }

    /**
     * Delete a Document Template.
     */
    public function destroyTemplate(DocumentTemplate $template)
    {
        if ($template->generatedDocuments()->exists()) {
            return back()->with('error', 'Cannot delete this template because existing generated documents are linked to it.');
        }

        $template->delete();

        return redirect()->route('hr-documents.templates')
            ->with('success', 'Document template deleted successfully.');
    }

    /**
     * Manage Document Types.
     */
    public function types()
    {
        $documentTypes = DocumentType::withCount(['templates', 'generatedDocuments'])->orderBy('document_type_name')->get();

        return view('hr_corner.hr_documents.types', compact('documentTypes'));
    }

    /**
     * Store a new Document Type.
     */
    public function storeType(Request $request)
    {
        $validated = $request->validate([
            'document_type_name' => 'required|string|max:150',
            'document_code' => 'required|string|max:50|unique:document_types,document_code',
            'numbering_prefix' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'approval_required' => 'nullable|boolean',
            'auto_numbering' => 'nullable|boolean',
        ]);

        $validated['document_code'] = strtoupper(trim($validated['document_code']));
        $validated['numbering_prefix'] = $validated['numbering_prefix'] ? strtoupper(trim($validated['numbering_prefix'])) : substr($validated['document_code'], 0, 4);
        $validated['approval_required'] = $request->boolean('approval_required');
        $validated['auto_numbering'] = $request->has('auto_numbering') ? $request->boolean('auto_numbering') : true;
        $validated['status'] = true;
        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        $type = DocumentType::create($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Document type created successfully.',
                'type' => $type,
            ]);
        }

        return redirect()->route('hr-documents.types')
            ->with('success', "Document type '{$type->document_type_name}' created successfully.");
    }

    /**
     * Update a Document Type.
     */
    public function updateType(Request $request, DocumentType $documentType)
    {
        $validated = $request->validate([
            'document_type_name' => 'required|string|max:150',
            'document_code' => 'required|string|max:50|unique:document_types,document_code,' . $documentType->id,
            'numbering_prefix' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'approval_required' => 'nullable|boolean',
            'auto_numbering' => 'nullable|boolean',
            'status' => 'nullable|boolean',
        ]);

        $validated['document_code'] = strtoupper(trim($validated['document_code']));
        if (!empty($validated['numbering_prefix'])) {
            $validated['numbering_prefix'] = strtoupper(trim($validated['numbering_prefix']));
        }
        $validated['approval_required'] = $request->boolean('approval_required');
        $validated['auto_numbering'] = $request->boolean('auto_numbering');
        $validated['status'] = $request->has('status') ? $request->boolean('status') : true;
        $validated['updated_by'] = Auth::id();

        $documentType->update($validated);

        return redirect()->route('hr-documents.types')
            ->with('success', "Document type '{$documentType->document_type_name}' updated successfully.");
    }

    /**
     * Delete a Document Type.
     */
    public function destroyType(DocumentType $documentType)
    {
        if ($documentType->templates()->exists() || $documentType->generatedDocuments()->exists()) {
            return back()->with('error', 'Cannot delete this document type because existing templates or issued documents are linked to it.');
        }

        $documentType->delete();

        return redirect()->route('hr-documents.types')
            ->with('success', 'Document type deleted successfully.');
    }
}
