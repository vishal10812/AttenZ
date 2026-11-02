@extends('layouts.app')

@section('title', 'Edit Attendance Setting')

@section('content')

    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h4>Edit Attendance Setting</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('attendance-settings.update', $attendanceSetting->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">
                            Parameter Name
                        </label>

                        <input type="text" class="form-control" value="{{ $attendanceSetting->param_name }}" readonly>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Parameter Value
                        </label>

                        <input type="text" name="param_value"
                            class="form-control @error('param_value') is-invalid @enderror"
                            value="{{ old('param_value', $attendanceSetting->param_value) }}">

                        @error('param_value')
                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Remarks
                        </label>

                        <textarea class="form-control" rows="4" readonly>{{ $attendanceSetting->remarks }}</textarea>

                    </div>

                    <div class="d-flex">

                        <button type="submit" class="btn btn-success">

                            <i class="fas fa-save"></i> Update

                        </button>

                        <a href="{{ route('attendance-settings.index') }}" class="btn btn-secondary ms-2">

                            Back

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
