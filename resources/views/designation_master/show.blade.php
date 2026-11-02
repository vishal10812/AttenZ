@extends('layouts.app')

@section('title', 'Designation Details')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-1">Designation Details</h4>
                <p class="text-muted mb-0">
                    View designation information
                </p>
            </div>

            <div class="d-flex gap-2">

                <a href="{{ route('designation-master.edit', $designationMaster->id) }}" class="btn btn-primary">
                    <i class="fa fa-edit me-1"></i>
                    Edit
                </a>

                <a href="{{ route('designation-master.index') }}" class="btn btn-outline-secondary">
                    <i class="fa fa-arrow-left me-1"></i>
                    Back
                </a>

            </div>

        </div>

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="row">

                    {{-- CODE --}}
                    <div class="col-md-6 mb-3">

                        <label class="fw-bold">
                            Designation Code
                        </label>

                        <div>
                            {{ $designationMaster->designation_code }}
                        </div>

                    </div>

                    {{-- NAME --}}
                    <div class="col-md-6 mb-3">

                        <label class="fw-bold">
                            Designation Name
                        </label>

                        <div>
                            {{ $designationMaster->designation_name }}
                        </div>

                    </div>

                    {{-- LEVEL --}}
                    <div class="col-md-4 mb-3">

                        <label class="fw-bold">
                            Designation Level
                        </label>

                        <div>
                            {{ $designationMaster->designation_level }}
                        </div>

                    </div>

                    {{-- TOP DESIGNATION --}}
                    <div class="col-md-4 mb-3">

                        <label class="fw-bold">
                            Top Designation
                        </label>

                        <div>

                            @if ($designationMaster->is_top_designation)
                                <span class="badge bg-primary">
                                    Yes
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    No
                                </span>
                            @endif

                        </div>

                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-4 mb-3">

                        <label class="fw-bold">
                            Status
                        </label>

                        <div>

                            @if ($designationMaster->is_active)
                                <span class="badge bg-success">
                                    Active
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Inactive
                                </span>
                            @endif

                        </div>

                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="col-12 mb-3">

                        <label class="fw-bold">
                            Description
                        </label>

                        <div>
                            {{ $designationMaster->description ?: '-' }}
                        </div>

                    </div>

                    {{-- CREATED --}}
                    <div class="col-md-6">

                        <label class="fw-bold">
                            Created At
                        </label>

                        <div>
                            {{ $designationMaster->created_at?->format('d-m-Y H:i') ?? '-' }}
                        </div>

                    </div>

                    {{-- UPDATED --}}
                    <div class="col-md-6">

                        <label class="fw-bold">
                            Updated At
                        </label>

                        <div>
                            {{ $designationMaster->updated_at?->format('d-m-Y H:i') ?? '-' }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
