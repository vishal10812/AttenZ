@extends('layouts.app')

@section('title', 'Candidate - Job Mapping')

@push('styles')
    {{-- =========================================================
        SELECT2 CSS
        Only used for searchable Customer and Job Position
    ========================================================== --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <style>
        /* =========================================================
                                                               EXISTING PAGE DESIGN
                                                               Do not change existing layout
                                                            ========================================================== */

        .candidate-card {
            border: 0;
            border-radius: 6px;
        }

        .candidate-card .card-header {
            background: #fff;
            border-bottom: 1px solid #dee2e6;
            padding: 12px 20px;
        }

        .candidate-card .card-header h3 {
            margin: 0;
            font-size: 30px;
            font-weight: 500;
            color: #0b1f35;
        }

        .candidate-card .card-body {
            padding: 22px 35px;
        }

        .candidate-card .form-label {
            font-size: 19px;
            font-weight: 600;
            color: #111;
            margin-bottom: 8px;
        }

        .candidate-card .form-control,
        .candidate-card .form-select {
            height: 48px;
            min-height: 48px;
            border: 1px solid #d9dee5;
            border-radius: 6px;
            font-size: 18px;
            color: #34495e;
            padding: 8px 15px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, .06);
        }

        .candidate-card textarea.form-control {
            height: auto;
            min-height: 100px;
        }

        .candidate-card .input-group-text {
            height: 48px;
            background: #f8f9fa;
            border: 1px solid #d9dee5;
            font-size: 18px;
        }

        .candidate-card .input-group .form-control {
            box-shadow: 0 2px 5px rgba(0, 0, 0, .06);
        }


        /* =========================================================
                                                               SELECT2
                                                               Match exactly with existing input/select size
                                                            ========================================================== */

        #customer_id+.select2-container,
        #customer_job_id+.select2-container {
            width: 100% !important;
        }

        #customer_id+.select2-container .select2-selection--single,
        #customer_job_id+.select2-container .select2-selection--single {

            height: 48px !important;
            min-height: 48px !important;

            border: 1px solid #d9dee5 !important;
            border-radius: 6px !important;

            background: #fff !important;

            box-shadow: 0 2px 5px rgba(0, 0, 0, .06) !important;

            display: flex !important;
            align-items: center !important;

            padding: 0 15px !important;
        }


        /* Select2 selected text */

        #customer_id+.select2-container .select2-selection__rendered,

        #customer_job_id+.select2-container .select2-selection__rendered {

            color: #34495e !important;

            font-size: 18px !important;

            line-height: 46px !important;

            padding-left: 0 !important;

            padding-right: 30px !important;
        }


        /* Select2 arrow */

        #customer_id+.select2-container .select2-selection__arrow,

        #customer_job_id+.select2-container .select2-selection__arrow {

            height: 46px !important;

            right: 8px !important;

            top: 1px !important;
        }


        /* =========================================================
                                                               SELECT2 DROPDOWN
                                                            ========================================================== */

        .select2-dropdown {

            border: 1px solid #d9dee5 !important;

            border-radius: 6px !important;

            overflow: hidden !important;

            z-index: 99999 !important;
        }


        /* Search box */

        .select2-search--dropdown {

            padding: 8px !important;

            background: #fff !important;
        }

        .select2-search--dropdown .select2-search__field {

            height: 38px !important;

            border: 1px solid #d9dee5 !important;

            border-radius: 5px !important;

            padding: 6px 10px !important;

            font-size: 16px !important;

            outline: none !important;
        }


        /* Dropdown options */

        .select2-results__option {

            padding: 9px 12px !important;

            font-size: 16px !important;

            color: #34495e;
        }

        .select2-results__option--highlighted {

            background-color: #0d6efd !important;

            color: #fff !important;
        }


        /* =========================================================
                                                               VALIDATION
                                                            ========================================================== */

        .select2-container.is-invalid .select2-selection--single {

            border-color: #dc3545 !important;
        }


        /* =========================================================
                                                               REMARK HISTORY
                                                            ========================================================== */

        .remarks-history-box {

            max-height: 300px;

            overflow-y: auto;

            border: 1px solid #dee2e6;

            border-radius: 6px;

            background: #fff;
        }


        /* =========================================================
                                                               BUTTONS
                                                            ========================================================== */

        .candidate-card .btn {

            height: 44px;

            padding-left: 20px;

            padding-right: 20px;

            font-size: 16px;
        }
    </style>
