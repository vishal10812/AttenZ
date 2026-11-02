@extends('layouts.app')

@section('title', 'Add Policy')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h4 class="mb-1">Add Policy</h4>
            <p class="text-muted mb-0">
                Create a new HR policy
            </p>
        </div>

        <a href="{{ route('policy.index') }}"
           class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Back
        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form action="{{ route('policy.store') }}"
                  method="POST">

                @csrf

                <div class="row">

                    {{-- Policy Code --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Policy Code <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="policy_code"
                               value="{{ old('policy_code') }}"
                               class="form-control @error('policy_code') is-invalid @enderror"
                               maxlength="50"
                               placeholder="Enter policy code"
                               required>

                        @error('policy_code')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Policy Name --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Policy Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="policy_name"
                               value="{{ old('policy_name') }}"
                               class="form-control @error('policy_name') is-invalid @enderror"
                               maxlength="255"
                               placeholder="Enter policy name"
                               required>

                        @error('policy_name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Version --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Version <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="version_no"
                               value="{{ old('version_no', '1.0') }}"
                               class="form-control @error('version_no') is-invalid @enderror"
                               maxlength="20"
                               placeholder="e.g. 1.0"
                               required>

                        @error('version_no')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Effective From --}}
                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Effective From <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="effective_from"
                               value="{{ old('effective_from') }}"
                               class="form-control @error('effective_from') is-invalid @enderror"
                               required>

                        @error('effective_from')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Effective To --}}
                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Effective To
                        </label>

                        <input type="date"
                               name="effective_to"
                               value="{{ old('effective_to') }}"
                               class="form-control @error('effective_to') is-invalid @enderror">

                        @error('effective_to')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Description --}}
                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Policy Description
                        </label>

                        <textarea name="policy_description"
                                  rows="5"
                                  class="form-control @error('policy_description') is-invalid @enderror"
                                  placeholder="Enter policy description">{{ old('policy_description') }}</textarea>

                        @error('policy_description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Attachment Path --}}
                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Attachment Path
                        </label>

                        <input type="text"
                               name="attachment_path"
                               value="{{ old('attachment_path') }}"
                               class="form-control @error('attachment_path') is-invalid @enderror"
                               maxlength="500"
                               placeholder="Enter attachment path">

                        @error('attachment_path')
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
                                   {{ old('is_mandatory', true) ? 'checked' : '' }}>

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
                                   {{ old('is_active', true) ? 'checked' : '' }}>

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
                        Save Policy
                    </button>

                    <a href="{{ route('policy.index') }}"
                       class="btn btn-secondary ms-2">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection