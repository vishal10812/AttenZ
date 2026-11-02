@extends('layouts.app')

@section('title', 'Edit Salary Structure')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Edit Salary Structure</h4>
                <small class="text-muted">
                    Update Salary Structure
                </small>
            </div>

            <a href="{{ route('salary-structures.index') }}" class="btn btn-secondary">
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
                    Salary Structure Details
                </h5>
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('salary-structures.update', $salaryStructure->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- Structure Name --}}
                        <div class="col-md-6 mb-3">

                            <label for="structure_name" class="form-label">
                                Structure Name
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="structure_name" id="structure_name"
                                class="form-control @error('structure_name') is-invalid @enderror"
                                value="{{ old('structure_name', $salaryStructure->structure_name) }}"
                                placeholder="Enter structure name" required>

                            @error('structure_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Status --}}
                        <div class="col-md-6 mb-3">

                            <label for="is_active" class="form-label">
                                Status
                            </label>

                            <select name="is_active" id="is_active"
                                class="form-select @error('is_active') is-invalid @enderror">

                                <option value="1"
                                    {{ old('is_active', $salaryStructure->is_active) == '1' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0"
                                    {{ old('is_active', $salaryStructure->is_active) == '0' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                            @error('is_active')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Description --}}
                        <div class="col-md-12 mb-3">

                            <label for="description" class="form-label">
                                Description
                            </label>

                            <textarea name="description" id="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror" placeholder="Enter description">{{ old('description', $salaryStructure->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- ===================================================== --}}
                    {{-- Salary Components --}}
                    {{-- ===================================================== --}}

                    <div class="card border mb-4">

                        <div class="card-header d-flex justify-content-between align-items-center">

                            <h5 class="mb-0">
                                Salary Components
                            </h5>

                            <button type="button" class="btn btn-primary btn-sm" id="addComponentBtn">

                                <i class="fa fa-plus me-1"></i>
                                Add Component

                            </button>

                        </div>


                        <div class="card-body">

                            @php
                                /*
                                |--------------------------------------------------------------------------
                                | If validation failed, use old submitted components.
                                | Otherwise use existing salary structure components.
                                |--------------------------------------------------------------------------
                                */

                                $oldComponents = old('components');

                                if ($oldComponents === null) {
                                    $oldComponents = $salaryStructure->components
                                        ->map(function ($component) {
                                            return [
                                                'component_id' => $component->component_id,
                                                'amount' => $component->amount,
                                            ];
                                        })
                                        ->toArray();
                                }

                                /*
                                |--------------------------------------------------------------------------
                                | If no component exists, show one empty row.
                                |--------------------------------------------------------------------------
                                */

                                if (empty($oldComponents)) {
                                    $oldComponents = [
                                        [
                                            'component_id' => '',
                                            'amount' => '0.00',
                                        ],
                                    ];
                                }
                            @endphp


                            <div class="table-responsive">

                                <table class="table table-bordered align-middle mb-0">

                                    <thead>
                                        <tr>

                                            <th style="width: 50%;">
                                                Component
                                            </th>

                                            <th style="width: 30%;">
                                                Amount
                                            </th>

                                            <th style="width: 20%;">
                                                Action
                                            </th>

                                        </tr>
                                    </thead>


                                    <tbody id="componentsContainer">

                                        @foreach ($oldComponents as $index => $component)
                                            <tr class="component-row">

                                                {{-- Component --}}
                                                <td>

                                                    <select name="components[{{ $index }}][component_id]"
                                                        class="form-select component-select" required>

                                                        <option value="">
                                                            Select Component
                                                        </option>

                                                        @foreach ($components as $salaryComponent)
                                                            <option value="{{ $salaryComponent->id }}"
                                                                {{ (string) ($component['component_id'] ?? '') === (string) $salaryComponent->id ? 'selected' : '' }}>

                                                                {{ $salaryComponent->component_name }}

                                                            </option>
                                                        @endforeach

                                                    </select>

                                                </td>


                                                {{-- Amount --}}
                                                <td>

                                                    <input type="number" name="components[{{ $index }}][amount]"
                                                        class="form-control component-amount"
                                                        value="{{ $component['amount'] ?? '0.00' }}" min="0"
                                                        step="0.01" placeholder="Enter amount">

                                                </td>


                                                {{-- Action --}}
                                                <td>

                                                    <button type="button" class="btn btn-danger btn-sm remove-component">

                                                        <i class="fa fa-trash me-1"></i>
                                                        Remove

                                                    </button>

                                                </td>

                                            </tr>
                                        @endforeach

                                    </tbody>

                                </table>

                            </div>


                            <small class="text-muted d-block mt-2">
                                Add or remove salary components for this structure.
                            </small>

                        </div>

                    </div>


                    {{-- Buttons --}}
                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('salary-structures.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i>
                            Update Salary Structure
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- ===================================================== --}}
    {{-- Hidden Component Template --}}
    {{-- ===================================================== --}}

    <template id="componentTemplate">

        <tr class="component-row">

            {{-- Component --}}
            <td>

                <select class="form-select component-select" required>

                    <option value="">
                        Select Component
                    </option>

                    @foreach ($components as $salaryComponent)
                        <option value="{{ $salaryComponent->id }}">
                            {{ $salaryComponent->component_name }}
                        </option>
                    @endforeach

                </select>

            </td>


            {{-- Amount --}}
            <td>

                <input type="number" class="form-control component-amount" value="0.00" min="0" step="0.01"
                    placeholder="Enter amount">

            </td>


            {{-- Action --}}
            <td>

                <button type="button" class="btn btn-danger btn-sm remove-component">

                    <i class="fa fa-trash me-1"></i>
                    Remove

                </button>

            </td>

        </tr>

    </template>


    {{-- ===================================================== --}}
    {{-- Javascript --}}
    {{-- ===================================================== --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const container = document.getElementById('componentsContainer');

            const addButton = document.getElementById('addComponentBtn');

            const template = document.getElementById('componentTemplate');

            let componentIndex = {{ count($oldComponents) }};


            /*
            |--------------------------------------------------------------------------
            | Add Component
            |--------------------------------------------------------------------------
            */

            addButton.addEventListener('click', function() {

                const clone = template.content.cloneNode(true);

                const row = clone.querySelector('.component-row');

                const select = row.querySelector('.component-select');

                const amount = row.querySelector('.component-amount');


                select.name =
                    'components[' + componentIndex + '][component_id]';

                amount.name =
                    'components[' + componentIndex + '][amount]';


                container.appendChild(clone);

                componentIndex++;

            });


            /*
            |--------------------------------------------------------------------------
            | Remove Component
            |--------------------------------------------------------------------------
            */

            container.addEventListener('click', function(event) {

                const removeButton =
                    event.target.closest('.remove-component');

                if (!removeButton) {
                    return;
                }


                const rows =
                    container.querySelectorAll('.component-row');


                /*
                 * If only one row is left,
                 * clear that row instead of deleting it.
                 */

                if (rows.length === 1) {

                    const row = rows[0];

                    row.querySelector('.component-select').value = '';

                    row.querySelector('.component-amount').value = '0.00';

                    return;
                }


                removeButton
                    .closest('.component-row')
                    .remove();

            });


            /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate Components
            |--------------------------------------------------------------------------
            */

            container.addEventListener('change', function(event) {

                if (!event.target.classList.contains('component-select')) {
                    return;
                }


                const selectedValue = event.target.value;

                if (!selectedValue) {
                    return;
                }


                const selects =
                    container.querySelectorAll('.component-select');

                let duplicate = false;


                selects.forEach(function(select) {

                    if (
                        select !== event.target &&
                        select.value === selectedValue
                    ) {
                        duplicate = true;
                    }

                });


                if (duplicate) {

                    alert('This salary component is already added.');

                    event.target.value = '';

                }

            });

        });
    </script>

@endsection
