@extends('layouts.app')

@section('title', 'Edit Employee Salary')

@push('styles')
    <style>
        .es-form-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 54%, #2563eb 100%);
            border: 1px solid rgba(147, 197, 253, 0.22);
            padding: 22px 26px; color: #ffffff;
            box-shadow: 0 14px 32px rgba(30, 58, 138, 0.2); margin-bottom: 18px;
        }
        .es-form-card {
            border-radius: 18px !important; border: 1px solid #e2e8f0 !important;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04) !important; overflow: hidden;
        }
    </style>
@endpush

@section('content')
<div class="container-fluid py-2" style="max-width: 1420px;">

    <div class="es-form-hero">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2"
                    style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); font-size: 12px; font-weight: 600;">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Compensation
                </span>
                <h4 class="mb-1 fw-bold text-white">Edit Employee Salary</h4>
                <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13px;">
                    Update Monthly CTC, custom Basic override, and statutory settings — components recalculate live
                </p>
            </div>

            <a href="{{ route('employee-salaries.index') }}"
                class="btn btn-light fw-semibold px-3 py-2 rounded-3 text-primary shadow-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3 shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card es-form-card">
        <div class="card-header bg-white py-3 px-4">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-sliders text-primary me-2"></i>Employee Salary Configuration
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('employee-salaries.update', $employeeSalary->id) }}" method="POST" id="employeeSalaryForm">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Employee <span class="text-danger">*</span></label>
                        <select name="employee_id" id="employee_id" class="form-select" required>
                            <option value="">Select Employee</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    data-state="{{ Schema::hasColumn('users', 'branch_id') ? ($employee->branch?->state ?? '') : '' }}"
                                    {{ old('employee_id', $employeeSalary->employee_id) == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Salary Structure (Optional)</label>
                        <select name="salary_structure_id" id="salary_structure_id" class="form-select">
                            <option value="">Automatic Default CTC Structure</option>
                            @foreach ($salaryStructures as $structure)
                                <option value="{{ $structure->id }}" {{ old('salary_structure_id', $employeeSalary->salary_structure_id) == $structure->id ? 'selected' : '' }}>
                                    {{ $structure->structure_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Effective From <span class="text-danger">*</span></label>
                        <input type="date" name="effective_from" class="form-control" value="{{ old('effective_from', optional($employeeSalary->effective_from)->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Monthly CTC (₹) <span class="text-danger">*</span></label>
                        <input type="number" name="ctc_monthly" id="ctc_monthly" class="form-control" step="0.01" min="0" value="{{ old('ctc_monthly', $employeeSalary->ctc_monthly) }}" required>
                    </div>

                    @php
                        $hasCustomBasicInit = old('custom_basic_monthly', $customBasicMonthly ?? null) !== null
                            && old('custom_basic_monthly', $customBasicMonthly ?? null) !== '';
                    @endphp
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label class="form-label mb-0" for="basic_salary_display">Basic Salary (₹)</label>
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" id="override_basic_toggle"
                                    {{ $hasCustomBasicInit ? 'checked' : '' }}>
                                <label class="form-check-label small text-primary fw-semibold" for="override_basic_toggle" style="cursor:pointer;">
                                    Change Basic
                                </label>
                            </div>
                        </div>
                        <input type="number" id="basic_salary_display"
                            class="form-control {{ $hasCustomBasicInit ? '' : 'bg-light' }}"
                            step="0.01" min="0"
                            value="{{ old('custom_basic_monthly', $customBasicMonthly ?? '0.00') }}"
                            placeholder="0.00"
                            {{ $hasCustomBasicInit ? '' : 'readonly' }}>
                        <input type="hidden" name="custom_basic_monthly" id="custom_basic_monthly"
                            value="{{ old('custom_basic_monthly', $customBasicMonthly ?? '') }}">
                    </div>

                    @php
                        $hasCustomHraInit = old('custom_hra_monthly', $customHraMonthly ?? null) !== null
                            && old('custom_hra_monthly', $customHraMonthly ?? null) !== '';
                    @endphp
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label class="form-label mb-0" for="hra_salary_display">HRA (₹)</label>
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" id="override_hra_toggle"
                                    {{ $hasCustomHraInit ? 'checked' : '' }}>
                                <label class="form-check-label small text-primary fw-semibold" for="override_hra_toggle" style="cursor:pointer;">
                                    Change HRA
                                </label>
                            </div>
                        </div>
                        <input type="number" id="hra_salary_display"
                            class="form-control {{ $hasCustomHraInit ? '' : 'bg-light' }}"
                            step="0.01" min="0"
                            value="{{ old('custom_hra_monthly', $customHraMonthly ?? '0.00') }}"
                            placeholder="0.00"
                            {{ $hasCustomHraInit ? '' : 'readonly' }}>
                        <input type="hidden" name="custom_hra_monthly" id="custom_hra_monthly"
                            value="{{ old('custom_hra_monthly', $customHraMonthly ?? '') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Annual CTC (Auto)</label>
                        <input type="number" id="ctc_annual" class="form-control bg-light" step="0.01" value="{{ old('ctc_annual', $employeeSalary->ctc_annual) }}" readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Gross Salary (Auto)</label>
                        <input type="number" id="gross_salary" class="form-control bg-light" step="0.01" value="{{ old('gross_salary', $employeeSalary->gross_salary) }}" readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Professional Tax State</label>
                        <select name="pt_state" id="pt_state" class="form-select">
                            @foreach ($ptStates as $state)
                                <option value="{{ $state }}" {{ old('pt_state', $defaultPtState) === $state ? 'selected' : '' }}>
                                    {{ $state }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <input type="hidden" name="tax_regime" value="new">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="active" {{ old('status', $employeeSalary->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $employeeSalary->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-12 mb-2">
                        <div class="d-flex flex-wrap gap-4 pt-2">
                            <div class="form-check">
                                <input type="checkbox" name="pf_applicable" value="1" class="form-check-input" id="pf_applicable" {{ old('pf_applicable', $employeeSalary->pf_applicable) ? 'checked' : '' }}>
                                <label class="form-check-label" for="pf_applicable">PF Applicable</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" name="esi_applicable" value="1" class="form-check-input" id="esi_applicable" {{ old('esi_applicable', $employeeSalary->esi_applicable) ? 'checked' : '' }}>
                                <label class="form-check-label" for="esi_applicable">ESI Applicable</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" name="pt_applicable" value="1" class="form-check-input" id="pt_applicable" {{ old('pt_applicable', $employeeSalary->pt_applicable) ? 'checked' : '' }}>
                                <label class="form-check-label" for="pt_applicable">PT Applicable</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" name="tds_applicable" value="1" class="form-check-input" id="tds_applicable" {{ old('tds_applicable', $employeeSalary->tds_applicable) ? 'checked' : '' }}>
                                <label class="form-check-label" for="tds_applicable">TDS Applicable</label>
                            </div>
                        </div>
                    </div>
                </div>

                @include('employee_salary._ctc_preview', ['initialPreview' => $initialPreview])

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary" id="saveSalaryBtn">
                        <i class="fa fa-save me-1"></i> Update Employee Salary
                    </button>

                    <a href="{{ route('employee-salaries.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
