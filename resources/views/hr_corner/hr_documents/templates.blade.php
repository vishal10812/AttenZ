@extends('layouts.app')

@section('title', 'HR Document Templates')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1 text-primary fw-bold">
                <i class="fa-solid fa-file-code me-2"></i>HR Document Templates
            </h4>
            <p class="text-muted mb-0">Manage standard wording, placeholders, and formats for official company letters</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('hr-documents.types') }}" class="btn btn-outline-primary">
                <i class="fa-solid fa-tags me-1"></i> Document Types
            </a>
            <a href="{{ route('hr-documents.templates.create') }}" class="btn btn-primary shadow-sm">
                <i class="fa-solid fa-plus-circle me-1"></i> Add Template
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

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-3" style="width: 50px;">#</th>
                            <th>Template Name</th>
                            <th>Document Type</th>
                            <th>Version</th>
                            <th>Default</th>
                            <th>Last Updated</th>
                            <th class="text-end pe-3" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($templates as $template)
                            <tr>
                                <td class="ps-3 text-muted small">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $template->template_name }}</div>
                                    <small class="text-muted">{{ Str::limit(strip_tags($template->template_body), 80) }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        {{ $template->documentType?->document_type_name }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">v{{ $template->version_no }}</span>
                                </td>
                                <td>
                                    @if($template->is_default)
                                        <span class="badge bg-success">Yes</span>
                                    @else
                                        <span class="badge bg-light text-muted border">No</span>
                                    @endif
                                </td>
                                <td class="small text-muted">
                                    {{ $template->updated_at?->format('d M, Y') ?? '-' }}
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('hr-documents.templates.edit', $template) }}"
                                           class="btn btn-outline-primary" title="Edit Template">
                                            <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                        </a>
                                        <form action="{{ route('hr-documents.templates.destroy', $template) }}" method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this template?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete Template">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-file-code fa-3x mb-3 text-secondary opacity-50"></i>
                                    <h5>No Templates Found</h5>
                                    <p class="small mb-3">Add standard templates for offer letters, appointment orders, warnings, and more.</p>
                                    <a href="{{ route('hr-documents.templates.create') }}" class="btn btn-sm btn-primary">
                                        <i class="fa-solid fa-plus-circle me-1"></i> Add First Template
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
