
@extends('layouts.app')

@section('title', 'Edit User Attendance Setting')

@section('content')

<div class="container-fluid py-2" style="max-width: 1100px;">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3 p-4 rounded-4 text-white"
        style="background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%); box-shadow: 0 10px 28px rgba(30, 58, 138, 0.18);">
        <div class="d-flex align-items-center gap-3">
            <span class="rounded-3 d-inline-flex align-items-center justify-content-center"
                style="width: 44px; height: 44px; background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.24); font-size: 18px;">
                <i class="fas fa-user-gear"></i>
            </span>
            <div>
                <h4 class="mb-0 fw-bold text-white">Edit User Attendance Setting</h4>
                <small style="color: rgba(255,255,255,0.82);">Update custom attendance parameter override for an employee</small>
            </div>
        </div>

        <a href="{{ route('user-attendance-settings.index') }}"
           class="btn btn-light btn-sm fw-semibold px-3 py-2 rounded-3">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden" style="border-top: 3px solid #2563eb !important;">
        <div class="card-body p-4">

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

                        <select name="user_id" id="user_id_select" class="form-select searchable-employee" required>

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

@push('styles')
<style>
    .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
        padding-left: 12px;
        color: #212529;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function () {
        $('#user_id_select').select2({
            placeholder: 'Select Employee',
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endpush

@endsection