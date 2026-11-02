@extends('layouts.app')

@section('title', 'View Onboarding')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-1">View Onboarding</h4>

                <p class="text-muted mb-0">
                    Onboarding details
                </p>
            </div>

            <div class="d-flex gap-2">

                <a href="{{ route('onboarding.initiate.edit', $onboarding) }}" class="btn btn-primary">

                    <i class="fa-solid fa-pen me-1"></i>

                    Edit

                </a>

                <a href="{{ route('onboarding.initiate.index') }}" class="btn btn-secondary">

                    <i class="fa-solid fa-arrow-left me-1"></i>

                    Back

                </a>

            </div>

        </div>


        {{-- Details Card --}}
        <div class="card shadow-sm border-0">

            <div class="card-body">

                <div class="row g-4">


                    {{-- Employee --}}
                    <div class="col-md-6">

                        <label class="text-muted small">
                            Employee
                        </label>

                        <div class="fw-semibold">

                            @if ($onboarding->user)
                                {{ $onboarding->user->name }}
                            @else
                                -
                            @endif

                        </div>

                    </div>


                    {{-- Status --}}
                    <div class="col-md-6">

                        <label class="text-muted small">
                            Status
                        </label>

                        <div>

                            @if (strtolower($onboarding->status) === 'completed')
                                <span class="badge bg-success">
                                    {{ $onboarding->status }}
                                </span>
                            @elseif(strtolower($onboarding->status) === 'in progress')
                                <span class="badge bg-warning text-dark">
                                    {{ $onboarding->status }}
                                </span>
                            @elseif(strtolower($onboarding->status) === 'pending')
                                <span class="badge bg-secondary">
                                    {{ $onboarding->status }}
                                </span>
                            @else
                                <span class="badge bg-primary">
                                    {{ $onboarding->status }}
                                </span>
                            @endif

                        </div>

                    </div>


                    {{-- Offer Date --}}
                    <div class="col-md-4">

                        <label class="text-muted small">
                            Offer Date
                        </label>

                        <div class="fw-semibold">

                            {{ $onboarding->offer_date ? $onboarding->offer_date->format('d-m-Y') : '-' }}

                        </div>

                    </div>


                    {{-- Offer Accepted Date --}}
                    <div class="col-md-4">

                        <label class="text-muted small">
                            Offer Accepted Date
                        </label>

                        <div class="fw-semibold">

                            {{ $onboarding->offer_accepted_date ? $onboarding->offer_accepted_date->format('d-m-Y') : '-' }}

                        </div>

                    </div>


                    {{-- Joining Date --}}
                    <div class="col-md-4">

                        <label class="text-muted small">
                            Joining Date
                        </label>

                        <div class="fw-semibold">

                            {{ $onboarding->joining_date ? $onboarding->joining_date->format('d-m-Y') : '-' }}

                        </div>

                    </div>


                    {{-- Created By --}}
                    <div class="col-md-6">

                        <label class="text-muted small">
                            Created By
                        </label>

                        <div class="fw-semibold">

                            @if ($onboarding->createdBy)
                                {{ $onboarding->createdBy->name }}
                            @else
                                -
                            @endif

                        </div>

                    </div>


                    {{-- Updated By --}}
                    <div class="col-md-6">

                        <label class="text-muted small">
                            Updated By
                        </label>

                        <div class="fw-semibold">

                            @if ($onboarding->updatedBy)
                                {{ $onboarding->updatedBy->name }}
                            @else
                                -
                            @endif

                        </div>

                    </div>


                    {{-- Created At --}}
                    <div class="col-md-6">

                        <label class="text-muted small">
                            Created At
                        </label>

                        <div class="fw-semibold">

                            {{ $onboarding->created_at?->format('d-m-Y H:i') ?? '-' }}

                        </div>

                    </div>


                    {{-- Updated At --}}
                    <div class="col-md-6">

                        <label class="text-muted small">
                            Updated At
                        </label>

                        <div class="fw-semibold">

                            {{ $onboarding->updated_at?->format('d-m-Y H:i') ?? '-' }}

                        </div>

                    </div>


                </div>

            </div>

        </div>

    </div>

@endsection
