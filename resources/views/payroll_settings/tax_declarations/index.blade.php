@extends('layouts.app')

@section('title', 'Employee Tax Declarations')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="mb-0">Employee Tax Declarations (TDS)</h4>
            <small class="text-muted">Manage Financial Year previous employer income/TDS, and investment declarations</small>
        </div>

        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDeclModal">
            <i class="fa fa-plus me-1"></i> Add Tax Declaration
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
            <form method="GET" action="{{ route('employee-tax-declarations.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <select name="employee_id" class="form-select">
                        <option value="">All Employees</option>
                        @foreach ($employees as $emp)
                            <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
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
                    @if (request()->filled('employee_id') || request()->filled('financial_year'))
                        <a href="{{ route('employee-tax-declarations.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th>FY</th>
                            <th class="text-end">Prev. Income</th>
                            <th class="text-end">Prev. TDS</th>
                            <th class="text-end">Declared Inv.</th>
                            <th class="text-end">Approved Inv.</th>
                            <th class="text-end" width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($declarations as $decl)
                            <tr>
                                <td><strong>{{ $decl->employee?->name ?? 'N/A' }}</strong></td>
                                <td>{{ $decl->financial_year }}</td>
                                <td class="text-end">₹{{ number_format((float) $decl->previous_employer_income, 2) }}</td>
                                <td class="text-end">₹{{ number_format((float) $decl->previous_tds_deducted, 2) }}</td>
                                <td class="text-end">₹{{ number_format((float) $decl->declared_investments, 2) }}</td>
                                <td class="text-end fw-semibold">₹{{ number_format((float) $decl->approved_investments, 2) }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editDeclModal{{ $decl->id }}" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <form method="POST" action="{{ route('employee-tax-declarations.destroy', $decl) }}" onsubmit="return confirm('Delete this declaration?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </div>

                                    {{-- Edit Modal --}}
                                    <div class="modal fade text-start" id="editDeclModal{{ $decl->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('employee-tax-declarations.update', $decl) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="employee_id" value="{{ $decl->employee_id }}">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Declaration — {{ $decl->employee?->name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body row g-3">
                                                        <div class="col-12">
                                                            <label class="form-label">Financial Year</label>
                                                            <input type="text" name="financial_year" class="form-control" value="{{ $decl->financial_year }}" required>
                                                        </div>
                                                        <input type="hidden" name="tax_regime" value="new">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Previous Employer Income (₹)</label>
                                                            <input type="number" step="0.01" min="0" name="previous_employer_income" class="form-control" value="{{ $decl->previous_employer_income }}">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Previous TDS Deducted (₹)</label>
                                                            <input type="number" step="0.01" min="0" name="previous_tds_deducted" class="form-control" value="{{ $decl->previous_tds_deducted }}">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Declared Investments (₹)</label>
                                                            <input type="number" step="0.01" min="0" name="declared_investments" class="form-control" value="{{ $decl->declared_investments }}">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Approved Investments (₹)</label>
                                                            <input type="number" step="0.01" min="0" name="approved_investments" class="form-control" value="{{ $decl->approved_investments }}">
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="form-label">Remarks</label>
                                                            <input type="text" name="remarks" class="form-control" value="{{ $decl->remarks }}">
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
                            <tr><td colspan="8" class="text-center text-muted py-4">No tax declarations recorded yet. Click <strong>Add Tax Declaration</strong> to create one.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($declarations->hasPages())
            <div class="card-footer bg-white">{{ $declarations->links() }}</div>
        @endif
    </div>
</div>

{{-- Add Declaration Modal --}}
<div class="modal fade" id="addDeclModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('employee-tax-declarations.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-plus-circle me-1 text-primary"></i> Add Employee Tax Declaration</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label">Employee <span class="text-danger">*</span></label>
                        <select name="employee_id" class="form-select" required>
                            <option value="">Select Employee</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Financial Year <span class="text-danger">*</span></label>
                        <input type="text" name="financial_year" class="form-control" value="{{ $defaultFy }}" required>
                    </div>
                    <input type="hidden" name="tax_regime" value="new">
                    <div class="col-md-6">
                        <label class="form-label">Previous Employer Income (₹)</label>
                        <input type="number" step="0.01" min="0" name="previous_employer_income" class="form-control" value="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Previous TDS Deducted (₹)</label>
                        <input type="number" step="0.01" min="0" name="previous_tds_deducted" class="form-control" value="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Declared Investments (₹)</label>
                        <input type="number" step="0.01" min="0" name="declared_investments" class="form-control" value="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Approved Investments (₹)</label>
                        <input type="number" step="0.01" min="0" name="approved_investments" class="form-control" value="0">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Remarks</label>
                        <input type="text" name="remarks" class="form-control" placeholder="Optional notes">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Declaration</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
