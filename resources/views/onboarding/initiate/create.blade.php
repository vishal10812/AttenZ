@extends('layouts.app')

@section('title', 'Initiate Onboarding')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-1">Initiate Onboarding</h4>

                <p class="text-muted mb-0">
                    Create employee onboarding record
                </p>
            </div>

            <a href="{{ route('onboarding.initiate.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i>
                Back
            </a>

        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

        @endif

        {{-- Form --}}
        <div class="card shadow-sm border-0">

            <div class="card-body">

                <form action="{{ route('onboarding.initiate.store') }}" method="POST">

                    @csrf

                    <div class="row g-3">

                        {{-- Employee --}}
                        <div class="col-md-6">

                            <label for="user_id" class="form-label">
                                Employee
                                <span class="text-danger">*</span>
                            </label>

                            <select name="user_id" id="user_id"
                                class="form-select @error('user_id') is-invalid @enderror"
                                required>

                                <option value="">Select Employee</option>

                                @foreach ($users as $user)

                                    <option value="{{ $user->id }}"
                                        {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>

                                @endforeach

                            </select>

                            @error('user_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Status: Only Offer Accepted --}}
                        <div class="col-md-6">

                            <label for="status" class="form-label">
                                Status
                                <span class="text-danger">*</span>
                            </label>

                            <select name="status" id="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>

                                <option value="offer_accepted" selected>
                                    Offer Accepted
                                </option>

                            </select>

                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Offer Date --}}
                        <div class="col-md-4">

                            <label for="offer_date" class="form-label">
                                Offer Date
                            </label>

                            <input type="date"
                                name="offer_date"
                                id="offer_date"
                                value="{{ old('offer_date') }}"
                                class="form-control @error('offer_date') is-invalid @enderror">

                            @error('offer_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Offer Accepted Date --}}
                        <div class="col-md-4">

                            <label for="offer_accepted_date" class="form-label">
                                Offer Accepted Date
                            </label>

                            <input type="date"
                                name="offer_accepted_date"
                                id="offer_accepted_date"
                                value="{{ old('offer_accepted_date') }}"
                                class="form-control @error('offer_accepted_date') is-invalid @enderror">

                            @error('offer_accepted_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Joining Date --}}
                        <div class="col-md-4">

                            <label for="joining_date" class="form-label">
                                Joining Date
                            </label>

                            <input type="date"
                                name="joining_date"
                                id="joining_date"
                                value="{{ old('joining_date') }}"
                                class="form-control @error('joining_date') is-invalid @enderror">

                            @error('joining_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    {{-- Buttons --}}
                    <div class="mt-4 d-flex gap-2">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-save me-1"></i>
                            Initiate Onboarding
                        </button>

                        <a href="{{ route('onboarding.initiate.index') }}"
                            class="btn btn-light border">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection

{{-- Searchable Employee Dropdown --}}
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
          rel="stylesheet">

    <style>
        #user_id + .select2-container {
            width: 100% !important;
        }

        #user_id + .select2-container .select2-selection--single {
            height: 38px;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            display: flex;
            align-items: center;
        }

        #user_id + .select2-container .select2-selection__rendered {
            line-height: 36px;
            padding-left: 12px;
        }

        #user_id + .select2-container .select2-selection__arrow {
            height: 36px;
        }

        #user_id + .select2-container.select2-container--focus
        .select2-selection--single {
            border-color: #86b7fe;
            outline: 0;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
    </style>
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#user_id').select2({
                placeholder: 'Search employee...',
                allowClear: true,
                width: '100%'
            });
        });
    </script>
@endpush