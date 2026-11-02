
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Edit User Violation</h4>

        <a href="{{ route('user_violations.index') }}" class="btn btn-secondary">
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

            <form action="{{ route('user_violations.update', $userViolation) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Employee --}}
                    <div class="col-md-6 mb-3">
                        <label>Employee <span class="text-danger">*</span></label>

                        <select name="user_id" class="form-control" required>
                            <option value="">Select Employee</option>

                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('user_id', $userViolation->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Violation Date --}}
                    <div class="col-md-6 mb-3">
                        <label>Violation Date <span class="text-danger">*</span></label>

                        <input type="date"
                               name="violation_date"
                               class="form-control"
                               value="{{ old('violation_date', $userViolation->violation_date?->format('Y-m-d')) }}"
                               required>
                    </div>

                    {{-- Violation Type --}}
                    <div class="col-md-6 mb-3">
                        <label>Violation Type <span class="text-danger">*</span></label>

                        <select name="violation_type" class="form-control" required>
                            <option value="">Select Violation Type</option>

                            @foreach($violationTypes as $type)
                                <option value="{{ $type }}"
                                    {{ old('violation_type', $userViolation->violation_type) == $type ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $type)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Severity --}}
                    <div class="col-md-6 mb-3">
                        <label>Severity <span class="text-danger">*</span></label>

                        <select name="severity" class="form-control" required>
                            <option value="">Select Severity</option>

                            @foreach($severityOptions as $severity)
                                <option value="{{ $severity }}"
                                    {{ old('severity', $userViolation->severity) == $severity ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $severity)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Title --}}
                    <div class="col-md-12 mb-3">
                        <label>Title <span class="text-danger">*</span></label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               value="{{ old('title', $userViolation->title) }}"
                               required>
                    </div>

                    {{-- Reported By --}}
                    <div class="col-md-6 mb-3">
                        <label>Reported By</label>

                        <select name="reported_by" class="form-control">
                            <option value="">Select Reporter</option>

                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('reported_by', $userViolation->reported_by) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="col-md-6 mb-3">
                        <label>Status <span class="text-danger">*</span></label>

                        <select name="status" class="form-control" required>
                            <option value="">Select Status</option>

                            @foreach($statusOptions as $status)
                                <option value="{{ $status }}"
                                    {{ old('status', $userViolation->status) == $status ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $status)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Description --}}
                    <div class="col-md-12 mb-3">
                        <label>Description</label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="4">{{ old('description', $userViolation->description) }}</textarea>
                    </div>

                    {{-- Action Taken --}}
                    <div class="col-md-6 mb-3">
                        <label>Action Taken</label>

                        <select name="action_taken" class="form-control">
                            <option value="">Select Action Taken</option>

                            @foreach($actionTakenOptions as $action)
                                <option value="{{ $action }}"
                                    {{ old('action_taken', $userViolation->action_taken) == $action ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $action)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Violation Attachment --}}
                    <div class="col-md-6 mb-3">
                        <label>Attachment</label>

                        <input type="file"
                               name="attachment"
                               class="form-control">

                        <small class="text-muted">Maximum file size: 5 MB</small>

                        @if($userViolation->attachment_path)
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . $userViolation->attachment_path) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-info">
                                    View Existing Attachment
                                </a>
                            </div>
                        @endif
                    </div>

                </div>

                <hr>

                {{-- New Remark --}}
                <h5 class="mb-3">
                    Add Remark
                    <small class="text-muted">(Optional)</small>
                </h5>

                <div class="row">

                    {{-- Remark Type Dropdown --}}
                    <div class="col-md-6 mb-3">
                        <label for="remark_type">Remark Type</label>

                        <select name="remark_type"
                                id="remark_type"
                                class="form-control @error('remark_type') is-invalid @enderror">

                            <option value="">Select Remark Type</option>

                            @foreach([
                                'Initial Report',
                                'Manager Comment',
                                'HR Review',
                                'Employee Response',
                                'Investigation Note',
                                'Warning Issued',
                                'Action Taken',
                                'Follow-up',
                                'Closure Note',
                                'General Comment'
                            ] as $type)

                                <option value="{{ $type }}"
                                    {{ old('remark_type') == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>

                            @endforeach

                        </select>

                        @error('remark_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Remark Attachment --}}
                    <div class="col-md-6 mb-3">
                        <label>Remark Attachment</label>

                        <input type="file"
                               name="remark_attachment"
                               class="form-control">

                        <small class="text-muted">Maximum file size: 5 MB</small>
                    </div>

                    {{-- Remarks --}}
                    <div class="col-md-12 mb-3">
                        <label>Remarks</label>

                        <textarea name="remarks"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Enter remarks">{{ old('remarks') }}</textarea>
                    </div>

                </div>

                {{-- Existing Remark History --}}
                @if($userViolation->remarks->isNotEmpty())

                    <hr>

                    <h5 class="mb-3">Previous Remarks</h5>

                    @foreach($userViolation->remarks->sortByDesc('id') as $remark)

                        <div class="card mb-3">
                            <div class="card-body">

                                <div class="d-flex justify-content-between flex-wrap">
                                    <strong>
                                        {{ $remark->remark_type ?? 'General Remark' }}
                                    </strong>

                                    <small class="text-muted">
                                        {{ $remark->created_at?->format('d-m-Y H:i') }}
                                    </small>
                                </div>

                                <div class="mt-2">
                                    {!! nl2br(e($remark->remarks ?? '-')) !!}
                                </div>

                                <small class="text-muted d-block mt-2">
                                    Added by: {{ $remark->creator?->name ?? '-' }}
                                </small>

                                @if($remark->attachment_path)
                                    <div class="mt-2">
                                        <a href="{{ asset('storage/' . $remark->attachment_path) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-info">
                                            View Remark Attachment
                                        </a>
                                    </div>
                                @endif

                            </div>
                        </div>

                    @endforeach

                @endif

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        Update Violation
                    </button>

                    <a href="{{ route('user_violations.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection

