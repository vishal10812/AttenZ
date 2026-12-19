@extends('layouts.app')

@section('title', 'View Timesheet | Unibs Tools')

@push('styles')
    <style>
        .ts-show-wrap {
            max-width: 1460px;
            margin: 0 auto;
            padding: 8px 4px 32px;
        }

        .ts-show-header {
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%);
            border-radius: 18px;
            padding: 22px 26px;
            color: #ffffff;
            box-shadow: 0 10px 28px rgba(30, 58, 138, 0.18);
            margin-bottom: 18px;
        }

        .ts-show-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .ts-hdr-btn {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.26);
            color: #ffffff;
            border-radius: 10px;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .ts-hdr-btn:hover {
            background: rgba(255, 255, 255, 0.24);
            color: #ffffff;
        }

        .ts-kpi-card {
            border-radius: 16px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.035);
            height: 100%;
        }

        .ts-kpi-blue   { background: linear-gradient(135deg, #ffffff 50%, #eff6ff 100%); border-color: #dbeafe; }
        .ts-kpi-green  { background: linear-gradient(135deg, #ffffff 50%, #ecfdf5 100%); border-color: #d1fae5; }
        .ts-kpi-indigo { background: linear-gradient(135deg, #ffffff 50%, #eef2ff 100%); border-color: #e0e7ff; }

        .ts-remarks-card {
            background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
            border: 1px solid #dbeafe;
            border-left: 4px solid #2563eb;
            border-radius: 14px;
            padding: 16px 20px;
        }

        .ts-day-card {
            border: 1px solid #dbe3ef;
            border-left: 4px solid #2563eb;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .ts-day-header {
            background: linear-gradient(90deg, #f8fafc 0%, #eff6ff 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 13px 18px;
        }

        .ts-day-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
            padding: 11px 14px;
            white-space: nowrap;
        }

        .ts-day-table tbody td {
            padding: 12px 14px;
            vertical-align: middle;
            border-color: #f1f5f9;
            font-size: 13.5px;
        }

        .ts-day-table tbody tr:hover {
            background-color: #f8fbff;
        }
    </style>
@endpush

@section('content')
    @php
        $status = strtolower((string) $timesheet->status);
        $statusConfig = match ($status) {
            'approved'  => ['bg' => 'bg-success-subtle text-success', 'icon' => 'fa-solid fa-circle-check'],
            'submitted' => ['bg' => 'bg-primary-subtle text-primary', 'icon' => 'fa-solid fa-paper-plane'],
            'rejected'  => ['bg' => 'bg-danger-subtle text-danger', 'icon' => 'fa-solid fa-circle-xmark'],
            default     => ['bg' => 'bg-light text-dark', 'icon' => 'fa-regular fa-file'],
        };
    @endphp

    <div class="container-fluid ts-show-wrap">
        @include('partials.message')

        {{-- Executive Header --}}
        <div class="ts-show-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="ts-show-icon">
                    <i class="fa-solid fa-calendar-week"></i>
                </span>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <h4 class="fw-bold mb-0 text-white">Timesheet – {{ $timesheet->user->name }}</h4>
                        <span class="badge rounded-pill {{ $statusConfig['bg'] }} px-3 py-1" style="font-size: 11.5px;">
                            <i class="{{ $statusConfig['icon'] }} me-1"></i> {{ ucfirst($timesheet->status) }}
                        </span>
                    </div>
                    <div style="color: rgba(255,255,255,0.82); font-size: 13.5px;">
                        <i class="fa-regular fa-calendar me-1"></i>
                        {{ \Carbon\Carbon::parse($timesheet->week_start)->format('d M Y') }}
                        →
                        {{ \Carbon\Carbon::parse($timesheet->week_end)->format('d M Y') }}
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('timesheets.index') }}" class="ts-hdr-btn">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>

                @if ($timesheet->status === 'draft')
                    <a href="{{ route('timesheets.edit', $timesheet->id) }}" class="btn btn-light fw-semibold text-primary px-3"
                        style="border-radius: 10px;">
                        <i class="fa-solid fa-pen me-1"></i> Edit
                    </a>

                    <form action="{{ route('timesheets.destroy', $timesheet->id) }}" method="POST"
                        onsubmit="return confirm('This will permanently delete the timesheet. Continue?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger fw-semibold px-3" style="border-radius: 10px;">
                            <i class="fa-solid fa-trash me-1"></i> Delete
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Total Summary KPI Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="ts-kpi-card ts-kpi-blue d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted fw-semibold d-block mb-1">Total Hours</small>
                        <h3 class="fw-bold mb-0 text-primary">{{ (int) $timesheet->total_hours }}</h3>
                    </div>
                    <span class="rounded-3 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center"
                        style="width: 44px; height: 44px; font-size: 18px;">
                        <i class="fa-solid fa-clock"></i>
                    </span>
                </div>
            </div>

            <div class="col-md-4">
                <div class="ts-kpi-card ts-kpi-green d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted fw-semibold d-block mb-1">Total Minutes</small>
                        <h3 class="fw-bold mb-0 text-success">{{ (int) $timesheet->total_minutes }}</h3>
                    </div>
                    <span class="rounded-3 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center"
                        style="width: 44px; height: 44px; font-size: 18px;">
                        <i class="fa-solid fa-stopwatch"></i>
                    </span>
                </div>
            </div>

            <div class="col-md-4">
                <div class="ts-kpi-card ts-kpi-indigo d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted fw-semibold d-block mb-1">Total Time</small>
                        <h3 class="fw-bold mb-0 text-dark">
                            {{ number_format((float) $timesheet->total_time, 2) }}
                            <small class="text-muted fs-6 fw-semibold">hrs</small>
                        </h3>
                    </div>
                    <span class="rounded-3 bg-info-subtle text-primary d-inline-flex align-items-center justify-content-center"
                        style="width: 44px; height: 44px; font-size: 18px;">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </span>
                </div>
            </div>
        </div>

        {{-- Overall Remarks --}}
        @if ($timesheet->user_remarks)
            <div class="ts-remarks-card mb-4">
                <h6 class="fw-bold text-dark mb-1">
                    <i class="fa-solid fa-note-sticky text-primary me-1"></i>
                    Overall Remarks
                </h6>
                <p class="mb-0 text-secondary" style="font-size: 14px;">{{ $timesheet->user_remarks }}</p>
            </div>
        @endif

        {{-- Entries Grouped By Date --}}
        @foreach ($entries->groupBy('work_date') as $date => $dayEntries)
            @php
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

            <div class="ts-day-card">
                <div class="ts-day-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="fw-bold text-dark" style="font-size: 14.5px;">
                        <i class="fa-regular fa-calendar-check text-primary me-1"></i>
                        {{ \Carbon\Carbon::parse($date)->format('d M Y (l)') }}
                    </div>

                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-3" style="font-size: 12.5px;">
                        Day Total: {{ $dayHours }}h {{ $dayMinutes }}m ({{ number_format($dayTotalHours, 2) }} hrs)
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table ts-day-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th>Activity</th>
                                <th>Sub Activity</th>
                                <th>Customer</th>
                                <th>Request #</th>
                                <th class="text-end">Hours</th>
                                <th class="text-end">Minutes</th>
                                <th class="text-end">Total Time</th>
                                <th>Task Remarks</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($dayEntries as $entry)
                                @php
                                    $storedMinutes = (int) ($entry->minutes ?? 0);

                                    if ($storedMinutes > 60) {
                                        $entryHours = intdiv($storedMinutes, 60);
                                        $entryMinutes = $storedMinutes % 60;
                                    } else {
                                        $entryHours = (int) ($entry->hours ?? 0);
                                        $entryMinutes = $storedMinutes;

                                        if (
                                            $entryMinutes <= 0 &&
                                            (float) $entry->hours > 0 &&
                                            floor((float) $entry->hours) != (float) $entry->hours
                                        ) {
                                            $entryHours = (int) floor((float) $entry->hours);
                                            $entryMinutes = (int) round(((float) $entry->hours - $entryHours) * 60);
                                        }
                                    }

                                    if ($entryMinutes >= 60) {
                                        $entryHours += intdiv($entryMinutes, 60);
                                        $entryMinutes = $entryMinutes % 60;
                                    }

                                    $entryTotalMinutes = $entryHours * 60 + $entryMinutes;
                                    $entryTotalHours = round($entryTotalMinutes / 60, 2);
                                @endphp

                                <tr>
                                    <td class="fw-semibold text-dark">{{ $entry->subActivity->activity->project->name ?? '-' }}</td>
                                    <td>{{ $entry->subActivity->activity->name ?? '-' }}</td>
                                    <td>{{ $entry->subActivity->name ?? '-' }}</td>
                                    <td>{{ $entry->customer->customer ?? '-' }}</td>
                                    <td>
                                        @if ($entry->request_id)
                                            <span class="badge bg-light text-dark border">{{ $entry->request_id }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end fw-semibold">{{ $entryHours }}</td>
                                    <td class="text-end fw-semibold">{{ $entryMinutes }}</td>
                                    <td class="text-end">
                                        <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1 rounded-2">
                                            {{ number_format($entryTotalHours, 2) }} hrs
                                        </span>
                                    </td>
                                    <td class="text-secondary">{{ $entry->remarks ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach

        @if ($entries->hasPages())
            <div class="mt-3">
                {{ $entries->links() }}
            </div>
        @endif
    </div>
@endsection
