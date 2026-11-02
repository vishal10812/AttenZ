
@extends('layouts.app')

@section('title', 'Add Employee Salary')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Add Employee Salary</h4>
            <small class="text-muted">Create Employee Salary</small>
        </div>

        <a href="{{ route('employee-salaries.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-1"></i> Back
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
            <h5 class="mb-0">Employee Salary Details</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('employee-salaries.store') }}" method="POST" id="employeeSalaryForm">
                @csrf

                <div class="row">

                    {{-- Employee --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Employee <span class="text-danger">*</span>
                        </label>

                        <select name="employee_id" class="form-select" required>
                            <option value="">Select Employee</option>

                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Salary Structure --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Salary Structure</label>

                        <select
                            name="salary_structure_id"
                            id="salary_structure_id"
                            class="form-select"
                        >
                            <option value="">Select Salary Structure</option>

                            @foreach ($salaryStructures as $structure)
                                <option value="{{ $structure->id }}"
                                    {{ old('salary_structure_id') == $structure->id ? 'selected' : '' }}>
                                    {{ $structure->structure_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Effective From --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Effective From <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            name="effective_from"
                            class="form-control"
                            value="{{ old('effective_from') }}"
                            required
                        >
                    </div>

                    {{-- Monthly CTC --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Monthly CTC <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            name="ctc_monthly"
                            class="form-control"
                            step="0.01"
                            min="0"
                            value="{{ old('ctc_monthly') }}"
                            placeholder="Enter monthly CTC"
                            required
                        >
                    </div>

                    {{-- Annual CTC --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Annual CTC <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            name="ctc_annual"
                            class="form-control"
                            step="0.01"
                            min="0"
                            value="{{ old('ctc_annual') }}"
                            placeholder="Enter annual CTC"
                            required
                        >
                    </div>

                    {{-- Gross Salary --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Gross Salary <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            name="gross_salary"
                            class="form-control"
                            step="0.01"
                            min="0"
                            value="{{ old('gross_salary') }}"
                            placeholder="Enter gross salary"
                            required
                        >
                    </div>

                    {{-- PF --}}
                    <div class="col-md-3 mb-3">
                        <div class="form-check mt-4">
                            <input
                                type="checkbox"
                                name="pf_applicable"
                                value="1"
                                class="form-check-input"
                                id="pf_applicable"
                                {{ old('pf_applicable') ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="pf_applicable">
                                PF Applicable
                            </label>
                        </div>
                    </div>

                    {{-- ESI --}}
                    <div class="col-md-3 mb-3">
                        <div class="form-check mt-4">
                            <input
                                type="checkbox"
                                name="esi_applicable"
                                value="1"
                                class="form-check-input"
                                id="esi_applicable"
                                {{ old('esi_applicable') ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="esi_applicable">
                                ESI Applicable
                            </label>
                        </div>
                    </div>

                    {{-- PT --}}
                    <div class="col-md-3 mb-3">
                        <div class="form-check mt-4">
                            <input
                                type="checkbox"
                                name="pt_applicable"
                                value="1"
                                class="form-check-input"
                                id="pt_applicable"
                                {{ old('pt_applicable') ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="pt_applicable">
                                PT Applicable
                            </label>
                        </div>
                    </div>

                    {{-- TDS --}}
                    <div class="col-md-3 mb-3">
                        <div class="form-check mt-4">
                            <input
                                type="checkbox"
                                name="tds_applicable"
                                value="1"
                                class="form-check-input"
                                id="tds_applicable"
                                {{ old('tds_applicable') ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="tds_applicable">
                                TDS Applicable
                            </label>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Status <span class="text-danger">*</span>
                        </label>

                        <select name="status" class="form-select" required>
                            <option
                                value="active"
                                {{ old('status', 'active') == 'active' ? 'selected' : '' }}
                            >
                                Active
                            </option>

                            <option
                                value="inactive"
                                {{ old('status') == 'inactive' ? 'selected' : '' }}
                            >
                                Inactive
                            </option>
                        </select>
                    </div>

                </div>

                {{-- Salary Components --}}
                <div class="mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <h5 class="mb-0">Salary Components</h5>
                            <small class="text-muted">
                                Add employee salary components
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

                                    <th width="80">Action</th>
                                </tr>
                            </thead>

                            <tbody id="componentTableBody">
                                <tr>
                                    <td>
                                        <select
                                            name="components[0][component_name]"
                                            class="form-select"
                                            required
                                        >
                                            <option value="">Select Component</option>

                                            @foreach ($components as $item)
                                                <option
                                                    value="{{ $item->component_name }}"
                                                    {{ old('components.0.component_name') == $item->component_name ? 'selected' : '' }}
                                                >
                                                    {{ $item->component_name }}
                                                    - {{ ucfirst($item->type) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td>
                                        <input
                                            type="number"
                                            name="components[0][component_amount]"
                                            class="form-control"
                                            step="0.01"
                                            min="0"
                                            value="{{ old('components.0.component_amount') }}"
                                            placeholder="Enter amount"
                                            required
                                        >
                                    </td>

                                    <td class="text-center">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger remove-component"
                                            title="Remove"
                                        >
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <button
                        type="button"
                        id="addComponent"
                        class="btn btn-sm btn-outline-primary"
                    >
                        <i class="fa fa-plus me-1"></i> Add Component
                    </button>
                </div>

                {{-- Buttons --}}
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i> Save Employee Salary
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
document.addEventListener('DOMContentLoaded', function () {

    let componentIndex = 0;

    const componentTableBody = document.getElementById('componentTableBody');
    const salaryStructureSelect = document.getElementById('salary_structure_id');
    const addComponentButton = document.getElementById('addComponent');
    const employeeSalaryForm = document.getElementById('employeeSalaryForm');

    const structureComponentsUrl = @json(url('/employee-salaries/structure-components'));

    /*
     * IMPORTANT:
     * Save the dropdown options before the table is cleared.
     * This prevents the cloneNode(null) error.
     */
    const originalSelect = componentTableBody.querySelector('select');
    const componentOptionsHTML = originalSelect
        ? originalSelect.innerHTML
        : '<option value="">Select Component</option>';

    // Generate a new component row without cloning an existing row.
    function addComponentRow(componentName = '', amount = '') {

        const row = document.createElement('tr');

        const nameCell = document.createElement('td');
        const amountCell = document.createElement('td');
        const actionCell = document.createElement('td');

        // Component dropdown
        const componentSelect = document.createElement('select');

        componentSelect.name = `components[${componentIndex}][component_name]`;
        componentSelect.className = 'form-select';
        componentSelect.innerHTML = componentOptionsHTML;
        componentSelect.required = true;

        if (componentName !== '') {
            componentSelect.value = String(componentName);
        }

        // Amount input
        const amountInput = document.createElement('input');

        amountInput.type = 'number';
        amountInput.name = `components[${componentIndex}][component_amount]`;
        amountInput.className = 'form-control';
        amountInput.step = '0.01';
        amountInput.min = '0';
        amountInput.placeholder = 'Enter amount';
        amountInput.value = amount ?? '';
        amountInput.required = true;

        // Remove button
        const removeButton = document.createElement('button');

        removeButton.type = 'button';
        removeButton.className = 'btn btn-sm btn-danger remove-component';
        removeButton.title = 'Remove';
        removeButton.innerHTML = '<i class="fa fa-trash"></i>';

        nameCell.appendChild(componentSelect);
        amountCell.appendChild(amountInput);

        actionCell.className = 'text-center';
        actionCell.appendChild(removeButton);

        row.appendChild(nameCell);
        row.appendChild(amountCell);
        row.appendChild(actionCell);

        componentTableBody.appendChild(row);

        componentIndex++;

        // Warn if API component name does not match a dropdown option.
        if (
            componentName !== '' &&
            componentSelect.value !== String(componentName)
        ) {
            console.warn(
                'Component name not found in dropdown options:',
                componentName
            );
        }
    }

    // Renumber rows before submitting so array indexes are consecutive.
    function renumberComponentRows() {

        const rows = componentTableBody.querySelectorAll('tr');

        rows.forEach(function (row, index) {

            const select = row.querySelector('select');
            const amountInput = row.querySelector('input[type="number"]');

            if (select) {
                select.name = `components[${index}][component_name]`;
            }

            if (amountInput) {
                amountInput.name = `components[${index}][component_amount]`;
            }
        });
    }

    // Reset the component table to one empty row.
    function resetComponentTable() {

        componentTableBody.innerHTML = '';
        componentIndex = 0;

        addComponentRow();
    }

    // Add Component button
    addComponentButton.addEventListener('click', function () {
        addComponentRow();
    });

    // Remove a component row.
    document.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-component');

        if (!removeButton) {
            return;
        }

        const row = removeButton.closest('tr');

        if (!row) {
            return;
        }

        const rows = componentTableBody.querySelectorAll('tr');

        if (rows.length > 1) {
            row.remove();
            renumberComponentRows();
            componentIndex = componentTableBody.querySelectorAll('tr').length;
        }
    });

    // Load components when a Salary Structure is selected.
    salaryStructureSelect.addEventListener('change', async function () {

        const structureId = this.value;

        if (!structureId) {
            resetComponentTable();
            return;
        }

        this.disabled = true;

        try {

            const response = await fetch(
                `${structureComponentsUrl}/${encodeURIComponent(structureId)}`,
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                }
            );

            if (!response.ok) {
                const responseText = await response.text();

                console.error(
                    'Salary structure API failed:',
                    response.status,
                    responseText
                );

                throw new Error(
                    'Unable to load components. HTTP ' + response.status
                );
            }

            const result = await response.json();

            if (!result.success || !Array.isArray(result.components)) {
                console.error('Invalid API response:', result);
                throw new Error('Invalid response from server.');
            }

            // Clear old rows. The saved options remain available.
            componentTableBody.innerHTML = '';
            componentIndex = 0;

            if (result.components.length === 0) {
                addComponentRow();

                alert('No active components found in this salary structure.');
                return;
            }

            // Populate component names and amounts from the API.
            result.components.forEach(function (component) {

                addComponentRow(
                    component.component_name,
                    component.component_amount
                );

            });

        } catch (error) {

            console.error('Salary structure components error:', error);

            alert(
                'Salary structure components load nahi ho sake. ' +
                'Please check the browser console and Laravel log.'
            );

        } finally {

            this.disabled = false;
        }
    });

    // Ensure component indexes remain valid when the form is submitted.
    employeeSalaryForm.addEventListener('submit', function () {
        renumberComponentRows();
    });

    /*
     * If validation previously failed and the old form has a selected
     * structure but no old component rows, reload its components.
     */
    @if (old('salary_structure_id') && !old('components'))
        salaryStructureSelect.dispatchEvent(new Event('change'));
    @endif

});
</script>
@endsection