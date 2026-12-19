@extends('layouts.app')

@section('title', 'Add Location Assignment')

@section('content')
    <div class="container-fluid py-2" style="max-width: 1100px;">
        <div class="card border shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white"
                        style="width: 38px; height: 38px; background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
                        <i class="fa-solid fa-user-plus"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">Add Location Assignment</h5>
                        <small class="text-muted">Location: {{ $location->location_name }}</small>
                    </div>
                </div>

                <a href="{{ route('user-attendance-locations.index', ['attendance_location_id' => $location->id]) }}"
                    class="btn btn-light border btn-sm fw-semibold px-3 rounded-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back
                </a>
            </div>

            <form method="POST" action="{{ route('user-attendance-locations.store') }}">
                @csrf

                <div class="card-body p-4">
                    @include('user_attendance_locations._form')
                </div>

                <div class="card-footer bg-light py-3 px-4 d-flex align-items-center justify-content-end gap-2">
                    <a href="{{ route('user-attendance-locations.index', ['attendance_location_id' => $location->id]) }}"
                        class="btn btn-light border fw-semibold px-3 rounded-3">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-success fw-semibold px-4 rounded-3">
                        <i class="fa-solid fa-check me-1"></i> Save Assignment
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
