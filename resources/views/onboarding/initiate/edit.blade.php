@extends('layouts.app')

@section('title', 'Edit Onboarding')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h4 class="mb-1">Edit Onboarding</h4>

            <p class="text-muted mb-0">
                Update employee onboarding record
            </p>
        </div>

        <a href="{{ route('onboarding.initiate.index') }}"
           class="btn btn-secondary">

            <i class="fa-solid fa-arrow-left me-1"></i>
            Back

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

    {{-- Form --}}
    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form action="{{ route('onboarding.initiate.update', $onboarding) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Employee --}}
                    <div class="col-md-6">

                        <label for="user_id" class="form-label">
                            Employee
                            <span class="text-danger">*</span>
                        </label>

                        <select name="user_id"
                                id="user_id"
                                class="form-select @error('user_id') is-invalid @enderror"
                                required>

                            <option value="">Select Employee</option>

                            @foreach($users as $user)

                                <option value="{{ $user->id }}"
                                    {{ old('user_id', $onboarding->user_id) == $user->id ? 'selected' : '' }}>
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

                    {{-- Status --}}
                    <div class="col-md-6">

                        <label for="status" class="form-label">
                            Status
                            <span class="text-danger">*</span>
                        </label>

                        <select name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>

                            <option value="offer_accepted"
                                {{ old('status', $onboarding->status) === 'offer_accepted' ? 'selected' : '' }}>
                                Offer Accepted
                            </option>

                            <option value="backout"
                                {{ old('status', $onboarding->status) === 'backout' ? 'selected' : '' }}>
                                Backout
                            </option>

                            <option value="docs_share"
                                {{ old('status', $onboarding->status) === 'docs_share' ? 'selected' : '' }}>
                                Docs Share
                            </option>

                            <option value="joined"
                                {{ old('status', $onboarding->status) === 'joined' ? 'selected' : '' }}>
                                Joined
                            </option>

                            <option value="in_progress"
                                {{ old('status', $onboarding->status) === 'in_progress' ? 'selected' : '' }}>
                                In Progress
                            </option>

                            <option value="bgv_innititead"
                                {{ old('status', $onboarding->status) === 'bgv_innititead' ? 'selected' : '' }}>
                                BGV Initiated
                            </option>

                            <option value="bgv_completed"
                                {{ old('status', $onboarding->status) === 'bgv_completed' ? 'selected' : '' }}>
                                BGV Completed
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
                               value="{{ old('offer_date', optional($onboarding->offer_date)->format('Y-m-d')) }}"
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
                               value="{{ old('offer_accepted_date', optional($onboarding->offer_accepted_date)->format('Y-m-d')) }}"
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
                               value="{{ old('joining_date', optional($onboarding->joining_date)->format('Y-m-d')) }}"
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
                        Update Onboarding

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