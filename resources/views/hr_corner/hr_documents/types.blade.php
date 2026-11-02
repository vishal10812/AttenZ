@extends('layouts.app')

@section('title', 'Document Types Master')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1 text-primary fw-bold">
                <i class="fa-solid fa-shapes me-2"></i>Document Types Master
            </h4>
            <p class="text-muted mb-0">Manage official letter types, numbering sequences, and approval settings</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addTypeModal">
                <i class="fa-solid fa-plus-circle me-1"></i> Add Document Type
            </button>
            <a href="{{ route('hr-documents.templates') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-file-code me-1"></i> View Templates
            </a>
            <a href="{{ route('hr-documents.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Documents
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-3" style="width: 50px;">#</th>
                            <th>Document Type Name</th>
                            <th>Code</th>
                            <th>Prefix</th>
                            <th>Templates</th>
                            <th>Issued Documents</th>
                            <th>Status</th>
                            <th class="text-end pe-3" style="width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documentTypes as $type)
                            <tr>
                                <td class="ps-3 text-muted small">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $type->document_type_name }}</div>
                                    <small class="text-muted">{{ $type->description ?: 'No description' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace">{{ $type->document_code }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary font-monospace">{{ $type->numbering_prefix ?: '-' }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info border border-info-subtle">
                                        {{ $type->templates_count }} {{ Str::plural('template', $type->templates_count) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-muted border">
                                        {{ $type->generated_documents_count }} issued
                                    </span>
                                </td>
                                <td>
                                    @if($type->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary edit-type-btn"
                                                data-id="{{ $type->id }}"
                                                data-name="{{ $type->document_type_name }}"
                                                data-code="{{ $type->document_code }}"
                                                data-prefix="{{ $type->numbering_prefix }}"
                                                data-description="{{ $type->description }}"
                                                data-approval="{{ $type->approval_required ? 1 : 0 }}"
                                                data-autonum="{{ $type->auto_numbering ? 1 : 0 }}"
                                                data-status="{{ $type->status ? 1 : 0 }}"
                                                title="Edit Type">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        @if($type->templates_count == 0 && $type->generated_documents_count == 0)
                                            <form action="{{ route('hr-documents.types.destroy', $type) }}" method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this document type?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Delete Type">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-shapes fa-3x mb-3 text-secondary opacity-50"></i>
                                    <h5>No Document Types Configured</h5>
                                    <p class="small mb-3">Add document types like Offer Letter, Appointment Order, or NDA.</p>
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addTypeModal">
                                        <i class="fa-solid fa-plus-circle me-1"></i> Add First Document Type
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- Add Document Type Modal --}}
<div class="modal fade" id="addTypeModal" tabindex="-1" aria-labelledby="addTypeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('hr-documents.types.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold" id="addTypeModalLabel">
                        <i class="fa-solid fa-plus-circle me-2 text-primary"></i>Add New Document Type
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Document Type Name <span class="text-danger">*</span></label>
                        <input type="text" name="document_type_name" class="form-control" placeholder="e.g. Non-Disclosure Agreement" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Code <span class="text-danger">*</span></label>
                            <input type="text" name="document_code" class="form-control text-uppercase" placeholder="e.g. NDA" maxlength="50" required>
                            <small class="text-muted">Unique identifier</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Prefix (Optional)</label>
                            <input type="text" name="numbering_prefix" class="form-control text-uppercase" placeholder="e.g. NDA" maxlength="20">
                            <small class="text-muted">e.g. NDA-2026-0001</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Brief summary of document purpose"></textarea>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="auto_numbering" value="1" id="autoNumCheck" checked>
                                <label class="form-check-label fw-semibold small" for="autoNumCheck">Auto Numbering</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="approval_required" value="1" id="approvalCheck">
                                <label class="form-check-label fw-semibold small" for="approvalCheck">Approval Required</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4">
                        <i class="fa-solid fa-save me-1"></i> Save Document Type
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Document Type Modal --}}
<div class="modal fade" id="editTypeModal" tabindex="-1" aria-labelledby="editTypeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editTypeForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold" id="editTypeModalLabel">
                        <i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Edit Document Type
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Document Type Name <span class="text-danger">*</span></label>
                        <input type="text" name="document_type_name" id="editTypeName" class="form-control" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Code <span class="text-danger">*</span></label>
                            <input type="text" name="document_code" id="editTypeCode" class="form-control text-uppercase" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Prefix</label>
                            <input type="text" name="numbering_prefix" id="editTypePrefix" class="form-control text-uppercase">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="editTypeDescription" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-4">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="auto_numbering" value="1" id="editAutoNum">
                                <label class="form-check-label fw-semibold small" for="editAutoNum">Auto Numbering</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="approval_required" value="1" id="editApproval">
                                <label class="form-check-label fw-semibold small" for="editApproval">Approval Req</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="status" value="1" id="editStatus">
                                <label class="form-check-label fw-semibold small" for="editStatus">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4">
                        <i class="fa-solid fa-save me-1"></i> Update Type
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editModal = new bootstrap.Modal(document.getElementById('editTypeModal'));
    const editForm = document.getElementById('editTypeForm');
    const editName = document.getElementById('editTypeName');
    const editCode = document.getElementById('editTypeCode');
    const editPrefix = document.getElementById('editTypePrefix');
    const editDesc = document.getElementById('editTypeDescription');
    const editAuto = document.getElementById('editAutoNum');
    const editAppr = document.getElementById('editApproval');
    const editStat = document.getElementById('editStatus');

    document.querySelectorAll('.edit-type-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            editForm.action = `{{ url('hr-corner/hr-documents/types') }}/${id}`;
            editName.value = this.getAttribute('data-name');
            editCode.value = this.getAttribute('data-code');
            editPrefix.value = this.getAttribute('data-prefix');
            editDesc.value = this.getAttribute('data-description');
            editAuto.checked = this.getAttribute('data-autonum') === '1';
            editAppr.checked = this.getAttribute('data-approval') === '1';
            editStat.checked = this.getAttribute('data-status') === '1';
            editModal.show();
        });
    });
});
</script>
@endsection
