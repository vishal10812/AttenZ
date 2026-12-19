@extends('layouts.app')

@section('title', 'Professional Tax Slabs')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="mb-0">State-wise Professional Tax Slabs</h4>
            <small class="text-muted">Manage monthly salary ranges and Professional Tax amounts for each state</small>
        </div>

        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPtModal">
            <i class="fa fa-plus me-1"></i> Add PT Slab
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
            <form method="GET" action="{{ route('professional-tax-slabs.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <select name="state" class="form-select">
                        <option value="">All States</option>
                        @foreach ($states as $state)
                            <option value="{{ $state }}" {{ request('state') === $state ? 'selected' : '' }}>{{ $state }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="fa fa-filter me-1"></i> Filter
                    </button>
                    @if (request()->filled('state'))
                        <a href="{{ route('professional-tax-slabs.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>State</th>
                            <th>Monthly Salary Range</th>
                            <th class="text-end">Monthly Tax</th>
                            <th>Effective Period</th>
                            <th>Status</th>
                            <th class="text-end" width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($slabs as $slab)
                            <tr>
                                <td><strong>{{ $slab->state }}</strong></td>
                                <td>
                                    ₹{{ number_format((float) $slab->min_salary, 0) }}
                                    @if ($slab->max_salary !== null)
                                        – ₹{{ number_format((float) $slab->max_salary, 0) }}
                                    @else
                                        <span class="text-muted">&amp; above</span>
                                    @endif
                                </td>
                                <td class="text-end fw-semibold">₹{{ number_format((float) $slab->tax_amount, 2) }}</td>
                                <td class="small text-muted">
                                    {{ $slab->effective_from ? $slab->effective_from->format('d M Y') : 'Always' }}
                                    @if ($slab->effective_to)
                                        to {{ $slab->effective_to->format('d M Y') }}
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $slab->is_active ? 'success' : 'secondary' }}">
                                        {{ $slab->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editPtModal{{ $slab->id }}" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <form method="POST" action="{{ route('professional-tax-slabs.destroy', $slab) }}" onsubmit="return confirm('Delete this PT slab?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </div>

                                    {{-- Edit Modal --}}
                                    <div class="modal fade text-start" id="editPtModal{{ $slab->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('professional-tax-slabs.update', $slab) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit PT Slab — {{ $slab->state }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body row g-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label">State <span class="text-danger">*</span></label>
                                                            <input type="text" name="state" class="form-control" list="ptStatesList" value="{{ $slab->state }}" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Monthly Tax Amount (₹) <span class="text-danger">*</span></label>
                                                            <input type="number" step="0.01" min="0" name="tax_amount" class="form-control" value="{{ $slab->tax_amount }}" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Min Salary (₹) <span class="text-danger">*</span></label>
                                                            <input type="number" step="0.01" min="0" name="min_salary" class="form-control" value="{{ $slab->min_salary }}" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Max Salary (₹)</label>
                                                            <input type="number" step="0.01" min="0" name="max_salary" class="form-control" value="{{ $slab->max_salary }}" placeholder="Blank = & above">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Effective From</label>
                                                            <input type="date" name="effective_from" class="form-control" value="{{ optional($slab->effective_from)->format('Y-m-d') }}">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Effective To</label>
                                                            <input type="date" name="effective_to" class="form-control" value="{{ optional($slab->effective_to)->format('Y-m-d') }}">
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="form-check form-switch">
                                                                <input type="checkbox" class="form-check-input" id="ptActive{{ $slab->id }}" name="is_active" value="1" {{ $slab->is_active ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="ptActive{{ $slab->id }}">Active</label>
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
                            <tr><td colspan="6" class="text-center text-muted py-4">No Professional Tax slabs configured. Click <strong>Add PT Slab</strong> to create one.</td></tr>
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

{{-- Add PT Slab Modal --}}
<div class="modal fade" id="addPtModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('professional-tax-slabs.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-plus-circle me-1 text-primary"></i> Add Professional Tax Slab</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label">State <span class="text-danger">*</span></label>
                        <input type="text" name="state" class="form-control" list="ptStatesList" value="{{ old('state') }}" placeholder="e.g. Maharashtra" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Monthly Tax Amount (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="tax_amount" class="form-control" value="{{ old('tax_amount', 200) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Min Monthly Salary (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="min_salary" class="form-control" value="{{ old('min_salary', 0) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Max Monthly Salary (₹)</label>
                        <input type="number" step="0.01" min="0" name="max_salary" class="form-control" value="{{ old('max_salary') }}" placeholder="Leave blank for no upper limit">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Effective From</label>
                        <input type="date" name="effective_from" class="form-control" value="{{ old('effective_from', '2025-04-01') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Effective To</label>
                        <input type="date" name="effective_to" class="form-control" value="{{ old('effective_to') }}">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="addPtActive" name="is_active" value="1" checked>
                            <label class="form-check-label" for="addPtActive">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save PT Slab</button>
                </div>
            </form>
        </div>
    </div>
</div>

<datalist id="ptStatesList">
    @foreach (collect($states)->merge(['Maharashtra', 'Karnataka', 'Gujarat', 'West Bengal', 'Tamil Nadu', 'Telangana', 'Andhra Pradesh', 'Madhya Pradesh', 'Delhi'])->unique() as $stateOption)
        <option value="{{ $stateOption }}">
    @endforeach
</datalist>
@endsection
