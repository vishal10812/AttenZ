@extends('layouts.app')

@section('title', 'Raise a Ticket')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white py-3">
                        <h3 class="card-title h5 mb-0 fw-bold"><i class="fa-solid fa-ticket-simple me-2"></i>Raise a New
                            Ticket</h3>
                    </div>
                    <div class="card-body p-4 bg-white">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger mb-4">
                                <h6 class="fw-bold"><i class="fa-solid fa-triangle-exclamation me-2"></i>Please correct the
                                    errors below:</h6>
                                <ul class="mb-0 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation">
                            @csrf

                            <!-- User Profile Information (Read-only for audit integrity) -->
                            <div class="bg-light p-3 rounded-3 mb-4 border border-light-subtle">
                                <h5 class="h6 fw-bold text-secondary mb-3 uppercase tracking-wider"><i
                                        class="fa-solid fa-user-shield me-2"></i>Requester Details</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small mb-1">Name</label>
                                        <input type="text" class="form-control bg-white-50 text-dark border-0 fw-semibold"
                                            value="{{ $user->name }}" readonly disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small mb-1">Email</label>
                                        <input type="email" class="form-control bg-white-50 text-dark border-0 fw-semibold"
                                            value="{{ $user->email }}" readonly disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- Ticket Content -->
                            <div class="mb-4">
                                <label for="subject" class="form-label fw-semibold">Subject <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                                    class="form-control @error('subject') is-invalid @enderror"
                                    placeholder="Brief summary of the issue or request" required>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label fw-semibold">Description</label>
                                <textarea id="description" name="description"
                                    class="form-control @error('description') is-invalid @enderror" rows="5"
                                    placeholder="Provide detailed steps, logs, or description of the issue">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Metadata Fields -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="ticket_type" class="form-label fw-semibold">Ticket Type <span
                                            class="text-danger">*</span></label>
                                    <select id="ticket_type" name="ticket_type"
                                        class="form-select @error('ticket_type') is-invalid @enderror" required>
                                        <option value="Incident" {{ old('ticket_type') == 'Incident' ? 'selected' : '' }}>
                                            Incident</option>
                                        <option value="Service Request" {{ old('ticket_type') == 'Service Request' ? 'selected' : '' }}>Service Request</option>
                                        <option value="Problem" {{ old('ticket_type') == 'Problem' ? 'selected' : '' }}>
                                            Problem</option>
                                        <option value="Change Request" {{ old('ticket_type') == 'Change Request' ? 'selected' : '' }}>Change Request</option>
                                        <option value="Task" {{ old('ticket_type') == 'Task' ? 'selected' : '' }}>Task
                                        </option>
                                    </select>
                                    @error('ticket_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-3 mb-4 align-items-end">
                                <div class="col-md-4">
                                    <label for="impact" class="form-label fw-semibold">Impact <span class="text-danger">*</span></label>
                                    <select id="impact" name="impact" class="form-select @error('impact') is-invalid @enderror" required>
                                        <option value="Low" {{ old('impact') == 'Low' ? 'selected' : '' }}>Low (One employee)</option>
                                        <option value="Medium" {{ old('impact') == 'Medium' ? 'selected' : '' }}>Medium (One department)</option>
                                        <option value="High" {{ old('impact') == 'High' ? 'selected' : '' }}>High (Entire organization)</option>
                                    </select>
                                    @error('impact')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="urgency" class="form-label fw-semibold">Urgency <span class="text-danger">*</span></label>
                                    <select id="urgency" name="urgency" class="form-select @error('urgency') is-invalid @enderror" required>
                                        <option value="Low" {{ old('urgency') == 'Low' ? 'selected' : '' }}>Low (Can wait)</option>
                                        <option value="Medium" {{ old('urgency') == 'Medium' ? 'selected' : '' }}>Medium (Minor slowdown)</option>
                                        <option value="High" {{ old('urgency') == 'High' ? 'selected' : '' }}>High (Immediate action required)</option>
                                    </select>
                                    @error('urgency')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-secondary">Calculated Priority</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fa-solid fa-bolt text-warning"></i></span>
                                        <input type="text" id="calculated_priority" class="form-control fw-bold bg-light" readonly style="color: #495057;">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="requester_mobile" class="form-label fw-semibold">Contact Mobile Number</label>
                                <input type="text" id="requester_mobile" name="requester_mobile"
                                    value="{{ old('requester_mobile', $user->personal_mobile) }}"
                                    class="form-control @error('requester_mobile') is-invalid @enderror"
                                    placeholder="Optional contact number">
                                @error('requester_mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                             <div class="mb-4">
                                 <label for="attachments" class="form-label fw-semibold">Attachments</label>
                                 <input type="file" id="attachments" name="attachments[]" multiple class="form-control @error('attachments.*') is-invalid @enderror">
                                 <div class="form-text text-muted small mt-1">You can select multiple files to upload (Images, PDFs, Documents, Logs, etc.)</div>
                                 @error('attachments.*')
                                     <div class="invalid-feedback">{{ $message }}</div>
                                 @enderror
                             </div>

                            <!-- Form Actions -->
                            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                                <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4"><i
                                        class="fa-solid fa-paper-plane me-2"></i>Submit Ticket</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const impactSelect = document.getElementById('impact');
    const urgencySelect = document.getElementById('urgency');
    const priorityInput = document.getElementById('calculated_priority');

    function updatePriority() {
        const impact = impactSelect.value;
        const urgency = urgencySelect.value;
        let priority = 'Low (P4)';

        if (impact === 'High') {
            if (urgency === 'High') {
                priority = 'Critical (P1)';
            } else if (urgency === 'Medium') {
                priority = 'High (P2)';
            } else {
                priority = 'Medium (P3)';
            }
        } else if (impact === 'Medium') {
            if (urgency === 'High') {
                priority = 'High (P2)';
            } else if (urgency === 'Medium') {
                priority = 'Medium (P3)';
            } else {
                priority = 'Low (P4)';
            }
        } else {
            // impact === 'Low'
            if (urgency === 'High') {
                priority = 'Medium (P3)';
            } else {
                priority = 'Low (P4)';
            }
        }

        priorityInput.value = priority;

        // Change colors
        if (priority.includes('Critical')) {
            priorityInput.style.color = '#dc3545';
            priorityInput.style.backgroundColor = '#f8d7da';
        } else if (priority.includes('High')) {
            priorityInput.style.color = '#fd7e14';
            priorityInput.style.backgroundColor = '#fff3cd';
        } else if (priority.includes('Medium')) {
            priorityInput.style.color = '#0d6efd';
            priorityInput.style.backgroundColor = '#cff4fc';
        } else {
            priorityInput.style.color = '#6c757d';
            priorityInput.style.backgroundColor = '#e2e3e5';
        }
    }

    impactSelect.addEventListener('change', updatePriority);
    urgencySelect.addEventListener('change', updatePriority);

    // Run once on load
    updatePriority();
});
</script>
@endsection
