@extends('layouts.app')

@section('title', 'Candidate Kanban')

@section('content')

    <div class="container-fluid">

        {{-- =========================================================
        PAGE HEADER
        ========================================================== --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="mb-1">
                    <i class="fa fa-columns me-2"></i>
                    Candidate Kanban
                </h4>

                <small class="text-muted">
                    Manage candidate recruitment workflow
                </small>
            </div>

            <div>
                <a href="{{ route('candidates.index') }}" class="btn btn-outline-secondary">
                    <i class="fa fa-list me-1"></i>
                    Candidate List
                </a>
            </div>

        </div>


        {{-- =========================================================
        FILTERS
        ========================================================== --}}
        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body">

                <form method="GET" action="{{ route('candidates.kanban') }}">

                    {{-- =================================================
                    IMPORTANT:
                    search_clicked = 1 is added only when Search button
                    is submitted.

                    Refresh button below does NOT send this parameter.
                    Therefore after Refresh, data will be hidden.
                    ================================================== --}}
                    <input type="hidden" name="search_clicked" value="1">


                    <div class="row g-3">

                        {{-- =================================================
                        SEARCH CANDIDATE
                        ================================================== --}}
                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                Search Candidate
                            </label>

                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Name, Mobile or Email">

                        </div>


                        {{-- =================================================
                        RECRUITER FILTER
                        ================================================== --}}
                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                Recruiter
                            </label>

                            <div class="multi-select-filter" data-filter="recruiter">

                                {{-- DROPDOWN BUTTON --}}
                                <button type="button" class="multi-select-button" data-dropdown="recruiter">

                                    <span class="multi-select-button-text">
                                        Select Recruiter
                                    </span>

                                    <i class="fa fa-chevron-down"></i>

                                </button>


                                {{-- DROPDOWN --}}
                                <div class="multi-select-dropdown" id="dropdown-recruiter">

                                    {{-- SEARCH INSIDE DROPDOWN --}}
                                    <div class="multi-select-search">

                                        <div class="input-group input-group-sm">

                                            <span class="input-group-text">
                                                <i class="fa fa-search"></i>
                                            </span>

                                            <input type="text" class="form-control multi-select-search-input"
                                                placeholder="Search recruiter..." autocomplete="off">

                                        </div>

                                    </div>


                                    {{-- =================================================
                                    SELECT ALL CHECKBOX

                                    By default this checkbox is checked.

                                    If user unchecks it:
                                    -> all recruiters become unchecked.

                                    If user checks it:
                                    -> all recruiters become checked.
                                    ================================================== --}}
                                    <div class="multi-select-select-all">

                                        <label class="select-all-checkbox">

                                            <input type="checkbox" class="select-all-checkbox-input">

                                            <span class="select-all-tick">
                                                <i class="fa fa-check"></i>
                                            </span>

                                            <span class="select-all-text">
                                                Select All
                                            </span>

                                        </label>

                                    </div>


                                    <div class="multi-select-options">

                                        @php
                                            /*
                                             * IMPORTANT:
                                             *
                                             * If request has created_by values,
                                             * use those selected values.
                                             *
                                             * If request does NOT have created_by,
                                             * it means this is the first page load.
                                             *
                                             * In that case ALL recruiters are
                                             * selected by default.
                                             */
                                            $hasRecruiterRequest = request()->has('created_by');

                                            $selectedRecruiters = $hasRecruiterRequest
                                                ? array_map('strval', (array) request('created_by', []))
                                                : $recruiters->pluck('id')->map(fn($id) => (string) $id)->toArray();
                                        @endphp


                                        @foreach ($recruiters as $recruiter)
                                            <label class="multi-select-option">

                                                <input type="checkbox" name="created_by[]" value="{{ $recruiter->id }}"
                                                    {{ in_array((string) $recruiter->id, $selectedRecruiters, true) ? 'checked' : '' }}>

                                                <span class="multi-select-option-text">
                                                    {{ $recruiter->name }}
                                                </span>

                                            </label>
                                        @endforeach

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                        CUSTOMER FILTER
                        ================================================== --}}
                        <div class="col-md-2">

                            <label class="form-label fw-semibold">
                                Customer
                            </label>

                            <div class="multi-select-filter" data-filter="customer">

                                {{-- DROPDOWN BUTTON --}}
                                <button type="button" class="multi-select-button" data-dropdown="customer">

                                    <span class="multi-select-button-text">
                                        Select Customer
                                    </span>

                                    <i class="fa fa-chevron-down"></i>

                                </button>


                                {{-- DROPDOWN --}}
                                <div class="multi-select-dropdown" id="dropdown-customer">

                                    {{-- SEARCH INSIDE DROPDOWN --}}
                                    <div class="multi-select-search">

                                        <div class="input-group input-group-sm">

                                            <span class="input-group-text">
                                                <i class="fa fa-search"></i>
                                            </span>

                                            <input type="text" class="form-control multi-select-search-input"
                                                placeholder="Search customer..." autocomplete="off">

                                        </div>

                                    </div>


                                    {{-- =================================================
                                    SELECT ALL CHECKBOX
                                    ================================================== --}}
                                    <div class="multi-select-select-all">

                                        <label class="select-all-checkbox">

                                            <input type="checkbox" class="select-all-checkbox-input">

                                            <span class="select-all-tick">
                                                <i class="fa fa-check"></i>
                                            </span>

                                            <span class="select-all-text">
                                                Select All
                                            </span>

                                        </label>

                                    </div>


                                    <div class="multi-select-options">

                                        @php
                                            /*
                                             * First page:
                                             * ALL customers selected.
                                             *
                                             * After Search:
                                             * Use selected customer_id[] values.
                                             */
                                            $hasCustomerRequest = request()->has('customer_id');

                                            $selectedCustomers = $hasCustomerRequest
                                                ? array_map('strval', (array) request('customer_id', []))
                                                : $customers->pluck('id')->map(fn($id) => (string) $id)->toArray();
                                        @endphp


                                        @foreach ($customers as $customer)
                                            <label class="multi-select-option">

                                                <input type="checkbox" name="customer_id[]" value="{{ $customer->id }}"
                                                    {{ in_array((string) $customer->id, $selectedCustomers, true) ? 'checked' : '' }}>

                                                <span class="multi-select-option-text">
                                                    {{ $customer->customer }}
                                                </span>

                                            </label>
                                        @endforeach

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                        JOB POSITION FILTER
                        ================================================== --}}
                        <div class="col-md-2">

                            <label class="form-label fw-semibold">
                                Job Position
                            </label>

                            <div class="multi-select-filter" data-filter="position">

                                {{-- DROPDOWN BUTTON --}}
                                <button type="button" class="multi-select-button" data-dropdown="position">

                                    <span class="multi-select-button-text">
                                        Select Job Position
                                    </span>

                                    <i class="fa fa-chevron-down"></i>

                                </button>


                                {{-- DROPDOWN --}}
                                <div class="multi-select-dropdown" id="dropdown-position">

                                    {{-- SEARCH INSIDE DROPDOWN --}}
                                    <div class="multi-select-search">

                                        <div class="input-group input-group-sm">

                                            <span class="input-group-text">
                                                <i class="fa fa-search"></i>
                                            </span>

                                            <input type="text" class="form-control multi-select-search-input"
                                                placeholder="Search position..." autocomplete="off">

                                        </div>

                                    </div>


                                    {{-- =================================================
                                    SELECT ALL CHECKBOX
                                    ================================================== --}}
                                    <div class="multi-select-select-all">

                                        <label class="select-all-checkbox">

                                            <input type="checkbox" class="select-all-checkbox-input">

                                            <span class="select-all-tick">
                                                <i class="fa fa-check"></i>
                                            </span>

                                            <span class="select-all-text">
                                                Select All
                                            </span>

                                        </label>

                                    </div>


                                    <div class="multi-select-options">

                                        @php
                                            /*
                                             * First page:
                                             * ALL job positions selected.
                                             *
                                             * After Search:
                                             * Use selected customer_job_id[] values.
                                             */
                                            $hasPositionRequest = request()->has('customer_job_id');

                                            $selectedPositions = $hasPositionRequest
                                                ? array_map('strval', (array) request('customer_job_id', []))
                                                : $positions->pluck('id')->map(fn($id) => (string) $id)->toArray();
                                        @endphp


                                        @foreach ($positions as $position)
                                            <label class="multi-select-option">

                                                <input type="checkbox" name="customer_job_id[]"
                                                    value="{{ $position->id }}"
                                                    {{ in_array((string) $position->id, $selectedPositions, true) ? 'checked' : '' }}>

                                                <span class="multi-select-option-text">
                                                    {{ $position->position }}
                                                </span>

                                            </label>
                                        @endforeach

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                        SEARCH BUTTON
                        ================================================== --}}
                        <div class="col-md-1 d-flex align-items-end">

                            <button type="submit" class="btn btn-primary w-100" title="Search">

                                <i class="fa fa-search"></i>

                            </button>

                        </div>


                        {{-- =================================================
                        REFRESH BUTTON

                        IMPORTANT:
                        This is a normal link without search_clicked=1.

                        Therefore clicking Refresh:
                        -> reloads Kanban page
                        -> clears current filters
                        -> search_clicked is absent
                        -> candidate data is hidden
                        -> user has to click Search again
                        ================================================== --}}
                        <div class="col-md-1 d-flex align-items-end">

                            <a href="{{ route('candidates.kanban') }}" class="btn btn-outline-secondary w-100"
                                title="Refresh">

                                <i class="fa fa-refresh"></i>

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- =========================================================
        BEFORE SEARCH

        Data will NOT be shown when:
        search_clicked is missing / false.

        Refresh button brings us back here.
        ========================================================== --}}
        @if (!$searchClicked)

            <div class="card shadow-sm border-0">

                <div class="card-body text-center py-5">

                    <i class="fa fa-search fa-3x text-muted mb-3"></i>

                    <h5>
                        Search to View Candidates
                    </h5>

                    <p class="text-muted mb-0">
                        Apply filters and click Search to view candidates.
                    </p>

                </div>

            </div>
        @else
            {{-- =====================================================
            KANBAN BOARD
            ====================================================== --}}
            <div class="candidate-kanban-board">

                @foreach ($statuses as $status)
                    @php

                        if ($status === 'Under Discussion') {
                            $headerClass = 'kanban-blue';
                            $icon = 'fa-comments';
                        } elseif ($status === 'Shared with Customer') {
                            $headerClass = 'kanban-orange';
                            $icon = 'fa-share-alt';
                        } elseif ($status === 'Under Interview') {
                            $headerClass = 'kanban-green';
                            $icon = 'fa-calendar';
                        } else {
                            $headerClass = 'kanban-blue';
                            $icon = 'fa-columns';
                        }

                    @endphp


                    {{-- =================================================
                    KANBAN COLUMN
                    ================================================== --}}
                    <div class="candidate-kanban-column">

                        <div class="kanban-column-inner">

                            {{-- HEADER --}}
                            <div class="candidate-kanban-header {{ $headerClass }}">

                                <div class="candidate-kanban-header-left">

                                    <span class="kanban-status-dot"></span>

                                    <i class="fa {{ $icon }}"></i>

                                    <span>
                                        {{ $status }}
                                    </span>

                                </div>

                                <span class="kanban-count">
                                    {{ $tasksByStatus->get($status, collect())->count() }}
                                </span>

                            </div>


                            {{-- =================================================
                            CARDS
                            ================================================== --}}
                            <div class="kanban-cards" data-status="{{ $status }}">

                                @forelse ($tasksByStatus->get($status, collect()) as $candidate)
                                    @php

                                        if ($status === 'Under Discussion') {
                                            $cardBorderClass = 'border-blue';
                                        } elseif ($status === 'Shared with Customer') {
                                            $cardBorderClass = 'border-orange';
                                        } elseif ($status === 'Under Interview') {
                                            $cardBorderClass = 'border-green';
                                        } else {
                                            $cardBorderClass = 'border-blue';
                                        }

                                    @endphp


                                    {{-- =================================================
                                    CANDIDATE CARD
                                    ================================================== --}}
                                    <div class="candidate-card {{ $cardBorderClass }}" draggable="true"
                                        data-id="{{ $candidate->id }}">


                                        {{-- CARD HEADER --}}
                                        <div class="candidate-card-header">

                                            {{-- CANDIDATE NAME --}}
                                            <div class="candidate-name">

                                                {{ $candidate->candidate_name }}

                                            </div>


                                            {{-- THREE DOT QUICK ACTION --}}
                                            <div class="candidate-action-area">

                                                <button type="button" class="quick-action-btn"
                                                    data-id="{{ $candidate->id }}" title="Quick Action">

                                                    <i class="fa fa-ellipsis-v"></i>

                                                </button>

                                            </div>

                                        </div>


                                        {{-- CUSTOMER --}}
                                        <div class="candidate-row">

                                            <span class="candidate-label">
                                                Customer
                                            </span>

                                            <strong>
                                                {{ $candidate->customer->customer ?? '-' }}
                                            </strong>

                                        </div>


                                        {{-- JOB POSITION --}}
                                        <div class="candidate-row">

                                            <span class="candidate-label">
                                                Job Position
                                            </span>

                                            <strong>
                                                {{ $candidate->position->position ?? '-' }}
                                            </strong>

                                        </div>


                                        {{-- MOBILE --}}
                                        <div class="candidate-row">

                                            <span class="candidate-label">
                                                Mobile
                                            </span>

                                            <strong>
                                                {{ $candidate->mobile ?? '-' }}
                                            </strong>

                                        </div>


                                        {{-- EMAIL --}}
                                        <div class="candidate-row">

                                            <span class="candidate-label">
                                                Email
                                            </span>

                                            <strong class="candidate-value-wrap">
                                                {{ $candidate->email ?? '-' }}
                                            </strong>

                                        </div>


                                        {{-- INTERVIEW DATE --}}
                                        @if ($candidate->interview_date)
                                            <div class="candidate-row">

                                                <span class="candidate-label">
                                                    Interview Date
                                                </span>

                                                <strong>
                                                    {{ \Carbon\Carbon::parse($candidate->interview_date)->format('d-M-Y h:i A') }}
                                                </strong>

                                            </div>
                                        @endif


                                        {{-- INTERVIEW LEVEL --}}
                                        @if ($candidate->interview_level)
                                            <div class="candidate-row">

                                                <span class="candidate-label">
                                                    Interview Level
                                                </span>

                                                <strong>
                                                    {{ $candidate->interview_level }}
                                                </strong>

                                            </div>
                                        @endif


                                        {{-- =================================================
                                        FOOTER
                                        CREATED BY LEFT | UPDATED BY RIGHT
                                        ================================================== --}}
                                        <div class="candidate-card-footer">

                                            {{-- CREATED BY --}}
                                            <span class="candidate-created-by">

                                                <i class="fa fa-user-circle"></i>



                                                <strong>
                                                    {{ $candidate->creator->name ?? '-' }}
                                                </strong>

                                                @if ($candidate->created_at)
                                                    <span class="candidate-created-date">
                                                        - {{ $candidate->created_at->format('d-M-Y h:i A') }}
                                                    </span>
                                                @endif

                                            </span>


                                            {{-- UPDATED BY --}}
                                            @if ($candidate->updater)
                                                <span class="candidate-updated-by">

                                                    <i class="fa fa-pencil"></i>

                                                    <strong>
                                                        {{ $candidate->updater->name }}
                                                    </strong>

                                                    <span class="candidate-update-days">
                                                        -
                                                        {{ $candidate->updated_at->format('d-M-Y h:i A') }}
                                                    </span>

                                                </span>
                                            @endif

                                        </div>


                                        {{-- =================================================
                                        INLINE QUICK ACTION
                                        ================================================== --}}
                                        <div class="inline-quick-action mt-3">

                                            <button type="button"
                                                class="btn btn-outline-primary btn-sm w-100 inline-quick-action-btn"
                                                data-id="{{ $candidate->id }}">

                                                <i class="fa fa-bolt me-1"></i>
                                                Quick Action

                                            </button>


                                            <div class="inline-quick-action-form d-none mt-3"
                                                id="inlineQuickAction{{ $candidate->id }}">

                                                <div class="mb-3">

                                                    <label class="form-label fw-semibold">
                                                        Remark Type
                                                    </label>

                                                    <select class="form-select inline-remark-type">

                                                        <option value="Candidate Update">
                                                            Candidate Update
                                                        </option>

                                                        <option value="Candidate Issue">
                                                            Candidate Issue
                                                        </option>

                                                        <option value="Customer Update">
                                                            Customer Update
                                                        </option>

                                                        <option value="Customer Issue">
                                                            Customer Issue
                                                        </option>

                                                        <option value="Interview Update">
                                                            Interview Update
                                                        </option>

                                                        <option value="Offer Update">
                                                            Offer Update
                                                        </option>

                                                        <option value="Delay">
                                                            Delay
                                                        </option>

                                                        <option value="Escalation">
                                                            Escalation
                                                        </option>

                                                        <option value="Internal Note">
                                                            Internal Note
                                                        </option>

                                                    </select>

                                                </div>


                                                <div class="mb-3">

                                                    <label class="form-label fw-semibold">
                                                        Remarks
                                                    </label>

                                                    <textarea class="form-control inline-remarks" rows="3" maxlength="5000" placeholder="Enter remark..."></textarea>

                                                </div>


                                                <div class="row g-2">

                                                    <div class="col-6">

                                                        <button type="button"
                                                            class="btn btn-outline-secondary w-100 inline-quick-cancel">

                                                            <i class="fa fa-times me-1"></i>
                                                            Cancel

                                                        </button>

                                                    </div>


                                                    <div class="col-6">

                                                        <button type="button"
                                                            class="btn btn-primary w-100 inline-quick-save"
                                                            data-id="{{ $candidate->id }}">

                                                            <i class="fa fa-save me-1"></i>
                                                            Save

                                                        </button>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                @empty

                                    <div class="empty-kanban">

                                        <i class="fa fa-folder-open fa-2x mb-2"></i>

                                        <div>
                                            No candidates found
                                        </div>

                                    </div>
                                @endforelse

                            </div>

                        </div>

                    </div>
                @endforeach

            </div>

        @endif

    </div>


    {{-- =========================================================
    QUICK ACTION SIDEBAR
    ========================================================== --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="candidateQuickActionSidebar">

        <div class="offcanvas-header border-bottom">

            <h5 class="offcanvas-title">

                <i class="fa fa-bolt me-2"></i>
                Quick Action

            </h5>

            <button type="button" class="btn-close" data-bs-dismiss="offcanvas">
            </button>

        </div>


        <form id="candidateQuickActionForm">

            @csrf

            <div class="offcanvas-body">

                {{-- =================================================
                CANDIDATE + CUSTOMER INFORMATION
                ================================================== --}}
                <div class="quick-info-wrapper">

                    {{-- CANDIDATE --}}
                    <div class="quick-info-column">

                        <div class="quick-section-title">

                            <i class="fa fa-user me-1"></i>
                            Candidate Information

                        </div>


                        <div class="quick-info-list">

                            <div class="quick-info-row">

                                <span class="quick-info-label">
                                    Candidate Name
                                </span>

                                <span class="quick-info-value" id="qa_candidate_name">
                                    -
                                </span>

                            </div>


                            <div class="quick-info-row">

                                <span class="quick-info-label">
                                    Mobile
                                </span>

                                <span class="quick-info-value" id="qa_candidate_mobile">
                                    -
                                </span>

                            </div>


                            <div class="quick-info-row">

                                <span class="quick-info-label">
                                    Email
                                </span>

                                <span class="quick-info-value" id="qa_candidate_email">
                                    -
                                </span>

                            </div>

                        </div>

                    </div>


                    {{-- CUSTOMER --}}
                    <div class="quick-info-column">

                        <div class="quick-section-title">

                            <i class="fa fa-building me-1"></i>
                            Customer Information

                        </div>


                        <div class="quick-info-list">

                            <div class="quick-info-row">

                                <span class="quick-info-label">
                                    Customer
                                </span>

                                <span class="quick-info-value" id="qa_candidate_customer">
                                    -
                                </span>

                            </div>


                            <div class="quick-info-row">

                                <span class="quick-info-label">
                                    Job Position
                                </span>

                                <span class="quick-info-value" id="qa_candidate_position">
                                    -
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                <hr class="sidebar-divider">


                {{-- QUICK UPDATE --}}
                <div class="quick-section-title">

                    <i class="fa fa-edit me-1"></i>
                    Quick Update

                </div>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Status
                        </label>

                        <select id="qa_status" class="form-select" required>

                            <option value="Under Discussion">
                                Under Discussion
                            </option>

                            <option value="Shared with Customer">
                                Shared with Customer
                            </option>

                            <option value="Under Interview">
                                Under Interview
                            </option>

                            <option value="Mapped">
                                Mapped
                            </option>

                            <option value="Offered">
                                Offered
                            </option>

                            <option value="Selected">
                                Selected
                            </option>

                            <option value="Screen Rejected">
                                Screen Rejected
                            </option>

                            <option value="Joined">
                                Joined
                            </option>

                            <option value="Back Out">
                                Back Out
                            </option>

                            <option value="Closed">
                                Closed
                            </option>

                            <option value="Rejected">
                                Rejected
                            </option>

                            <option value="On Hold">
                                On Hold
                            </option>


                        </select>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Interview Date
                        </label>

                        <input type="datetime-local" id="qa_interview_date" class="form-control">

                    </div>

                </div>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Interview Level
                        </label>

                        <select id="qa_interview_level" class="form-select">

                            <option value="">
                                -- Select Interview Level --
                            </option>

                            <option value="L1">
                                L1
                            </option>

                            <option value="L2">
                                L2
                            </option>

                            <option value="Manager">
                                Manager
                            </option>

                            <option value="C Level">
                                C Level
                            </option>

                            <option value="HR">
                                HR
                            </option>

                        </select>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Remark Type
                        </label>

                        <select id="qa_remark_type" class="form-select">

                            <option value="Candidate Update">
                                Candidate Update
                            </option>

                            <option value="Candidate Issue">
                                Candidate Issue
                            </option>

                            <option value="Customer Update">
                                Customer Update
                            </option>

                            <option value="Customer Issue">
                                Customer Issue
                            </option>

                            <option value="Interview Update">
                                Interview Update
                            </option>

                            <option value="Offer Update">
                                Offer Update
                            </option>

                            <option value="Delay">
                                Delay
                            </option>

                            <option value="Escalation">
                                Escalation
                            </option>

                            <option value="Internal Note">
                                Internal Note
                            </option>

                        </select>

                    </div>


                    <div class="col-md-12 mb-3">

                        <label class="form-label fw-semibold">
                            Remarks
                        </label>

                        <textarea id="qa_remarks" class="form-control" rows="3" maxlength="5000" placeholder="Enter remark..."></textarea>

                    </div>

                </div>


                <hr>


                {{-- REMARK HISTORY --}}
                <div class="quick-section-title d-flex justify-content-between align-items-center">

                    <span>

                        <i class="fa fa-history me-1"></i>
                        Remarks History

                    </span>

                    <span id="qa_remark_count" class="badge bg-secondary">
                        0
                    </span>

                </div>


                <div id="qa_remarks_history" class="remarks-history">

                    <div class="text-center text-muted py-1">

                        <i class="fa fa-history me-1"></i>

                        No remarks found.

                    </div>

                </div>

            </div>


            {{-- SIDEBAR FOOTER --}}
            <div class="offcanvas-footer border-top p-3">

                <div class="row g-2">

                    <div class="col-6">

                        <button type="button" class="btn btn-outline-secondary w-100" data-bs-dismiss="offcanvas">

                            <i class="fa fa-times me-1"></i>
                            Cancel

                        </button>

                    </div>


                    <div class="col-6">

                        <button type="submit" id="qa_save_btn" class="btn btn-primary w-100">

                            <i class="fa fa-save me-1"></i>
                            Save

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

@endsection


{{-- =========================================================
STYLES
========================================================= --}}
@push('styles')
    <style>
        /* =========================================================
                                                                                                       MAIN KANBAN
                                                                                                    ========================================================= */

        .candidate-kanban-board {

            display: grid;

            grid-template-columns:
                repeat(3, minmax(0, 1fr));

            gap: 24px;

            width: 100%;

        }


        .candidate-kanban-column {

            min-width: 0;

        }


        .kanban-column-inner {

            background: #eef2f6;

            border-radius: 12px;

            min-height: 580px;

            padding: 14px;

        }


        /* =========================================================
                                                                                                       FILTER MULTI SELECT
                                                                                                    ========================================================= */

        .multi-select-filter {

            position: relative;

            width: 100%;

        }


        .multi-select-button {

            width: 100%;

            min-height: 38px;

            background: #ffffff;

            border: 1px solid #ced4da;

            border-radius: 6px;

            padding: 7px 12px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 8px;

            color: #495057;

            font-size: 14px;

            text-align: left;

            cursor: pointer;

            transition:
                border-color .15s ease,
                box-shadow .15s ease;

        }


        .multi-select-button:hover {

            border-color: #86b7fe;

        }


        .multi-select-button.active {

            border-color: #86b7fe;

            box-shadow:
                0 0 0 .2rem rgba(13, 110, 253, .10);

        }


        .multi-select-button i {

            font-size: 11px;

            transition: transform .2s ease;

        }


        .multi-select-button.active i {

            transform: rotate(180deg);

        }


        .multi-select-button-text {

            overflow: hidden;

            white-space: nowrap;

            text-overflow: ellipsis;

            flex: 1;

        }


        /* =========================================================
                                                                                                       FILTER DROPDOWN
                                                                                                    ========================================================= */

        .multi-select-dropdown {

            display: none;

            position: absolute;

            top: calc(100% + 4px);

            left: 0;

            width: 100%;

            min-width: 230px;

            background: #ffffff;

            border: 1px solid #dee2e6;

            border-radius: 7px;

            box-shadow:
                0 8px 25px rgba(0, 0, 0, .15);

            z-index: 1050;

            overflow: hidden;

        }


        .multi-select-dropdown.show {

            display: block;

        }


        /* =========================================================
                                                                                                       SEARCH INSIDE FILTER
                                                                                                    ========================================================= */

        .multi-select-search {

            padding: 8px;

            background: #ffffff;

            border-bottom: 1px solid #e9ecef;

        }


        .multi-select-search .input-group-text {

            background: #ffffff;

            border-right: 0;

            color: #999;

        }


        .multi-select-search .form-control {

            border-left: 0;

            box-shadow: none;

        }


        .multi-select-search .form-control:focus {

            border-color: #ced4da;

            box-shadow: none;

        }


        /* =========================================================
                                                                                                       SELECT ALL CHECKBOX

                                                                                                       This replaces the old:
                                                                                                       Select All button
                                                                                                       Deselect All button

                                                                                                       One checkbox controls both actions.
                                                                                                    ========================================================= */

        .multi-select-select-all {

            padding: 8px 10px;

            border-bottom: 1px solid #e9ecef;

            background: #f8f9fa;

        }


        .select-all-checkbox {

            display: flex;

            align-items: center;

            gap: 8px;

            margin: 0;

            width: 100%;

            cursor: pointer;

            font-size: 13px;

            font-weight: 600;

            color: #343a40;

        }


        /* Hide original checkbox */
        .select-all-checkbox-input {

            position: absolute;

            opacity: 0;

            pointer-events: none;

        }


        /* Custom tick box */
        .select-all-tick {

            width: 17px;

            height: 17px;

            border: 1px solid #adb5bd;

            border-radius: 4px;

            background: #ffffff;

            display: flex;

            align-items: center;

            justify-content: center;

            flex-shrink: 0;

            transition: all .15s ease;

        }


        .select-all-tick i {

            display: none;

            font-size: 10px;

            color: #ffffff;

        }


        /* Checked state */
        .select-all-checkbox-input:checked+.select-all-tick {

            background: #0d6efd;

            border-color: #0d6efd;

        }


        .select-all-checkbox-input:checked+.select-all-tick i {

            display: block;

        }


        /* Indeterminate state */
        .select-all-checkbox-input.indeterminate+.select-all-tick {

            background: #0d6efd;

            border-color: #0d6efd;

        }


        .select-all-checkbox-input.indeterminate+.select-all-tick i {

            display: block;

        }


        .select-all-text {

            user-select: none;

        }


        /* =========================================================
                                                                                                       FILTER OPTIONS
                                                                                                    ========================================================= */

        .multi-select-options {

            max-height: 230px;

            overflow-y: auto;

            overflow-x: hidden;

            padding: 4px 0;

        }


        .multi-select-option {

            display: flex;

            align-items: center;

            gap: 9px;

            width: 100%;

            padding: 7px 10px;

            margin: 0;

            cursor: pointer;

            font-size: 13px;

            color: #343a40;

            transition: background .12s ease;

        }


        .multi-select-option:hover {

            background: #f1f5f9;

        }


        .multi-select-option input[type="checkbox"] {

            width: 15px;

            height: 15px;

            margin: 0;

            flex-shrink: 0;

            cursor: pointer;

        }


        .multi-select-option-text {

            overflow: hidden;

            text-overflow: ellipsis;

            white-space: nowrap;

            flex: 1;

        }


        .multi-select-option.hidden-option {

            display: none;

        }


        .multi-select-no-result {

            text-align: center;

            color: #999;

            font-size: 12px;

            padding: 15px 10px;

        }


        /* =========================================================
                                                                                                       HEADER
                                                                                                    ========================================================= */

        .candidate-kanban-header {

            height: 62px;

            border-radius: 12px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 18px;

            color: #ffffff;

            font-size: 18px;

            font-weight: 700;

            margin-bottom: 24px;

        }


        .candidate-kanban-header-left {

            display: flex;

            align-items: center;

            gap: 9px;

        }


        .candidate-kanban-header-left i {

            font-size: 17px;

        }


        .kanban-blue {

            background: #287cf5;

        }


        .kanban-orange {

            background: #ff9900;

        }


        .kanban-green {

            background: #27b768;

        }


        .kanban-status-dot {

            width: 20px;

            height: 20px;

            border-radius: 50%;

            background: rgba(255, 255, 255, .35);

            border: 1px solid rgba(255, 255, 255, .25);

            display: inline-block;

            box-shadow:
                inset 0 1px 3px rgba(255, 255, 255, .5);

        }


        .kanban-count {

            font-size: 17px;

            font-weight: 700;

            color: #ffffff;

        }


        /* =========================================================
                                                                                                       CARDS
                                                                                                    ========================================================= */

        .kanban-cards {

            min-height: 470px;

            transition: all .2s ease;

        }


        .kanban-cards.drag-over {

            background: rgba(13, 110, 253, .08);

            border-radius: 10px;

            outline: 2px dashed #0d6efd;

        }


        .candidate-card {

            position: relative;

            background: #ffffff;

            border-radius: 12px;

            padding: 18px 18px 14px 20px;

            margin-bottom: 15px;

            cursor: grab;

            user-select: none;

            box-shadow:
                0 4px 12px rgba(0, 0, 0, .08);

            transition:
                transform .2s ease,
                box-shadow .2s ease;

        }


        .candidate-card:hover {

            transform: translateY(-2px);

            box-shadow:
                0 7px 18px rgba(0, 0, 0, .12);

        }


        .candidate-card:active {

            cursor: grabbing;

        }


        .candidate-card.dragging {

            opacity: .45;

        }


        .border-blue {

            border-left: 6px solid #287cf5;

        }


        .border-orange {

            border-left: 6px solid #ff9900;

        }


        .border-green {

            border-left: 6px solid #27b768;

        }


        /* =========================================================
                                                                                                       CARD HEADER
                                                                                                    ========================================================= */

        .candidate-card-header {

            display: flex;

            align-items: flex-start;

            justify-content: space-between;

            gap: 10px;

            margin-bottom: 17px;

        }


        .candidate-name {

            font-size: 17px;

            font-weight: 700;

            color: #151515;

            line-height: 1.3;

            word-break: break-word;

            flex: 1;

            min-width: 0;

        }


        /* =========================================================
                                                                                                       RIGHT SIDE ACTION AREA
                                                                                                    ========================================================= */

        .candidate-action-area {

            display: flex;

            align-items: flex-start;

            justify-content: flex-end;

            gap: 6px;

            flex-shrink: 0;

        }


        .quick-action-btn {

            width: 30px;

            height: 30px;

            border: 0;

            background: transparent;

            border-radius: 6px;

            display: flex;

            align-items: center;

            justify-content: center;

            color: #777;

            cursor: pointer !important;

            position: relative;

            z-index: 20;

            flex-shrink: 0;

        }


        .quick-action-btn:hover {

            background: #f1f3f5;

            color: #0d6efd;

        }


        .quick-action-btn i {

            font-size: 17px;

        }


        /* =========================================================
                                                                                                       CARD ROW
                                                                                                    ========================================================= */

        .candidate-row {

            display: flex;

            align-items: flex-start;

            justify-content: space-between;

            gap: 12px;

            margin-bottom: 9px;

            font-size: 13px;

            line-height: 1.4;

        }


        .candidate-label {

            color: #8a8a8a;

            flex-shrink: 0;

        }


        .candidate-row strong {

            color: #151515;

            text-align: right;

            font-weight: 600;

            max-width: 65%;

            word-break: break-word;

        }


        .candidate-value-wrap {

            overflow-wrap: anywhere;

        }


        /* =========================================================
                                                                                                       CARD FOOTER
                                                                                                    ========================================================= */

        .candidate-card-footer {

            border-top: 1px solid #eeeeee;

            margin-top: 14px;

            padding-top: 10px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 10px;

            color: #777;

            font-size: 10px;

        }


        .candidate-card-footer i {

            font-size: 11px;

        }


        .candidate-created-by,
        .candidate-updated-by {

            display: flex;

            align-items: center;

            gap: 3px;

            min-width: 0;

            white-space: nowrap;

        }


        .candidate-created-by {

            justify-content: flex-start;

        }


        .candidate-updated-by {

            justify-content: flex-end;

            margin-left: auto;

        }


        .candidate-card-footer .footer-label {

            color: #999;

            font-weight: 500;

        }


        .candidate-card-footer strong {

            color: #495057;

            font-weight: 700;

        }


        .candidate-card-footer .candidate-update-days {

            color: #000 !important;

            font-weight: 700;

        }

        .candidate-created-date {
            color: #000 !important;
        }


        .empty-kanban {

            text-align: center;

            color: #888;

            padding: 70px 20px;

        }


        .empty-kanban i {

            opacity: .5;

        }


        /* =========================================================
                                                                                                       INLINE QUICK ACTION
                                                                                                    ========================================================= */

        .inline-quick-action-form {

            background: #f8f9fa;

            border: 1px solid #e1e5e9;

            border-radius: 8px;

            padding: 12px;

        }


        /* =========================================================
                                                                                                       SIDEBAR
                                                                                                    ========================================================= */

        #candidateQuickActionSidebar {

            width: 600px !important;

            height: 100vh;

            display: flex;

            flex-direction: column;

        }


        #candidateQuickActionSidebar .offcanvas-header {

            flex-shrink: 0;

        }


        #candidateQuickActionSidebar form {

            display: flex;

            flex-direction: column;

            flex: 1;

            min-height: 0;

            overflow: hidden;

        }


        #candidateQuickActionSidebar .offcanvas-body {

            flex: 1 1 auto;

            min-height: 0;

            overflow-y: auto;

            overflow-x: hidden;

        }


        #candidateQuickActionSidebar .offcanvas-footer {

            flex-shrink: 0;

            background: #ffffff;

            padding: 15px;

            border-top: 1px solid #dee2e6;

        }


        /* =========================================================
                                                                                                       SECTION TITLE
                                                                                                    ========================================================= */

        .quick-section-title {

            font-size: 14px;

            font-weight: 700;

            color: #495057;

            margin-bottom: 10px;

        }


        .sidebar-divider {

            margin: 14px 0;

            opacity: .15;

        }


        /* =========================================================
                                                                                                       INFORMATION
                                                                                                    ========================================================= */

        .quick-info-wrapper {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 18px;

            margin-bottom: 5px;

        }


        .quick-info-column {

            min-width: 0;

        }


        .quick-info-list {

            background: #f8f9fa;

            border: 1px solid #e3e6ea;

            border-radius: 8px;

            overflow: hidden;

        }


        .quick-info-row {

            display: flex;

            align-items: flex-start;

            justify-content: space-between;

            gap: 0;

            padding: 8px 10px;

            border-bottom: 1px solid #e9ecef;

            min-height: 18px;

        }


        .quick-info-row:last-child {

            border-bottom: 0;

        }


        .quick-info-label {

            font-size: 11px;

            font-weight: 600;

            color: #858b93;

            flex-shrink: 0;

        }


        .quick-info-value {

            font-size: 12px;

            font-weight: 600;

            color: #212529;

            text-align: right;

            word-break: break-word;

            overflow-wrap: anywhere;

        }


        /* =========================================================
                                                                                                       REMARK HISTORY
                                                                                                    ========================================================= */

        .remarks-history {

            max-height: 220px;

            overflow-y: auto;

            overflow-x: hidden;

            padding-right: 2px;

        }


        .remark-history-item {

            background: #f8f9fa;

            border: 1px solid #e5e7eb;

            border-radius: 6px;

            padding: 1px 1px;

            margin-bottom: 1px;

            text-align: left;

        }


        .remark-text {

            display: block;

            width: 100%;

            font-size: 12px;

            font-weight: 600;

            color: #333;

            line-height: 1;

            text-align: left;

            white-space: pre-wrap;

            word-break: break-word;

            margin: 0 0 6px 0;

        }


        .remark-history-footer {

            display: flex;

            align-items: center;

            justify-content: space-between;

            width: 100%;

            gap: 10px;

            min-width: 0;

            line-height: 1.2;

        }


        .remark-type {

            flex: 1 1 auto;

            min-width: 0;

            font-size: 10px;

            font-weight: 600;

            color: #0d6efd;

            text-align: left;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;

        }


        .remark-meta {

            flex: 0 0 auto;

            font-size: 10px;

            color: #999;

            text-align: right;

            white-space: nowrap;

            margin: 0;

        }


        .remark-meta i {

            font-size: 9px;

            margin-right: 2px;

        }


        /* =========================================================
                                                                                                       RESPONSIVE
                                                                                                    ========================================================= */

        @media (max-width: 991px) {

            .candidate-kanban-board {

                grid-template-columns: 1fr;

            }

        }


        @media (max-width: 576px) {

            #candidateQuickActionSidebar {

                width: 100% !important;

            }


            .candidate-kanban-header {

                font-size: 16px;

            }


            .quick-info-wrapper {

                grid-template-columns: 1fr;

                gap: 10px;

            }


            .remark-meta {

                font-size: 9px;

            }


            .candidate-card-footer {

                font-size: 9px;

            }


            .candidate-card-footer i {

                font-size: 10px;

            }

        }
    </style>
