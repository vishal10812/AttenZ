@extends('layouts.app')

@section('title', 'Add Policy Parameter')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">
                    Add Policy Parameter
                </h4>

                <small class="text-muted">
                    Policy: {{ $policy->policy_name }}
                </small>
            </div>

            <a href="{{ route('policy.params.index', $policy->id) }}" class="btn btn-secondary">
                Back
            </a>

        </div>


        {{-- Card --}}
        <div class="card">

            <div class="card-body">

                <form method="POST" action="{{ route('policy.params.store', $policy->id) }}">

                    @csrf


                    {{-- Parameter --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Parameter
                        </label>

                        <select name="param_id" id="param_id" class="form-select" required>

                            <option value="">
                                Select Parameter
                            </option>

                            @foreach ($params as $param)
                                <option value="{{ $param->id }}" data-default="{{ $param->default_param_value }}">

                                    {{ $param->param_name }}

                                </option>
                            @endforeach

                        </select>

                        @error('param_id')
                            <div class="text-danger mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Parameter Value --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Parameter Value
                        </label>

                        <select name="param_value" id="param_value" class="form-select" required disabled>

                            <option value="">
                                Select Parameter First
                            </option>

                        </select>

                        @error('param_value')
                            <div class="text-danger mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Status --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Status
                        </label>

                        <select name="status" class="form-select" required>

                            <option value="active">
                                Active
                            </option>

                            <option value="inactive">
                                Inactive
                            </option>

                        </select>

                        @error('status')
                            <div class="text-danger mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Buttons --}}
                    <button type="submit" class="btn btn-primary">
                        Save Parameter
                    </button>

                    <a href="{{ route('policy.params.index', $policy->id) }}" class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>


    {{-- JavaScript --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const paramSelect = document.getElementById('param_id');
                const valueSelect = document.getElementById('param_value');

                paramSelect.addEventListener('change', function() {

                    const selectedOption =
                        this.options[this.selectedIndex];

                    const defaultValue =
                        selectedOption.getAttribute('data-default');

                    // Clear old values
                    valueSelect.innerHTML = '';

                    // No parameter selected
                    if (!defaultValue) {

                        valueSelect.disabled = true;

                        const option = document.createElement('option');

                        option.value = '';
                        option.textContent = 'Select Parameter First';

                        valueSelect.appendChild(option);

                        return;
                    }


                    // Enable value dropdown
                    valueSelect.disabled = false;


                    // True option
                    const trueOption = document.createElement('option');

                    trueOption.value = 'true';
                    trueOption.textContent = 'true';

                    valueSelect.appendChild(trueOption);


                    // False option
                    const falseOption = document.createElement('option');

                    falseOption.value = 'false';
                    falseOption.textContent = 'false';

                    valueSelect.appendChild(falseOption);


                    // Select default value
                    valueSelect.value = defaultValue;

                });

            });
        </script>
    @endpush

@endsection
