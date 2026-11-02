@extends('layouts.app')

@section('title', 'Edit Policy')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Edit Policy</h4>
            </div>

            <a href="{{ route('policy.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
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

                <form method="POST" action="{{ route('policy.update', $policy->id) }}">

                    @csrf

                    @method('PUT')


                    {{-- Policy Name --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Policy Name
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="policy_name" class="form-control"
                            value="{{ old('policy_name', $policy->policy_name) }}" required>

                    </div>


                    {{-- Version --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Version
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number" name="version" class="form-control"
                            value="{{ old('version', $policy->version) }}" min="1" required>

                    </div>


                    {{-- Status --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Status
                            <span class="text-danger">*</span>
                        </label>

                        <select name="status" class="form-select" required>

                            <option value="">
                                Select Status
                            </option>

                            <option value="active" {{ old('status', $policy->status) == 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive" {{ old('status', $policy->status) == 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>


                    {{-- Policy Param --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Policy Param
                            <span class="text-danger">*</span>
                        </label>

                        <select name="policy_param_id" id="policy_param_id" class="form-select" required>

                            <option value="">
                                Select Policy Param
                            </option>

                            @foreach ($policyParams as $param)
                                <option value="{{ $param->id }}" data-default-value="{{ $param->default_param_value }}"
                                    {{ old('policy_param_id', optional($selectedPolicyParam)->param_id) == $param->id ? 'selected' : '' }}>
                                    {{ $param->param_name }}
                                </option>
                            @endforeach

                        </select>

                    </div>


                    {{-- Param Value --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Param Value
                        </label>

                        <input type="text" name="param_value" id="param_value" class="form-control"
                            value="{{ old('param_value', optional($selectedPolicyParam)->param_value) }}"
                            placeholder="Enter parameter value">

                    </div>


                    {{-- Buttons --}}
                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i>
                            Update
                        </button>

                        <a href="{{ route('policy.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- Default Param Value --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const policyParam =
                document.getElementById('policy_param_id');

            const paramValue =
                document.getElementById('param_value');

            policyParam.addEventListener('change', function() {

                const selectedOption =
                    policyParam.options[
                        policyParam.selectedIndex
                    ];

                if (
                    selectedOption &&
                    selectedOption.dataset.defaultValue !== undefined
                ) {

                    paramValue.value =
                        selectedOption.dataset.defaultValue || '';

                } else {

                    paramValue.value = '';

                }

            });

        });
    </script>

@endsection
