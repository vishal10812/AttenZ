@extends('layouts.app')

@section('title', 'Edit Salary Structure')

@push('styles')
    <style>
        .ss-form-hero {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 54%, #2563eb 100%);
            border: 1px solid rgba(147, 197, 253, 0.22);
            padding: 22px 26px;
            color: #ffffff;
            box-shadow: 0 14px 32px rgba(30, 58, 138, 0.2);
            margin-bottom: 18px;
        }
        .ss-form-card {
            border-radius: 18px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04) !important;
            overflow: hidden;
        }
    </style>
@endpush

@section('content')

    <div class="container-fluid py-2" style="max-width: 1260px;">

        {{-- Hero Header --}}
        <div class="ss-form-hero">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2"
                        style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); font-size: 12px; font-weight: 600;">
                        <i class="fa-solid fa-pen-to-square"></i> Edit Structure
                    </span>
                    <h4 class="mb-1 fw-bold text-white">Edit · {{ $salaryStructure->structure_name }}</h4>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13px;">
                        Update structure rules, percentages, and active status
                    </p>
                </div>

                <a href="{{ route('salary-structures.index') }}"
                    class="btn btn-light fw-semibold px-3 py-2 rounded-3 text-primary shadow-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger rounded-3 shadow-sm">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form --}}
        <div class="card ss-form-card">

            <div class="card-header bg-white py-3 px-4">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fa-solid fa-sliders text-primary me-2"></i>Salary Structure Details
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
                                                'calculation_type' => $component->calculation_type ?? 'fixed',
                                                'percentage_of' => $component->percentage_of ?? '',
                                                'percentage_value' => $component->percentage_value ?? 0,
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
                                            'calculation_type' => 'fixed',
                                            'percentage_of' => '',
                                            'percentage_value' => 0,
                                            'amount' => '0.00',
                                        ],
                                    ];
                                }
                            @endphp


                            <div class="table-responsive">

                                <table class="table table-bordered align-middle mb-0">

                                    <thead>
                                        <tr>

                                            <th style="width: 88%;">Component</th>
                                            <th class="d-none">Calc Type</th>
                                            <th class="d-none">Pct (%)</th>
                                            <th style="width: 12%;" class="text-center">Action</th>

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
                                                                data-calc-type="{{ $salaryComponent->calculation_type }}"
                                                                data-default-val="{{ $salaryComponent->default_value ?? 0 }}"
                                                                {{ (string) ($component['component_id'] ?? '') === (string) $salaryComponent->id ? 'selected' : '' }}>
                                                                {{ $salaryComponent->component_name }}
                                                            </option>
                                                        @endforeach

                                                    </select>

                                                </td>

                                                <td class="d-none">
                                                    <select name="components[{{ $index }}][calculation_type]" class="form-select component-calc-type">
                                                        @php $ct = $component['calculation_type'] ?? 'fixed'; @endphp
                                                        <option value="fixed" {{ $ct === 'fixed' ? 'selected' : '' }}>Fixed</option>
                                                        <option value="percentage" {{ $ct === 'percentage' ? 'selected' : '' }}>Percentage</option>
                                                        <option value="balancing" {{ $ct === 'balancing' ? 'selected' : '' }}>Balancing</option>
                                                        <option value="statutory" {{ $ct === 'statutory' ? 'selected' : '' }}>Statutory</option>
                                                    </select>
                                                </td>

                                                <td class="d-none">
                                                    <input type="number" name="components[{{ $index }}][percentage_value]"
                                                        class="form-control component-pct-val"
                                                        value="{{ $component['percentage_value'] ?? '0' }}" min="0" step="0.01">
                                                </td>

                                                {{-- Action --}}
                                                <td>

                                                    <button type="button" class="btn btn-danger btn-sm remove-component">

                                                        <i class="fa fa-trash"></i>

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
                        <option value="{{ $salaryComponent->id }}"
                            data-calc-type="{{ $salaryComponent->calculation_type }}"
                            data-default-val="{{ $salaryComponent->default_value ?? 0 }}">
                            {{ $salaryComponent->component_name }}
                        </option>
                    @endforeach

                </select>

            </td>


            <td class="d-none">
                <select class="form-select component-calc-type">
                    <option value="fixed">Fixed</option>
                    <option value="percentage">Percentage</option>
                    <option value="balancing">Balancing</option>
                    <option value="statutory">Statutory</option>
                </select>
            </td>

            <td class="d-none">
                <input type="number" class="form-control component-pct-val" value="0" min="0" step="0.01">
            </td>

            {{-- Action --}}
            <td>

                <button type="button" class="btn btn-danger btn-sm remove-component">

                    <i class="fa fa-trash"></i>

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
                const calcType = row.querySelector('.component-calc-type');
                const pctVal = row.querySelector('.component-pct-val');

                select.name = 'components[' + componentIndex + '][component_id]';
                calcType.name = 'components[' + componentIndex + '][calculation_type]';
                pctVal.name = 'components[' + componentIndex + '][percentage_value]';


                container.appendChild(clone);

                componentIndex++;

            });

            // Auto-fill Calc Type & Pct (%) when selecting a Component
            function syncRowDefaults(row, forceDefaults) {
                const compSelect = row.querySelector('.component-select');
                const calcSelect = row.querySelector('.component-calc-type');
                const pctInput = row.querySelector('.component-pct-val');
                if (!compSelect || !calcSelect || !pctInput) return;

                if (forceDefaults) {
                    const opt = compSelect.options[compSelect.selectedIndex];
                    const defCalc = opt?.getAttribute('data-calc-type');
                    const defVal = opt?.getAttribute('data-default-val');
                    if (defCalc) {
                        calcSelect.value = defCalc;
                    }
                    if (defVal !== null && defVal !== undefined) {
                        pctInput.value = parseFloat(defVal || 0).toFixed(2);
                    }
                }

                const ct = calcSelect.value;
                pctInput.readOnly = false;
                pctInput.classList.remove('bg-light');
                if (forceDefaults && ct === 'balancing') {
                    pctInput.value = '0.00';
                }
            }

            container.addEventListener('change', function(e) {
                const row = e.target.closest('.component-row');
                if (!row) return;
                if (e.target.classList.contains('component-select')) {
                    syncRowDefaults(row, true);
                } else if (e.target.classList.contains('component-calc-type')) {
                    syncRowDefaults(row, false);
                }
            });

            container.querySelectorAll('.component-row').forEach(function(row) {
                syncRowDefaults(row, false);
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
