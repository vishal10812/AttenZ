@extends('layouts.app')

@section('title', 'Edit Salary Slip Template')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Edit Salary Slip Template</h4>
                <small class="text-muted">
                    Update salary slip template
                </small>
            </div>

            <a href="{{ route('salary-slip-templates.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i>
                Back
            </a>

        </div>


        {{-- Form --}}
        <div class="card">

            <div class="card-body">

                <form
                    action="{{ route('salary-slip-templates.update', $salarySlipTemplate) }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    {{-- Name --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Template Name
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $salarySlipTemplate->name) }}"
                            required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- HTML Content --}}
                    <div class="mb-3">

                        <label class="form-label">
                            HTML Content
                            <span class="text-danger">*</span>
                        </label>

                        <textarea name="html_content" rows="15" class="form-control @error('html_content') is-invalid @enderror" required>{{ old('html_content', $salarySlipTemplate->html_content) }}</textarea>

                        @error('html_content')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Default --}}
                    <div class="form-check mb-3">

                        <input type="checkbox" name="is_default" value="1" id="is_default" class="form-check-input"
                            {{ old('is_default', $salarySlipTemplate->is_default) ? 'checked' : '' }}>

                        <label class="form-check-label" for="is_default">
                            Set as Default Template
                        </label>

                    </div>


                    {{-- Active --}}
                    <div class="form-check mb-4">

                        <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input"
                            {{ old('is_active', $salarySlipTemplate->is_active) ? 'checked' : '' }}>

                        <label class="form-check-label" for="is_active">
                            Active
                        </label>

                    </div>


                    {{-- Buttons --}}
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i>
                        Update Template
                    </button>

                    <a href="{{ route('salary-slip-templates.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>

@endsection
