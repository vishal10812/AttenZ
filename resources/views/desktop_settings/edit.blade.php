@extends('layouts.app')

@section('title', 'Edit Desktop Setting')

@section('content')

    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-1">Edit Desktop Setting</h4>
                <p class="text-muted mb-0">Update desktop setting</p>
            </div>

            <a href="{{ route('desktop-settings.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>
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

        {{-- Edit Form --}}
        <div class="card shadow-sm">

            <div class="card-header">
                <h5 class="mb-0">Edit Setting</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('desktop-settings.update', $setting->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- Parameter Name --}}
                        <div class="col-md-6 mb-3">

                            <label for="param_name" class="form-label">
                                Parameter Name
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="param_name" id="param_name"
                                class="form-control @error('param_name') is-invalid @enderror"
                                value="{{ old('param_name', $setting->param_name) }}" placeholder="Enter parameter name"
                                required>

                            @error('param_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Parameter Value --}}
                        <div class="col-md-6 mb-3">

                            <label for="param_value" class="form-label">
                                Parameter Value
                            </label>

                            <input type="text" name="param_value" id="param_value"
                                class="form-control @error('param_value') is-invalid @enderror"
                                value="{{ old('param_value', $setting->param_value) }}" placeholder="Enter parameter value">

                            @error('param_value')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Description --}}
                        <div class="col-md-12 mb-3">

                            <label for="description" class="form-label">
                                Description
                            </label>

                            <textarea name="description" id="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror" placeholder="Enter description">{{ old('description', $setting->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('desktop-settings.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Update Setting
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
