@extends('layouts.app')

@section('title', 'Edit Offboarding Task Template')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- PAGE HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-1">Edit Offboarding Task Template</h4>
                <p class="text-muted mb-0">
                    Update offboarding task template details.
                </p>
            </div>

            <a href="{{ route('offboarding-task-templates.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Back
            </a>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM --}}
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Offboarding Task Template Details</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('offboarding-task-templates.update', $template->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- TASK NAME --}}
                        <div class="col-md-6 mb-3">
                            <label for="task_name" class="form-label">
                                Task Name <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="task_name"
                                id="task_name"
                                class="form-control @error('task_name') is-invalid @enderror"
                                value="{{ old('task_name', $template->task_name) }}"
                                placeholder="Enter task name"
                                required
                            >

                            @error('task_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- TASK CATEGORY --}}
                        <div class="col-md-6 mb-3">
                            <label for="task_category" class="form-label">
                                Task Category <span class="text-danger">*</span>
                            </label>

                            <select
                                name="task_category"
                                id="task_category"
                                class="form-select @error('task_category') is-invalid @enderror"
                                required
                            >
                                <option value="">Select Category</option>

                                @foreach (['HR', 'IT', 'ADMIN', 'FINANCE', 'MANAGER', 'OTHERS'] as $category)
                                    <option
                                        value="{{ $category }}"
                                        {{ old('task_category', $template->task_category) == $category ? 'selected' : '' }}
                                    >
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>

                            @error('task_category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">
                                Description
                            </label>

                            <textarea
                                name="description"
                                id="description"
                                rows="4"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Enter task description"
                            >{{ old('description', $template->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- TASK ORDER --}}
                        <div class="col-md-4 mb-3">
                            <label for="display_order" class="form-label">
                                Task Order <span class="text-danger">*</span>
                            </label>

                            <input
                                type="number"
                                name="display_order"
                                id="display_order"
                                min="1"
                                class="form-control @error('display_order') is-invalid @enderror"
                                value="{{ old('display_order', $template->display_order) }}"
                                required
                            >

                            @error('display_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- DUE DATE DAYS --}}
                        <div class="col-md-4 mb-3">
                            <label for="due_days" class="form-label">
                                Due Date (Days)
                            </label>

                            <input
                                type="number"
                                name="due_days"
                                id="due_days"
                                min="0"
                                class="form-control @error('due_days') is-invalid @enderror"
                                value="{{ old('due_days', $template->due_days) }}"
                                placeholder="e.g. 5"
                            >

                            <small class="text-muted">
                                Number of days after the task's base date.
                                Leave blank if no due date is required.
                            </small>

                            @error('due_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- MANDATORY --}}
                        <div class="col-md-4 mb-3">
                            <label for="mandatory_flag" class="form-label">
                                Mandatory
                            </label>

                            <select
                                name="mandatory_flag"
                                id="mandatory_flag"
                                class="form-select @error('mandatory_flag') is-invalid @enderror"
                            >
                                <option value="1"
                                    {{ (string) old('mandatory_flag', (int) $template->mandatory_flag) === '1' ? 'selected' : '' }}>
                                    Yes
                                </option>

                                <option value="0"
                                    {{ (string) old('mandatory_flag', (int) $template->mandatory_flag) === '0' ? 'selected' : '' }}>
                                    No
                                </option>
                            </select>

                            @error('mandatory_flag')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- STATUS --}}
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">
                                Status <span class="text-danger">*</span>
                            </label>

                            <select
                                name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required
                            >
                                <option value="ACTIVE"
                                    {{ old('status', $template->status) === 'ACTIVE' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="INACTIVE"
                                    {{ old('status', $template->status) === 'INACTIVE' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>

                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- BUTTONS --}}
                    <div class="d-flex justify-content-end gap-2 mt-3">

                        <a href="{{ route('offboarding-task-templates.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i>
                            Update Task Template
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

@endsection
