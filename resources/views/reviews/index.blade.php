@extends('layouts.app')

@section('title', 'Reviews | Unibs Tools')

@push('styles')
    <style>
        /*
         * Reviews page visual refresh only.
         * Existing Blade markup, IDs, routes, form names, and JavaScript are preserved.
         */

        :root {
            --reviews-primary: #2563eb;
            --reviews-primary-hover: #1d4ed8;
            --reviews-text: #0f172a;
            --reviews-muted: #64748b;
            --reviews-border: #e2e8f0;
            --reviews-surface: #ffffff;
            --reviews-page-bg: #f8fafc;
            --reviews-radius: 12px;
            --reviews-shadow: 0 4px 18px rgba(15, 23, 42, 0.045);
        }

        /* Page heading and export actions */
        h4.mb-0 {
            color: var(--reviews-text);
            font-size: 1.55rem;
            font-weight: 700;
            letter-spacing: -0.035em;
        }

        #exportExcel,
        #exportPdf {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 38px;
            padding: 8px 14px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.06);
            transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
        }

        #exportExcel:hover,
        #exportPdf:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 12px rgba(15, 23, 42, 0.12);
            filter: brightness(0.97);
        }

        /* Filter card: scoped to the card containing this page's form */
        .card:has(#filterForm) {
            padding: 22px !important;
            border: 1px solid var(--reviews-border);
            border-radius: var(--reviews-radius);
            background: var(--reviews-surface);
            box-shadow: var(--reviews-shadow);
        }

        #filterForm .form-label {
            display: inline-block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 0.84rem;
            font-weight: 600;
        }

        #filterForm .form-control,
        #filterForm .form-select,
        #filterForm .dropdown-toggle {
            min-height: 42px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background-color: #fff;
            color: #334155;
            font-size: 0.9rem;
            box-shadow: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        #filterForm .form-control,
        #filterForm .form-select {
            padding: 9px 12px;
        }

        #filterForm .dropdown-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
        }

        #filterForm .form-control:focus,
        #filterForm .form-select:focus,
        #filterForm .dropdown-toggle:focus {
            border-color: var(--reviews-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
            outline: 0;
        }

        #filterForm .dropdown-menu {
            z-index: 1055;
            margin-top: 6px;
            border: 1px solid var(--reviews-border);
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.13);
        }

        #filterForm .dropdown-menu .form-check {
            display: flex;
            align-items: center;
            gap: 7px;
            min-height: 30px;
        }

        #filterForm .dropdown-menu .form-check-label {
            color: #334155;
            font-size: 0.875rem;
            cursor: pointer;
        }

        #filterForm .dropdown-menu .form-check-input {
            flex-shrink: 0;
            margin-top: 0;
            cursor: pointer;
        }

        #employeeSearch {
            min-height: 36px;
            padding: 7px 10px;
            border-radius: 7px;
        }

        #employeeSearch:focus {
            border-color: var(--reviews-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        #filterForm button[type="submit"],
        #filterForm a.btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 42px;
            min-height: 42px;
            padding: 9px 13px;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        #filterForm button[type="submit"] {
            border-color: var(--reviews-primary);
            background: var(--reviews-primary);
            box-shadow: 0 3px 7px rgba(37, 99, 235, 0.18);
        }

        #filterForm button[type="submit"]:hover {
            border-color: var(--reviews-primary-hover);
            background: var(--reviews-primary-hover);
            box-shadow: 0 5px 12px rgba(37, 99, 235, 0.22);
            transform: translateY(-1px);
        }

        #filterForm a.btn-secondary {
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #475569;
        }

        #filterForm a.btn-secondary:hover {
            border-color: #94a3b8;
            background: #f1f5f9;
            color: #0f172a;
        }

        /* Reviews data table */
        #listTable {
            width: 100% !important;
            margin-bottom: 0;
            border-color: var(--reviews-border);
            color: #334155;
            font-size: 0.9rem;
            vertical-align: middle;
        }

        #listTable thead tr:first-child th {
            padding: 14px 12px;
            border-color: #263449;
            background: #172235;
            color: #f8fafc;
            font-size: 0.84rem;
            font-weight: 650;
            white-space: nowrap;
        }

        #listTable thead tr.filter-row th {
            padding: 8px;
            border-color: #e2e8f0;
            background: #f1f5f9;
        }

        #listTable .filter-row input {
            min-width: 75px;
            min-height: 34px;
            padding: 6px 9px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #fff;
            color: #334155;
            font-size: 0.82rem;
            box-shadow: none;
        }

        #listTable .filter-row input:focus {
            border-color: var(--reviews-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: 0;
        }

        #listTable tbody td {
            padding: 12px 10px;
            border-color: #e8edf4;
            background: #fff;
            color: #334155;
        }

        #listTable tbody tr:hover td {
            background: #f8fbff;
        }

        #listTable .badge {
            padding: 6px 9px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        #listTable .add-note-btn {
            border: 1px solid #dbeafe;
            border-radius: 7px;
            background: #eff6ff;
            padding: 5px 9px !important;
            color: #1d4ed8 !important;
        }

        #listTable .add-note-btn:hover {
            background: #dbeafe;
        }

        #listTable .dropdown-menu {
            padding: 6px;
            border: 1px solid var(--reviews-border);
            border-radius: 9px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
        }

        #listTable .dropdown-item {
            padding: 8px 10px;
            border-radius: 6px;
            font-size: 0.875rem;
        }

        #listTable .dropdown-item:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        /* DataTables information and pagination */
        .dataTables_wrapper {
            color: var(--reviews-muted);
            font-size: 0.875rem;
        }

        .dataTables_wrapper .dataTables_info {
            padding-top: 14px;
            color: var(--reviews-muted);
        }

        .dataTables_wrapper .dataTables_paginate {
            padding-top: 10px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            margin: 0 2px;
            padding: 6px 11px;
            border: 1px solid transparent !important;
            border-radius: 7px;
            color: #475569 !important;
            transition: background-color 0.18s ease, color 0.18s ease;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            border-color: #dbeafe !important;
            background: #eff6ff !important;
            color: #1d4ed8 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            border-color: var(--reviews-primary) !important;
            background: var(--reviews-primary) !important;
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            color: #94a3b8 !important;
            cursor: not-allowed;
        }

        /* Modals */
        .modal-content {
            overflow: hidden;
            border: 1px solid var(--reviews-border);
            border-radius: 14px;
            box-shadow: 0 20px 55px rgba(15, 23, 42, 0.18);
        }

        .modal-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--reviews-border);
            background: #f8fafc;
        }

        .modal-title {
            color: var(--reviews-text);
            font-weight: 700;
        }

        .modal-body {
            padding: 22px;
        }

        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--reviews-border);
            background: #f8fafc;
        }

        #noteText {
            min-height: 160px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            resize: vertical;
        }

        #noteText:focus {
            border-color: var(--reviews-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        #historyNoteText {
            border: 1px solid var(--reviews-border);
            border-radius: 9px !important;
            background: #f8fafc !important;
            line-height: 1.65;
            overflow-wrap: anywhere;
        }

        .history-item {
            border-color: var(--reviews-border) !important;
            border-radius: 8px !important;
            transition: background-color 0.18s ease, border-color 0.18s ease;
        }

        .history-item:hover {
            background-color: #eff6ff;
        }

        .active-history {
            border-color: #93c5fd !important;
            background-color: #eff6ff;
        }

        /* Audio player */
        audio {
            width: 150px;
            height: 32px;
            border-radius: 20px;
            background: #f1f5f9;
        }

        audio::-webkit-media-controls-panel {
            border-radius: 20px;
        }

        /* Keep the existing Select2 sizing intact */
        .select2-container {
            width: 100% !important;
        }

        table th,
        tr {
            text-align: center;
        }

        #custom-length select {
            padding: 4px 8px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
        }

        #custom-search input {
            padding: 6px 12px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }

        #listTable_paginate {
            padding-top: 10px;
        }

        /* Responsive layout */
        @media (max-width: 991.98px) {
            .card:has(#filterForm) {
                padding: 16px !important;
            }

            #filterForm .row {
                row-gap: 14px;
            }

            #listTable {
                min-width: 900px;
            }
        }

        @media (max-width: 575.98px) {
            h4.mb-0 {
                font-size: 1.3rem;
            }

            .card:has(#filterForm) {
                padding: 12px !important;
            }

            #exportExcel,
            #exportPdf {
                min-height: 35px;
                padding: 7px 9px;
                font-size: 0.8rem;
            }

            .modal-body {
                padding: 16px;
            }

            .modal-header,
            .modal-footer {
                padding: 14px 16px;
            }
        }
    </style>
