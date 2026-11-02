
@extends('layouts.app')

@section('title', 'Branch Details')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="mb-1">Branch Details</h4>
            <p class="text-muted mb-0">
                View complete branch information.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('branches.index') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Back
            </a>

            <a href="{{ route('branches.edit', $branch->id) }}" class="btn btn-primary">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Branch
            </a>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- Branch Overview --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">

                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex
                                align-items-center justify-content-center mb-3"
                         style="width: 80px; height: 80px;">
                        <i class="fa-solid fa-code-branch text-primary fs-2"></i>
                    </div>

                    <h5 class="mb-2">{{ $branch->branch_name }}</h5>

                    <p class="text-muted mb-3">
                        {{ $branch->city ?: 'City not specified' }}
                        @if($branch->state)
                            , {{ $branch->state }}
                        @endif
                    </p>

                    @if($branch->status === 'Active')
                        <span class="badge bg-success-subtle text-success px-3 py-2">
                            Active
                        </span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary px-3 py-2">
                            {{ $branch->status ?: 'Not specified' }}
                        </span>
                    @endif

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Branch ID</span>
                        <strong>#{{ $branch->id }}</strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="text-muted">Total Employees</span>
                        <strong>{{ $branch->users_count ?? $branch->users()->count() }}</strong>
                    </div>

                </div>
            </div>
        </div>

        {{-- Branch Information --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fa-solid fa-circle-info text-primary me-2"></i>
                        General Information
                    </h6>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Branch Name</small>
                            <div class="fw-semibold">
                                {{ $branch->branch_name ?: '—' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Status</small>
                            <div class="fw-semibold">
                                {{ $branch->status ?: '—' }}
                            </div>
                        </div>

                        <div class="col-12">
                            <small class="text-muted d-block mb-1">Address</small>
                            <div class="fw-semibold">
                                {{ $branch->address ?: 'Not provided' }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted d-block mb-1">City</small>
                            <div class="fw-semibold">{{ $branch->city ?: '—' }}</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted d-block mb-1">State</small>
                            <div class="fw-semibold">{{ $branch->state ?: '—' }}</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted d-block mb-1">Country</small>
                            <div class="fw-semibold">{{ $branch->country ?: '—' }}</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted d-block mb-1">Pincode</small>
                            <div class="fw-semibold">{{ $branch->pincode ?: '—' }}</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted d-block mb-1">Contact Person</small>
                            <div class="fw-semibold">
                                {{ $branch->contact_person ?: '—' }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted d-block mb-1">Contact Number</small>
                            <div class="fw-semibold">
                                {{ $branch->contact_number ?: '—' }}
                            </div>
                        </div>

                        <div class="col-12">
                            <small class="text-muted d-block mb-1">Email Address</small>
                            <div class="fw-semibold">
                                @if($branch->email)
                                    <a href="mailto:{{ $branch->email }}"
                                       class="text-decoration-none">
                                        {{ $branch->email }}
                                    </a>
                                @else
                                    —
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- Record Information --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>
                        Record Information
                    </h6>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Created At</small>
                            <div class="fw-semibold">
                                {{ $branch->created_at?->format('d M Y, h:i A') ?? '—' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Last Updated</small>
                            <div class="fw-semibold">
                                {{ $branch->updated_at?->format('d M Y, h:i A') ?? '—' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Created By (User ID)</small>
                            <div class="fw-semibold">
                                {{ $branch->created_by ?? '—' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Updated By (User ID)</small>
                            <div class="fw-semibold">
                                {{ $branch->updated_by ?? '—' }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection