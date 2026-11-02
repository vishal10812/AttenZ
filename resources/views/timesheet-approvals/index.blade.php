@extends('layouts.app')

@section('title', 'Timesheet Approvals | Unibs Tools')

@section('content')

    @include('partials.message')

    <style>
        .table tbody tr td,
        .table thead tr th {
            padding: .3rem .5rem;
            font-size: 13px;
            vertical-align: middle;
        }

        .filter-row th {
            background: #f8f9fa;
            padding: 4px 8px !important;
        }

        .filter-row input {
            width: 100%;
            height: 32px;
        }
    </style>


    <div class="card shadow-sm border-0">

        {{-- Header --}}
        <div class="card-header bg-white d-flex justify-content-between align-items-center">

            <div>

                <h5 class="mb-0 fw-semibold text-primary">
                    <i class="fa-solid fa-user-check me-2"></i>
                    Timesheet Approvals
                </h5>

                <small class="text-muted">
                    Total Records : {{ $timesheets->total() }}
                </small>

            </div>


            {{-- Status Filter --}}
            <form method="GET" action="{{ route('timesheet-approvals.index') }}">

                {{-- Preserve Employee Search --}}
                @if (request('employee'))
                    <input type="hidden" name="employee" value="{{ request('employee') }}">
                @endif

                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">

                    <option value="submitted" {{ $status == 'submitted' ? 'selected' : '' }}>
                        Submitted
                    </option>

                    <option value="approved" {{ $status == 'approved' ? 'selected' : '' }}>
                        Approved
                    </option>

                    <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>
                        Rejected
                    </option>

                    <option value="all" {{ $status == 'all' ? 'selected' : '' }}>
                        All
                    </option>

                </select>

            </form>

        </div>


        <div class="card-body table-responsive">

            <table id="timesheetTable" class="table table-bordered table-hover align-middle bg-white mb-0">

                <thead class="table-dark">

                    {{-- Main Header --}}
                    <tr>

                        <th>
                            Employee
                        </th>

                        <th>
                            Start Date
                        </th>

                        <th>
                            End Date
                        </th>

                        <th>
                            Submitted At
                        </th>

                        <th>
                            Hours
                        </th>

                        <th>
                            Status
                        </th>

                        <th width="120" class="text-center">
                            Action
                        </th>

                    </tr>


                    {{-- Filter Row --}}
                    <tr class="filter-row">

                        {{-- ONLY Employee Search --}}
                        <th>

                            <input type="text" id="employeeSearch" class="form-control form-control-sm" placeholder=""
                                value="{{ request('employee') }}" autocomplete="off">

                        </th>


                        {{-- Start Date --}}
                        <th></th>


                        {{-- End Date --}}
                        <th></th>


                        {{-- Submitted At --}}
                        <th></th>


                        {{-- Hours --}}
                        <th></th>


                        {{-- Status --}}
                        <th></th>


                        {{-- Action --}}
                        <th></th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($timesheets as $timesheet)
                        <tr>

                            {{-- Employee --}}
                            <td class="employee-name">

                                {{ $timesheet->user?->name ?? '-' }}

                            </td>


                            {{-- Start Date --}}
                            <td>

                                {{ $timesheet->week_start?->format('d M Y') }}

                            </td>


                            {{-- End Date --}}
                            <td>

                                {{ $timesheet->week_end?->format('d M Y') }}

                            </td>


                            {{-- Submitted At --}}
                            <td>

                                @if ($timesheet->user_submission_at)
                                    {{ $timesheet->user_submission_at->format('d M Y h:i A') }}
                                @else
                                    -
                                @endif

                            </td>


                            {{-- Hours --}}
                            <td>

                                @php
                                    $totalHours = (int) ($timesheet->total_hours ?? 0);
                                    $totalMinutes = (int) ($timesheet->total_minutes ?? 0);

                                    /*
                                |--------------------------------------------------------------------------
                                | Backward Compatibility
                                |--------------------------------------------------------------------------
                                |
                                | Old records may have total_minutes as complete minutes.
                                |
                                | Example:
                                | 525 = 8 hours 45 minutes
                                |--------------------------------------------------------------------------
                                */

                                    if ($totalMinutes > 60) {
                                        $displayHours = intdiv($totalMinutes, 60);
                                        $displayMinutes = $totalMinutes % 60;
                                    } else {
                                        $displayHours = $totalHours;
                                        $displayMinutes = $totalMinutes;

                                        /*
                                    |--------------------------------------------------------------------------
                                    | Normalize 60 Minutes
                                    |--------------------------------------------------------------------------
                                    */

                                        if ($displayMinutes >= 60) {
                                            $displayHours += intdiv($displayMinutes, 60);
                                            $displayMinutes = $displayMinutes % 60;
                                        }
                                    }

                                    /*
                                |--------------------------------------------------------------------------
                                | Decimal Hours
                                |--------------------------------------------------------------------------
                                */

                                    $displayTotalTime = round($displayHours + $displayMinutes / 60, 2);
                                @endphp

                                {{ number_format($displayTotalTime, 2) }} hours

                            </td>


                            {{-- Status --}}
                            <td>

                                @if ($timesheet->status === 'submitted')
                                    <span class="badge bg-primary-subtle text-primary">
                                        Submitted
                                    </span>
                                @elseif($timesheet->status === 'approved')
                                    <span class="badge bg-success-subtle text-success">
                                        Approved
                                    </span>
                                @elseif($timesheet->status === 'draft')
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        Draft
                                    </span>
                                @elseif($timesheet->status === 'rejected')
                                    <span class="badge bg-danger-subtle text-danger">
                                        Rejected
                                    </span>
                                @endif

                            </td>


                            {{-- Action --}}
                            <td class="text-center">

                                <a href="{{ route('timesheet-approvals.show', $timesheet->id) }}"
                                    class="btn btn-light border btn-sm" title="View">

                                    <i class="fa fa-eye text-info"></i>

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center py-4">
                                No Timesheets Found
                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>


            {{-- Pagination --}}
            <div class="mt-3">

                {{ $timesheets->links() }}

            </div>

        </div>

    </div>


    {{-- Employee Search --}}
    @push('scripts')
        <script>
            $(document).ready(function() {

                let searchTimer;

                $('#employeeSearch').on('keyup', function() {

                    let employee = $(this).val().trim();

                    clearTimeout(searchTimer);

                    searchTimer = setTimeout(function() {

                        let url = new URL(
                            "{{ route('timesheet-approvals.index') }}",
                            window.location.origin
                        );

                        // Preserve current status
                        url.searchParams.set('status', "{{ $status }}");

                        // Employee search
                        if (employee !== '') {
                            url.searchParams.set('employee', employee);
                        } else {
                            url.searchParams.delete('employee');
                        }

                        // Always start search from page 1
                        url.searchParams.delete('page');

                        window.location.href = url.toString();

                    }, 500);

                });

            });
        </script>
    @endpush


@endsection
