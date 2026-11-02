@extends('layouts.app')

@section('title', 'Edit Policy Parameter')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Edit Policy Parameter</h4>

                <small class="text-muted">
                    Policy: {{ $policy->policy_name }}
                </small>
            </div>

            <a href="{{ route('policy.params.index', $policy->id) }}" class="btn btn-secondary">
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

        <div class="card">

            <div class="card-body">

                <form method="POST"
                    action="{{ route('policy.params.update', [
                        'policy' => $policy->id,
                        'policyParam' => $policyParam->id,
                    ]) }}">

                    @csrf
                    @method('PUT')


                    {{-- Parameter --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Parameter
                        </label>

                        <select name="param_id" id="param_id" class="form-select @error('param_id') is-invalid @enderror"
                            required>

                            <option value="">
                                Select Parameter
                            </option>

                            @foreach ($params as $param)
                                <option value="{{ $param->id }}"
                                    {{ old('param_id', $policyParam->param_id) == $param->id ? 'selected' : '' }}>

                                    {{ $param->param_name }}

                                </option>
                            @endforeach

                        </select>

                        @error('param_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Parameter Value --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Parameter Value
                        </label>

                        <select name="param_value" id="param_value"
                            class="form-select @error('param_value') is-invalid @enderror" required>

                            <option value="true"
                                {{ old('param_value', $policyParam->param_value) === 'true' ? 'selected' : '' }}>
                                true
                            </option>

                            <option value="false"
                                {{ old('param_value', $policyParam->param_value) === 'false' ? 'selected' : '' }}>
                                false
                            </option>

                        </select>

                        @error('param_value')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Status --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Status
                        </label>

                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror"
                            required>

                            <option value="active"
                                {{ old('status', $policyParam->status) === 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive"
                                {{ old('status', $policyParam->status) === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Buttons --}}
                    <button type="submit" class="btn btn-primary">
                        Update Parameter
                    </button>

                    <a href="{{ route('policy.params.index', $policy->id) }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>

@endsection
