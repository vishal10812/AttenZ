@extends('layouts.app')

@section('title', 'Add Rating')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- Header --}}
        <div class="card shadow-sm border-0 mb-3">

            <div class="card-body py-2">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h5 class="mb-0 fw-semibold">
                            <i class="fa fa-star me-2"></i>
                            Add Rating
                        </h5>

                        <small class="text-muted">
                            Create a new performance rating
                        </small>
                    </div>

                    <a href="{{ route('rating-master.index') }}" class="btn btn-secondary btn-sm">

                        <i class="fa fa-arrow-left me-1"></i>
                        Back

                    </a>

                </div>

            </div>

        </div>


        {{-- Form --}}
        <div class="card shadow-sm border-0">

            <div class="card-body">

                <form method="POST" action="{{ route('rating-master.store') }}">

                    @csrf

                    <div class="row">

                        {{-- Rating Value --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Rating Value
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="rating_value"
                                class="form-control @error('rating_value') is-invalid @enderror"
                                value="{{ old('rating_value') }}" min="0" max="99.99" step="0.01"
                                placeholder="e.g. 5">

                            @error('rating_value')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Rating Name --}}
                        <div class="col-md-8 mb-3">

                            <label class="form-label">
                                Rating Name
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="rating_name"
                                class="form-control @error('rating_name') is-invalid @enderror"
                                value="{{ old('rating_name') }}" maxlength="100" placeholder="e.g. Outstanding">

                            @error('rating_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Description --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Description
                            </label>

                            <textarea name="description" rows="4" maxlength="255"
                                class="form-control @error('description') is-invalid @enderror" placeholder="Enter rating description...">{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- Buttons --}}
                    <div class="d-flex justify-content-end gap-2 mt-2">

                        <a href="{{ route('rating-master.index') }}" class="btn btn-secondary">

                            Cancel

                        </a>

                        <button type="submit" class="btn btn-primary">

                            <i class="fa fa-save me-1"></i>
                            Save Rating

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
