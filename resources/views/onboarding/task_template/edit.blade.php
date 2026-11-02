
@extends('layouts.app')

@section('title', 'Edit Task Template')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">Edit Task Template</h4>
            <p class="text-muted mb-0">
                Update onboarding task template
            </p>
        </div>

        <a href="{{ route('onboarding.task-template.index') }}"
           class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Back
        </a>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form action="{{ route('onboarding.task-template.update', $taskTemplate) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Task Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Task Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="task_name"
                               value="{{ old('task_name', $taskTemplate->task_name) }}"
                               class="form-control @error('task_name') is-invalid @enderror"
                               maxlength="255"
                               required>

                        @error('task_name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Owner Type --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Owner Type <span class="text-danger">*</span>
                        </label>

                        <select name="owner_type"
                                class="form-select @error('owner_type') is-invalid @enderror"
                                required>

                            <option value="">Select Owner Type</option>

                            <option value="HR"
                                {{ old('owner_type', $taskTemplate->owner_type) == 'HR' ? 'selected' : '' }}>
                                HR
                            </option>

                            <option value="IT"
                                {{ old('owner_type', $taskTemplate->owner_type) == 'IT' ? 'selected' : '' }}>
                                IT
                            </option>

                            <option value="ADMIN"
                                {{ old('owner_type', $taskTemplate->owner_type) == 'ADMIN' ? 'selected' : '' }}>
                                ADMIN
                            </option>

                            <option value="MANAGER"
                                {{ old('owner_type', $taskTemplate->owner_type) == 'MANAGER' ? 'selected' : '' }}>
                                MANAGER
                            </option>

                        </select>

                        @error('owner_type')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Display Order --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Display Order
                        </label>

                        <input type="number"
                               name="display_order"
                               value="{{ old('display_order', $taskTemplate->display_order) }}"
                               class="form-control @error('display_order') is-invalid @enderror"
                               min="0">

                        @error('display_order')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Due Days --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Due Days <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="due_days"
                               value="{{ old('due_days', $taskTemplate->due_days ?? 1) }}"
                               class="form-control @error('due_days') is-invalid @enderror"
                               min="0"
                               step="1"
                               required>

                        <small class="text-muted">
                            Number of days after the employee's joining date.
                        </small>

                        @error('due_days')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Mandatory --}}
                    <div class="col-md-3 mb-3">
                        <label class="form-label d-block">
                            Mandatory
                        </label>

                        <div class="form-check form-switch mt-2">

                            <input type="checkbox"
                                   name="is_mandatory"
                                   value="1"
                                   class="form-check-input"
                                   id="is_mandatory"
                                   {{ old('is_mandatory', $taskTemplate->is_mandatory) ? 'checked' : '' }}>

                            <label class="form-check-label"
                                   for="is_mandatory">
                                Yes
                            </label>

                        </div>
                    </div>

                    {{-- Active --}}
                    <div class="col-md-3 mb-3">
                        <label class="form-label d-block">
                            Active
                        </label>

                        <div class="form-check form-switch mt-2">

                            <input type="checkbox"
                                   name="is_active"
                                   value="1"
                                   class="form-check-input"
                                   id="is_active"
                                   {{ old('is_active', $taskTemplate->is_active) ? 'checked' : '' }}>

                            <label class="form-check-label"
                                   for="is_active">
                                Active
                            </label>

                        </div>
                    </div>

                </div>

                <div class="mt-3">

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="fa-solid fa-save me-1"></i>
                        Update Task Template
                    </button>

                    <a href="{{ route('onboarding.task-template.index') }}"
                       class="btn btn-secondary ms-2">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection