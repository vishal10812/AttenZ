@extends('layouts.app')

@section('title', 'Edit Salary Component')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Edit Salary Component</h4>
                <small class="text-muted">
                    Update salary component
                </small>
            </div>

            <a href="{{ route('salary-components-list.index') }}" class="btn btn-secondary">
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


        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">Component Details</h5>
            </div>


            <div class="card-body">

                <form
                    action="{{ route('salary-components-list.update', $salaryComponentsList->id) }}"
                    method="POST">

                    @csrf
                    @method('PUT')


                    <div class="row">

                        {{-- Component Name --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Component Name
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="component_name" class="form-control"
                                value="{{ old('component_name', $salaryComponentsList->component_name) }}"
                                required>

                        </div>


                        {{-- Type --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Type
                                <span class="text-danger">*</span>
                            </label>

                            <select name="type" class="form-select" required>

                                <option value="">
                                    Select Type
                                </option>

                                <option value="earning"
                                    {{ old('type', $salaryComponentsList->type) == 'earning' ? 'selected' : '' }}>
                                    Earning
                                </option>

                                <option value="deduction"
                                    {{ old('type', $salaryComponentsList->type) == 'deduction' ? 'selected' : '' }}>
                                    Deduction
                                </option>

                            </select>

                        </div>


                        {{-- Calculation Type --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Calculation Type
                                <span class="text-danger">*</span>
                            </label>

                            <select name="calculation_type" class="form-select" required>

                                <option value="">
                                    Select Calculation Type
                                </option>

                                <option value="fixed"
                                    {{ old('calculation_type', $salaryComponentsList->calculation_type) == 'fixed' ? 'selected' : '' }}>
                                    Fixed
                                </option>

                                <option value="percentage"
                                    {{ old('calculation_type', $salaryComponentsList->calculation_type) == 'percentage' ? 'selected' : '' }}>
                                    Percentage
                                </option>

                            </select>

                        </div>


                        {{-- Percentage Of --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Percentage Of
                            </label>

                            <input type="text" name="percentage_of" class="form-control"
                                value="{{ old('percentage_of', $salaryComponentsList->percentage_of) }}"
                                placeholder="Example: Basic Salary">

                        </div>


                        {{-- Component Amount --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Component Amount
                            </label>

                            <input type="number" step="0.01" min="0" name="component_amount" class="form-control"
                                value="{{ old('component_amount', $salaryComponentsList->component_amount) }}">

                        </div>


                        {{-- Amount --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Amount
                            </label>

                            <input type="number" step="0.01" min="0" name="amount" class="form-control"
                                value="{{ old('amount', $salaryComponentsList->amount) }}">

                        </div>


                        {{-- Display Order --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Display Order
                            </label>

                            <input type="number" min="1" name="display_order" class="form-control"
                                value="{{ old('display_order', $salaryComponentsList->display_order) }}">

                        </div>


                        {{-- Status --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Status
                            </label>

                            <div class="form-check form-switch mt-2">

                                <input type="checkbox" name="active" value="1" class="form-check-input" id="active"
                                    {{ old('active', $salaryComponentsList->active) ? 'checked' : '' }}>

                                <label class="form-check-label" for="active">
                                    Active
                                </label>

                            </div>

                        </div>


                        {{-- Taxable --}}
                        <div class="col-md-4 mb-3">

                            <div class="form-check form-switch">

                                <input type="checkbox" name="is_taxable" value="1" class="form-check-input"
                                    id="is_taxable"
                                    {{ old('is_taxable', $salaryComponentsList->is_taxable) ? 'checked' : '' }}>

                                <label class="form-check-label" for="is_taxable">
                                    Taxable
                                </label>

                            </div>

                        </div>


                        {{-- PF --}}
                        <div class="col-md-4 mb-3">

                            <div class="form-check form-switch">

                                <input type="checkbox" name="is_pf_applicable" value="1" class="form-check-input"
                                    id="is_pf_applicable"
                                    {{ old('is_pf_applicable', $salaryComponentsList->is_pf_applicable) ? 'checked' : '' }}>

                                <label class="form-check-label" for="is_pf_applicable">
                                    PF Applicable
                                </label>

                            </div>

                        </div>


                        {{-- ESI --}}
                        <div class="col-md-4 mb-3">

                            <div class="form-check form-switch">

                                <input type="checkbox" name="is_esi_applicable" value="1" class="form-check-input"
                                    id="is_esi_applicable"
                                    {{ old('is_esi_applicable', $salaryComponentsList->is_esi_applicable) ? 'checked' : '' }}>

                                <label class="form-check-label" for="is_esi_applicable">
                                    ESI Applicable
                                </label>

                            </div>

                        </div>

                    </div>


                    <div class="mt-3">

                        <button type="submit" class="btn btn-primary">

                            <i class="fa fa-save me-1"></i>
                            Update Component

                        </button>


                        <a href="{{ route('salary-components-list.index') }}" class="btn btn-secondary">

                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
