@extends('layouts.app')

@section('title', 'Generate HR Document')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1 text-primary fw-bold">
                <i class="fa-solid fa-file-circle-plus me-2"></i>Generate HR Document
            </h4>
            <p class="text-muted mb-0">Create personalized letters and official documents using templates and employee data</p>
        </div>
        <a href="{{ route('hr-documents.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Documents
        </a>
    </div>

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please resolve the following errors:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        {{-- Form Column --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Document Details
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('hr-documents.store') }}" method="POST" id="generateDocForm">
                        @csrf

                        <div class="row g-3">
                            {{-- Employee Selection --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Employee <span class="text-danger">*</span></label>
                                <select name="employee_id" id="employeeSelect" class="form-select @error('employee_id') is-invalid @enderror" required>
                                    <option value="">Select Employee...</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}"
                                            {{ old('employee_id', $selectedEmployeeId) == $emp->id ? 'selected' : '' }}>
                                            {{ $emp->name }} ({{ $emp->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Document Type Selection --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Document Type <span class="text-danger">*</span></label>
                                <select name="document_type_id" id="documentTypeSelect" class="form-select @error('document_type_id') is-invalid @enderror" required>
                                    <option value="">Select Document Type...</option>
                                    @foreach($documentTypes as $type)
                                        <option value="{{ $type->id }}"
                                            data-prefix="{{ $type->numbering_prefix }}"
                                            {{ old('document_type_id', $selectedTypeId) == $type->id ? 'selected' : '' }}>
                                            {{ $type->document_type_name }} [{{ $type->document_code }}]
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Template Selection --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Document Template <span class="text-danger">*</span></label>
                                <select name="template_id" id="templateSelect" class="form-select @error('template_id') is-invalid @enderror" required>
                                    <option value="">Select template after selecting document type...</option>
                                </select>
                                <small class="text-muted" id="templateNotice"></small>
                            </div>

                            {{-- Document Title --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Custom Document Title (Optional)</label>
                                <input type="text" name="document_title" id="documentTitleInput"
                                       value="{{ old('document_title') }}"
                                       class="form-control" placeholder="e.g. Offer Letter - John Doe">
                            </div>

                            {{-- Document Status --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select name="document_status" class="form-select" required>
                                    <option value="Generated" {{ old('document_status', 'Generated') == 'Generated' ? 'selected' : '' }}>Generated (Ready)</option>
                                    <option value="Draft" {{ old('document_status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="Pending Approval" {{ old('document_status') == 'Pending Approval' ? 'selected' : '' }}>Pending Approval</option>
                                    <option value="Approved" {{ old('document_status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                                </select>
                            </div>
                        </div>

                        {{-- Dynamic Custom Fields Section --}}
                        <div id="customFieldsSection" class="mt-4 pt-3 border-top d-none">
                            <h6 class="fw-bold text-dark mb-3">
                                <i class="fa-solid fa-list-check me-2 text-primary"></i>Custom Fields For This Document
                            </h6>
                            <div class="row g-3" id="customFieldsContainer">
                                {{-- Dynamically populated via JavaScript --}}
                            </div>
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <button type="button" id="previewBtn" class="btn btn-outline-primary">
                                <i class="fa-solid fa-eye me-1"></i> Preview Document
                            </button>
                            <div class="d-flex gap-2">
                                <a href="{{ route('hr-documents.index') }}" class="btn btn-light">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4 fw-bold">
                                    <i class="fa-solid fa-bolt me-1"></i> Generate & Save Document
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Helper Column: Available Placeholders --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-wand-magic-sparkles me-2 text-warning"></i>Auto-Mapped Placeholders
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush small" style="max-height: 480px; overflow-y: auto;">
                        @foreach($placeholders as $ph)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-secondary-subtle text-secondary font-monospace">
                                        {{ $ph->placeholder_code }}
                                    </span>
                                    <div class="text-muted mt-1 small">{{ $ph->placeholder_name }}</div>
                                </div>
                                <span class="badge bg-light text-muted border">Auto</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Preview Modal --}}
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold" id="previewModalLabel">
                    <i class="fa-solid fa-file-lines me-2 text-primary"></i>Document Live Preview
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white" id="previewModalBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="text-muted mt-2">Compiling document template...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const docTypeSelect = document.getElementById('documentTypeSelect');
    const employeeSelect = document.getElementById('employeeSelect');
    const templateSelect = document.getElementById('templateSelect');
    const customFieldsSection = document.getElementById('customFieldsSection');
    const customFieldsContainer = document.getElementById('customFieldsContainer');
    const previewBtn = document.getElementById('previewBtn');
    const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
    const previewModalBody = document.getElementById('previewModalBody');

    function loadTypeData() {
        const typeId = docTypeSelect.value;
        const employeeId = employeeSelect.value;

        if (!typeId) {
            templateSelect.innerHTML = '<option value="">Select document type first...</option>';
            customFieldsSection.classList.add('d-none');
            customFieldsContainer.innerHTML = '';
            return;
        }

        fetch(`{{ url('hr-corner/hr-documents/type-data') }}/${typeId}?employee_id=${employeeId}`)
            .then(res => res.json())
            .then(data => {
                // Populate templates
                templateSelect.innerHTML = '';
                if (data.templates && data.templates.length > 0) {
                    data.templates.forEach(t => {
                        const opt = document.createElement('option');
                        opt.value = t.id;
                        opt.textContent = `${t.template_name} (v${t.version_no})${t.is_default ? ' [Default]' : ''}`;
                        if (t.id == data.default_template_id) {
                            opt.selected = true;
                        }
                        templateSelect.appendChild(opt);
                    });
                } else {
                    templateSelect.innerHTML = '<option value="">No templates found for this type</option>';
                }

                // Populate custom fields
                customFieldsContainer.innerHTML = '';
                if (data.custom_fields && data.custom_fields.length > 0) {
                    customFieldsSection.classList.remove('d-none');
                    data.custom_fields.forEach(field => {
                        const col = document.createElement('div');
                        col.className = 'col-md-6';

                        let inputHtml = '';
                        const reqMark = field.is_required ? '<span class="text-danger">*</span>' : '';
                        const requiredAttr = field.is_required ? 'required' : '';

                        if (field.field_type === 'textarea') {
                            inputHtml = `<textarea name="custom_fields[${field.field_code}]" class="form-control" rows="3" ${requiredAttr} placeholder="Enter ${field.field_label}"></textarea>`;
                        } else if (field.field_type === 'date') {
                            inputHtml = `<input type="date" name="custom_fields[${field.field_code}]" class="form-control" ${requiredAttr}>`;
                        } else if (field.field_type === 'number') {
                            inputHtml = `<input type="number" step="any" name="custom_fields[${field.field_code}]" class="form-control" ${requiredAttr} placeholder="0.00">`;
                        } else if (field.field_type === 'dropdown') {
                            const options = (field.dropdown_values || '').split(',').map(v => v.trim());
                            let optHtml = `<option value="">Select...</option>`;
                            options.forEach(o => { optHtml += `<option value="${o}">${o}</option>`; });
                            inputHtml = `<select name="custom_fields[${field.field_code}]" class="form-select" ${requiredAttr}>${optHtml}</select>`;
                        } else {
                            inputHtml = `<input type="text" name="custom_fields[${field.field_code}]" class="form-control" ${requiredAttr} placeholder="Enter ${field.field_label}">`;
                        }

                        col.innerHTML = `
                            <label class="form-label fw-semibold small">${field.field_label} ${reqMark}</label>
                            ${inputHtml}
                        `;
                        customFieldsContainer.appendChild(col);
                    });
                } else {
                    customFieldsSection.classList.add('d-none');
                }
            })
            .catch(err => console.error(err));
    }

    docTypeSelect.addEventListener('change', loadTypeData);
    employeeSelect.addEventListener('change', function () {
        if (docTypeSelect.value) {
            loadTypeData();
        }
    });

    if (docTypeSelect.value) {
        loadTypeData();
    }

    // Preview click
    previewBtn.addEventListener('click', function () {
        const employeeId = employeeSelect.value;
        const templateId = templateSelect.value;

        if (!employeeId || !templateId) {
            alert('Please select both an Employee and a Document Template to preview.');
            return;
        }

        previewModal.show();
        previewModalBody.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="text-muted mt-2">Compiling document template...</p>
            </div>
        `;

        const form = document.getElementById('generateDocForm');
        const formData = new FormData(form);

        fetch(`{{ route('hr-documents.preview') }}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.html) {
                previewModalBody.innerHTML = `
                    <div class="p-3 border rounded bg-light mb-3">
                        <div class="small text-muted mb-1">Company Letterhead Simulation</div>
                        <div class="h5 fw-bold text-primary mb-0">{{ config('app.name', 'AttenZ') }}</div>
                    </div>
                    <div class="p-3 bg-white border rounded shadow-sm">
                        ${data.html}
                    </div>
                `;
            } else {
                previewModalBody.innerHTML = `<div class="alert alert-danger">Failed to compile preview.</div>`;
            }
        })
        .catch(err => {
            previewModalBody.innerHTML = `<div class="alert alert-danger">Error: ${err.message}</div>`;
        });
    });
});
</script>
@endsection
