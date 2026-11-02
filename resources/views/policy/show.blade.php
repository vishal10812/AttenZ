@extends('layouts.app')

@section('title', 'View Policy')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">View Policy</h4>
            </div>

            <div>
                <a href="{{ route('policy.edit', $policy) }}" class="btn btn-warning">
                    Edit
                </a>

                <a href="{{ route('policy.index') }}" class="btn btn-secondary">
                    Back
                </a>
            </div>

        </div>


        {{-- Policy Details --}}
        <div class="card">

            <div class="card-body">

                <div class="row">

                    {{-- Policy Name --}}
                    <div class="col-md-6 mb-4">

                        <label class="form-label text-muted">
                            Policy Name
                        </label>

                        <div class="fw-semibold">
                            {{ $policy->policy_name }}
                        </div>

                    </div>


                    {{-- Version --}}
                    <div class="col-md-3 mb-4">

                        <label class="form-label text-muted">
                            Version
                        </label>

                        <div class="fw-semibold">
                            {{ $policy->version }}
                        </div>

                    </div>


                    {{-- Status --}}
                    <div class="col-md-3 mb-4">

                        <label class="form-label text-muted">
                            Status
                        </label>

                        <div>

                            @if ($policy->status === 'active')
                                <span class="badge bg-success">
                                    Active
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Inactive
                                </span>
                            @endif

                        </div>

                    </div>


                    {{-- Created By --}}
                    <div class="col-md-6 mb-4">

                        <label class="form-label text-muted">
                            Created By
                        </label>

                        <div class="fw-semibold">
                            {{ $policy->createdBy?->name ?? 'N/A' }}
                        </div>

                    </div>


                    {{-- Updated By --}}
                    <div class="col-md-6 mb-4">

                        <label class="form-label text-muted">
                            Updated By
                        </label>

                        <div class="fw-semibold">
                            {{ $policy->updatedBy?->name ?? 'N/A' }}
                        </div>

                    </div>


                    {{-- Created At --}}
                    <div class="col-md-6">

                        <label class="form-label text-muted">
                            Created At
                        </label>

                        <div>
                            {{ $policy->created_at?->format('d M Y, h:i A') }}
                        </div>

                    </div>


                    {{-- Updated At --}}
                    <div class="col-md-6">

                        <label class="form-label text-muted">
                            Updated At
                        </label>

                        <div>
                            {{ $policy->updated_at?->format('d M Y, h:i A') }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
