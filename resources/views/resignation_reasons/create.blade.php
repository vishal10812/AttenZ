@extends('layouts.app')

@section('title', 'Create Resignation Reason')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- PAGE HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>

                <h4 class="mb-1">
                    Create Resignation Reason
                </h4>

                <p class="text-muted mb-0">
                    Add a new resignation reason
                </p>

            </div>

            <a href="{{ route('resignation-reasons.index') }}" class="btn btn-secondary">

                <i class="bi bi-arrow-left"></i>
                Back

            </a>

        </div>


        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach

                </ul>

            </div>

        @endif


        <div class="card">

            <div class="card-body">

                <form action="{{ route('resignation-reasons.store') }}" method="POST">

                    @csrf


                    {{-- REASON --}}
                    <div class="mb-3">

                        <label for="reason_name" class="form-label">

                            Reason <span class="text-danger">*</span>

                        </label>

                        <input type="text" name="reason_name" id="reason_name" class="form-control"
                            value="{{ old('reason_name') }}" placeholder="Enter resignation reason">

                    </div>


                    {{-- DESCRIPTION --}}
                    <div class="mb-3">

                        <label for="description" class="form-label">

                            Description

                        </label>

                        <textarea name="description" id="description" rows="4" class="form-control" placeholder="Enter description">{{ old('description') }}</textarea>

                    </div>


                    {{-- STATUS --}}
                    <div class="mb-3">

                        <label for="status" class="form-label">

                            Status <span class="text-danger">*</span>

                        </label>

                        <select name="status" id="status" class="form-select">

                            <option value="ACTIVE" {{ old('status', 'ACTIVE') === 'ACTIVE' ? 'selected' : '' }}>

                                ACTIVE

                            </option>

                            <option value="INACTIVE" {{ old('status') === 'INACTIVE' ? 'selected' : '' }}>

                                INACTIVE

                            </option>

                        </select>

                    </div>


                    {{-- BUTTONS --}}
                    <button type="submit" class="btn btn-primary">

                        <i class="bi bi-check-circle"></i>
                        Save Reason

                    </button>

                    <a href="{{ route('resignation-reasons.index') }}" class="btn btn-secondary">

                        Cancel

                    </a>

                </form>

            </div>

        </div>

    </div>

@endsection
