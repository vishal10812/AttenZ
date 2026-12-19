@extends('layouts.app')

@section('title', 'TDS Tax Slabs')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="mb-0">TDS Tax Slabs Configuration</h4>
            <small class="text-muted">Manage progressive income tax slabs by Financial Year</small>
        </div>

        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTdsModal">
            <i class="fa fa-plus me-1"></i> Add TDS Slab
        </button>
    </div>

    @include('payroll_settings._nav')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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
        <div class="card-header bg-white py-3">
            <form method="GET" action="{{ route('tds-tax-slabs.index') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select name="financial_year" class="form-select">
                        <option value="">All Financial Years</option>
                        @foreach ($financialYears as $fy)
                            <option value="{{ $fy }}" {{ request('financial_year') === $fy ? 'selected' : '' }}>FY {{ $fy }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="fa fa-filter me-1"></i> Filter
                    </button>
                    @if (request()->filled('financial_year'))
                        <a href="{{ route('tds-tax-slabs.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Financial Year</th>
                            <th>Annual Taxable Income Range</th>
                            <th class="text-end">Tax Rate</th>
                            <th class="text-end">Std. Deduction</th>
                            <th class="text-end">Cess</th>
                            <th>Status</th>
                            <th class="text-end" width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($slabs as $slab)
                            <tr>
                                <td><strong>{{ $slab->financial_year }}</strong></td>
                                <td>
                                    ₹{{ number_format((float) $slab->min_income, 0) }}
                                    @if ($slab->max_income !== null)
                                        – ₹{{ number_format((float) $slab->max_income, 0) }}
                                    @else
                                        <span class="text-muted">&amp; above</span>
                                    @endif
                                </td>
                                <td class="text-end fw-semibold">{{ number_format((float) $slab->tax_rate, 2) }}%</td>
                                <td class="text-end">₹{{ number_format((float) $slab->standard_deduction, 0) }}</td>
                                <td class="text-end">{{ number_format((float) $slab->cess_percent, 2) }}%</td>
                                <td>
                                    <span class="badge bg-{{ $slab->is_active ? 'success' : 'secondary' }}">
                                        {{ $slab->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editTdsModal{{ $slab->id }}" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <form method="POST" action="{{ route('tds-tax-slabs.destroy', $slab) }}" onsubmit="return confirm('Delete this TDS slab?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </div>

                                    {{-- Edit Modal --}}
                                    <div class="modal fade text-start" id="editTdsModal{{ $slab->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('tds-tax-slabs.update', $slab) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit TDS Slab ({{ $slab->financial_year }})</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body row g-3">
                                                        <div class="col-12">
                                                            <label class="form-label">Financial Year <span class="text-danger">*</span></label>
                                                            <input type="text" name="financial_year" class="form-control" value="{{ $slab->financial_year }}" required>
                                                        </div>
                                                        <input type="hidden" name="tax_regime" value="new">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Min Income (₹) <span class="text-danger">*</span></label>
                                                            <input type="number" step="0.01" min="0" name="min_income" class="form-control" value="{{ $slab->min_income }}" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Max Income (₹)</label>
                                                            <input type="number" step="0.01" min="0" name="max_income" class="form-control" value="{{ $slab->max_income }}" placeholder="Blank = & above">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Tax Rate (%) <span class="text-danger">*</span></label>
                                                            <input type="number" step="0.01" min="0" max="100" name="tax_rate" class="form-control" value="{{ $slab->tax_rate }}" required>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Std. Deduction (₹) <span class="text-danger">*</span></label>
                                                            <input type="number" step="0.01" min="0" name="standard_deduction" class="form-control" value="{{ $slab->standard_deduction }}" required>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Cess (%) <span class="text-danger">*</span></label>
                                                            <input type="number" step="0.01" min="0" max="100" name="cess_percent" class="form-control" value="{{ $slab->cess_percent }}" required>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="form-check form-switch">
                                                                <input type="checkbox" class="form-check-input" id="tdsActive{{ $slab->id }}" name="is_active" value="1" {{ $slab->is_active ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="tdsActive{{ $slab->id }}">Active</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">No TDS slabs configured. Click <strong>Add TDS Slab</strong> to create one.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($slabs->hasPages())
            <div class="card-footer bg-white">{{ $slabs->links() }}</div>
        @endif
    </div>
</div>

{{-- Add TDS Modal --}}
<div class="modal fade" id="addTdsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('tds-tax-slabs.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-plus-circle me-1 text-primary"></i> Add TDS Tax Slab</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label">Financial Year <span class="text-danger">*</span></label>
                        <input type="text" name="financial_year" class="form-control" value="{{ old('financial_year', '2026-27') }}" placeholder="2026-27" required>
                    </div>
                    <input type="hidden" name="tax_regime" value="new">
                    <div class="col-md-6">
                        <label class="form-label">Min Income (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="min_income" class="form-control" value="{{ old('min_income', 0) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Max Income (₹)</label>
                        <input type="number" step="0.01" min="0" name="max_income" class="form-control" value="{{ old('max_income') }}" placeholder="Leave blank for no limit">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tax Rate (%) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" max="100" name="tax_rate" class="form-control" value="{{ old('tax_rate', 0) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Std. Deduction (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="standard_deduction" class="form-control" value="{{ old('standard_deduction', 75000) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Cess (%) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" max="100" name="cess_percent" class="form-control" value="{{ old('cess_percent', 4) }}" required>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="addTdsActive" name="is_active" value="1" checked>
                            <label class="form-check-label" for="addTdsActive">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save TDS Slab</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
