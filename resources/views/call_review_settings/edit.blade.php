@extends('layouts.app')

@section('title', 'Edit Call Review Setting')

@section('content')

    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h4>Edit Call Review Setting</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('call-review-settings.update', $callReviewSetting->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Parameter Name</label>

                        <input type="text" class="form-control bg-light" value="{{ $callReviewSetting->param_name }}"
                            readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Parameter Value</label>

                        <input type="text" name="param_value"
                            class="form-control @error('param_value') is-invalid @enderror"
                            value="{{ old('param_value', $callReviewSetting->param_value) }}">

                        @error('param_value')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Remarks</label>

                        <textarea class="form-control bg-light" rows="4" readonly>{{ $callReviewSetting->remarks }}</textarea>
                    </div>

                    <div class="d-flex">

                        <button class="btn btn-success">
                            <i class="fas fa-save"></i> Update
                        </button>

                        <a href="{{ route('call-review-settings.index') }}" class="btn btn-secondary ms-2">
                            Back
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