@endpush


@section('content')

    <div class="container-fluid">

        {{-- =========================================================
        MAIN CARD
    ========================================================== --}}

        <div class="card candidate-card shadow-sm">

            {{-- =====================================================
            HEADER
        ====================================================== --}}

            <div class="card-header">

                <h3>
                    Candidate - Job Mapping
                </h3>

            </div>


            {{-- =====================================================
            BODY
        ====================================================== --}}

            <div class="card-body">

                {{-- =================================================
                FORM
            ================================================== --}}

                <form method="POST"
                    action="{{ isset($candidate) ? route('candidates.update', $candidate->id) : route('candidates.store') }}"
                    enctype="multipart/form-data">

                    @csrf

                    @if (isset($candidate))
                        @method('PUT')
                    @endif


                    <div class="row gx-4 gy-2">


                        {{-- =================================================
                        CUSTOMER
                        SEARCHABLE
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">

                                Customer

                                <span class="text-danger">*</span>

                            </label>

                            <select name="customer_id" id="customer_id"
                                class="form-select @error('customer_id') is-invalid @enderror">

                                <option value="">
                                    -- Select Customer --
                                </option>

                                {{-- =================================================
                                IMPORTANT:
                                No status filter here.
                                All customers passed by controller are shown.
                            ================================================== --}}

                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ old('customer_id', $candidate->customer_id ?? '') == $customer->id ? 'selected' : '' }}>

                                        {{ $customer->customer }}

                                    </option>
                                @endforeach

                            </select>

                            @error('customer_id')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- =================================================
                        JOB POSITION
                        SEARCHABLE
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">

                                Job Position

                                <span class="text-danger">*</span>

                            </label>

                            <select name="customer_job_id" id="customer_job_id"
                                class="form-select @error('customer_job_id') is-invalid @enderror">

                                <option value="">
                                    -- Select Job Position --
                                </option>

                            </select>

                            @error('customer_job_id')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- =================================================
                        CANDIDATE NAME
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">

                                Candidate Name

                                <span class="text-danger">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="fa fa-user"></i>

                                </span>

                                <input type="text" name="candidate_name" class="form-control"
                                    value="{{ old('candidate_name', $candidate->candidate_name ?? '') }}"
                                    placeholder="Enter candidate name">

                            </div>

                            @error('candidate_name')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- =================================================
                        MOBILE
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">

                                Mobile

                                <span class="text-danger">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="fa fa-phone"></i>

                                </span>

                                <input type="text" name="mobile" class="form-control"
                                    value="{{ old('mobile', $candidate->mobile ?? '') }}" placeholder="+91 9876543210">

                            </div>

                            @error('mobile')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- =================================================
                        EMAIL
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">
                                Email Address
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="fa fa-envelope"></i>

                                </span>

                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $candidate->email ?? '') }}" placeholder="john@example.com">

                            </div>

                        </div>


                        {{-- =================================================
                        GENDER
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">
                                Gender
                            </label>

                            <select name="gender" class="form-select">

                                <option value="Male"
                                    {{ old('gender', $candidate->gender ?? 'Male') == 'Male' ? 'selected' : '' }}>
                                    Male
                                </option>

                                <option value="Female"
                                    {{ old('gender', $candidate->gender ?? '') == 'Female' ? 'selected' : '' }}>
                                    Female
                                </option>

                                <option value="Other"
                                    {{ old('gender', $candidate->gender ?? '') == 'Other' ? 'selected' : '' }}>
                                    Other
                                </option>

                            </select>

                        </div>


                        {{-- =================================================
                        CURRENT COMPANY
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">
                                Current Company
                            </label>

                            <input type="text" name="current_company" class="form-control"
                                value="{{ old('current_company', $candidate->current_company ?? '') }}"
                                placeholder="ABC Technologies">

                        </div>


                        {{-- =================================================
                        SKILLS
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">
                                Skills
                            </label>

                            <input type="text" name="skill" class="form-control"
                                value="{{ old('skill', $candidate->skill ?? '') }}" placeholder="Laravel, PHP, MySQL">

                        </div>


                        {{-- =================================================
                        NOTICE PERIOD
                    ================================================== --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Notice Period
                            </label>

                            <select name="notice_period" class="form-select">

                                @php

                                    $noticePeriod = old('notice_period', $candidate->notice_period ?? 'Immediate');

                                @endphp

                                @foreach (['Immediate', 'Serving Notice', 'Under 15 Days', 'Under 30 Days', 'Under 60 Days', '60 Days and Above'] as $notice)
                                    <option value="{{ $notice }}" {{ $noticePeriod == $notice ? 'selected' : '' }}>

                                        {{ $notice }}

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- =================================================
                        LAST WORKING DAY
                    ================================================== --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Last Working Day
                            </label>

                            <input type="date" name="last_working_day" class="form-control"
                                value="{{ old(
                                    'last_working_day',
                                    isset($candidate->last_working_day) ? \Carbon\Carbon::parse($candidate->last_working_day)->format('Y-m-d') : '',
                                ) }}">

                        </div>


                        {{-- =================================================
                        TOTAL EXPERIENCE
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">
                                Total Experience
                            </label>

                            <div class="row g-2">

                                <div class="col-6">

                                    <select name="experience_years" class="form-select">

                                        @for ($i = 0; $i <= 35; $i++)
                                            <option value="{{ $i }}"
                                                {{ old('experience_years', $candidate->experience_years ?? 0) == $i ? 'selected' : '' }}>

                                                {{ $i }}
                                                Year{{ $i != 1 ? 's' : '' }}

                                            </option>
                                        @endfor

                                    </select>

                                </div>

                                <div class="col-6">

                                    <select name="experience_months" class="form-select">

                                        @for ($i = 0; $i <= 11; $i++)
                                            <option value="{{ $i }}"
                                                {{ old('experience_months', $candidate->experience_months ?? 0) == $i ? 'selected' : '' }}>

                                                {{ $i }}
                                                Month{{ $i != 1 ? 's' : '' }}

                                            </option>
                                        @endfor

                                    </select>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                        JOINING DATE
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">
                                Joining Date
                            </label>

                            <input type="date" name="joining_date" class="form-control"
                                value="{{ old(
                                    'joining_date',
                                    isset($candidate->joining_date) ? \Carbon\Carbon::parse($candidate->joining_date)->format('Y-m-d') : '',
                                ) }}">

                        </div>


                        {{-- =================================================
                        OFFER LETTER LINK
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">
                                Offer Letter Link
                            </label>

                            <input type="text" name="offer_path" class="form-control"
                                value="{{ old('offer_path', $candidate->offer_path ?? '') }}"
                                placeholder="https://drive.google.com/... or any URL">

                            @if (isset($candidate) && !empty($candidate->offer_path))
                                <small class="d-block mt-1">

                                    <a href="{{ $candidate->offer_path }}" target="_blank">

                                        <i class="fa fa-link"></i>
                                        Open Offer Letter

                                    </a>

                                </small>
                            @endif

                        </div>


                        {{-- =================================================
                        RELEVANT EXPERIENCE
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">
                                Relevant Experience
                            </label>

                            <div class="row g-2">

                                <div class="col-6">

                                    <select name="relevant_experience_years" class="form-select">

                                        @for ($i = 0; $i <= 35; $i++)
                                            <option value="{{ $i }}"
                                                {{ old('relevant_experience_years', $candidate->relevant_experience_years ?? 0) == $i ? 'selected' : '' }}>

                                                {{ $i }}
                                                Year{{ $i != 1 ? 's' : '' }}

                                            </option>
                                        @endfor

                                    </select>

                                </div>

                                <div class="col-6">

                                    <select name="relevant_experience_months" class="form-select">

                                        @for ($i = 0; $i <= 11; $i++)
                                            <option value="{{ $i }}"
                                                {{ old('relevant_experience_months', $candidate->relevant_experience_months ?? 0) == $i ? 'selected' : '' }}>

                                                {{ $i }}
                                                Month{{ $i != 1 ? 's' : '' }}

                                            </option>
                                        @endfor

                                    </select>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                        RESUME URL
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">
                                Resume URL / Path
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="fa fa-file"></i>

                                </span>

                                <input type="text" name="resume_path" class="form-control"
                                    value="{{ old('resume_path', $candidate->resume_path ?? '') }}"
                                    placeholder="Paste resume URL or path">

                            </div>

                        </div>


                        {{-- =================================================
                        CANDIDATE STATUS
                    ================================================== --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Candidate Status
                            </label>

                            <select name="status" class="form-select">

                                @foreach (['Mapped', 'Under Discussion', 'Shared with Customer', 'Under Interview', 'Offered', 'Selected', 'Screen Rejected', 'Joined', 'Back Out', 'Closed', 'Rejected', 'On Hold'] as $status)
                                    <option value="{{ $status }}"
                                        {{ old('status', $candidate->status ?? 'Mapped') == $status ? 'selected' : '' }}>

                                        {{ $status }}

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- =================================================
                        EDUCATION
                    ================================================== --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Education
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="fa fa-graduation-cap"></i>

                                </span>

                                <input type="text" name="education" class="form-control"
                                    value="{{ old('education', $candidate->education ?? '') }}"
                                    placeholder="Enter education">

                            </div>

                        </div>


                        {{-- =================================================
                        CURRENT LOCATION
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">
                                Current Location
                            </label>

                            <input type="text" name="current_location" class="form-control"
                                value="{{ old('current_location', $candidate->current_location ?? '') }}"
                                placeholder="E.g. Bangalore">

                        </div>


                        {{-- =================================================
                        PREFERRED LOCATION
                    ================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label">
                                Preferred Location
                            </label>

                            <input type="text" name="preferred_location" class="form-control"
                                value="{{ old('preferred_location', $candidate->preferred_location ?? '') }}"
                                placeholder="E.g. Bangalore, Hyderabad">

                        </div>


                        {{-- =================================================
                        CURRENT FIXED CTC
                    ================================================== --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Current Fixed CTC
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    ₹
                                </span>

                                <input type="text" name="current_fixed_ctc" class="form-control"
                                    value="{{ old('current_fixed_ctc', $candidate->current_fixed_ctc ?? '') }}"
                                    placeholder="5 LPA">

                            </div>

                        </div>


                        {{-- =================================================
                        CURRENT VARIABLE CTC
                    ================================================== --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Current Variable CTC
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    ₹
                                </span>

                                <input type="text" name="current_variable_ctc" class="form-control"
                                    value="{{ old('current_variable_ctc', $candidate->current_variable_ctc ?? '') }}"
                                    placeholder="2 LPA">

                            </div>

                        </div>


                        {{-- =================================================
                        EXPECTED CTC
                    ================================================== --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Expected CTC
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    ₹
                                </span>

                                <input type="text" name="expected_ctc" class="form-control"
                                    value="{{ old('expected_ctc', $candidate->expected_ctc ?? '') }}"
                                    placeholder="7 LPA">

                            </div>

                        </div>


                        {{-- =================================================
                        INTERVIEW DATE
                    ================================================== --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Interview Date
                            </label>

                            <input type="datetime-local" name="interview_date" class="form-control"
                                value="{{ old(
                                    'interview_date',
                                    isset($candidate->interview_date) ? \Carbon\Carbon::parse($candidate->interview_date)->format('Y-m-d\TH:i') : '',
                                ) }}">

                        </div>


                        {{-- =================================================
                        INTERVIEW LEVEL
                    ================================================== --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Interview Level
                            </label>

                            <select name="interview_level" class="form-select">

                                <option value="">
                                    -- Select --
                                </option>

                                @foreach (['L1', 'L2', 'Manager', 'C Level', 'HR'] as $level)
                                    <option value="{{ $level }}"
                                        {{ old('interview_level', $candidate->interview_level ?? '') == $level ? 'selected' : '' }}>

                                        {{ $level }}

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- =================================================
                        REMARK TYPE
                    ================================================== --}}

                        <div class="col-md-2">

                            <label class="form-label">
                                Remark Type
                            </label>

                            <select name="remark_type" class="form-select">

                                @foreach (['Candidate Update', 'Candidate Issue', 'Customer Update', 'Customer Issue', 'Interview Update', 'Offer Update', 'Delay', 'Escalation', 'Internal Note'] as $type)
                                    <option value="{{ $type }}"
                                        {{ old('remark_type', 'Candidate Update') == $type ? 'selected' : '' }}>

                                        {{ $type }}

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- =================================================
                        REMARKS
                    ================================================== --}}

                        @if (isset($candidate))
                            <div class="col-md-4">
                            @else
                                <div class="col-md-12">
                        @endif

                        <label class="form-label">
                            Remarks
                        </label>

                        <textarea name="remarks" rows="4" class="form-control" placeholder="Write new remark here...">{{ old('remarks') }}</textarea>

                    </div>


                    {{-- =================================================
                        REMARK HISTORY
                    ================================================== --}}

                    @if (isset($candidate))

                        <div class="col-md-8">

                            <label class="form-label">
                                Remarks History
                            </label>

                            <div class="remarks-history-box">

                                <table class="table table-sm table-hover align-middle mb-0">

                                    <thead class="table-light">

                                        <tr>

                                            <th>
                                                Type
                                            </th>

                                            <th>
                                                Remark
                                            </th>

                                            <th>
                                                Recruiter
                                            </th>

                                            <th>
                                                Created At
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse($candidate->remarkHistories ?? []
                                                                                                as $remark)
                                            <tr>

                                                <td>
                                                    {{ $remark->remark_type ?? '-' }}
                                                </td>

                                                <td>
                                                    {!! nl2br(e($remark->remarks ?? '')) !!}
                                                </td>

                                                <td>
                                                    {{ $remark->creator->name ?? '-' }}
                                                </td>

                                                <td>

                                                    @if ($remark->created_at)
                                                        {{ $remark->created_at->format('d M Y h:i A') }}
                                                    @else
                                                        -
                                                    @endif

                                                </td>

                                            </tr>

                                        @empty

                                            <tr>

                                                <td colspan="4" class="text-center text-muted py-3">

                                                    No remark history found.

                                                </td>

                                            </tr>
                                        @endforelse

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    @endif




                    {{-- =================================================
                         BUTTONS
                      ================================================== --}}

                    <div class="col-12 mt-3">

                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('candidates.index') }}" class="btn btn-secondary">

                                <i class="fa fa-arrow-left me-1"></i>
                                Cancel

                            </a>

                            <button type="submit" class="btn btn-primary">

                                <i class="fa fa-save me-1"></i>

                                {{ isset($candidate) ? 'Update Candidate' : 'Save Candidate' }}

                            </button>

                        </div>

                    </div>

            </div>

            </form>

        </div>

    </div>

    </div>

@endsection


@push('scripts')

    {{-- =========================================================
        SELECT2 JS
    ========================================================== --}}

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {


            /* =====================================================
               CUSTOMER SELECT2
               Search is ALWAYS enabled
            ====================================================== */

            $('#customer_id').select2({

                placeholder: '-- Select Customer --',

                allowClear: true,

                width: '100%',

                minimumResultsForSearch: 0

            });


            /* =====================================================
               JOB POSITION SELECT2
               Search is ALWAYS enabled
            ====================================================== */

            $('#customer_job_id').select2({

                placeholder: '-- Select Job Position --',

                allowClear: true,

                width: '100%',

                minimumResultsForSearch: 0

            });


            /* =====================================================
               ALL POSITIONS FROM CONTROLLER
            ====================================================== */

            let positions = @json($positions);


            /* =====================================================
               SAVED / OLD CUSTOMER
            ====================================================== */

            let selectedCustomer =
                @json(old('customer_id', $candidate->customer_id ?? ''));


            /* =====================================================
               SAVED / OLD JOB POSITION
            ====================================================== */

            let selectedPosition =
                @json(old('customer_job_id', $candidate->customer_job_id ?? ''));


            /* =====================================================
               LOAD JOB POSITIONS
            ====================================================== */

            function loadPositions(
                customerId,
                selectedJob = ''
            ) {

                let $jobSelect =
                    $('#customer_job_id');


                /* =================================================
                   Destroy Select2 before changing options
                ================================================== */

                if (
                    $jobSelect.hasClass(
                        'select2-hidden-accessible'
                    )
                ) {

                    $jobSelect.select2('destroy');

                }


                /* =================================================
                   Clear existing positions
                ================================================== */

                $jobSelect.empty();


                $jobSelect.append(
                    $('<option>', {

                        value: '',

                        text: '-- Select Job Position --'

                    })
                );


                /* =================================================
                   Customer Selected
                ================================================== */

                if (customerId) {

                    let found = false;


                    $.each(
                        positions,
                        function(index, position) {

                            /*
                             * Only show positions belonging
                             * to selected customer.
                             */

                            if (
                                String(position.customer_id) ===
                                String(customerId)
                            ) {

                                found = true;


                                let option =
                                    $('<option>', {

                                        value: position.id,

                                        text: position.position

                                    });


                                /*
                                 * Keep selected position
                                 * when editing.
                                 */

                                if (
                                    String(position.id) ===
                                    String(selectedJob)
                                ) {

                                    option.prop(
                                        'selected',
                                        true
                                    );

                                }


                                $jobSelect.append(option);

                            }

                        }
                    );


                    /* =================================================
                       No position
                    ================================================== */

                    if (!found) {

                        $jobSelect.append(
                            $('<option>', {

                                value: '',

                                text: 'No Position Available'

                            })
                        );

                    }

                }


                /* =================================================
                   Initialize Searchable Select2 Again
                ================================================== */

                $jobSelect.select2({

                    placeholder: '-- Select Job Position --',

                    allowClear: true,

                    width: '100%',

                    minimumResultsForSearch: 0

                });

            }


            /* =====================================================
               CUSTOMER CHANGED
            ====================================================== */

            $('#customer_id').on(
                'change',
                function() {

                    let customerId =
                        $(this).val();


                    /*
                     * When customer changes,
                     * clear previous job position.
                     */

                    loadPositions(
                        customerId,
                        ''
                    );

                }
            );


            /* =====================================================
               EDIT MODE / VALIDATION ERROR
            ====================================================== */

            if (
                selectedCustomer !== null &&
                selectedCustomer !== ''
            ) {

                /*
                 * Show selected customer
                 */

                $('#customer_id')
                    .val(selectedCustomer)
                    .trigger('change.select2');


                /*
                 * Load saved job position
                 */

                loadPositions(
                    selectedCustomer,
                    selectedPosition
                );

            }


        });
    </script>


    {{-- =========================================================
        SUCCESS MESSAGE
    ========================================================== --}}

    @if (session('success'))
        <script>
            $(function() {

                if (typeof Swal !== 'undefined') {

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

            });
        </script>
    @endif

@endpush
