@extends('layouts.app')

@section('content')

<div class="container">

    {{-- ========================================================= --}}
    {{-- SUCCESS MESSAGE --}}
    {{-- ========================================================= --}}

    @if (session('success'))

    <div class="alert alert-success shadow-sm border-0">
        {{ session('success') }}
    </div>

    @endif


    {{-- ========================================================= --}}
    {{-- ERROR MESSAGE --}}
    {{-- ========================================================= --}}

    @if (session('error'))

    <div class="alert alert-danger shadow-sm border-0">
        {{ session('error') }}
    </div>

    @endif


    {{-- ========================================================= --}}
    {{-- VALIDATION ERRORS --}}
    {{-- ========================================================= --}}

    @if ($errors->any())

    <div class="alert alert-danger shadow-sm border-0">

        <ul class="mb-0">

            @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

    @endif


    {{-- ========================================================= --}}
    {{-- MAIN CARD --}}
    {{-- ========================================================= --}}

    <div class="card shadow border-0 bg-white">

        {{-- ===================================================== --}}
        {{-- HEADER --}}
        {{-- ===================================================== --}}

        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">

            <h4 class="mb-0 fw-bold text-primary">
                Add Punch Request
            </h4>

            <a
                href="{{ route('attendance.index') }}"
                class="btn btn-outline-secondary btn-sm">
                Back to Attendance
            </a>

        </div>


        {{-- ===================================================== --}}
        {{-- BODY --}}
        {{-- ===================================================== --}}

        <div class="card-body">

            <form
                action="{{ route('attendance.punch') }}"
                data-employee-punch-action="{{ route('attendance.admin-punch.store') }}"
                method="POST"
                id="attendancePunchForm">

                @csrf

                {{-- ADMIN ONLY: PUNCH ON BEHALF OF AN EMPLOYEE --}}
                @if (auth()->check() && auth()->user()->hasRole('admin'))
                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label for="behalf_employee_id" class="form-label fw-bold text-dark">
                                Punch On Behalf Of Employee
                            </label>

                            <select name="user_id" id="behalf_employee_id" class="form-select shadow-sm">
                                <option value="">My Own Punch Request</option>
                                @foreach (\App\Models\User::select('id', 'name', 'email')->orderBy('name')->get() as $employee)
                                    <option value="{{ $employee->id }}" {{ (string) old('user_id') === (string) $employee->id ? 'selected' : '' }}>
                                        {{ $employee->name }} ({{ $employee->email }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Select an employee to submit an approved punch on their behalf. Leave blank for your own request.</small>
                        </div>
                    </div>
                @endif

                {{-- ================================================= --}}
                {{-- DATE / TIME / PUNCH TYPE --}}
                {{-- ================================================= --}}

                <div class="row">

                    {{-- DATE --}}
                    <div class="col-md-4 mb-3">

                        <label
                            for="attendance_date"
                            class="form-label fw-bold text-dark">
                            Date
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            name="attendance_date"
                            id="attendance_date"
                            class="form-control shadow-sm"
                            max="{{ date('Y-m-d') }}"
                             min="{{ $minAttendanceDate }}"
                            value="{{ old('attendance_date', date('Y-m-d')) }}"
                            required>

                    </div>


                    {{-- TIME --}}
                    <div class="col-md-4 mb-3">

                        <label
                            for="punch_time"
                            class="form-label fw-bold text-dark">
                            Time
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="time"
                            name="punch_time"
                            id="punch_time"
                            class="form-control shadow-sm"
                            value="{{ old('punch_time', date('H:i')) }}"
                            required>

                    </div>


                    {{-- PUNCH TYPE --}}
                    <div class="col-md-4 mb-3">

                        <label
                            for="punch_type"
                            class="form-label fw-bold text-dark">
                            Punch Type
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="punch_type"
                            id="punch_type"
                            class="form-select shadow-sm"
                            required>

                            <option
                                value="in"
                                {{ old('punch_type', 'in') == 'in' ? 'selected' : '' }}>
                                Check In
                            </option>

                            <option
                                value="out"
                                {{ old('punch_type') == 'out' ? 'selected' : '' }}>
                                Check Out
                            </option>

                        </select>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- LOCATION TYPE --}}
                {{-- ================================================= --}}

                <div class="row" id="locationTypeRow">

                    <div class="col-12 mb-3">

                        <label class="form-label fw-bold text-dark">

                            Location Type
                            <span class="text-danger">*</span>

                        </label>


                        <div class="d-flex flex-wrap gap-4">

                            {{-- STANDARD --}}
                            <div class="form-check">

                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="location_type"
                                    id="standard_location"
                                    value="standard"
                                    {{ old('location_type', 'standard') == 'standard' ? 'checked' : '' }}>

                                <label
                                    class="form-check-label fw-semibold"
                                    for="standard_location">
                                    Standard Location
                                </label>

                            </div>


                            {{-- CURRENT GPS --}}
                            <div class="form-check">

                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="location_type"
                                    id="current_location"
                                    value="current"
                                    {{ old('location_type') == 'current' ? 'checked' : '' }}>

                                <label
                                    class="form-check-label fw-semibold"
                                    for="current_location">
                                    Current Location (GPS)
                                </label>

                            </div>


                            {{-- OTHER --}}
                            <div class="form-check">

                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="location_type"
                                    id="other_location"
                                    value="other"
                                    {{ old('location_type') == 'other' ? 'checked' : '' }}>

                                <label
                                    class="form-check-label fw-semibold"
                                    for="other_location">
                                    Other Location
                                </label>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- STANDARD LOCATION --}}
                {{-- ================================================= --}}

                <div
                    class="row location-section"
                    id="standardLocationSection">

                    <div class="col-md-6 mb-3">

                        <label
                            for="attendance_location_id"
                            class="form-label fw-bold text-dark">
                            Select Location
                            <span class="text-danger">*</span>
                        </label>


                        <select
                            name="attendance_location_id"
                            id="attendance_location_id"
                            class="form-select shadow-sm">

                            <option value="">
                                -- Choose Location --
                            </option>


                            @foreach ($locations as $location)

                            <option
                                value="{{ $location->id }}"
                                {{ old('attendance_location_id') == $location->id ? 'selected' : '' }}>

                                {{ $location->location_name }}
                                ({{ ucfirst($location->type) }})

                            </option>

                            @endforeach

                        </select>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- CURRENT LOCATION --}}
                {{-- ================================================= --}}

                <div
                    class="row location-section d-none"
                    id="currentLocationSection">

                    {{-- LOCATION --}}
                    <div class="col-md-4 mb-3">

                        <label
                            for="current_location_name"
                            class="form-label fw-bold text-dark">
                            Current Location
                        </label>


                        <input
                            type="text"
                            name="location"
                            id="current_location_name"
                            class="form-control shadow-sm"
                            placeholder="Detecting current location..."
                            value="{{ old('location') }}"
                            readonly
                            disabled>


                        <small
                            id="gpsStatus"
                            class="text-muted">
                            Detecting your location...
                        </small>

                    </div>


                    {{-- LATITUDE --}}
                    <div class="col-md-4 mb-3">

                        <label
                            for="latitude"
                            class="form-label fw-bold text-dark">
                            Latitude
                        </label>


                        <input
                            type="text"
                            name="latitude"
                            id="latitude"
                            class="form-control shadow-sm"
                            placeholder="Detecting..."
                            value="{{ old('latitude') }}"
                            readonly
                            disabled>

                    </div>


                    {{-- LONGITUDE --}}
                    <div class="col-md-4 mb-3">

                        <label
                            for="longitude"
                            class="form-label fw-bold text-dark">
                            Longitude
                        </label>


                        <input
                            type="text"
                            name="longitude"
                            id="longitude"
                            class="form-control shadow-sm"
                            placeholder="Detecting..."
                            value="{{ old('longitude') }}"
                            readonly
                            disabled>

                    </div>


                    {{-- REFRESH --}}
                    <div class="col-12 mb-3">

                        <button
                            type="button"
                            id="refreshGpsBtn"
                            class="btn btn-outline-primary btn-sm">

                            <i class="fa-solid fa-location-crosshairs me-1"></i>

                            Detect Current Location Again

                        </button>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- OTHER LOCATION --}}
                {{-- ================================================= --}}

                <div
                    class="row location-section d-none"
                    id="otherLocationSection">

                    <div class="col-md-6 mb-3">

                        <label
                            for="other_location_name"
                            class="form-label fw-bold text-dark">
                            Location
                            <span class="text-danger">*</span>
                        </label>


                        <input
                            type="text"
                            name="location"
                            id="other_location_name"
                            class="form-control shadow-sm"
                            placeholder="Enter location"
                            value="{{ old('location') }}"
                            disabled>


                        <small class="text-muted">
                            Enter the location manually.
                        </small>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- REMARK --}}
                {{-- ================================================= --}}

                <div class="row">

                    <div class="col-md-12 mb-3">

                        <label
                            for="remarks"
                            class="form-label fw-bold text-dark">
                            Remark
                            <span class="text-danger">*</span>
                        </label>


                        <textarea
                            name="remarks"
                            id="remarks"
                            class="form-control shadow-sm"
                            rows="2"
                            placeholder="Enter remark..."
                            required>{{ old('remarks') }}</textarea>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- SUBMIT --}}
                {{-- ================================================= --}}

                <div class="mt-2">

                    <button
                        type="submit"
                        id="submitPunchBtn"
                        class="btn btn-primary px-4 py-2 shadow-sm fw-bold">

                        <i class="fa-solid fa-paper-plane me-1"></i>

                        Submit Punch Request

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- ============================================================= --}}
{{-- JAVASCRIPT --}}
{{-- ============================================================= --}}