@endpush


@section('content')

    @include('partials.message')


    {{-- ==========================================
         PAGE TITLE
    =========================================== --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h4 class="mb-0">
            Reviews
        </h4>

        <div class="d-flex gap-2">

            <a href="{{ route('reviews.export.excel') }}" id="exportExcel" class="btn btn-success btn-sm">

                <i class="fa fa-file-excel"></i>
                Excel

            </a>

            <a href="{{ route('reviews.export.pdf') }}" id="exportPdf" class="btn btn-danger btn-sm">

                <i class="fa fa-file-pdf"></i>
                PDF

            </a>

        </div>

    </div>


    {{-- ==========================================
         FILTER CARD
    =========================================== --}}
    <div class="card mb-3 p-3">

        <form method="GET" action="{{ route('reviews.index') }}" id="filterForm">

            <div class="row align-items-end">


                {{-- FROM DATE --}}
                <div class="col-md-2">

                    <label class="form-label">
                        From Date
                    </label>

                    <input type="date" name="from_date" id="fromDate" class="form-control"
                        value="{{ request('from_date', now()->format('Y-m-d')) }}">

                </div>


                {{-- TO DATE --}}
                <div class="col-md-2">

                    <label class="form-label">
                        To Date
                    </label>

                    <input type="date" name="to_date" id="toDate" class="form-control"
                        value="{{ request('to_date', now()->format('Y-m-d')) }}">

                </div>


                {{-- TO NUMBER FILTER (OPTIONAL) --}}
                <div class="col-md-2">

                    <label class="form-label">
                        To Number
                    </label>

                    <input type="text" name="to_number" id="toNumberFilter" class="form-control"
                        value="{{ request('to_number') }}" placeholder="Enter To number">

                </div>


                {{-- DATE RANGE --}}
                <div class="col-md-2">

                    <label for="date_range" class="form-label">

                        Date Range

                    </label>

                    <select name="date_range" id="date_range" class="form-select">

                        <option value="custom" {{ request('date_range', 'custom') == 'custom' ? 'selected' : '' }}>

                            Custom

                        </option>

                        <option value="today" {{ request('date_range', 'today') == 'today' ? 'selected' : '' }}>
                            Today
                        </option>

                        <option value="this_week" {{ request('date_range') == 'this_week' ? 'selected' : '' }}>

                            This Week

                        </option>

                        <option value="last_two_weeks" {{ request('date_range') == 'last_two_weeks' ? 'selected' : '' }}>

                            Last Two Weeks

                        </option>

                        <option value="this_month" {{ request('date_range') == 'this_month' ? 'selected' : '' }}>

                            This Month

                        </option>

                        <option value="last_month" {{ request('date_range') == 'last_month' ? 'selected' : '' }}>

                            Last Month

                        </option>

                        <option value="last_two_months" {{ request('date_range') == 'last_two_months' ? 'selected' : '' }}>

                            Last Two Months

                        </option>

                    </select>

                </div>


                {{-- EMPLOYEES --}}
                <div class="col-md-2">

                    <label class="form-label fw-semibold">
                        Employees
                    </label>

                    <div class="dropdown">

                        <button id="employeeBtn" class="btn btn-outline-secondary dropdown-toggle w-100 text-start"
                            type="button" data-bs-toggle="dropdown">

                            Employees

                        </button>


                        <ul class="dropdown-menu w-100 p-3" id="employeeDropdown"
                            style="max-height:250px; overflow-y:auto;">


                            {{-- SELECT ALL --}}
                            <li class="mb-2 border-bottom pb-2">

                                <div class="form-check">

                                    <input class="form-check-input" type="checkbox" id="selectAllEmployees" checked>

                                    <label class="form-check-label fw-bold" for="selectAllEmployees">

                                        Select All

                                    </label>

                                </div>

                            </li>


                            {{-- SEARCH --}}
                            <li class="mb-2">

                                <input type="text" id="employeeSearch" class="form-control form-control-sm"
                                    placeholder="Search employee..." autocomplete="off">

                            </li>


                            {{-- EMPLOYEE LIST --}}
                            <div id="employeeList">

                                @foreach ($employees as $employee)
                                    <li class="employee-item">

                                        <div class="form-check">

                                            <input class="form-check-input employee-checkbox" type="checkbox"
                                                name="user_id[]" value="{{ $employee->id }}"
                                                id="employee_{{ $employee->id }}" checked>

                                            <label class="form-check-label" for="employee_{{ $employee->id }}">

                                                {{ ucfirst($employee->name) }}

                                            </label>

                                        </div>

                                    </li>
                                @endforeach

                            </div>

                        </ul>

                    </div>

                </div>


                {{-- CALL TYPE --}}
                <div class="col-md-2">

                    <label class="form-label fw-semibold">

                        Call Type
                        <span class="text-danger">*</span>

                    </label>

                    <div class="dropdown">

                        <button id="collType" class="btn btn-outline-secondary dropdown-toggle w-100 text-start"
                            type="button" data-bs-toggle="dropdown">

                            Call Type

                        </button>


                        <ul class="dropdown-menu w-100 p-3" style="max-height:250px; overflow-y:auto;">

                            @php
                                $types = ['incoming', 'outgoing', 'missed', 'rejected'];
                            @endphp


                            {{-- SELECT ALL --}}
                            <li class="mb-2 border-bottom pb-2">

                                <div class="form-check">

                                    <input class="form-check-input" type="checkbox" id="selectAllTypes">

                                    <label class="form-check-label fw-bold" for="selectAllTypes">

                                        Select All

                                    </label>

                                </div>

                            </li>


                            @foreach ($types as $type)
                                @php

                                    $selectedTypes = request()->has('types')
                                        ? (array) request('types')
                                        : ['incoming', 'outgoing'];

                                @endphp


                                <li>

                                    <div class="form-check">

                                        <input class="form-check-input role-checkbox" type="checkbox" name="types[]"
                                            value="{{ $type }}" id="call_type_{{ Str::slug($type) }}"
                                            {{ in_array($type, $selectedTypes) ? 'checked' : '' }}>

                                        <label class="form-check-label" for="call_type_{{ Str::slug($type) }}">

                                            {{ ucfirst($type) }}

                                        </label>

                                    </div>

                                </li>
                            @endforeach

                        </ul>

                    </div>

                </div>


                {{-- DURATION --}}
                <div class="col-md-2">

                    <label class="form-label fw-semibold">

                        Duration
                        <span class="text-danger">*</span>

                    </label>


                    <div class="dropdown">

                        <button id="duration" class="btn btn-outline-secondary dropdown-toggle w-100 text-start"
                            type="button" data-bs-toggle="dropdown">

                            Duration

                        </button>


                        <ul class="dropdown-menu w-100 p-3" style="max-height:250px; overflow-y:auto;">

                            @php
                                $durations = ['Greater then', 'Less then', 'Between'];
                            @endphp


                            @foreach ($durations as $duration)
                                <li>

                                    <div class="form-check">

                                        <label class="form-check-label" for="duration_{{ Str::slug($duration) }}">

                                            <input class="form-check-input duration-radio" type="radio" name="duration"
                                                value="{{ $duration }}" id="duration_{{ Str::slug($duration) }}"
                                                {{ request('duration') == $duration ? 'checked' : '' }}>

                                            {{ ucfirst($duration) }}

                                        </label>

                                    </div>

                                </li>
                            @endforeach

                        </ul>

                    </div>

                </div>


                {{-- DURATION VALUE --}}
                <div class="col-md-2 d-none" id="durationValueBox">

                    <label class="form-label fw-semibold">

                        Duration (sec)

                    </label>

                    <input type="number" name="duration_value" class="form-control"
                        value="{{ request('duration_value') }}" placeholder="Duration">

                </div>


                {{-- BUTTONS --}}
                <div class="col-md-2 d-flex gap-2 mt-3">

                    <button type="submit" class="btn btn-primary">

                        <i class="fa fa-filter"></i>

                    </button>


                    <a href="{{ route('reviews.index') }}" class="btn btn-secondary">

                        <i class="fa fa-refresh"></i>

                    </a>

                </div>

            </div>

        </form>

    </div>


    {{-- ==========================================
         TABLE
    =========================================== --}}
    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle bg-white" id="listTable">

            <thead class="table-dark">

                <tr>

                    <th class="text-center">
                        #
                    </th>

                    <th class="text-center">
                        From Country Code
                    </th>

                    <th class="text-center">
                        From
                    </th>

                    <th class="text-center">
                        To Country Code
                    </th>

                    <th class="text-center">
                        To
                    </th>

                    <th class="text-center">
                        Date & Time
                    </th>

                    <th class="text-center">
                        Duration
                    </th>

                    <th class="text-center">
                        Recording
                    </th>

                    <th class="text-center">
                        Type
                    </th>

                    <th class="text-center">
                        Notes
                    </th>

                </tr>


                <tr class="filter-row text-center">

                    <th></th>

                    <th>
                        <input type="text" class="form-control form-control-sm" placeholder="From Code">
                    </th>

                    <th>
                        <input type="text" class="form-control form-control-sm" placeholder="From">
                    </th>

                    <th>
                        <input type="text" class="form-control form-control-sm" placeholder="To Code">
                    </th>

                    <th>
                        <input type="text" class="form-control form-control-sm" placeholder="To">
                    </th>

                    <th>
                        <input type="text" class="form-control form-control-sm" placeholder="Date & Time">
                    </th>

                    <th></th>

                    <th></th>

                    <th>
                        <input type="text" class="form-control form-control-sm" placeholder="Type">
                    </th>

                    <th></th>

                </tr>

            </thead>


            <tbody id="reviewTableBody"></tbody>

        </table>


        {{-- ==========================================
             NOTE MODAL
        =========================================== --}}
        <div class="modal fade" id="noteModal" tabindex="-1">

            <div class="modal-dialog modal-lg modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">
                            Edit Call Note
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>

                    </div>


                    <div class="modal-body">

                        <div class="row">

                            <div class="col-md-7">

                                <label class="form-label fw-semibold">
                                    Call Note
                                </label>

                                <textarea class="form-control" id="noteText" rows="8" placeholder="Write note..."></textarea>

                                <small class="text-muted float-end" id="charCount">

                                    0/1000

                                </small>

                            </div>


                            <div class="col-md-5">

                                <h6 class="fw-bold">
                                    Call Details
                                </h6>

                                <hr>


                                <p>
                                    <strong>From:</strong>
                                    <span id="modalFrom"></span>
                                </p>

                                <p>
                                    <strong>To:</strong>
                                    <span id="modalTo"></span>
                                </p>

                                <p>
                                    <strong>Date:</strong>
                                    <span id="modalDate"></span>
                                </p>

                                <p>
                                    <strong>Time:</strong>
                                    <span id="modalTime"></span>
                                </p>

                                <p>
                                    <strong>Type:</strong>
                                    <span id="modalType"></span>
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="modal-footer">

                        <button class="btn btn-dark" data-bs-dismiss="modal">

                            Cancel

                        </button>

                        <button class="btn btn-warning" id="saveNoteBtn">

                            Save

                        </button>

                    </div>

                </div>

            </div>

        </div>


        {{-- ==========================================
             HISTORY MODAL
        =========================================== --}}
        <div class="modal fade" id="historyModal" tabindex="-1">

            <div class="modal-dialog modal-lg modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">

                            <i class="fa fa-sticky-note text-warning"></i>
                            Call Note History

                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>

                    </div>


                    <div class="modal-body">

                        <div class="row">

                            <div class="col-md-7 border-end">

                                <p class="text-muted mb-1">

                                    Last Modified:

                                    <span id="historyLastModified"></span>

                                </p>


                                <div id="historyNoteText" class="p-2 bg-light rounded" style="min-height:120px;">

                                    Select history...

                                </div>

                            </div>


                            <div class="col-md-5">

                                <div id="historyTimeline"></div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection


@push('scripts')
    {{-- ==========================================
     MAIN TABLE + FILTER
========================================== --}}
    <script>
        let table;


        $(document).ready(function() {


            // ==========================================
            // DATATABLE INITIALIZATION
            // ==========================================

            table = $('#listTable').DataTable({

                // Default 20 records
                pageLength: 20,

                // Available page sizes
                lengthMenu: [
                    [20, 40, 50, 100, -1],
                    [20, 40, 50, 100, "All"]
                ],

                // Pagination
                pagingType: "simple_numbers",

                paging: true,

                // Search + ordering + info
                searching: true,

                ordering: true,

                info: true,

                // DataTable DOM
                dom: 'rtip',

                // Column settings
                columnDefs: [

                    {
                        targets: 0,
                        orderable: false,
                        searchable: false
                    },

                    {
                        targets: 6,
                        orderable: false,
                        searchable: false
                    },

                    {
                        targets: 8,
                        orderable: false,
                        searchable: false
                    }

                ],


                // ==========================================
                // COLUMN SEARCH
                // ==========================================

                initComplete: function() {

                    let api = this.api();


                    api.columns().every(function(index) {

                        let column = this;


                        $('input', $('.filter-row th').eq(index))

                            .off('keyup change clear')

                            .on(
                                'keyup change clear',
                                function() {

                                    if (
                                        column.search() !==
                                        this.value
                                    ) {

                                        column
                                            .search(this.value)
                                            .draw();

                                    }

                                }
                            );

                    });

                }

            });


            // ==========================================
            // FILTER FORM
            // ==========================================

            $('#filterForm').on('submit', function(e) {

                e.preventDefault();

                let data =
                    $(this).serializeArray();


                console.log(
                    'FILTER DATA:',
                    data
                );


                fetchReviews(data);

            });

        });


        // ==========================================
        // FETCH REVIEWS
        // ==========================================

        function fetchReviews(params = {}) {

            $.ajax({

                url: "{{ route('reviews.index') }}",

                type: 'GET',

                data: $.param(params),

                traditional: true,


                success: function(res) {

                    console.log(
                        "FULL RESPONSE:",
                        res
                    );

                    console.log(
                        "TOTAL RECORD FROM SERVER:",
                        res.data.length
                    );


                    // Optional To Number filter (client-side).
                    // If the field is empty, all server-returned records are shown as before.
                    let toNumberFilter = '';

                    if (Array.isArray(params)) {
                        const toParam = params.find(item => item.name === 'to_number');
                        toNumberFilter = toParam ? String(toParam.value || '').trim().toLowerCase() : '';
                    } else if (params && params.to_number) {
                        toNumberFilter = String(params.to_number).trim().toLowerCase();
                    }

                    let reviewsData = Array.isArray(res.data) ? res.data : [];

                    if (toNumberFilter) {
                        const normalizeNumber = value => String(value ?? '').toLowerCase().replace(/[\s()-]/g, '');
                        const searchValue = normalizeNumber(toNumberFilter);

                        reviewsData = reviewsData.filter(review => {
                            const fullToNumber = normalizeNumber(
                                `${review.to_country_code ?? ''}${review.to_number ?? ''}`
                            );
                            const numberOnly = normalizeNumber(review.to_number);
                            const countryCode = normalizeNumber(review.to_country_code);

                            return fullToNumber.includes(searchValue) ||
                                numberOnly.includes(searchValue) ||
                                countryCode.includes(searchValue);
                        });
                    }

                    // Clear old rows
                    table.clear();


                    // No records
                    if (
                        reviewsData.length === 0
                    ) {

                        table.draw();

                        return;

                    }


                    // ==========================================
                    // ADD RECORDS
                    // ==========================================

                    reviewsData.forEach(
                        function(review, index) {


                            // ==========================================
                            // DURATION
                            // ==========================================

                            let formattedDuration = '-';


                            if (
                                review.duration !== null &&
                                review.duration !== undefined &&
                                review.duration !== '' &&
                                !isNaN(review.duration)
                            ) {

                                let totalSeconds =
                                    parseInt(
                                        review.duration,
                                        10
                                    );


                                let minutes =
                                    Math.floor(
                                        totalSeconds / 60
                                    );


                                let seconds =
                                    totalSeconds % 60;


                                formattedDuration =
                                    `${minutes}:${String(seconds).padStart(2, '0')}`;

                            }


                            // ==========================================
                            // AUDIO
                            // ==========================================

                            let audio = '-';


                            if (review.recording_name) {

                                audio = `

                                <div class="d-flex flex-column align-items-center gap-1">

                                    <small style="color:#ffa500;">
                                        ${formattedDuration}
                                    </small>

                                    <audio
                                        controls
                                        style="width:180px;height:30px;"
                                    >

                                        <source
                                            src="${review.recording_path}/${review.recording_name}"
                                            type="audio/mpeg">

                                    </audio>

                                </div>

                            `;

                            }


                            // ==========================================
                            // NOTE ACTION
                            // ==========================================

                            let action = '';


                            if (
                                !review.notes ||
                                review.notes.trim() === ''
                            ) {


                                action = `

                                <button
                                    class="btn btn-sm text-primary fw-semibold add-note-btn"

                                    data-id="${review.id}"

                                    data-from="${review.from_number}"

                                    data-to="${review.to_number}"

                                    data-date="${review.call_date}"

                                    data-time="${review.call_time}"

                                    data-duration="${review.duration}"

                                    data-type="${review.type}"

                                    data-updated_by="${review.updated_by}"

                                    data-notes=""
                                >

                                    Note+

                                </button>

                            `;

                            } else {


                                action = `

                                <div class="d-flex justify-content-between align-items-center">

                                    <span
                                        class="text-muted small text-truncate"
                                        style="max-width:120px;"
                                    >

                                        ${review.notes}

                                    </span>


                                    <div class="dropdown">

                                        <button
                                            class="btn btn-sm p-0 border-0 bg-transparent"
                                            data-bs-toggle="dropdown"
                                        >

                                            <i class="fa fa-ellipsis-v"></i>

                                        </button>


                                        <ul class="dropdown-menu dropdown-menu-end">

                                            <li>

                                                <a
                                                    href="#"
                                                    class="dropdown-item add-note-btn"

                                                    data-id="${review.id}"

                                                    data-from="${review.from_number}"

                                                    data-to="${review.to_number}"

                                                    data-date="${review.call_date}"

                                                    data-time="${review.call_time}"

                                                    data-duration="${review.duration}"

                                                    data-type="${review.type}"

                                                    data-notes="${review.notes}"

                                                    data-updated_by="${review.updated_by}"
                                                >

                                                    ✏ Edit

                                                </a>

                                            </li>


                                            <li>

                                                <a
                                                    href="#"
                                                    class="dropdown-item view-history-btn"

                                                    data-id="${review.id}"
                                                >

                                                    🕘 History

                                                </a>

                                            </li>

                                        </ul>

                                    </div>

                                </div>

                            `;

                            }


                            // ==========================================
                            // DATE + TIME
                            // ==========================================

                            let formattedDateTime = '-';


                            if (
                                review.call_date &&
                                review.call_time
                            ) {

                                let dateObj =
                                    new Date(
                                        review.call_date +
                                        ' ' +
                                        review.call_time
                                    );


                                let formattedDate =
                                    dateObj.toLocaleDateString(
                                        'en-GB', {
                                            day: '2-digit',
                                            month: 'short',
                                            year: 'numeric'
                                        }
                                    );


                                let formattedTime =
                                    dateObj.toLocaleTimeString(
                                        'en-US', {
                                            hour: '2-digit',
                                            minute: '2-digit',
                                            second: '2-digit',
                                            hour12: true
                                        }
                                    );


                                formattedDateTime = `

                                <div class="text-center">

                                    <div>
                                        ${formattedDate}
                                    </div>

                                    <div class="text-muted small">
                                        ${formattedTime}
                                    </div>

                                </div>

                            `;

                            }


                            // ==========================================
                            // TYPE BADGE
                            // ==========================================

                            let typeBadge = '-';


                            if (review.type === 'incoming') {

                                typeBadge = `

                                <span class="badge bg-success">

                                    <i class="fa fa-arrow-down"></i>
                                    Incoming

                                </span>

                            `;

                            } else if (
                                review.type === 'outgoing'
                            ) {

                                typeBadge = `

                                <span class="badge bg-info text-dark">

                                    <i class="fa fa-arrow-up"></i>
                                    Outgoing

                                </span>

                            `;

                            } else if (
                                review.type === 'missed'
                            ) {

                                typeBadge = `

                                <span class="badge bg-warning text-dark">

                                    <i class="fa fa-phone"></i>
                                    Missed

                                </span>

                            `;

                            } else if (
                                review.type === 'rejected'
                            ) {

                                typeBadge = `

                                <span class="badge bg-danger">

                                    <i class="fa fa-times"></i>
                                    Rejected

                                </span>

                            `;

                            }


                            // ==========================================
                            // ADD ROW TO DATATABLE
                            // ==========================================

                            table.row.add([

                                index + 1,

                                review.from_country_code ?? '-',

                                review.from_name ?
                                `${review.from_name} (${review.from_number ?? ''})` :
                                (review.from_number ?? '-'),

                                review.to_country_code ?? '-',

                                review.to_name ?
                                `${review.to_name} (${review.to_number ?? ''})` :
                                (review.to_number ?? '-'),

                                formattedDateTime,

                                review.duration ?? '-',

                                audio,

                                typeBadge,

                                action

                            ]);

                        }
                    );


                    // ==========================================
                    // DRAW TABLE
                    // ==========================================

                    table.draw(false);


                    // ==========================================
                    // DEBUG
                    // ==========================================

                    console.log(
                        "DATATABLE ROW COUNT:",
                        table.rows().count()
                    );

                },


                // ==========================================
                // AJAX ERROR
                // ==========================================

                error: function(err) {

                    console.log(
                        "STATUS:",
                        err.status
                    );

                    console.log(
                        "ERROR:",
                        err.responseText
                    );

                    document.body.innerHTML =
                        err.responseText;

                }

            });

        }
    </script>


    {{-- ==========================================
     DURATION UI
========================================== --}}
    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                const durationRadios =
                    document.querySelectorAll(
                        '.duration-radio'
                    );


                const durationBox =
                    document.getElementById(
                        'durationValueBox'
                    );


                const durationBtn =
                    document.getElementById(
                        'duration'
                    );


                function updateDurationUI() {

                    const selected =
                        document.querySelector(
                            '.duration-radio:checked'
                        );


                    if (selected) {

                        durationBox.classList.remove(
                            'd-none'
                        );


                        durationBtn.textContent =
                            selected.value;

                    } else {

                        durationBox.classList.add(
                            'd-none'
                        );


                        durationBtn.textContent =
                            'Duration';

                    }

                }


                durationRadios.forEach(
                    radio => {

                        radio.addEventListener(
                            'change',
                            updateDurationUI
                        );

                    }
                );


                updateDurationUI();

            }
        );
    </script>


    {{-- ==========================================
     NOTE MODAL
========================================== --}}
    <script>
        let currentReviewId = null;


        // ==========================================
        // OPEN NOTE MODAL
        // ==========================================

        $(document).on(
            'click',
            '.add-note-btn',
            function(e) {

                e.preventDefault();


                currentReviewId =
                    $(this).data('id');


                $('#modalFrom').text(
                    $(this).data('from')
                );


                $('#modalTo').text(
                    $(this).data('to')
                );


                $('#modalDate').text(
                    $(this).data('date')
                );


                $('#modalTime').text(
                    $(this).data('time')
                );


                $('#modalDuration').text(
                    $(this).data('duration')
                );


                $('#modalType').text(
                    $(this).data('type')
                );


                $('#noteText').val(
                    $(this).data('notes') || ''
                );


                $('#charCount').text(
                    $('#noteText').val().length +
                    '/1000'
                );


                $('#noteModal').modal('show');

            }
        );


        // ==========================================
        // CHARACTER COUNT
        // ==========================================

        $('#noteText').on(
            'input',
            function() {

                let len =
                    $(this).val().length;


                $('#charCount').text(
                    len + '/1000'
                );

            }
        );


        // ==========================================
        // SAVE NOTE
        // ==========================================

        $('#saveNoteBtn').on(
            'click',
            function() {

                $.ajax({

                    url: "{{ route('reviews.saveNote') }}",

                    type: 'POST',

                    data: {

                        review_id: currentReviewId,

                        note: $('#noteText').val(),

                        _token: "{{ csrf_token() }}"

                    },


                    success: function(res) {

                        console.log(res);


                        if (res.success) {

                            $('#noteModal').modal(
                                'hide'
                            );


                            fetchReviews(
                                $('#filterForm')
                                .serializeArray()
                            );

                        }

                    },


                    error: function(err) {

                        console.log(
                            err.responseText
                        );


                        alert(
                            'Error saving note'
                        );

                    }

                });

            }
        );
    </script>


    {{-- ==========================================
     VIEW HISTORY
========================================== --}}
    <script>
        $(document).on(
            'click',
            '.view-history-btn',
            function(e) {

                e.preventDefault();


                let reviewId =
                    $(this).data('id');


                $.ajax({

                    url: "{{ url('/reviews/history') }}/" +
                        reviewId,

                    type: 'GET',


                    success: function(res) {

                        if (
                            !res ||
                            res.length === 0
                        ) {

                            $('#historyTimeline').html(
                                '<p>No history</p>'
                            );

                            return;

                        }


                        let timeline = '';

                        let first = res[0];


                        $('#historyLastModified').text(
                            first.created_at +
                            ' by ' +
                            first.user
                        );


                        $('#historyNoteText').text(
                            first.note
                        );


                        res.forEach(
                            function(item, index) {

                                timeline += `

                                <div
                                    class="history-item p-2 mb-2 border rounded
                                    ${index === 0 ? 'active-history' : ''}"

                                    data-note="${item.note}"

                                    data-date="${item.created_at}"

                                    data-user="${item.user}"

                                    style="cursor:pointer;"
                                >

                                    <strong>
                                        ${item.created_at}
                                    </strong>

                                    <br>

                                    <small>
                                        by ${item.user}
                                    </small>

                                </div>

                            `;

                            }
                        );


                        $('#historyTimeline').html(
                            timeline
                        );


                        new bootstrap.Modal(
                            document.getElementById(
                                'historyModal'
                            )
                        ).show();

                    }

                });

            }
        );


        // ==========================================
        // HISTORY ITEM CLICK
        // ==========================================

        $(document).on(
            'click',
            '.history-item',
            function() {

                $('.history-item')
                    .removeClass(
                        'active-history'
                    );


                $(this).addClass(
                    'active-history'
                );


                $('#historyNoteText').text(
                    $(this).data('note')
                );


                $('#historyLastModified').text(
                    $(this).data('date') +
                    ' by ' +
                    $(this).data('user')
                );

            }
        );
    </script>


    {{-- ==========================================
     SELECT ALL + EMPLOYEE SEARCH
========================================== --}}
    <script>
        $(document).ready(function() {


            // ==========================================
            // EMPLOYEE SELECT ALL
            // ==========================================

            $('#selectAllEmployees').on(
                'change',
                function() {

                    const checked =
                        $(this).is(':checked');


                    $('.employee-checkbox').prop(
                        'checked',
                        checked
                    );

                }
            );


            // ==========================================
            // INDIVIDUAL EMPLOYEE CHECKBOX
            // ==========================================

            $(document).on(
                'change',
                '.employee-checkbox',
                function() {

                    const totalEmployees =
                        $('.employee-checkbox').length;


                    const checkedEmployees =
                        $('.employee-checkbox:checked')
                        .length;


                    $('#selectAllEmployees').prop(
                        'checked',
                        totalEmployees ===
                        checkedEmployees
                    );

                }
            );


            // ==========================================
            // EMPLOYEE SEARCH
            // ==========================================

            $('#employeeSearch').on(
                'keyup',
                function() {

                    const searchValue =
                        $(this)
                        .val()
                        .toLowerCase()
                        .trim();


                    $('.employee-item').each(
                        function() {

                            const employeeName =
                                $(this)
                                .find('label')
                                .text()
                                .toLowerCase()
                                .trim();


                            if (
                                employeeName.includes(
                                    searchValue
                                )
                            ) {

                                $(this).show();

                            } else {

                                $(this).hide();

                            }

                        }
                    );

                }
            );


            // ==========================================
            // CALL TYPE SELECT ALL
            // ==========================================

            $('#selectAllTypes').on(
                'change',
                function() {

                    $('.role-checkbox').prop(
                        'checked',
                        $(this).is(':checked')
                    );

                }
            );


            // ==========================================
            // INDIVIDUAL CALL TYPE
            // ==========================================

            $('.role-checkbox').on(
                'change',
                function() {

                    $('#selectAllTypes').prop(
                        'checked',

                        $('.role-checkbox:checked')
                        .length ===
                        $('.role-checkbox').length

                    );

                }
            );


            // ==========================================
            // INITIAL CALL TYPE SELECT ALL STATE
            // ==========================================

            $('#selectAllTypes').prop(
                'checked',
                $('.role-checkbox:checked').length ===
                $('.role-checkbox').length
            );

        });
    </script>


    {{-- ==========================================
     DATE RANGE
========================================== --}}
    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                const dateRange =
                    document.getElementById(
                        'date_range'
                    );


                const fromDate =
                    document.getElementById(
                        'fromDate'
                    );


                const toDate =
                    document.getElementById(
                        'toDate'
                    );


                // ==========================================
                // FORMAT DATE
                // ==========================================

                function formatDate(date) {

                    const year =
                        date.getFullYear();


                    const month =
                        String(
                            date.getMonth() + 1
                        ).padStart(2, '0');


                    const day =
                        String(
                            date.getDate()
                        ).padStart(2, '0');


                    return `${year}-${month}-${day}`;

                }


                // ==========================================
                // SET DATES
                // ==========================================

                function setDates(start, end) {

                    fromDate.value =
                        formatDate(start);


                    toDate.value =
                        formatDate(end);

                }


                // ==========================================
                // DATE RANGE CHANGE
                // ==========================================

                dateRange.addEventListener(
                    'change',
                    function() {

                        const selected =
                            this.value;


                        const today =
                            new Date();


                        let start;

                        let end;


                        // ==========================================
                        // CUSTOM
                        // ==========================================

                        if (
                            selected ===
                            'custom'
                        ) {

                            return;

                        }


                        // ==========================================
                        // TODAY
                        // ==========================================

                        if (
                            selected ===
                            'today'
                        ) {

                            start =
                                new Date(today);

                            end =
                                new Date(today);


                            setDates(
                                start,
                                end
                            );


                            return;

                        }


                        // ==========================================
                        // THIS WEEK
                        // ==========================================

                        if (
                            selected ===
                            'this_week'
                        ) {

                            const day =
                                today.getDay();


                            const diffToMonday =
                                day === 0 ?
                                6 :
                                day - 1;


                            start =
                                new Date(today);


                            start.setDate(
                                today.getDate() -
                                diffToMonday
                            );


                            end =
                                new Date(start);


                            end.setDate(
                                start.getDate() + 6
                            );


                            setDates(
                                start,
                                end
                            );


                            return;

                        }


                        // ==========================================
                        // LAST TWO WEEKS
                        // ==========================================

                        if (
                            selected ===
                            'last_two_weeks'
                        ) {

                            const day =
                                today.getDay();


                            const currentWeekMonday =
                                new Date(today);


                            const diffToMonday =
                                day === 0 ?
                                6 :
                                day - 1;


                            currentWeekMonday.setDate(
                                today.getDate() -
                                diffToMonday
                            );


                            start =
                                new Date(
                                    currentWeekMonday
                                );


                            start.setDate(
                                currentWeekMonday.getDate() -
                                14
                            );


                            end =
                                new Date(
                                    currentWeekMonday
                                );


                            end.setDate(
                                currentWeekMonday.getDate() -
                                1
                            );


                            setDates(
                                start,
                                end
                            );


                            return;

                        }


                        // ==========================================
                        // THIS MONTH
                        // ==========================================

                        if (
                            selected ===
                            'this_month'
                        ) {

                            start =
                                new Date(
                                    today.getFullYear(),
                                    today.getMonth(),
                                    1
                                );


                            end =
                                new Date(
                                    today.getFullYear(),
                                    today.getMonth() + 1,
                                    0
                                );


                            setDates(
                                start,
                                end
                            );


                            return;

                        }


                        // ==========================================
                        // LAST MONTH
                        // ==========================================

                        if (
                            selected ===
                            'last_month'
                        ) {

                            start =
                                new Date(
                                    today.getFullYear(),
                                    today.getMonth() - 1,
                                    1
                                );


                            end =
                                new Date(
                                    today.getFullYear(),
                                    today.getMonth(),
                                    0
                                );


                            setDates(
                                start,
                                end
                            );


                            return;

                        }


                        // ==========================================
                        // LAST TWO MONTHS
                        // ==========================================

                        if (
                            selected ===
                            'last_two_months'
                        ) {

                            start =
                                new Date(
                                    today.getFullYear(),
                                    today.getMonth() - 2,
                                    1
                                );


                            end =
                                new Date(
                                    today.getFullYear(),
                                    today.getMonth(),
                                    0
                                );


                            setDates(
                                start,
                                end
                            );


                            return;

                        }

                    }
                );

            }
        );
    </script>
@endpush