
@extends('layouts.app')

@section('title', 'Edit User Attendance Setting')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4 class="mb-0">Edit User Attendance Setting</h4>

            <a href="{{ route('user-attendance-settings.index') }}"
               class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>

        </div>

        <div class="card-body">

            <form action="{{ route('user-attendance-settings.update', $setting->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Employee --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Select Employee <span class="text-danger">*</span>
                        </label>

                        <select name="user_id" class="form-select" required>

                            <option value="">Select Employee</option>

                            @foreach($users as $user)

                                <option value="{{ $user->id }}"
                                    {{ old('user_id', $setting->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('user_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    {{-- Parameter Name --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Parameter Name <span class="text-danger">*</span>
                        </label>

                        <select name="param_id"
                                id="param_id"
                                class="form-select"
                                required>

                            <option value="">Select Parameter</option>

                            @foreach($parameters as $parameter)

                                <option
                                    value="{{ $parameter->id }}"
                                    data-master-value="{{ $parameter->param_value }}"
                                    {{ old('param_id', $setting->param_id) == $parameter->id ? 'selected' : '' }}>

                                    {{ $parameter->param_name }}

                                </option>

                            @endforeach

                        </select>

                        @error('param_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    {{-- Parameter Value --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Parameter Value <span class="text-danger">*</span>
                        </label>

                        {{-- True / False Dropdown --}}
                        <div id="booleanField" style="display:none;">

                            <select name="param_value"
                                    id="booleanValue"
                                    class="form-select"
                                    disabled>

                                <option value="">Select Value</option>

                                <option value="true"
                                    {{ strtolower((string) old('param_value', $setting->param_value)) === 'true' ? 'selected' : '' }}>
                                    True
                                </option>

                                <option value="false"
                                    {{ strtolower((string) old('param_value', $setting->param_value)) === 'false' ? 'selected' : '' }}>
                                    False
                                </option>

                            </select>

                        </div>

                        {{-- Text / Number Input --}}
                        <div id="textField" style="display:none;">

                            <input type="text"
                                   name="param_value"
                                   id="textValue"
                                   class="form-control"
                                   value="{{ old('param_value', $setting->param_value) }}"
                                   placeholder="Enter parameter value"
                                   disabled>

                        </div>

                        @error('param_value')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    {{-- Remarks --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">Remarks</label>

                        <textarea name="remarks"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Enter remarks">{{ old('remarks', $setting->remarks) }}</textarea>

                        @error('remarks')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                </div>

                <div class="mt-3">

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Setting
                    </button>

                    <a href="{{ route('user-attendance-settings.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
(function () {

    function initializeParameterField() {

        const parameterSelect = document.getElementById('param_id');

        const booleanField = document.getElementById('booleanField');
        const textField = document.getElementById('textField');

        const booleanValue = document.getElementById('booleanValue');
        const textValue = document.getElementById('textValue');

        if (!parameterSelect) {
            return;
        }

        function updateParameterField(resetValue = false) {

            const selectedOption =
                parameterSelect.options[parameterSelect.selectedIndex];

            const masterValue = selectedOption
                ? (selectedOption.dataset.masterValue || '')
                    .trim()
                    .toLowerCase()
                : '';

            const isBoolean = ['true', 'false'].includes(masterValue);

            if (resetValue) {
                booleanValue.value = '';
                textValue.value = '';
            }

            if (isBoolean) {

                booleanField.style.display = 'block';
                textField.style.display = 'none';

                booleanValue.disabled = false;
                booleanValue.required = true;

                textValue.disabled = true;
                textValue.required = false;

            } else if (selectedOption && selectedOption.value !== '') {

                booleanField.style.display = 'none';
                textField.style.display = 'block';

                booleanValue.disabled = true;
                booleanValue.required = false;

                textValue.disabled = false;
                textValue.required = true;

                textValue.placeholder = 'Enter value (Master: ' +
                    selectedOption.dataset.masterValue + ')';

            } else {

                booleanField.style.display = 'none';
                textField.style.display = 'none';

                booleanValue.disabled = true;
                booleanValue.required = false;

                textValue.disabled = true;
                textValue.required = false;
            }
        }

        // Parameter change
        parameterSelect.addEventListener('change', function () {
            updateParameterField(true);
        });

        // Show existing saved value on page load
        updateParameterField(false);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeParameterField);
    } else {
        initializeParameterField();
    }

})();
</script>

@endsection