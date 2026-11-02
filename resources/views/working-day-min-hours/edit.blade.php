@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-2">Edit Working Day Hours</h2>
            <p class="text-muted mb-0">
                Update minimum working hours for the selected day.
            </p>
        </div>

        <a href="{{ route('working-day-hours') }}"
           class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-2"></i>Back
        </a>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Edit Form --}}
    <div class="card border-0 shadow-sm"
         style="border-radius: 14px; max-width: 700px;">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="fa-solid fa-calendar-check text-primary me-2"></i>
                Working Hours Configuration
            </h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('working-day-hours.update', $workingDay->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- Day --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Day
                    </label>

                    <input type="text"
                           class="form-control"
                           value="{{ ucfirst(strtolower($workingDay->day)) }}"
                           readonly>
                </div>

                {{-- Minimum Hours --}}
                <div class="mb-4">
                    <label for="minimum_hours" class="form-label fw-semibold">
                        Minimum Working Hours
                    </label>

                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="fa-regular fa-clock"></i>
                        </span>

                        <input type="number"
                               name="minimum_hours"
                               id="minimum_hours"
                               class="form-control @error('minimum_hours') is-invalid @enderror"
                               value="{{ old('minimum_hours', $workingDay->minimum_hours) }}"
                               min="0"
                               max="24"
                               step="0.01"
                               required>

                        <span class="input-group-text">Hours</span>

                        @error('minimum_hours')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <small class="text-muted">
                        Enter a value between 0 and 24 hours.
                    </small>
                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('working-day-hours') }}"
                       class="btn btn-light border px-4">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-2"></i>
                        Save Changes
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection