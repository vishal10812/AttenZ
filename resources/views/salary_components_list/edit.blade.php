@extends('layouts.app')

@section('title', 'Edit Salary Component')

@push('styles')
    <style>
        .sc-form-wrap {
            max-width: 1100px;
            margin: 0 auto;
        }

        .sc-form-hero {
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

        .sc-form-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .sc-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            margin-bottom: 6px;
            display: block;
        }

        .sc-toggle-box {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
        }

        body.dashboard-dark .sc-form-card {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .sc-toggle-box {
            background: #0d1629 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid sc-form-wrap py-2">
        <div class="sc-form-hero">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2"
                        style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); font-size: 12px; font-weight: 600;">
                        <i class="fa-solid fa-pen-to-square"></i> Edit Component
                    </span>
                    <h4 class="mb-1 fw-bold text-white">Edit · {{ $salaryComponentsList->component_name }}</h4>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13px;">
                        Update component type, calculation rule, and statutory flags
                    </p>
                </div>

                <a href="{{ route('salary-components-list.index') }}"
                    class="btn btn-light fw-semibold px-3 py-2 rounded-3 text-primary shadow-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back to List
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

        <div class="sc-form-card">
            <form action="{{ route('salary-components-list.update', $salaryComponentsList->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="sc-label">Component Name <span class="text-danger">*</span></label>
                            <input type="text" name="component_name" class="form-control rounded-3" style="height: 40px;"
                                value="{{ old('component_name', $salaryComponentsList->component_name) }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="sc-label">Component Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select rounded-3" style="height: 40px;" required>
                                <option value="earning" {{ old('type', $salaryComponentsList->type) == 'earning' ? 'selected' : '' }}>Earning</option>
                                <option value="deduction" {{ old('type', $salaryComponentsList->type) == 'deduction' ? 'selected' : '' }}>Deduction</option>
                                <option value="employer_contribution" {{ old('type', $salaryComponentsList->type) == 'employer_contribution' ? 'selected' : '' }}>Employer Contribution</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="sc-label">Calculation Type <span class="text-danger">*</span></label>
                            <select name="calculation_type" class="form-select rounded-3" style="height: 40px;" required>
                                <option value="fixed" {{ old('calculation_type', $salaryComponentsList->calculation_type) == 'fixed' ? 'selected' : '' }}>Fixed</option>
                                <option value="percentage" {{ old('calculation_type', $salaryComponentsList->calculation_type) == 'percentage' ? 'selected' : '' }}>Percentage</option>
                                <option value="balancing" {{ old('calculation_type', $salaryComponentsList->calculation_type) == 'balancing' ? 'selected' : '' }}>Balancing (Auto Remaining)</option>
                                <option value="statutory" {{ old('calculation_type', $salaryComponentsList->calculation_type) == 'statutory' ? 'selected' : '' }}>Statutory (Auto)</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="sc-label">Display Order</label>
                            <input type="number" min="1" name="display_order" class="form-control rounded-3" style="height: 40px;"
                                value="{{ old('display_order', $salaryComponentsList->display_order) }}">
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <div class="sc-toggle-box w-100">
                                <label class="form-check-label fw-semibold mb-0" for="included_in_ctc">Included in CTC</label>
                                <div class="form-check form-switch m-0">
                                    <input type="checkbox" name="included_in_ctc" value="1" class="form-check-input"
                                        id="included_in_ctc" {{ old('included_in_ctc', $salaryComponentsList->included_in_ctc) ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <div class="sc-toggle-box w-100">
                                <label class="form-check-label fw-semibold mb-0" for="deduct_from_net_salary">Deduct from Net</label>
                                <div class="form-check form-switch m-0">
                                    <input type="checkbox" name="deduct_from_net_salary" value="1" class="form-check-input"
                                        id="deduct_from_net_salary" {{ old('deduct_from_net_salary', $salaryComponentsList->deduct_from_net_salary) ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 pt-2">
                            <div class="fw-bold text-dark pb-2 border-bottom" style="font-size: 13.5px;">
                                <i class="fa-solid fa-sliders text-primary me-1"></i> Statutory &amp; Status Flags
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="sc-toggle-box">
                                <label class="form-check-label fw-semibold mb-0" for="is_taxable">Taxable</label>
                                <div class="form-check form-switch m-0">
                                    <input type="checkbox" name="is_taxable" value="1" class="form-check-input"
                                        id="is_taxable" {{ old('is_taxable', $salaryComponentsList->is_taxable) ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="sc-toggle-box">
                                <label class="form-check-label fw-semibold mb-0" for="is_pf_applicable">PF Applicable</label>
                                <div class="form-check form-switch m-0">
                                    <input type="checkbox" name="is_pf_applicable" value="1" class="form-check-input"
                                        id="is_pf_applicable" {{ old('is_pf_applicable', $salaryComponentsList->is_pf_applicable) ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="sc-toggle-box">
                                <label class="form-check-label fw-semibold mb-0" for="is_esi_applicable">ESI Applicable</label>
                                <div class="form-check form-switch m-0">
                                    <input type="checkbox" name="is_esi_applicable" value="1" class="form-check-input"
                                        id="is_esi_applicable" {{ old('is_esi_applicable', $salaryComponentsList->is_esi_applicable) ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="sc-toggle-box">
                                <label class="form-check-label fw-semibold mb-0" for="active">Active</label>
                                <div class="form-check form-switch m-0">
                                    <input type="checkbox" name="active" value="1" class="form-check-input"
                                        id="active" {{ old('active', $salaryComponentsList->active) ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light py-3 px-4 d-flex align-items-center justify-content-end gap-2 border-top">
                    <a href="{{ route('salary-components-list.index') }}"
                        class="btn btn-light border fw-semibold px-3 rounded-3">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary fw-semibold px-4 rounded-3">
                        <i class="fa-solid fa-check me-1"></i> Update Component
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
