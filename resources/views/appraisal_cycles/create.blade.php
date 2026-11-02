@extends('layouts.app')

@section('title', 'Add Appraisal Cycle')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- Header --}}
        <div class="card shadow-sm border-0 mb-3">

            <div class="card-body py-2">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h5 class="mb-0 fw-semibold">
                            <i class="fa fa-calendar-plus me-2"></i>
                            Add Appraisal Cycle
                        </h5>

                        <small class="text-muted">
                            Create a new appraisal cycle
                        </small>
                    </div>

                    <a href="{{ route('appraisal-cycles.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left me-1"></i>
                        Back
                    </a>

                </div>

            </div>

        </div>


        {{-- Form --}}
        <div class="card shadow-sm border-0">

            <div class="card-body">

                <form method="POST" action="{{ route('appraisal-cycles.store') }}">

                    @csrf

                    <div class="row">

                        {{-- Name --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Appraisal Cycle Name
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" placeholder="e.g. FY2026 Annual Appraisal">

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Status --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Status
                                <span class="text-danger">*</span>
                            </label>

                            <select name="status" class="form-select @error('status') is-invalid @enderror">

                                <option value="">Select Status</option>

                                <option value="Draft" {{ old('status') == 'Draft' ? 'selected' : '' }}>
                                    Draft
                                </option>

                                <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="Closed" {{ old('status') == 'Closed' ? 'selected' : '' }}>
                                    Closed
                                </option>

                            </select>

                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Start Date --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Start Date
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date" name="start_date"
                                class="form-control @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date') }}">

                            @error('start_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- End Date --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                End Date
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date" name="end_date"
                                class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}">

                            @error('end_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- Buttons --}}
                    <div class="d-flex justify-content-end gap-2 mt-2">

                        <a href="{{ route('appraisal-cycles.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i>
                            Save Appraisal Cycle
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
