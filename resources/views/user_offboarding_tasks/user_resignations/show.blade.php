@extends('layouts.app')

@section('title', 'View User Resignation')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- ============================================================
        HEADER
    ============================================================ --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>

                <h4 class="mb-1">
                    User Resignation Details
                </h4>

                <small class="text-muted">
                    Resignation #{{ $userResignation->id }}
                </small>

            </div>

            <div class="d-flex gap-2">

                <a href="{{ route('user-resignations.edit', $userResignation->id) }}" class="btn btn-warning">
                    <i class="fa fa-edit me-1"></i>
                    Edit
                </a>

                <a href="{{ route('user-resignations.index') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left me-1"></i>
                    Back
                </a>

            </div>

        </div>


        {{-- ============================================================
        STATUS
    ============================================================ --}}
        @php
            $statusClass = match ($userResignation->status) {
                'DRAFT' => 'secondary',
                'SUBMITTED' => 'warning',
                'MANAGER_APPROVED' => 'info',
                'HR_APPROVED' => 'success',
                'REJECTED' => 'danger',
                // 'WITHDRAWN' => 'dark',
                'COMPLETED' => 'primary',
                default => 'secondary',
            };
        @endphp



        {{-- ============================================================
RESIGNATION INFORMATION
============================================================ --}}
        <div class="card shadow-sm mb-3">

            <div class="card-header py-2">
                <h6 class="mb-0">
                    Resignation Information
                </h6>
            </div>

            <div class="card-body p-3">

                <div class="row g-2">

                    {{-- Employee --}}
                    <div class="col-lg-4 col-md-6">

                        <label class="form-label text-muted small mb-1">
                            Employee
                        </label>

                        <div class="fw-semibold">
                            {{ $userResignation->employee->name ?? '-' }}

                            <small class="text-muted fw-normal">
                                (ID: {{ $userResignation->employee_id }})
                            </small>
                        </div>

                    </div>


                    {{-- Resignation Reason --}}
                    <div class="col-lg-4 col-md-6">

                        <label class="form-label text-muted small mb-1">
                            Resignation Reason
                        </label>

                        <div class="fw-semibold">
                            {{ $userResignation->reason->reason_name ?? '-' }}
                        </div>

                    </div>


                    {{-- Status --}}
                    <div class="col-lg-4 col-md-6">

                        <label class="form-label text-muted small mb-1">
                            Status
                        </label>

                        <div>
                            <span class="badge bg-{{ $statusClass }}">
                                {{ str_replace('_', ' ', $userResignation->status) }}
                            </span>
                        </div>

                    </div>


                    {{-- Resignation Date --}}
                    <div class="col-lg-4 col-md-6">

                        <label class="form-label text-muted small mb-1">
                            Resignation Date
                        </label>

                        <div>
                            {{ $userResignation->resignation_date ? $userResignation->resignation_date->format('d M Y') : '-' }}
                        </div>

                    </div>


                    {{-- Proposed LWD --}}
                    <div class="col-lg-4 col-md-6">

                        <label class="form-label text-muted small mb-1">
                            Proposed Last Working Date
                        </label>

                        <div>
                            {{ $userResignation->proposed_last_working_date
                                ? $userResignation->proposed_last_working_date->format('d M Y')
                                : '-' }}
                        </div>

                    </div>


                    {{-- Approved LWD --}}
                    <div class="col-lg-4 col-md-6">

                        <label class="form-label text-muted small mb-1">
                            Approved Last Working Date
                        </label>

                        <div>
                            {{ $userResignation->approved_last_working_date
                                ? $userResignation->approved_last_working_date->format('d M Y')
                                : '-' }}
                        </div>

                    </div>


                    {{-- Notice Period --}}
                    <div class="col-lg-4 col-md-6">

                        <label class="form-label text-muted small mb-1">
                            Notice Period
                        </label>

                        <div>
                            {{ $userResignation->notice_period_days ?? 30 }} days
                        </div>

                    </div>


                    {{-- Submitted At --}}
                    <div class="col-lg-4 col-md-6">

                        <label class="form-label text-muted small mb-1">
                            Submitted At
                        </label>

                        <div>
                            {{ $userResignation->submitted_at ? $userResignation->submitted_at->format('d M Y h:i A') : '-' }}
                        </div>

                    </div>

                </div>

            </div>

        </div>



        {{-- ============================================================
        RESIGNATION DETAILS
    ============================================================ --}}
        <div class="card shadow-sm mb-3">

            <div class="card-header">
                <h5 class="mb-0">
                    Resignation Details
                </h5>
            </div>

            <div class="card-body">

                {!! nl2br(e($userResignation->resignation_details ?? '-')) !!}

            </div>

        </div>


        {{-- ============================================================
        BUYOUT INFORMATION
    ============================================================ --}}
        {{-- <div class="card shadow-sm mb-3">

            <div class="card-header">
                <h5 class="mb-0">
                    Buyout Information
                </h5>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label text-muted">
                            Buyout Requested
                        </label>

                        <div>

                            @if ($userResignation->buyout_requested)
                                <span class="badge bg-warning text-dark">
                                    Yes
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    No
                                </span>
                            @endif

                        </div>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label text-muted">
                            Buyout Amount
                        </label>

                        <div>
                            {{ $userResignation->buyout_amount !== null ? number_format((float) $userResignation->buyout_amount, 2) : '-' }}
                        </div>

                    </div>

                </div>

            </div>

        </div> --}}


        {{-- ============================================================
        WITHDRAWAL INFORMATION
    ============================================================ --}}
        {{-- <div class="card shadow-sm mb-3">

            <div class="card-header">
                <h5 class="mb-0">
                    Withdrawal Information
                </h5>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label text-muted">
                            Withdrawal Requested
                        </label>

                        <div>

                            @if ($userResignation->withdrawal_requested)
                                <span class="badge bg-warning text-dark">
                                    Yes
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    No
                                </span>
                            @endif

                        </div>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label text-muted">
                            Withdrawal Reason
                        </label>

                        <div>
                            {!! nl2br(e($userResignation->withdrawal_reason ?? '-')) !!}
                        </div>

                    </div>

                </div>

            </div>

        </div> --}}


        {{-- ============================================================
        MANAGER REMARKS
    ============================================================ --}}
        {{-- <div class="card shadow-sm mb-3">

            <div class="card-header">
                <h5 class="mb-0">
                    Manager Remarks
                </h5>
            </div>

            <div class="card-body">

                {!! nl2br(e($userResignation->manager_remarks ?? '-')) !!}

            </div>

        </div> --}}


        {{-- ============================================================
        HR REMARKS
    ============================================================ --}}
        <div class="card shadow-sm mb-3">

            <div class="card-header">
                <h5 class="mb-0">
                    HR Remarks
                </h5>
            </div>

            <div class="card-body">

                {!! nl2br(e($userResignation->hr_remarks ?? '-')) !!}

            </div>

        </div>


        {{-- ============================================================
        APPROVAL INFORMATION
    ============================================================ --}}
        <div class="card shadow-sm mb-3">

            <div class="card-header">
                <h5 class="mb-0">
                    System Information
                </h5>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label text-muted">
                            Approved At
                        </label>

                        <div>
                            {{ $userResignation->approved_at ? $userResignation->approved_at->format('d M Y h:i A') : '-' }}
                        </div>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label text-muted">
                            Completed At
                        </label>

                        <div>
                            {{ $userResignation->completed_at ? $userResignation->completed_at->format('d M Y h:i A') : '-' }}
                        </div>

                    </div>


                    {{-- <div class="col-md-6">

                        <label class="form-label text-muted">
                            Created At
                        </label>

                        <div>
                            {{ $userResignation->created_at ? $userResignation->created_at->format('d M Y h:i A') : '-' }}
                        </div>

                    </div> --}}


                    {{-- <div class="col-md-6">

                        <label class="form-label text-muted">
                            Updated At
                        </label>

                        <div>
                            {{ $userResignation->updated_at ? $userResignation->updated_at->format('d M Y h:i A') : '-' }}
                        </div>

                    </div> --}}

                </div>

            </div>

        </div>


        {{-- ============================================================
        HR REVIEW BUTTON
    ============================================================ --}}

        @if (
            $userResignation->status === 'SUBMITTED' &&
                auth()->user()->hasRole(['admin', 'hr']))
            <div class="card shadow-sm">

                <div class="card-body">

                    <a href="{{ route('user-resignations.approval', $userResignation->id) }}" class="btn btn-success">

                        <i class="fa fa-check me-1"></i>
                        HR Review & Approve

                    </a>

                </div>

            </div>
        @endif


    </div>

@endsection
