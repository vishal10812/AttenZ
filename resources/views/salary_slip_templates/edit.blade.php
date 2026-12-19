@extends('layouts.app')

@section('title', 'Edit Salary Slip Template')

@push('styles')
    <style>
        .sst-form-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 54%, #2563eb 100%);
            border: 1px solid rgba(147, 197, 253, 0.22);
            padding: 22px 26px; color: #ffffff;
            box-shadow: 0 14px 32px rgba(30, 58, 138, 0.2); margin-bottom: 18px;
        }
    </style>
@endpush

@section('content')

    <div class="container-fluid py-2" style="max-width: 1180px;">

        {{-- Hero Header --}}
        <div class="sst-form-hero">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2"
                        style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); font-size: 12px; font-weight: 600;">
                        <i class="fa-solid fa-pen-to-square"></i> Edit Payslip Template
                    </span>
                    <h4 class="mb-1 fw-bold text-white">Edit Salary Slip Template</h4>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13px;">
                        Update salary slip template layout and default settings
                    </p>
                </div>

                <a href="{{ route('salary-slip-templates.index') }}"
                    class="btn btn-light fw-semibold px-3 py-2 rounded-3 text-primary shadow-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>


        {{-- Form --}}
        <div class="card rounded-4 border shadow-sm overflow-hidden">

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
