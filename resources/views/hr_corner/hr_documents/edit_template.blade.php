@extends('layouts.app')

@section('title', 'Edit Template: ' . $template->template_name)

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1 text-primary fw-bold">
                <i class="fa-solid fa-pen-nib me-2"></i>Edit Template
            </h4>
            <p class="text-muted mb-0">Modify template body and placeholders for {{ $template->documentType?->document_type_name }}</p>
        </div>
        <a href="{{ route('hr-documents.templates') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Templates
        </a>
    </div>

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

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="card-title mb-0 fw-bold text-dark">Template Content & Settings</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('hr-documents.templates.update', $template) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Template Name <span class="text-danger">*</span></label>
                                <input type="text" name="template_name" value="{{ old('template_name', $template->template_name) }}"
                                       class="form-control" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Version <span class="text-danger">*</span></label>
                                <input type="text" name="version_no" value="{{ old('version_no', $template->version_no) }}"
                                       class="form-control" required>
                            </div>

                            <div class="col-md-3 d-flex align-items-end">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_default" value="1" id="isDefaultCheck"
                                        {{ old('is_default', $template->is_default) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="isDefaultCheck">Set as Default</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-semibold mb-0">Template Body (HTML Supported) <span class="text-danger">*</span></label>
                                <small class="text-muted">Use placeholders like <code>@{{employee_name}}</code></small>
                            </div>
                            <textarea name="template_body" id="templateBodyTextarea" class="form-control font-monospace" rows="18" required>{{ old('template_body', $template->template_body) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('hr-documents.templates') }}" class="btn btn-light">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fa-solid fa-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Cheatsheet Sidebar --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-tags me-2 text-warning"></i>Available Placeholders
                    </h6>
                    <small class="text-muted">Click any tag to insert it into the template body</small>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush small" style="max-height: 550px; overflow-y: auto;">
                        @foreach($placeholders as $ph)
                            <button type="button" class="list-group-item list-group-item-action placeholder-item d-flex justify-content-between align-items-center"
                                    data-code="{{ $ph->placeholder_code }}">
                                <div>
                                    <span class="badge bg-secondary-subtle text-secondary font-monospace">
                                        {{ $ph->placeholder_code }}
                                    </span>
                                    <div class="text-muted mt-1 small">{{ $ph->placeholder_name }}</div>
                                </div>
                                <i class="fa-solid fa-plus text-primary small"></i>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const textarea = document.getElementById('templateBodyTextarea');
    document.querySelectorAll('.placeholder-item').forEach(btn => {
        btn.addEventListener('click', function () {
            const code = this.getAttribute('data-code');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            textarea.value = text.substring(0, start) + code + text.substring(end);
            textarea.focus();
            textarea.selectionStart = textarea.selectionEnd = start + code.length;
        });
    });
});
</script>
@endsection
