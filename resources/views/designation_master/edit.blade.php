@extends('layouts.app')

@section('title', 'Edit Designation')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-1">Edit Designation</h4>
                <p class="text-muted mb-0">
                    Update designation information
                </p>
            </div>

            <a href="{{ route('designation-master.index') }}" class="btn btn-outline-secondary">
                <i class="fa fa-arrow-left me-1"></i>
                Back
            </a>

        </div>

        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        <div class="card shadow-sm">

            <div class="card-body">

                <form method="POST" action="{{ route('designation-master.update', $designationMaster->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- DESIGNATION CODE --}}
                        <div class="col-md-6 mb-3">

                            <label for="designation_code" class="form-label">
                                Designation Code
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="designation_code" id="designation_code"
                                class="form-control @error('designation_code') is-invalid @enderror"
                                value="{{ old('designation_code', $designationMaster->designation_code) }}" maxlength="50"
                                required>

                            @error('designation_code')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- DESIGNATION NAME --}}
                        <div class="col-md-6 mb-3">

                            <label for="designation_name" class="form-label">
                                Designation Name
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="designation_name" id="designation_name"
                                class="form-control @error('designation_name') is-invalid @enderror"
                                value="{{ old('designation_name', $designationMaster->designation_name) }}" maxlength="150"
                                required>

                            @error('designation_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- DESIGNATION LEVEL --}}
                        <div class="col-md-4 mb-3">

                            <label for="designation_level" class="form-label">
                                Designation Level
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="designation_level" id="designation_level"
                                class="form-control @error('designation_level') is-invalid @enderror"
                                value="{{ old('designation_level', $designationMaster->designation_level) }}" min="0"
                                required>

                            @error('designation_level')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- TOP DESIGNATION --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label d-block">
                                Top Designation
                            </label>

                            <div class="form-check mt-2">

                                <input type="checkbox" name="is_top_designation" id="is_top_designation" value="1"
                                    class="form-check-input"
                                    {{ old('is_top_designation', $designationMaster->is_top_designation) ? 'checked' : '' }}>

                                <label for="is_top_designation" class="form-check-label">
                                    Yes
                                </label>

                            </div>

                        </div>

                        {{-- ACTIVE --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label d-block">
                                Status
                            </label>

                            <div class="form-check mt-2">

                                <input type="checkbox" name="is_active" id="is_active" value="1"
                                    class="form-check-input"
                                    {{ old('is_active', $designationMaster->is_active) ? 'checked' : '' }}>

                                <label for="is_active" class="form-check-label">
                                    Active
                                </label>

                            </div>

                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="col-12 mb-3">

                            <label for="description" class="form-label">
                                Description
                            </label>

                            <textarea name="description" id="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror" placeholder="Enter description">{{ old('description', $designationMaster->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('designation-master.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            {{-- <i class="fa fa-save me-1"></i> --}}
                            <i class="fa fa-save me-1"></i>
                            Update Designation
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
