@extends('layouts.app')

@section('title', 'View Timesheet | Unibs Tools')

@section('content')

    <div class="container-fluid mt-4 mb-5">

        @include('partials.message')

        <!-- Header -->
        <div class="card shadow-sm border-0 mb-3">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <h4 class="fw-semibold mb-1">

                        <i class="fa-solid fa-calendar-week text-primary me-2"></i>

                        Timesheet – {{ $timesheet->user->name }}

                    </h4>

                    <div class="text-muted">

                        {{ \Carbon\Carbon::parse($timesheet->week_start)->format('d M Y') }}

                        →

                        {{ \Carbon\Carbon::parse($timesheet->week_end)->format('d M Y') }}

                    </div>

                </div>

                <div class="d-flex gap-2">

                    <a href="{{ route('timesheets.index') }}" class="btn btn-outline-secondary">

                        <i class="fa-solid fa-arrow-left"></i>

                    </a>

                    @if ($timesheet->status === 'draft')
                        <a href="{{ route('timesheets.edit', $timesheet->id) }}" class="btn btn-primary">

                            <i class="fa-solid fa-pen"></i>

                        </a>

                        <form action="{{ route('timesheets.destroy', $timesheet->id) }}" method="POST"
                            onsubmit="return confirm('This will permanently delete the timesheet. Continue?')">

                            @csrf

                            @method('DELETE')

                            <button class="btn btn-danger">

                                <i class="fa-solid fa-trash"></i>

                            </button>

                        </form>
                    @endif

                </div>

            </div>

        </div>


        <!-- Status -->
        <div class="mb-3">

            <span class="badge bg-info text-dark px-3 py-2">

                {{ ucfirst($timesheet->status) }}

            </span>

        </div>


        <!-- Total Summary -->
        <div class="row g-3 mb-4">

            <!-- Total Hours -->
            <div class="col-md-4">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between">

                            <div>

                                <small class="text-muted d-block mb-1">
                                    Total Hours
                                </small>

                                <h4 class="fw-bold mb-0 text-primary">

                                    {{ (int) $timesheet->total_hours }}

                                </h4>

                            </div>

                            <i class="fa-solid fa-clock fa-2x text-primary opacity-50"></i>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Total Minutes -->
            <div class="col-md-4">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between">

                            <div>

                                <small class="text-muted d-block mb-1">
                                    Total Minutes
                                </small>

                                <h4 class="fw-bold mb-0 text-success">

                                    {{ (int) $timesheet->total_minutes }}

                                </h4>

                            </div>

                            <i class="fa-solid fa-stopwatch fa-2x text-success opacity-50"></i>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Total Time -->
            <div class="col-md-4">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between">

                            <div>

                                <small class="text-muted d-block mb-1">
                                    Total Time
                                </small>

                                <h4 class="fw-bold mb-0 text-dark">

                                    {{ number_format((float) $timesheet->total_time, 2) }}

                                    <small class="text-muted">
                                        hrs
                                    </small>

                                </h4>

                            </div>

                            <i class="fa-solid fa-hourglass-half fa-2x text-dark opacity-50"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Overall Remarks -->

        @if ($timesheet->user_remarks)
            <div class="card mb-4 border-0 shadow-sm">

                <div class="card-body bg-light">

                    <h6 class="fw-bold mb-2">

                        <i class="fa-solid fa-note-sticky me-1"></i>

                        Overall Remarks

                    </h6>

                    <p class="mb-0">

                        {{ $timesheet->user_remarks }}

                    </p>

                </div>

            </div>
        @endif


        <!-- Entries Grouped By Date -->

        @foreach ($entries->groupBy('work_date') as $date => $dayEntries)
            @php

                /*
                |--------------------------------------------------------------------------
                | Calculate Day Total
                |--------------------------------------------------------------------------
                |
                | New format:
                | hours   = 8
                | minutes = 45
                |
                | Total = 525 minutes = 8.75 hours
                |
                | Old records:
                | minutes > 60 means minutes contains total minutes.
                |--------------------------------------------------------------------------
                */

                $dayTotalMinutes = $dayEntries->sum(function ($entry) {
                    $storedMinutes = (int) ($entry->minutes ?? 0);

                    if ($storedMinutes > 60) {
                        return $storedMinutes;
                    }

                    return (int) ($entry->hours ?? 0) * 60 + $storedMinutes;
                });

                $dayHours = intdiv($dayTotalMinutes, 60);

                $dayMinutes = $dayTotalMinutes % 60;

                $dayTotalHours = round($dayHours + $dayMinutes / 60, 2);

            @endphp


            <div class="card mb-4 shadow-sm border-0">

                <div class="card-header bg-white d-flex justify-content-between align-items-center">

                    <strong>

                        {{ \Carbon\Carbon::parse($date)->format('d M Y (l)') }}

                    </strong>

                    <span class="text-muted">

                        Day Total:

                        <strong class="text-primary">

                            {{ $dayHours }}h {{ $dayMinutes }}m

                            <span class="ms-1">
                                ({{ number_format($dayTotalHours, 2) }} hrs)
                            </span>

                        </strong>

                    </span>

                </div>


                <div class="table-responsive">

                    <table class="table table-bordered align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th>
                                    Project
                                </th>

                                <th>
                                    Activity
                                </th>

                                <th>
                                    Sub Activity
                                </th>

                                <th>
                                    Customer
                                </th>

                                <th>
                                    Request #
                                </th>

                                <th class="text-end">
                                    Hours
                                </th>

                                <th class="text-end">
                                    Minutes
                                </th>

                                <th class="text-end">
                                    Total Time
                                </th>

                                <th>
                                    Task Remarks
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach ($dayEntries as $entry)
                                @php

                                    /*
                                    |--------------------------------------------------------------------------
                                    | Entry Hours + Minutes
                                    |--------------------------------------------------------------------------
                                    */

                                    $storedMinutes = (int) ($entry->minutes ?? 0);

                                    /*
                                    |--------------------------------------------------------------------------
                                    | Old Data Compatibility
                                    |--------------------------------------------------------------------------
                                    |
                                    | If minutes > 60:
                                    | old data stored total minutes.
                                    |--------------------------------------------------------------------------
                                    */

                                    if ($storedMinutes > 60) {
                                        $entryHours = intdiv($storedMinutes, 60);

                                        $entryMinutes = $storedMinutes % 60;
                                    } else {
                                        $entryHours = (int) ($entry->hours ?? 0);

                                        $entryMinutes = $storedMinutes;

                                        /*
                                        |--------------------------------------------------------------------------
                                        | Old Decimal Hours Compatibility
                                        |--------------------------------------------------------------------------
                                        */

                                        if (
                                            $entryMinutes <= 0 &&
                                            (float) $entry->hours > 0 &&
                                            floor((float) $entry->hours) != (float) $entry->hours
                                        ) {
                                            $entryHours = (int) floor((float) $entry->hours);

                                            $entryMinutes = (int) round(((float) $entry->hours - $entryHours) * 60);
                                        }
                                    }

                                    /*
                                    |--------------------------------------------------------------------------
                                    | Normalize 60 Minutes
                                    |--------------------------------------------------------------------------
                                    */

                                    if ($entryMinutes >= 60) {
                                        $entryHours += intdiv($entryMinutes, 60);

                                        $entryMinutes = $entryMinutes % 60;
                                    }

                                    /*
                                    |--------------------------------------------------------------------------
                                    | Entry Decimal Time
                                    |--------------------------------------------------------------------------
                                    */

                                    $entryTotalMinutes = $entryHours * 60 + $entryMinutes;

                                    $entryTotalHours = round($entryTotalMinutes / 60, 2);
                                @endphp


                                <tr>

                                    <td>

                                        {{ $entry->subActivity->activity->project->name ?? '-' }}

                                    </td>


                                    <td>

                                        {{ $entry->subActivity->activity->name ?? '-' }}

                                    </td>


                                    <td>

                                        {{ $entry->subActivity->name ?? '-' }}

                                    </td>


                                    <td>

                                        {{ $entry->customer->customer ?? '-' }}

                                    </td>


                                    <td>

                                        {{ $entry->request_id ?? '-' }}

                                    </td>


                                    <!-- Hours -->

                                    <td class="text-end">

                                        {{ $entryHours }}

                                    </td>


                                    <!-- Minutes -->

                                    <td class="text-end">

                                        {{ $entryMinutes }}

                                    </td>


                                    <!-- Decimal Total Time -->

                                    <td class="text-end fw-semibold">

                                        {{ number_format($entryTotalHours, 2) }}

                                        <small class="text-muted">
                                            hrs
                                        </small>

                                    </td>


                                    <!-- Remarks -->

                                    <td>

                                        {{ $entry->remarks ?? '-' }}

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>
        @endforeach


        <!-- Pagination -->

        <div class="mt-3">

            {{ $entries->links() }}

        </div>

    </div>

@endsection
