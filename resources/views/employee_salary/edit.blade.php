@extends('layouts.app')

@section('title', 'Edit Employee Salary')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Edit Employee Salary</h4>

                <small class="text-muted">
                    Update Employee Salary
                </small>
            </div>

            <a href="{{ route('employee-salaries.index') }}" class="btn btn-secondary">

                <i class="fa fa-arrow-left me-1"></i>
                Back

            </a>

        </div>


        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


        {{-- Form --}}
        <div class="card">

            <div class="card-header">

                <h5 class="mb-0">
                    Employee Salary Details
                </h5>

            </div>


            <div class="card-body">

                <form action="{{ route('employee-salaries.update', $employeeSalary->id) }}" method="POST">

                    @csrf
                    @method('PUT')


                    <div class="row">

                        {{-- Employee --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Employee
                                <span class="text-danger">*</span>
                            </label>

                            <select name="employee_id" class="form-select" required>

                                <option value="">
                                    Select Employee
                                </option>

                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ old('employee_id', $employeeSalary->employee_id) == $employee->id ? 'selected' : '' }}>

                                        {{ $employee->name }}

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- Salary Structure --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Salary Structure
                            </label>

                            <select name="salary_structure_id" class="form-select">

                                <option value="">
                                    Select Salary Structure
                                </option>

                                @foreach ($salaryStructures as $structure)
                                    <option value="{{ $structure->id }}"
                                        {{ old('salary_structure_id', $employeeSalary->salary_structure_id) == $structure->id ? 'selected' : '' }}>

                                        {{ $structure->structure_name }}

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- Effective From --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Effective From
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date" name="effective_from" class="form-control"
                                value="{{ old('effective_from', optional($employeeSalary->effective_from)->format('Y-m-d')) }}"
                                required>

                        </div>


                        {{-- Monthly CTC --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Monthly CTC
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="ctc_monthly" class="form-control" step="0.01" min="0"
                                value="{{ old('ctc_monthly', $employeeSalary->ctc_monthly) }}"
                                placeholder="Enter monthly CTC" required>

                        </div>


                        {{-- Annual CTC --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Annual CTC
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="ctc_annual" class="form-control" step="0.01" min="0"
                                value="{{ old('ctc_annual', $employeeSalary->ctc_annual) }}" placeholder="Enter annual CTC"
                                required>

                        </div>


                        {{-- Gross Salary --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Gross Salary
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="gross_salary" class="form-control" step="0.01" min="0"
                                value="{{ old('gross_salary', $employeeSalary->gross_salary) }}"
                                placeholder="Enter gross salary" required>

                        </div>


                        {{-- PF --}}
                        <div class="col-md-3 mb-3">

                            <div class="form-check mt-4">

                                <input type="checkbox" name="pf_applicable" value="1" class="form-check-input"
                                    id="pf_applicable"
                                    {{ old('pf_applicable', $employeeSalary->pf_applicable) ? 'checked' : '' }}>

                                <label class="form-check-label" for="pf_applicable">

                                    PF Applicable

                                </label>

                            </div>

                        </div>


                        {{-- ESI --}}
                        <div class="col-md-3 mb-3">

                            <div class="form-check mt-4">

                                <input type="checkbox" name="esi_applicable" value="1" class="form-check-input"
                                    id="esi_applicable"
                                    {{ old('esi_applicable', $employeeSalary->esi_applicable) ? 'checked' : '' }}>

                                <label class="form-check-label" for="esi_applicable">

                                    ESI Applicable

                                </label>

                            </div>

                        </div>


                        {{-- PT --}}
                        <div class="col-md-3 mb-3">

                            <div class="form-check mt-4">

                                <input type="checkbox" name="pt_applicable" value="1" class="form-check-input"
                                    id="pt_applicable"
                                    {{ old('pt_applicable', $employeeSalary->pt_applicable) ? 'checked' : '' }}>

                                <label class="form-check-label" for="pt_applicable">

                                    PT Applicable

                                </label>

                            </div>

                        </div>


                        {{-- TDS --}}
                        <div class="col-md-3 mb-3">

                            <div class="form-check mt-4">

                                <input type="checkbox" name="tds_applicable" value="1" class="form-check-input"
                                    id="tds_applicable"
                                    {{ old('tds_applicable', $employeeSalary->tds_applicable) ? 'checked' : '' }}>

                                <label class="form-check-label" for="tds_applicable">

                                    TDS Applicable

                                </label>

                            </div>

                        </div>


                        {{-- Status --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Status
                                <span class="text-danger">*</span>
                            </label>

                            <select name="status" class="form-select" required>

                                <option value="active"
                                    {{ old('status', $employeeSalary->status) == 'active' ? 'selected' : '' }}>

                                    Active

                                </option>

                                <option value="inactive"
                                    {{ old('status', $employeeSalary->status) == 'inactive' ? 'selected' : '' }}>

                                    Inactive

                                </option>

                            </select>

                        </div>

                    </div>


                    {{-- Salary Components --}}
                    <div class="mt-4">

                        <div class="d-flex justify-content-between align-items-center mb-2">

                            <div>

                                <h5 class="mb-0">
                                    Salary Components
                                </h5>

                                <small class="text-muted">
                                    Manage employee salary components
                                </small>

                            </div>

                        </div>


                        <div class="table-responsive">

                            <table class="table table-bordered mb-2">

                                <thead class="table-light">

                                    <tr>

                                        <th>
                                            Component Name
                                            <span class="text-danger">*</span>
                                        </th>

                                        <th width="300">
                                            Component Amount
                                            <span class="text-danger">*</span>
                                        </th>

                                        <th width="80">
                                            Action
                                        </th>

                                    </tr>

                                </thead>


                                <tbody id="componentTableBody">

                                    @php

                                        $oldComponents = old('components');

                                        $salaryComponents =
                                            $oldComponents !== null
                                                ? collect($oldComponents)
                                                : $employeeComponents ?? collect();

                                    @endphp


                                    @forelse ($salaryComponents as $index => $component)

                                        <tr>

                                            <td>

                                                <select name="components[{{ $index }}][component_name]"
                                                    class="form-select" required>

                                                    <option value="">
                                                        Select Component
                                                    </option>

                                                    @foreach ($components as $item)
                                                        <option value="{{ $item->component_name }}"
                                                            {{ old("components.$index.component_name", data_get($component, 'component_name')) == $item->component_name
                                                                ? 'selected'
                                                                : '' }}>

                                                            {{ $item->component_name }}
                                                            -
                                                            {{ ucfirst($item->type) }}

                                                        </option>
                                                    @endforeach

                                                </select>

                                            </td>


                                            <td>

                                                <input type="number"
                                                    name="components[{{ $index }}][component_amount]"
                                                    class="form-control" step="0.01" min="0"
                                                    value="{{ old("components.$index.component_amount", data_get($component, 'component_amount')) }}"
                                                    placeholder="Enter amount" required>

                                            </td>


                                            <td class="text-center">

                                                <button type="button" class="btn btn-sm btn-danger remove-component"
                                                    title="Remove">

                                                    <i class="fa fa-trash"></i>

                                                </button>

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td>

                                                <select name="components[0][component_name]" class="form-select" required>

                                                    <option value="">
                                                        Select Component
                                                    </option>

                                                    @foreach ($components as $item)
                                                        <option value="{{ $item->component_name }}">

                                                            {{ $item->component_name }}
                                                            -
                                                            {{ ucfirst($item->type) }}

                                                        </option>
                                                    @endforeach

                                                </select>

                                            </td>


                                            <td>

                                                <input type="number" name="components[0][component_amount]"
                                                    class="form-control" step="0.01" min="0"
                                                    placeholder="Enter amount" required>

                                            </td>


                                            <td class="text-center">

                                                <button type="button" class="btn btn-sm btn-danger remove-component"
                                                    title="Remove">

                                                    <i class="fa fa-trash"></i>

                                                </button>

                                            </td>

                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>


                        <button type="button" id="addComponent" class="btn btn-sm btn-outline-primary">

                            <i class="fa fa-plus me-1"></i>
                            Add Component

                        </button>

                    </div>


                    {{-- Buttons --}}
                    <div class="mt-4">

                        <button type="submit" class="btn btn-primary">

                            <i class="fa fa-save me-1"></i>
                            Update Employee Salary

                        </button>


                        <a href="{{ route('employee-salaries.index') }}" class="btn btn-secondary">

                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- Components Script --}}
    <script>
        let componentIndex =
            document.querySelectorAll(
                '#componentTableBody tr'
            ).length;


        document.getElementById('addComponent')
            .addEventListener('click', function() {

                let row = `
                    <tr>

                        <td>

                            <select
                                name="components[${componentIndex}][component_name]"
                                class="form-select"
                                required>

                                <option value="">
                                    Select Component
                                </option>

                                @foreach ($components as $item)

                                    <option value="{{ $item->component_name }}">

                                        {{ $item->component_name }}
                                        - {{ ucfirst($item->type) }}

                                    </option>

                                @endforeach

                            </select>

                        </td>


                        <td>

                            <input
                                type="number"
                                name="components[${componentIndex}][component_amount]"
                                class="form-control"
                                step="0.01"
                                min="0"
                                placeholder="Enter amount"
                                required>

                        </td>


                        <td class="text-center">

                            <button
                                type="button"
                                class="btn btn-sm btn-danger remove-component"
                                title="Remove">

                                <i class="fa fa-trash"></i>

                            </button>

                        </td>

                    </tr>
                `;

                document.getElementById('componentTableBody')
                    .insertAdjacentHTML(
                        'beforeend',
                        row
                    );

                componentIndex++;

            });


        document.addEventListener('click', function(event) {

            if (
                event.target.closest(
                    '.remove-component'
                )
            ) {

                let rows =
                    document.querySelectorAll(
                        '#componentTableBody tr'
                    );

                if (rows.length > 1) {

                    event.target
                        .closest('tr')
                        .remove();

                }

            }

        });
    </script>

@endsection