@endpush


{{-- =========================================================
SCRIPTS
========================================================= --}}
@push('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {


            /* =========================================================
               MULTI SELECT FILTER

               IMPORTANT:
               Each filter now has ONE checkbox:

               [✓] Select All

               Checked:
               -> all options selected

               Unchecked:
               -> all options deselected

               If user manually removes one option:
               -> Select All becomes partially selected

               If user selects all manually:
               -> Select All becomes checked
            ========================================================== */

            const multiSelectFilters =
                document.querySelectorAll('.multi-select-filter');


            multiSelectFilters.forEach(function(filter) {


                const button =
                    filter.querySelector('.multi-select-button');


                const dropdown =
                    filter.querySelector('.multi-select-dropdown');


                const searchInput =
                    filter.querySelector('.multi-select-search-input');


                const options =
                    filter.querySelectorAll('.multi-select-option');


                const selectAllCheckbox =
                    filter.querySelector('.select-all-checkbox-input');


                const buttonText =
                    filter.querySelector('.multi-select-button-text');


                /* =====================================================
                   GET DEFAULT TEXT
                ====================================================== */

                function getDefaultText() {

                    if (filter.dataset.filter === 'recruiter') {

                        return 'Select Recruiter';

                    }

                    if (filter.dataset.filter === 'customer') {

                        return 'Select Customer';

                    }

                    return 'Select Job Position';

                }


                /* =====================================================
                   UPDATE SELECT ALL CHECKBOX

                   This checks how many options are selected.
                ====================================================== */

                function updateSelectAllState() {

                    const allCheckboxes =
                        Array.from(
                            filter.querySelectorAll(
                                '.multi-select-option input[type="checkbox"]'
                            )
                        );


                    const checkedCheckboxes =
                        allCheckboxes.filter(function(checkbox) {

                            return checkbox.checked;

                        });


                    /*
                     * No options available.
                     */
                    if (allCheckboxes.length === 0) {

                        selectAllCheckbox.checked = false;

                        selectAllCheckbox.classList.remove(
                            'indeterminate'
                        );

                        return;

                    }


                    /*
                     * ALL selected.
                     */
                    if (
                        checkedCheckboxes.length ===
                        allCheckboxes.length
                    ) {

                        selectAllCheckbox.checked = true;

                        selectAllCheckbox.classList.remove(
                            'indeterminate'
                        );

                        return;

                    }


                    /*
                     * NONE selected.
                     */
                    if (
                        checkedCheckboxes.length === 0
                    ) {

                        selectAllCheckbox.checked = false;

                        selectAllCheckbox.classList.remove(
                            'indeterminate'
                        );

                        return;

                    }


                    /*
                     * SOME selected.

                     * Browser native indeterminate property
                     * is also enabled.
                     */
                    selectAllCheckbox.checked = false;

                    selectAllCheckbox.indeterminate = true;

                    selectAllCheckbox.classList.add(
                        'indeterminate'
                    );

                }


                /* =====================================================
                   UPDATE BUTTON TEXT
                ====================================================== */

                function updateButtonText() {

                    const checked =
                        filter.querySelectorAll(
                            '.multi-select-option input[type="checkbox"]:checked'
                        );


                    if (checked.length === 0) {

                        buttonText.textContent =
                            getDefaultText();

                        updateSelectAllState();

                        return;

                    }


                    /*
                     * If every option is selected,
                     * show "All Selected".
                     */
                    const total =
                        filter.querySelectorAll(
                            '.multi-select-option input[type="checkbox"]'
                        ).length;


                    if (
                        total > 0 &&
                        checked.length === total
                    ) {

                        buttonText.textContent =
                            'All Selected';

                    } else {

                        buttonText.textContent =
                            checked.length + ' Selected';

                    }


                    updateSelectAllState();

                }


                /* =====================================================
                   OPEN / CLOSE DROPDOWN
                ====================================================== */

                button.addEventListener('click', function(event) {

                    event.preventDefault();

                    event.stopPropagation();


                    /*
                     * Close all other dropdowns.
                     */
                    document
                        .querySelectorAll(
                            '.multi-select-dropdown.show'
                        )
                        .forEach(function(otherDropdown) {

                            if (
                                otherDropdown !== dropdown
                            ) {

                                otherDropdown.classList.remove(
                                    'show'
                                );


                                const otherButton =
                                    otherDropdown
                                    .closest(
                                        '.multi-select-filter'
                                    )
                                    .querySelector(
                                        '.multi-select-button'
                                    );


                                otherButton.classList.remove(
                                    'active'
                                );

                            }

                        });


                    /*
                     * Toggle current dropdown.
                     */
                    dropdown.classList.toggle(
                        'show'
                    );


                    button.classList.toggle(
                        'active',
                        dropdown.classList.contains('show')
                    );


                    /*
                     * Automatically focus search box.
                     */
                    if (
                        dropdown.classList.contains('show')
                    ) {

                        setTimeout(function() {

                            searchInput.focus();

                        }, 50);

                    }

                });


                /* =====================================================
                   INDIVIDUAL CHECKBOX CHANGE
                ====================================================== */

                options.forEach(function(option) {

                    const checkbox =
                        option.querySelector(
                            'input[type="checkbox"]'
                        );


                    checkbox.addEventListener(
                        'change',
                        function() {

                            updateButtonText();

                        }
                    );

                });


                /* =====================================================
                   SELECT ALL CHECKBOX

                   CHECKED:
                   -> Select every option

                   UNCHECKED:
                   -> Deselect every option
                ====================================================== */

                selectAllCheckbox.addEventListener(
                    'change',
                    function(event) {

                        event.stopPropagation();


                        /*
                         * Clear indeterminate state.
                         */
                        this.indeterminate = false;

                        this.classList.remove(
                            'indeterminate'
                        );


                        const shouldSelect =
                            this.checked;


                        options.forEach(function(option) {

                            /*
                             * We select/deselect ALL options,
                             * not only visible search results.

                             * This makes Select All work exactly
                             * like the Task filter.
                             */
                            const checkbox =
                                option.querySelector(
                                    'input[type="checkbox"]'
                                );


                            checkbox.checked =
                                shouldSelect;

                        });


                        updateButtonText();

                    }
                );


                /* =====================================================
                   SEARCH INSIDE DROPDOWN
                ====================================================== */

                searchInput.addEventListener(
                    'input',
                    function() {

                        const search =
                            this.value
                            .toLowerCase()
                            .trim();


                        let visibleCount = 0;


                        options.forEach(function(option) {

                            const text =
                                option
                                .querySelector(
                                    '.multi-select-option-text'
                                )
                                .textContent
                                .toLowerCase();


                            if (
                                search === '' ||
                                text.includes(search)
                            ) {

                                option.classList.remove(
                                    'hidden-option'
                                );

                                visibleCount++;

                            } else {

                                option.classList.add(
                                    'hidden-option'
                                );

                            }

                        });


                        /*
                         * Show "No results found".
                         */
                        let noResult =
                            dropdown.querySelector(
                                '.multi-select-no-result'
                            );


                        if (visibleCount === 0) {

                            if (!noResult) {

                                noResult =
                                    document.createElement(
                                        'div'
                                    );


                                noResult.className =
                                    'multi-select-no-result';


                                noResult.innerHTML =
                                    '<i class="fa fa-search me-1"></i> No results found';


                                dropdown
                                    .querySelector(
                                        '.multi-select-options'
                                    )
                                    .appendChild(
                                        noResult
                                    );

                            }

                        } else {

                            if (noResult) {

                                noResult.remove();

                            }

                        }

                    }
                );


                /*
                 * Initialize state.

                 * Because Blade has already checked all options
                 * on first page load, this will show:
                 *
                 * All Selected
                 *
                 * and Select All checkbox will be ticked.
                 */
                updateButtonText();

            });


            /* =========================================================
               CLOSE FILTER DROPDOWN WHEN CLICKING OUTSIDE
            ========================================================== */

            document.addEventListener(
                'click',
                function(event) {

                    if (
                        !event.target.closest(
                            '.multi-select-filter'
                        )
                    ) {

                        document
                            .querySelectorAll(
                                '.multi-select-dropdown.show'
                            )
                            .forEach(function(dropdown) {

                                dropdown.classList.remove(
                                    'show'
                                );


                                const button =
                                    dropdown
                                    .closest(
                                        '.multi-select-filter'
                                    )
                                    .querySelector(
                                        '.multi-select-button'
                                    );


                                button.classList.remove(
                                    'active'
                                );

                            });

                    }

                }
            );


            /* =========================================================
               QUICK ACTION
            ========================================================== */

            let draggedCard = null;

            let sourceColumn = null;

            let currentCandidateId = null;


            document
                .querySelectorAll('.quick-action-btn')
                .forEach(function(button) {

                    button.addEventListener(
                        'click',
                        function(event) {

                            event.preventDefault();

                            event.stopPropagation();


                            currentCandidateId =
                                this.getAttribute(
                                    'data-id'
                                );


                            loadCandidateQuickAction(
                                currentCandidateId
                            );

                        }
                    );

                });


            /* =========================================================
               LOAD CANDIDATE
            ========================================================== */

            function loadCandidateQuickAction(id) {

                fetch(
                        "{{ url('/candidates') }}/" +
                        id +
                        "/kanban-task"
                    )
                    .then(function(response) {

                        if (!response.ok) {

                            throw new Error(
                                'Unable to load candidate'
                            );

                        }

                        return response.json();

                    })
                    .then(function(data) {

                        if (!data.success) {

                            throw new Error(
                                data.message ||
                                'Unable to load candidate'
                            );

                        }


                        const candidate =
                            data.candidate;


                        document.getElementById(
                                'qa_candidate_name'
                            ).innerText =
                            candidate.name || '-';


                        document.getElementById(
                                'qa_candidate_email'
                            ).innerText =
                            candidate.email || '-';


                        document.getElementById(
                                'qa_candidate_mobile'
                            ).innerText =
                            candidate.mobile || '-';


                        document.getElementById(
                                'qa_candidate_customer'
                            ).innerText =
                            candidate.customer || '-';


                        document.getElementById(
                                'qa_candidate_position'
                            ).innerText =
                            candidate.position || '-';


                        document.getElementById(
                                'qa_status'
                            ).value =
                            candidate.status ||
                            'Under Discussion';


                        document.getElementById(
                                'qa_interview_date'
                            ).value =
                            candidate.interview_date || '';


                        document.getElementById(
                                'qa_interview_level'
                            ).value =
                            candidate.interview_level || '';


                        document.getElementById(
                            'qa_remarks'
                        ).value = '';


                        document.getElementById(
                                'qa_remark_type'
                            ).value =
                            'Candidate Update';


                        renderRemarkHistory(
                            candidate.remarks || []
                        );


                        const sidebarElement =
                            document.getElementById(
                                'candidateQuickActionSidebar'
                            );


                        const sidebar =
                            bootstrap.Offcanvas.getOrCreateInstance(
                                sidebarElement
                            );


                        sidebar.show();

                    })
                    .catch(function(error) {

                        console.error(error);


                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text: 'Unable to load candidate details.'

                        });

                    });

            }


            /* =========================================================
               REMARK HISTORY
            ========================================================== */

            function renderRemarkHistory(remarks) {

                const container =
                    document.getElementById(
                        'qa_remarks_history'
                    );


                const count =
                    document.getElementById(
                        'qa_remark_count'
                    );


                count.innerText =
                    remarks.length;


                if (
                    !remarks ||
                    remarks.length === 0
                ) {

                    container.innerHTML = `

                <div class="text-center text-muted py-3">

                    <i class="fa fa-history me-1"></i>

                    No remarks found.

                </div>

            `;

                    return;

                }


                let html = '';


                remarks.forEach(function(remark) {

                    html += `

                <div class="remark-history-item">

                    <div class="remark-text">

                        ${escapeHtml(
                            remark.remarks || ''
                        )}

                    </div>


                    <div class="remark-history-footer">

                        <span class="remark-type">

                            ${escapeHtml(
                                remark.type ||
                                'Candidate Update'
                            )}

                        </span>


                        <span class="remark-meta">

                            <i class="fa fa-user"></i>

                            ${escapeHtml(
                                remark.created_by ||
                                'Unknown'
                            )}

                            -

                            ${escapeHtml(
                                remark.created_at ||
                                'Just now'
                            )}

                        </span>

                    </div>

                </div>

            `;

                });


                container.innerHTML =
                    html;

            }


            /* =========================================================
               ESCAPE HTML
            ========================================================== */

            function escapeHtml(value) {

                const div =
                    document.createElement('div');

                div.textContent =
                    value;

                return div.innerHTML;

            }


            /* =========================================================
               SIDEBAR SAVE
            ========================================================== */

            document
                .getElementById(
                    'candidateQuickActionForm'
                )
                .addEventListener(
                    'submit',
                    function(event) {

                        event.preventDefault();


                        if (!currentCandidateId) {

                            return;

                        }


                        const button =
                            document.getElementById(
                                'qa_save_btn'
                            );


                        const originalText =
                            button.innerHTML;


                        button.disabled = true;


                        button.innerHTML = `

                    <i class="fa fa-spinner fa-spin me-1"></i>
                    Saving...

                `;


                        const payload = {

                            status: document.getElementById(
                                'qa_status'
                            ).value,

                            interview_date: document.getElementById(
                                'qa_interview_date'
                            ).value,

                            interview_level: document.getElementById(
                                'qa_interview_level'
                            ).value,

                            remark_type: document.getElementById(
                                'qa_remark_type'
                            ).value,

                            remarks: document.getElementById(
                                'qa_remarks'
                            ).value

                        };


                        fetch(

                                "{{ url('/candidates') }}/" +
                                currentCandidateId +
                                "/kanban-quick-action",

                                {

                                    method: 'POST',

                                    headers: {

                                        'Content-Type': 'application/json',

                                        'Accept': 'application/json',

                                        'X-CSRF-TOKEN': document
                                            .querySelector(
                                                'meta[name="csrf-token"]'
                                            )
                                            .getAttribute(
                                                'content'
                                            )

                                    },

                                    body: JSON.stringify(
                                        payload
                                    )

                                }

                            )
                            .then(function(response) {

                                return response.json()
                                    .then(function(data) {

                                        if (!response.ok) {

                                            throw new Error(
                                                data.message ||
                                                'Update failed'
                                            );

                                        }

                                        return data;

                                    });

                            })
                            .then(function(data) {

                                if (data.remark) {

                                    const container =
                                        document.getElementById(
                                            'qa_remarks_history'
                                        );


                                    const existing =
                                        container.querySelector(
                                            '.remark-history-item'
                                        );


                                    if (!existing) {

                                        container.innerHTML = '';

                                    }


                                    const item =
                                        document.createElement(
                                            'div'
                                        );


                                    item.className =
                                        'remark-history-item';


                                    item.innerHTML = `

                            <div class="remark-text">

                                ${escapeHtml(
                                    data.remark.remarks || ''
                                )}

                            </div>


                            <div class="remark-history-footer">

                                <span class="remark-type">

                                    ${escapeHtml(
                                        data.remark.type ||
                                        'Candidate Update'
                                    )}

                                </span>


                                <span class="remark-meta">

                                    <i class="fa fa-user"></i>

                                    ${escapeHtml(
                                        data.remark.created_by ||
                                        'Unknown'
                                    )}

                                    -

                                    ${escapeHtml(
                                        data.remark.created_at ||
                                        'Just now'
                                    )}

                                </span>

                            </div>

                        `;


                                    container.prepend(item);


                                    const count =
                                        document.getElementById(
                                            'qa_remark_count'
                                        );


                                    count.innerText =
                                        parseInt(
                                            count.innerText || '0'
                                        ) + 1;

                                }


                                const card =
                                    document.querySelector(
                                        '.candidate-card[data-id="' +
                                        currentCandidateId +
                                        '"]'
                                    );


                                if (
                                    card &&
                                    data.candidate
                                ) {

                                    const newStatus =
                                        data.candidate.status;


                                    const newColumn =
                                        document.querySelector(
                                            '.kanban-cards[data-status="' +
                                            newStatus +
                                            '"]'
                                        );


                                    if (
                                        newColumn &&
                                        card.parentElement !==
                                        newColumn
                                    ) {

                                        newColumn.insertBefore(
                                            card,
                                            newColumn.firstChild
                                        );


                                        updateKanbanCounts();

                                    }

                                }


                                document.getElementById(
                                    'qa_remarks'
                                ).value = '';


                                Swal.fire({

                                    toast: true,

                                    position: 'top-end',

                                    icon: 'success',

                                    title: data.message ||
                                        'Candidate updated successfully.',

                                    showConfirmButton: false,

                                    timer: 2200,

                                    timerProgressBar: true

                                });


                                button.disabled =
                                    false;


                                button.innerHTML =
                                    originalText;

                            })
                            .catch(function(error) {

                                console.error(error);


                                Swal.fire({

                                    icon: 'error',

                                    title: 'Error',

                                    text: error.message ||
                                        'Candidate could not be updated.'

                                });


                                button.disabled =
                                    false;


                                button.innerHTML =
                                    originalText;

                            });

                    }
                );


            /* =========================================================
               INLINE QUICK ACTION OPEN
            ========================================================== */

            document
                .querySelectorAll(
                    '.inline-quick-action-btn'
                )
                .forEach(function(button) {

                    button.addEventListener(
                        'click',
                        function(event) {

                            event.preventDefault();

                            event.stopPropagation();


                            const card =
                                this.closest(
                                    '.candidate-card'
                                );


                            const form =
                                card.querySelector(
                                    '.inline-quick-action-form'
                                );


                            document
                                .querySelectorAll(
                                    '.inline-quick-action-form'
                                )
                                .forEach(
                                    function(otherForm) {

                                        if (
                                            otherForm !==
                                            form
                                        ) {

                                            otherForm.classList.add(
                                                'd-none'
                                            );

                                        }

                                    }
                                );


                            form.classList.toggle(
                                'd-none'
                            );

                        }
                    );

                });


            /* =========================================================
               INLINE CANCEL
            ========================================================== */

            document
                .querySelectorAll(
                    '.inline-quick-cancel'
                )
                .forEach(function(button) {

                    button.addEventListener(
                        'click',
                        function(event) {

                            event.preventDefault();

                            event.stopPropagation();


                            const card =
                                this.closest(
                                    '.candidate-card'
                                );


                            const form =
                                card.querySelector(
                                    '.inline-quick-action-form'
                                );


                            form.classList.add(
                                'd-none'
                            );


                            form.querySelector(
                                '.inline-remarks'
                            ).value = '';

                        }
                    );

                });


            /* =========================================================
               INLINE QUICK ACTION SAVE
            ========================================================== */

            document
                .querySelectorAll(
                    '.inline-quick-save'
                )
                .forEach(function(button) {

                    button.addEventListener(
                        'click',
                        function(event) {

                            event.preventDefault();

                            event.stopPropagation();


                            const candidateId =
                                this.getAttribute(
                                    'data-id'
                                );


                            const card =
                                this.closest(
                                    '.candidate-card'
                                );


                            const form =
                                card.querySelector(
                                    '.inline-quick-action-form'
                                );


                            const remarkType =
                                form.querySelector(
                                    '.inline-remark-type'
                                ).value;


                            const remarks =
                                form.querySelector(
                                    '.inline-remarks'
                                ).value.trim();


                            if (!remarks) {

                                Swal.fire({

                                    icon: 'warning',

                                    title: 'Remarks Required',

                                    text: 'Please enter remarks before saving.'

                                });

                                return;

                            }


                            const saveButton =
                                this;


                            const originalText =
                                saveButton.innerHTML;


                            saveButton.disabled =
                                true;


                            saveButton.innerHTML = `

                        <i class="fa fa-spinner fa-spin me-1"></i>
                        Saving...

                    `;


                            fetch(

                                    "{{ url('/candidates') }}/" +
                                    candidateId +
                                    "/kanban-quick-action",

                                    {

                                        method: 'POST',

                                        headers: {

                                            'Content-Type': 'application/json',

                                            'Accept': 'application/json',

                                            'X-CSRF-TOKEN': document
                                                .querySelector(
                                                    'meta[name="csrf-token"]'
                                                )
                                                .getAttribute(
                                                    'content'
                                                )

                                        },

                                        body: JSON.stringify({

                                            status: card
                                                .closest(
                                                    '.kanban-cards'
                                                )
                                                .getAttribute(
                                                    'data-status'
                                                ),

                                            remark_type: remarkType,

                                            remarks: remarks

                                        })

                                    }

                                )
                                .then(function(response) {

                                    return response.json()
                                        .then(function(data) {

                                            if (!response.ok) {

                                                throw new Error(
                                                    data.message ||
                                                    'Remark could not be saved.'
                                                );

                                            }

                                            return data;

                                        });

                                })
                                .then(function(data) {

                                    form.querySelector(
                                        '.inline-remarks'
                                    ).value = '';


                                    form.classList.add(
                                        'd-none'
                                    );


                                    Swal.fire({

                                        toast: true,

                                        position: 'top-end',

                                        icon: 'success',

                                        title: data.message ||
                                            'Remark saved successfully.',

                                        showConfirmButton: false,

                                        timer: 2200,

                                        timerProgressBar: true

                                    });

                                })
                                .catch(function(error) {

                                    console.error(error);


                                    Swal.fire({

                                        icon: 'error',

                                        title: 'Error',

                                        text: error.message ||
                                            'Remark could not be saved.'

                                    });

                                })
                                .finally(function() {

                                    saveButton.disabled =
                                        false;


                                    saveButton.innerHTML =
                                        originalText;

                                });

                        }
                    );

                });


            /* =========================================================
               DRAG START
            ========================================================== */

            document
                .querySelectorAll(
                    '.candidate-card'
                )
                .forEach(function(card) {

                    card.addEventListener(
                        'dragstart',
                        function(event) {

                            draggedCard =
                                card;


                            sourceColumn =
                                card.parentElement;


                            card.classList.add(
                                'dragging'
                            );


                            event.dataTransfer
                                .effectAllowed =
                                'move';


                            event.dataTransfer
                                .setData(
                                    'text/plain',
                                    card.getAttribute(
                                        'data-id'
                                    )
                                );

                        }
                    );


                    card.addEventListener(
                        'dragend',
                        function() {

                            card.classList.remove(
                                'dragging'
                            );


                            document
                                .querySelectorAll(
                                    '.kanban-cards'
                                )
                                .forEach(
                                    function(column) {

                                        column.classList.remove(
                                            'drag-over'
                                        );

                                    }
                                );

                        }
                    );

                });


            /* =========================================================
               KANBAN COLUMNS
            ========================================================== */

            document
                .querySelectorAll(
                    '.kanban-cards'
                )
                .forEach(function(column) {

                    column.addEventListener(
                        'dragenter',
                        function(event) {

                            event.preventDefault();

                            this.classList.add(
                                'drag-over'
                            );

                        }
                    );


                    column.addEventListener(
                        'dragover',
                        function(event) {

                            event.preventDefault();

                            event.dataTransfer
                                .dropEffect =
                                'move';

                            this.classList.add(
                                'drag-over'
                            );

                        }
                    );


                    column.addEventListener(
                        'dragleave',
                        function(event) {

                            if (
                                !this.contains(
                                    event.relatedTarget
                                )
                            ) {

                                this.classList.remove(
                                    'drag-over'
                                );

                            }

                        }
                    );


                    column.addEventListener(
                        'drop',
                        function(event) {

                            event.preventDefault();


                            this.classList.remove(
                                'drag-over'
                            );


                            if (!draggedCard) {

                                return;

                            }


                            const candidateId =
                                draggedCard.getAttribute(
                                    'data-id'
                                );


                            const newStatus =
                                this.getAttribute(
                                    'data-status'
                                );


                            const oldColumn =
                                sourceColumn;


                            if (
                                oldColumn ===
                                this
                            ) {

                                return;

                            }


                            this.insertBefore(
                                draggedCard,
                                this.firstChild
                            );


                            updateKanbanCounts();


                            fetch(

                                    "{{ url('/candidates') }}/" +
                                    candidateId +
                                    "/update-kanban-status",

                                    {

                                        method: 'POST',

                                        headers: {

                                            'Content-Type': 'application/json',

                                            'Accept': 'application/json',

                                            'X-CSRF-TOKEN': document
                                                .querySelector(
                                                    'meta[name="csrf-token"]'
                                                )
                                                .getAttribute(
                                                    'content'
                                                )

                                        },

                                        body: JSON.stringify({

                                            status: newStatus

                                        })

                                    }

                                )
                                .then(function(response) {

                                    if (!response.ok) {

                                        throw new Error(
                                            'Status update failed'
                                        );

                                    }

                                    return response.json();

                                })
                                .then(function(data) {

                                    console.log(data);

                                    draggedCard =
                                        null;

                                    sourceColumn =
                                        null;

                                })
                                .catch(function(error) {

                                    console.error(error);


                                    if (oldColumn) {

                                        oldColumn.insertBefore(
                                            draggedCard,
                                            oldColumn.firstChild
                                        );

                                    }


                                    updateKanbanCounts();


                                    Swal.fire({

                                        icon: 'error',

                                        title: 'Update Failed',

                                        text: 'Candidate status could not be updated.'

                                    });


                                    draggedCard =
                                        null;

                                    sourceColumn =
                                        null;

                                });

                        }

                    );

                });


            /* =========================================================
               UPDATE KANBAN COUNTS
            ========================================================== */

            function updateKanbanCounts() {

                document
                    .querySelectorAll(
                        '.candidate-kanban-column'
                    )
                    .forEach(function(column) {

                        const cards =
                            column.querySelectorAll(
                                '.candidate-card'
                            );


                        const badge =
                            column.querySelector(
                                '.kanban-count'
                            );


                        if (badge) {

                            badge.innerText =
                                cards.length;

                        }

                    });

            }

        });
    </script>


    {{-- =========================================================
SUCCESS MESSAGE
========================================================= --}}
    @if (session('success'))
        <script>
            document.addEventListener(
                'DOMContentLoaded',
                function() {

                    Swal.fire({

                        toast: true,

                        position: 'top-end',

                        icon: 'success',

                        title: @json(session('success')),

                        showConfirmButton: false,

                        timer: 2500,

                        timerProgressBar: true

                    });

                }
            );
        </script>
    @endif

@endpush
