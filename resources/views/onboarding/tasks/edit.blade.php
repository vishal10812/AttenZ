@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Edit Onboarding Task</h4>
        <p class="text-muted mb-0">Update onboarding task</p>
    </div>

    <a href="{{ route('onboarding.tasks.index') }}"
       class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i>
        Back
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">

        <form action="{{ route('onboarding.tasks.update', $task->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="row g-3">

                {{-- Employee Onboarding --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Employee Onboarding <span class="text-danger">*</span>
                    </label>

                    <select name="onboarding_id"
                            class="form-select"
                            required>

                        <option value="">Select Employee</option>

                        @foreach($onboardings as $onboarding)

                            <option value="{{ $onboarding->id }}"
                                {{ old('onboarding_id', $task->onboarding_id) == $onboarding->id ? 'selected' : '' }}>

                                {{ $onboarding->user->name ?? 'Employee #' . $onboarding->id }}

                            </option>

                        @endforeach

                    </select>
                </div>

                {{-- Task --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Task <span class="text-danger">*</span>
                    </label>

                    <select name="task_template_id"
                            class="form-select"
                            required>

                        <option value="">Select Task</option>

                        @foreach($taskTemplates as $template)

                            <option value="{{ $template->id }}"
                                {{ old('task_template_id', $task->task_template_id) == $template->id ? 'selected' : '' }}>

                                {{ $template->task_name }}

                            </option>

                        @endforeach

                    </select>
                </div>

                {{-- Assigned To --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Assigned To
                    </label>

                    <select name="assigned_to"
                            class="form-select">

                        <option value="">Select User</option>

                        @foreach($users as $user)

                            <option value="{{ $user->id }}"
                                {{ old('assigned_to', $task->assigned_to) == $user->id ? 'selected' : '' }}>

                                {{ $user->name }}

                            </option>

                        @endforeach

                    </select>
                </div>

                {{-- Due Date --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Due Date
                    </label>

                    <input type="date"
                           name="due_date"
                           class="form-control"
                           value="{{ old(
                               'due_date',
                               $task->due_date
                                   ? $task->due_date->format('Y-m-d')
                                   : ''
                           ) }}">
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Status <span class="text-danger">*</span>
                    </label>

                    <select name="status"
                            class="form-select"
                            required>

                        <option value="PENDING"
                            {{ old('status', $task->status) == 'PENDING' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="IN_PROGRESS"
                            {{ old('status', $task->status) == 'IN_PROGRESS' ? 'selected' : '' }}>
                            In Progress
                        </option>

                        <option value="COMPLETED"
                            {{ old('status', $task->status) == 'COMPLETED' ? 'selected' : '' }}>
                            Completed
                        </option>

                        <option value="CANCELLED"
                            {{ old('status', $task->status) == 'CANCELLED' ? 'selected' : '' }}>
                            Cancelled
                        </option>

                    </select>
                </div>

                {{-- Completed At --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Completed At
                    </label>

                    <input type="datetime-local"
                           name="completed_at"
                           class="form-control"
                           value="{{ old(
                               'completed_at',
                               $task->completed_at
                                   ? $task->completed_at->format('Y-m-d\TH:i')
                                   : ''
                           ) }}">
                </div>

                {{-- Remarks --}}
                <div class="col-md-12">
                    <label class="form-label">
                        Remarks
                    </label>

                    <textarea name="remarks"
                              class="form-control"
                              rows="4"
                              maxlength="500"
                              placeholder="Enter remarks">{{ old('remarks', $task->remarks) }}</textarea>
                </div>

            </div>

            <div class="mt-4 d-flex gap-2">

                <button type="submit"
                        class="btn btn-primary">
                    <i class="fa-solid fa-save me-1"></i>
                    Update Task
                </button>

                <a href="{{ route('onboarding.tasks.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </div>

        </form>

    </div>
</div>


</div>

@endsection
