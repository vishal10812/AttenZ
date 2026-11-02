@extends('layouts.app')

@section('title', 'Create User Resignation')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        <div class="card shadow-sm">

            <div class="card-header">
                <h5 class="mb-0">
                    Create User Resignation
                </h5>
            </div>

            <div class="card-body">

                <form action="{{ route('user-resignations.store') }}" method="POST">

                    @csrf

                    <div class="row">


                        {{-- EMPLOYEE --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Employee <span class="text-danger">*</span>
                            </label>

                            @if (auth()->user()->hasRole(['admin', 'hr']))

                                {{-- ADMIN / HR CAN SELECT EMPLOYEE --}}
                                <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror"
                                    required>

                                    <option value="">
                                        Select Employee
                                    </option>

                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ old('employee_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach

                                </select>
                            @else
                                {{-- LOGGED-IN EMPLOYEE --}}
                                <input type="hidden" name="employee_id" value="{{ auth()->id() }}">

                                <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>

                            @endif

                            @error('employee_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>



                        {{-- RESIGNATION REASON --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Resignation Reason
                                <span class="text-danger">*</span>
                            </label>

                            <select name="resignation_reason_id"
                                class="form-select @error('resignation_reason_id') is-invalid @enderror" required>

                                <option value="">
                                    Select Resignation Reason
                                </option>

                                @foreach ($reasons as $reason)
                                    <option value="{{ $reason->id }}"
                                        {{ old('resignation_reason_id') == $reason->id ? 'selected' : '' }}>
                                        {{ $reason->reason_name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('resignation_reason_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- RESIGNATION DATE --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Resignation Date
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date" name="resignation_date" value="{{ old('resignation_date') }}"
                                class="form-control @error('resignation_date') is-invalid @enderror" required>

                            @error('resignation_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- PROPOSED LAST WORKING DATE --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Proposed Last Working Date
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date" name="proposed_last_working_date"
                                value="{{ old('proposed_last_working_date') }}"
                                class="form-control @error('proposed_last_working_date') is-invalid @enderror" required>

                            @error('proposed_last_working_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- RESIGNATION DETAILS --}}
                        <div class="col-12 mb-3">

                            <label class="form-label">
                                Resignation Details
                            </label>

                            <textarea name="resignation_details" rows="4"
                                class="form-control @error('resignation_details') is-invalid @enderror">{{ old('resignation_details') }}</textarea>

                            @error('resignation_details')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- BUTTONS --}}
                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i>
                            Submit Resignation
                        </button>

                        <a href="{{ route('user-resignations.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
