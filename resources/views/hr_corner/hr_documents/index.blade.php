@extends('layouts.app')

@section('title', 'HR Documents')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1 text-primary fw-bold">
                <i class="fa-solid fa-file-invoice me-2"></i>HR Documents
            </h4>
            <p class="text-muted mb-0">
                Official company letters, certificates, and compliance documents
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('hr-documents.types') }}" class="btn btn-outline-primary">
                <i class="fa-solid fa-tags me-1"></i> Document Types
            </a>
            <a href="{{ route('hr-documents.templates') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-file-code me-1"></i> Templates
            </a>
            <a href="{{ route('hr-documents.create') }}" class="btn btn-primary shadow-sm">
                <i class="fa-solid fa-plus-circle me-1"></i> Generate Document
            </a>
        </div>
    </div>

    {{-- Success Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Error Alert --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Summary Widgets --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-primary text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase small fw-semibold text-white-50">Total Documents</div>
                        <h3 class="mb-0 fw-bold">{{ $stats['total'] }}</h3>
                    </div>
                    <i class="fa-solid fa-folder-open fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-success text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase small fw-semibold text-white-50">Offer Letters</div>
                        <h3 class="mb-0 fw-bold">{{ $stats['offers'] }}</h3>
                    </div>
                    <i class="fa-solid fa-handshake fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-info text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase small fw-semibold text-white-50">Appointments</div>
                        <h3 class="mb-0 fw-bold">{{ $stats['appointments'] }}</h3>
                    </div>
                    <i class="fa-solid fa-briefcase fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-warning text-dark h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase small fw-semibold text-dark-50">Experience & Others</div>
                        <h3 class="mb-0 fw-bold">{{ $stats['experience'] + $stats['warnings'] }}</h3>
                    </div>
                    <i class="fa-solid fa-certificate fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form action="{{ route('hr-documents.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control form-control-sm" placeholder="Doc #, Title, Employee...">
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Document Type</label>
                    <select name="document_type_id" class="form-select form-select-sm">
                        <option value="">All Document Types</option>
                        @foreach($documentTypes as $type)
                            <option value="{{ $type->id }}" {{ request('document_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->document_type_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Employee</label>
                    <select name="employee_id" class="form-select form-select-sm">
                        <option value="">All Employees</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Status</label>
                    <select name="document_status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        @foreach(['Draft', 'Pending Approval', 'Approved', 'Generated', 'Emailed', 'Rejected'] as $st)
                            <option value="{{ $st }}" {{ request('document_status') == $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100" title="Apply Filter">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                    <a href="{{ route('hr-documents.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear Filters">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Documents Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-3" style="width: 50px;">#</th>
                            <th>Document Number</th>
                            <th>Employee</th>
                            <th>Document Type</th>
                            <th>Status</th>
                            <th>Generated At</th>
                            <th>Generated By</th>
                            <th class="text-end pe-3" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documents as $doc)
                            <tr>
                                <td class="ps-3 text-muted small">
                                    {{ $documents->firstItem() + $loop->index }}
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace">
                                        {{ $doc->document_number }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $doc->employee?->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $doc->employee?->designation?->designation_name ?? $doc->employee?->email }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        {{ $doc->documentType?->document_type_name ?? 'Document' }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $statusClass = match($doc->document_status) {
                                            'Approved', 'Generated' => 'bg-success',
                                            'Emailed' => 'bg-info',
                                            'Pending Approval' => 'bg-warning text-dark',
                                            'Draft' => 'bg-secondary',
                                            'Rejected' => 'bg-danger',
                                            default => 'bg-light text-dark'
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }}">
                                        {{ $doc->document_status }}
                                    </span>
                                </td>
                                <td class="small text-muted">
                                    {{ $doc->generated_at?->format('d M, Y H:i') ?? '-' }}
                                </td>
                                <td class="small">
                                    {{ $doc->generator?->name ?? 'System' }}
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('hr-documents.show', $doc) }}"
                                           class="btn btn-outline-primary" title="View Details">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('hr-documents.download', $doc) }}"
                                           class="btn btn-outline-success" title="Download PDF">
                                            <i class="fa-solid fa-file-pdf"></i>
                                        </a>
                                        <form action="{{ route('hr-documents.destroy', $doc) }}" method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this document?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-file-circle-xmark fa-3x mb-3 text-secondary opacity-50"></i>
                                    <h5>No HR Documents Found</h5>
                                    <p class="small mb-3">Generate official offer letters, appointment letters, experience certificates and more.</p>
                                    <a href="{{ route('hr-documents.create') }}" class="btn btn-sm btn-primary">
                                        <i class="fa-solid fa-plus me-1"></i> Generate First Document
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($documents->hasPages())
                <div class="p-3 border-top">
                    {{ $documents->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