<style>
    #behalf_employee_id + .ts-wrapper .ts-control {
        min-height: 38px;
        padding: 0.45rem 0.75rem;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075);
    }
    #behalf_employee_id + .ts-wrapper .ts-dropdown {
        z-index: 1055;
    }

    /* Keep the employee search input visible inside the opened dropdown. */
    #behalf_employee_id + .ts-wrapper .ts-dropdown .dropdown-input-wrap {
        padding: 8px;
        border-bottom: 1px solid #dee2e6;
        background: #fff;
    }

    #behalf_employee_id + .ts-wrapper .ts-dropdown .dropdown-input {
        width: 100%;
        box-sizing: border-box;
        padding: 8px 10px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        outline: none;
    }

    #behalf_employee_id + .ts-wrapper .ts-dropdown .dropdown-input:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .15rem rgba(13, 110, 253, .15);
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        /*
        |--------------------------------------------------------------------------
        | RADIO BUTTONS
        |--------------------------------------------------------------------------
        */

        const standardRadio =
            document.getElementById('standard_location');

        const currentRadio =
            document.getElementById('current_location');

        const otherRadio =
            document.getElementById('other_location');


        /*
        |--------------------------------------------------------------------------
        | SECTIONS
        |--------------------------------------------------------------------------
        */

        const standardSection =
            document.getElementById('standardLocationSection');

        const currentSection =
            document.getElementById('currentLocationSection');

        const otherSection =
            document.getElementById('otherLocationSection');


        /*
        |--------------------------------------------------------------------------
        | FIELDS
        |--------------------------------------------------------------------------
        */

        const attendanceLocation =
            document.getElementById('attendance_location_id');

        const currentLocation =
            document.getElementById('current_location_name');

        const latitude =
            document.getElementById('latitude');

        const longitude =
            document.getElementById('longitude');

        const otherLocation =
            document.getElementById('other_location_name');


        /*
        |--------------------------------------------------------------------------
        | STATUS
        |--------------------------------------------------------------------------
        */

        const gpsStatus =
            document.getElementById('gpsStatus');


        /*
        |--------------------------------------------------------------------------
        | BUTTON
        |--------------------------------------------------------------------------
        */

        const refreshGpsBtn =
            document.getElementById('refreshGpsBtn');


        /*
        |--------------------------------------------------------------------------
        | GPS REQUEST ID
        |--------------------------------------------------------------------------
        */

        let gpsRequestRunning = false;


        /*
        |--------------------------------------------------------------------------
        | ENABLE GPS FIELDS
        |--------------------------------------------------------------------------
        */

        function enableGpsFields() {

            currentLocation.disabled = false;
            latitude.disabled = false;
            longitude.disabled = false;

        }


        /*
        |--------------------------------------------------------------------------
        | DISABLE GPS FIELDS
        |--------------------------------------------------------------------------
        */

        function disableGpsFields() {

            currentLocation.disabled = true;
            latitude.disabled = true;
            longitude.disabled = true;

        }


        /*
        |--------------------------------------------------------------------------
        | ENABLE OTHER LOCATION
        |--------------------------------------------------------------------------
        */

        function enableOtherLocation() {

            otherLocation.disabled = false;

        }


        /*
        |--------------------------------------------------------------------------
        | DISABLE OTHER LOCATION
        |--------------------------------------------------------------------------
        */

        function disableOtherLocation() {

            otherLocation.disabled = true;

        }


        /*
        |--------------------------------------------------------------------------
        | RESET GPS
        |--------------------------------------------------------------------------
        */

        function resetGpsFields() {

            currentLocation.value = '';
            latitude.value = '';
            longitude.value = '';

        }


        /*
        |--------------------------------------------------------------------------
        | SET GPS SUCCESS
        |--------------------------------------------------------------------------
        */

        function setGpsLocation(
            lat,
            lng,
            source = 'GPS'
        ) {

            /*
            |--------------------------------------------------------------------------
            | Validate
            |--------------------------------------------------------------------------
            */

            lat = parseFloat(lat);
            lng = parseFloat(lng);


            if (
                isNaN(lat) ||
                lat < -90 ||
                lat > 90
            ) {

                throw new Error(
                    'Invalid latitude'
                );

            }


            if (
                isNaN(lng) ||
                lng < -180 ||
                lng > 180
            ) {

                throw new Error(
                    'Invalid longitude'
                );

            }


            /*
            |--------------------------------------------------------------------------
            | Set coordinates
            |--------------------------------------------------------------------------
            */

            latitude.value =
                lat.toFixed(8);

            longitude.value =
                lng.toFixed(8);


            /*
            |--------------------------------------------------------------------------
            | Temporary location
            |--------------------------------------------------------------------------
            */

            currentLocation.value =
                source +
                ' Location (' +
                lat.toFixed(6) +
                ', ' +
                lng.toFixed(6) +
                ')';

        }


        /*
        |--------------------------------------------------------------------------
        | REVERSE GEOCODING
        |--------------------------------------------------------------------------
        */

        async function getAddress(
            lat,
            lng
        ) {

            try {

                const url =
                    'https://nominatim.openstreetmap.org/reverse' +
                    '?format=jsonv2' +
                    '&lat=' + encodeURIComponent(lat) +
                    '&lon=' + encodeURIComponent(lng) +
                    '&zoom=18' +
                    '&addressdetails=1';


                const response =
                    await fetch(
                        url, {
                            method: 'GET',

                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );


                if (!response.ok) {

                    throw new Error(
                        'Address API failed'
                    );

                }


                const data =
                    await response.json();


                /*
                |--------------------------------------------------------------------------
                | Display Name
                |--------------------------------------------------------------------------
                */

                if (
                    data &&
                    data.display_name
                ) {

                    return data.display_name;

                }


                /*
                |--------------------------------------------------------------------------
                | Build Address
                |--------------------------------------------------------------------------
                */

                if (
                    data &&
                    data.address
                ) {

                    const address =
                        data.address;


                    const parts = [

                        address.house_number,

                        address.road,

                        address.neighbourhood,

                        address.suburb,

                        address.city_district,

                        address.city,

                        address.town,

                        address.village,

                        address.state,

                        address.postcode,

                        address.country

                    ].filter(Boolean);


                    if (parts.length > 0) {

                        return parts.join(', ');

                    }

                }


            } catch (error) {

                console.log(
                    'Reverse geocoding failed:',
                    error
                );

            }


            return null;

        }


        /*
        |--------------------------------------------------------------------------
        | IP LOCATION FALLBACK
        |--------------------------------------------------------------------------
        */

        async function getIpLocation() {

            gpsStatus.textContent =
                'GPS unavailable. Trying network location...';


            try {

                const response =
                    await fetch(
                        'https://ipapi.co/json/', {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json'
                            },
                            cache: 'no-store'
                        }
                    );


                if (!response.ok) {

                    throw new Error(
                        'IP location request failed'
                    );

                }


                const data =
                    await response.json();


                console.log(
                    'IP Location:',
                    data
                );


                if (
                    data &&
                    data.latitude &&
                    data.longitude
                ) {

                    const lat =
                        parseFloat(data.latitude);

                    const lng =
                        parseFloat(data.longitude);


                    setGpsLocation(
                        lat,
                        lng,
                        'Network'
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | Address
                    |--------------------------------------------------------------------------
                    */

                    const address =
                        await getAddress(
                            lat,
                            lng
                        );


                    if (address) {

                        currentLocation.value =
                            address;

                    }


                    gpsStatus.textContent =
                        'Location detected using network location.';


                    gpsStatus.classList.remove(
                        'text-muted',
                        'text-danger'
                    );

                    gpsStatus.classList.add(
                        'text-success'
                    );


                    return true;

                }


            } catch (error) {

                console.log(
                    'IP location failed:',
                    error
                );

            }


            return false;

        }


        /*
        |--------------------------------------------------------------------------
        | GET CURRENT LOCATION
        |--------------------------------------------------------------------------
        */

        async function getCurrentLocation() {

            if (gpsRequestRunning) {

                return;

            }


            gpsRequestRunning = true;


            /*
            |--------------------------------------------------------------------------
            | Check Browser Support
            |--------------------------------------------------------------------------
            */

            if (!navigator.geolocation) {

                gpsRequestRunning = false;


                gpsStatus.textContent =
                    'Browser GPS not supported. Trying network location...';


                const fallbackResult =
                    await getIpLocation();


                if (!fallbackResult) {

                    gpsStatus.textContent =
                        'Unable to detect location.';

                    gpsStatus.classList.remove(
                        'text-muted',
                        'text-success'
                    );

                    gpsStatus.classList.add(
                        'text-danger'
                    );

                }

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Reset
            |--------------------------------------------------------------------------
            */

            resetGpsFields();


            currentLocation.value =
                'Detecting current location...';


            gpsStatus.textContent =
                'Getting your current location... Please wait.';


            gpsStatus.classList.remove(
                'text-danger',
                'text-success'
            );

            gpsStatus.classList.add(
                'text-muted'
            );


            /*
            |--------------------------------------------------------------------------
            | Browser GPS
            |--------------------------------------------------------------------------
            */

            navigator.geolocation.getCurrentPosition(

                async function(position) {

                        try {

                            const lat =
                                position.coords.latitude;

                            const lng =
                                position.coords.longitude;


                            console.log(
                                'GPS latitude:',
                                lat
                            );

                            console.log(
                                'GPS longitude:',
                                lng
                            );

                            console.log(
                                'GPS accuracy:',
                                position.coords.accuracy,
                                'meters'
                            );


                            /*
                            |--------------------------------------------------------------------------
                            | Save Coordinates
                            |--------------------------------------------------------------------------
                            */

                            setGpsLocation(
                                lat,
                                lng,
                                'GPS'
                            );


                            gpsStatus.textContent =
                                'GPS detected. Finding address...';


                            /*
                            |--------------------------------------------------------------------------
                            | Reverse Address
                            |--------------------------------------------------------------------------
                            */

                            const address =
                                await getAddress(
                                    lat,
                                    lng
                                );


                            if (address) {

                                currentLocation.value =
                                    address;

                            }


                            /*
                            |--------------------------------------------------------------------------
                            | Success
                            |--------------------------------------------------------------------------
                            */

                            gpsStatus.textContent =
                                'Current location detected successfully.';


                            gpsStatus.classList.remove(
                                'text-muted',
                                'text-danger'
                            );

                            gpsStatus.classList.add(
                                'text-success'
                            );


                        } catch (error) {

                            console.log(
                                'GPS processing error:',
                                error
                            );


                            resetGpsFields();


                            gpsStatus.textContent =
                                'GPS data invalid. Trying network location...';


                            const fallbackResult =
                                await getIpLocation();


                            if (!fallbackResult) {

                                gpsStatus.textContent =
                                    'Unable to detect your location.';

                                gpsStatus.classList.remove(
                                    'text-muted',
                                    'text-success'
                                );

                                gpsStatus.classList.add(
                                    'text-danger'
                                );

                            }

                        } finally {

                            gpsRequestRunning = false;

                        }

                    },


                    /*
                    |--------------------------------------------------------------------------
                    | GPS ERROR
                    |--------------------------------------------------------------------------
                    */

                    async function(error) {

                            console.log(
                                'GPS Error:',
                                error
                            );


                            resetGpsFields();


                            /*
                            |--------------------------------------------------------------------------
                            | IMPORTANT
                            |--------------------------------------------------------------------------
                            | Timeout par alert nahi dikhaenge.
                            | Direct fallback location try hoga.
                            |--------------------------------------------------------------------------
                            */

                            if (
                                error.code ===
                                error.TIMEOUT
                            ) {

                                gpsStatus.textContent =
                                    'GPS timed out. Trying network location...';

                            } else if (
                                error.code ===
                                error.PERMISSION_DENIED
                            ) {

                                gpsStatus.textContent =
                                    'GPS permission denied. Trying network location...';

                            } else if (
                                error.code ===
                                error.POSITION_UNAVAILABLE
                            ) {

                                gpsStatus.textContent =
                                    'GPS unavailable. Trying network location...';

                            } else {

                                gpsStatus.textContent =
                                    'GPS unavailable. Trying network location...';

                            }


                            /*
                            |--------------------------------------------------------------------------
                            | NETWORK FALLBACK
                            |--------------------------------------------------------------------------
                            */

                            const fallbackResult =
                                await getIpLocation();


                            if (!fallbackResult) {

                                gpsStatus.textContent =
                                    'Unable to detect location automatically.';


                                gpsStatus.classList.remove(
                                    'text-muted',
                                    'text-success'
                                );

                                gpsStatus.classList.add(
                                    'text-danger'
                                );


                                alert(
                                    'Location could not be detected automatically.\n\n' +
                                    'Please allow browser location permission and try again.'
                                );

                            }


                            gpsRequestRunning = false;

                        },


                        /*
                        |--------------------------------------------------------------------------
                        | GPS OPTIONS
                        |--------------------------------------------------------------------------
                        */

                        {
                            /*
                            | false is intentional.
                            | Desktop browser ke liye better.
                            */
                            enableHighAccuracy: false,

                            /*
                            | 60 seconds
                            */
                            timeout: 60000,

                            /*
                            | Browser cached location up to 5 minutes
                            */
                            maximumAge: 300000
                        }

            );

        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE LOCATION FIELDS
        |--------------------------------------------------------------------------
        */

        function updateLocationFields() {

            const behalfEmployeeForLocation = document.getElementById('behalf_employee_id');
            const isBehalfPunchForLocation = behalfEmployeeForLocation && behalfEmployeeForLocation.value !== '';
            const locationTypeRowForLocation = document.getElementById('locationTypeRow');

            if (isBehalfPunchForLocation) {
                if (locationTypeRowForLocation) locationTypeRowForLocation.classList.add('d-none');
                standardSection.classList.add('d-none');
                currentSection.classList.add('d-none');
                otherSection.classList.add('d-none');
                attendanceLocation.disabled = true;
                disableGpsFields();
                disableOtherLocation();
                attendanceLocation.removeAttribute('required');
                currentLocation.removeAttribute('required');
                latitude.removeAttribute('required');
                longitude.removeAttribute('required');
                otherLocation.removeAttribute('required');
                return;
            }

            if (locationTypeRowForLocation) locationTypeRowForLocation.classList.remove('d-none');

            /*
            |--------------------------------------------------------------------------
            | Hide sections
            |--------------------------------------------------------------------------
            */

            standardSection.classList.add('d-none');

            currentSection.classList.add('d-none');

            otherSection.classList.add('d-none');


            /*
            |--------------------------------------------------------------------------
            | Disable everything
            |--------------------------------------------------------------------------
            */

            attendanceLocation.disabled = true;

            disableGpsFields();

            disableOtherLocation();


            /*
            |--------------------------------------------------------------------------
            | Remove required
            |--------------------------------------------------------------------------
            */

            attendanceLocation.removeAttribute(
                'required'
            );

            currentLocation.removeAttribute(
                'required'
            );

            latitude.removeAttribute(
                'required'
            );

            longitude.removeAttribute(
                'required'
            );

            otherLocation.removeAttribute(
                'required'
            );


            /*
            |--------------------------------------------------------------------------
            | STANDARD
            |--------------------------------------------------------------------------
            */

            if (standardRadio.checked) {

                standardSection.classList.remove(
                    'd-none'
                );


                attendanceLocation.disabled =
                    false;


                attendanceLocation.setAttribute(
                    'required',
                    'required'
                );


                /*
                | Clear GPS
                */

                resetGpsFields();


                gpsStatus.textContent =
                    'Select a standard location.';

            }


            /*
            |--------------------------------------------------------------------------
            | CURRENT GPS
            |--------------------------------------------------------------------------
            */
            else if (currentRadio.checked) {

                currentSection.classList.remove(
                    'd-none'
                );


                enableGpsFields();


                latitude.setAttribute(
                    'required',
                    'required'
                );


                longitude.setAttribute(
                    'required',
                    'required'
                );


                /*
                | Clear standard / other
                */

                attendanceLocation.value =
                    '';

                otherLocation.value =
                    '';


                /*
                | Get location
                */

                getCurrentLocation();

            }


            /*
            |--------------------------------------------------------------------------
            | OTHER
            |--------------------------------------------------------------------------
            */
            else if (otherRadio.checked) {

                otherSection.classList.remove(
                    'd-none'
                );


                enableOtherLocation();


                otherLocation.setAttribute(
                    'required',
                    'required'
                );


                /*
                | Clear standard / GPS
                */

                attendanceLocation.value =
                    '';

                resetGpsFields();


                gpsStatus.textContent =
                    'Enter the location manually.';

            }

        }


        /*
        |--------------------------------------------------------------------------
        | RADIO EVENTS
        |--------------------------------------------------------------------------
        */

        standardRadio.addEventListener(
            'change',
            updateLocationFields
        );


        currentRadio.addEventListener(
            'change',
            updateLocationFields
        );


        otherRadio.addEventListener(
            'change',
            updateLocationFields
        );


        /*
        |--------------------------------------------------------------------------
        | REFRESH GPS
        |--------------------------------------------------------------------------
        */

        if (refreshGpsBtn) {

            refreshGpsBtn.addEventListener(
                'click',
                function() {

                    /*
                    | If current location isn't selected,
                    | select it automatically.
                    */

                    if (!currentRadio.checked) {

                        currentRadio.checked =
                            true;

                        updateLocationFields();

                        return;

                    }


                    getCurrentLocation();

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | FORM SUBMIT
        |--------------------------------------------------------------------------
        */

        const form =
            document.getElementById(
                'attendancePunchForm'
            );

        // Employee dropdown: show all employees and place the search box inside
        // the opened dropdown (instead of keeping the search input in the main control).
        const behalfEmployee = document.getElementById('behalf_employee_id');
        if (behalfEmployee && window.TomSelect && !behalfEmployee.tomselect) {
            new TomSelect(behalfEmployee, {
                plugins: {
                    dropdown_input: {}
                },
                create: false,
                maxOptions: null,
                searchField: ['text'],
                placeholder: 'Select employee...',
                allowEmptyOption: true,
                closeAfterSelect: true,
                sortField: [{ field: '$order' }],
                render: {
                    no_results: function () {
                        return '<div class="no-results p-2">No matching employee found</div>';
                    }
                }
            });
        }

        function updatePunchFormAction() {
            if (!form || !behalfEmployee) return;

            if (behalfEmployee.value !== '') {
                form.action = form.dataset.employeePunchAction;
            } else {
                form.action = "{{ route('attendance.punch') }}";
            }

            updateLocationFields();
        }

        if (behalfEmployee) {
            behalfEmployee.addEventListener('change', updatePunchFormAction);
            updatePunchFormAction();
        }

        if (form) {

            form.addEventListener(
                'submit',
                function(event) {

                    /*
                    |--------------------------------------------------------------------------
                    | CURRENT LOCATION
                    |--------------------------------------------------------------------------
                    */

                    if (behalfEmployee && behalfEmployee.value !== '') {
                        return true;
                    }

                    if (currentRadio.checked) {

                        const lat =
                            latitude.value.trim();

                        const lng =
                            longitude.value.trim();


                        /*
                        | Coordinates missing
                        */

                        if (
                            lat === '' ||
                            lng === ''
                        ) {

                            event.preventDefault();


                            alert(
                                'Current location is not detected yet.\n\n' +
                                'Please wait for location detection or click "Detect Current Location Again".'
                            );


                            return false;

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | Validate latitude
                        |--------------------------------------------------------------------------
                        */

                        const latNumber =
                            parseFloat(lat);


                        if (
                            isNaN(latNumber) ||
                            latNumber < -90 ||
                            latNumber > 90
                        ) {

                            event.preventDefault();


                            alert(
                                'Invalid latitude detected. Please detect location again.'
                            );


                            return false;

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | Validate longitude
                        |--------------------------------------------------------------------------
                        */

                        const lngNumber =
                            parseFloat(lng);


                        if (
                            isNaN(lngNumber) ||
                            lngNumber < -180 ||
                            lngNumber > 180
                        ) {

                            event.preventDefault();


                            alert(
                                'Invalid longitude detected. Please detect location again.'
                            );


                            return false;

                        }

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | OTHER LOCATION
                    |--------------------------------------------------------------------------
                    */

                    if (otherRadio.checked) {

                        if (
                            otherLocation.value.trim() === ''
                        ) {

                            event.preventDefault();


                            alert(
                                'Please enter the location.'
                            );


                            otherLocation.focus();


                            return false;

                        }

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | STANDARD LOCATION
                    |--------------------------------------------------------------------------
                    */

                    if (standardRadio.checked) {

                        if (
                            attendanceLocation.value === ''
                        ) {

                            event.preventDefault();


                            alert(
                                'Please select a standard location.'
                            );


                            attendanceLocation.focus();


                            return false;

                        }

                    }

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | INITIAL STATE
        |--------------------------------------------------------------------------
        */

        updateLocationFields();

    });
</script>

@endsection