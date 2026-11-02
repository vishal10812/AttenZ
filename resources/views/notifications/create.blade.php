@extends('layouts.app')

@section('title', 'Create Notification')

@section('content')

<div class="container-fluid">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h4 class="mb-0">
            Create Notification
        </h4>

        <a href="{{ route('notifications.index') }}"
           class="btn btn-secondary">

            <i class="fa-solid fa-arrow-left me-1"></i>
            Back

        </a>

    </div>


    {{-- =========================================================
        VALIDATION ERRORS
    ========================================================== --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =========================================================
        NOTIFICATION FORM
    ========================================================== --}}
    <div class="card shadow-sm">

        <div class="card-body">

            <form action="{{ route('notifications.store') }}"
                  method="POST">

                @csrf

                <div class="row g-3">


                    {{-- =================================================
                        APP
                    ================================================== --}}
                    <div class="col-md-6">

                        <label for="app_id"
                               class="form-label fw-semibold">

                            App
                            <span class="text-danger">*</span>

                        </label>

                        <select name="app_id"
                                id="app_id"
                                class="form-select @error('app_id') is-invalid @enderror"
                                required>

                            <option value="">
                                Select App
                            </option>

                            @foreach($mobileApps as $app)

                                <option value="{{ $app['id'] }}"
                                    {{ old('app_id') == $app['id'] ? 'selected' : '' }}>

                                    {{ $app['app_name'] }}

                                </option>

                            @endforeach

                        </select>

                        @error('app_id')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        TITLE
                    ================================================== --}}
                    <div class="col-md-6">

                        <label for="title"
                               class="form-label fw-semibold">

                            Title
                            <span class="text-danger">*</span>

                        </label>

                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               placeholder="Enter notification title"
                               required>

                        @error('title')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        TYPE
                    ================================================== --}}
                    <div class="col-md-6">

                        <label for="type"
                               class="form-label fw-semibold">

                            Type
                            <span class="text-danger">*</span>

                        </label>

                        <select name="type"
                                id="type"
                                class="form-select @error('type') is-invalid @enderror"
                                required>

                            <option value="">
                                Select Type
                            </option>

                            @foreach($types as $type)

                                <option value="{{ $type }}"
                                    {{ old('type') === $type ? 'selected' : '' }}>

                                    {{ ucfirst($type) }}

                                </option>

                            @endforeach

                        </select>

                        @error('type')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        CATEGORY
                    ================================================== --}}
                    <div class="col-md-6">

                        <label for="category"
                               class="form-label fw-semibold">

                            Category
                            <span class="text-danger">*</span>

                        </label>

                        <select name="category"
                                id="category"
                                class="form-select @error('category') is-invalid @enderror"
                                required>

                            <option value="">
                                Select Category
                            </option>

                            @foreach($categories as $category)

                                <option value="{{ $category }}"
                                    {{ old('category') === $category ? 'selected' : '' }}>

                                    {{ ucfirst($category) }}

                                </option>

                            @endforeach

                        </select>

                        @error('category')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        VISIBILITY
                    ================================================== --}}
                    <div class="col-md-6">

                        <label for="visibility"
                               class="form-label fw-semibold">

                            Visibility
                            <span class="text-danger">*</span>

                        </label>

                        <select name="visibility"
                                id="visibility"
                                class="form-select @error('visibility') is-invalid @enderror"
                                required>

                            <option value="">
                                Select Visibility
                            </option>

                            @foreach($visibilities as $visibility)

                                <option value="{{ $visibility }}"
                                    {{ old('visibility') === $visibility ? 'selected' : '' }}>

                                    {{ ucfirst($visibility) }}

                                </option>

                            @endforeach

                        </select>

                        @error('visibility')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        EMPLOYEE
                        SHOW ONLY WHEN VISIBILITY = CREATOR
                    ================================================== --}}
                    <div class="col-md-6 d-none"
                         id="employeeSection">

                        <label class="form-label fw-semibold">

                            Employee
                            <span class="text-danger">*</span>

                        </label>


                        {{-- Employee Dropdown --}}
                        <div class="dropdown">

                            <button type="button"
                                    class="form-select text-start d-flex justify-content-between align-items-center"
                                    id="employeeDropdownButton"
                                    data-bs-toggle="dropdown"
                                    data-bs-auto-close="outside"
                                    aria-expanded="false">

                                <span id="selectedEmployee">
                                    Select Employee
                                </span>

                            </button>


                            <div class="dropdown-menu w-100 p-2"
                                 id="employeeDropdownMenu"
                                 style="max-height: 300px; overflow-y: auto;">


                                {{-- Search --}}
                                <div class="mb-2">

                                    <input type="text"
                                           class="form-control"
                                           id="employeeDropdownSearch"
                                           placeholder="Search employee..."
                                           autocomplete="off">

                                </div>


                                {{-- Employees --}}
                                @foreach($employees as $employee)

                                    <button type="button"
                                            class="dropdown-item employee-option"
                                            data-value="{{ $employee->id }}"
                                            data-name="{{ strtolower($employee->name) }}">

                                        {{ $employee->name }}

                                    </button>

                                @endforeach


                                {{-- No Result --}}
                                <div id="noEmployeeFound"
                                     class="text-muted text-center py-2 d-none">

                                    No employee found

                                </div>

                            </div>

                        </div>


                        {{-- Selected Employee --}}
                        <input type="hidden"
                               name="recipient_id"
                               id="recipient_id"
                               value="{{ old('recipient_id') }}">


                        @error('recipient_id')

                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        DESCRIPTION
                    ================================================== --}}
                    <div class="col-12">

                        <label for="description"
                               class="form-label fw-semibold">

                            Description
                            <span class="text-danger">*</span>

                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="5"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Enter notification description"
                                  required>{{ old('description') }}</textarea>

                        @error('description')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        BUTTONS
                    ================================================== --}}
                    <div class="col-12 mt-4">

                        <button type="submit"
                                class="btn btn-primary">

                            <i class="fa-solid fa-paper-plane me-1"></i>
                            Send Notification

                        </button>

                        <a href="{{ route('notifications.index') }}"
                           class="btn btn-secondary ms-2">

                            Cancel

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- =============================================================
JAVASCRIPT
============================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const visibility =
        document.getElementById('visibility');

    const employeeSection =
        document.getElementById('employeeSection');

    const recipientInput =
        document.getElementById('recipient_id');

    const selectedEmployee =
        document.getElementById('selectedEmployee');

    const employeeDropdownButton =
        document.getElementById('employeeDropdownButton');

    const searchInput =
        document.getElementById('employeeDropdownSearch');

    const noEmployeeFound =
        document.getElementById('noEmployeeFound');

    const employeeOptions =
        document.querySelectorAll('.employee-option');


    /*
    |--------------------------------------------------------------------------
    | SHOW / HIDE EMPLOYEE BASED ON VISIBILITY
    |--------------------------------------------------------------------------
    */

    function handleVisibility() {

        const selectedVisibility =
            visibility.value.toLowerCase();


        if (selectedVisibility === 'creator') {

            employeeSection.classList.remove('d-none');

        } else {

            employeeSection.classList.add('d-none');

            recipientInput.value = '';

            selectedEmployee.textContent =
                'Select Employee';

            employeeOptions.forEach(function (item) {

                item.classList.remove('active');

            });

            searchInput.value = '';

            employeeOptions.forEach(function (item) {

                item.classList.remove('d-none');

            });

            noEmployeeFound.classList.add('d-none');

        }

    }


    /*
    |--------------------------------------------------------------------------
    | VISIBILITY CHANGE
    |--------------------------------------------------------------------------
    */

    visibility.addEventListener(
        'change',
        handleVisibility
    );


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE SELECT
    |--------------------------------------------------------------------------
    */

    employeeOptions.forEach(function (option) {

        option.addEventListener(
            'click',
            function () {

                const value =
                    this.getAttribute('data-value');

                const name =
                    this.textContent.trim();


                recipientInput.value = value;

                selectedEmployee.textContent = name;


                employeeOptions.forEach(function (item) {

                    item.classList.remove('active');

                });


                this.classList.add('active');


                searchInput.value = '';


                employeeOptions.forEach(function (item) {

                    item.classList.remove('d-none');

                });


                noEmployeeFound.classList.add('d-none');

            }
        );

    });


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE SEARCH
    |--------------------------------------------------------------------------
    */

    searchInput.addEventListener(
        'input',
        function () {

            const searchValue =
                this.value.toLowerCase().trim();

            let visibleCount = 0;


            employeeOptions.forEach(function (option) {

                const employeeName =
                    option.getAttribute('data-name') || '';


                if (employeeName.includes(searchValue)) {

                    option.classList.remove('d-none');

                    visibleCount++;

                } else {

                    option.classList.add('d-none');

                }

            });


            if (visibleCount === 0) {

                noEmployeeFound.classList.remove('d-none');

            } else {

                noEmployeeFound.classList.add('d-none');

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | FOCUS SEARCH WHEN DROPDOWN OPENS
    |--------------------------------------------------------------------------
    */

    employeeDropdownButton.addEventListener(
        'shown.bs.dropdown',
        function () {

            setTimeout(function () {

                searchInput.focus();

            }, 100);

        }
    );


    /*
    |--------------------------------------------------------------------------
    | INITIAL VISIBILITY
    |--------------------------------------------------------------------------
    */

    handleVisibility();


    /*
    |--------------------------------------------------------------------------
    | RESTORE OLD EMPLOYEE AFTER VALIDATION ERROR
    |--------------------------------------------------------------------------
    */

    const oldRecipient =
        "{{ old('recipient_id') }}";


    if (
        oldRecipient &&
        visibility.value.toLowerCase() === 'creator'
    ) {

        employeeOptions.forEach(function (option) {

            if (
                option.getAttribute('data-value') === oldRecipient
            ) {

                recipientInput.value = oldRecipient;

                selectedEmployee.textContent =
                    option.textContent.trim();

                option.classList.add('active');

            }

        });

    }

});

</script>

@endsection