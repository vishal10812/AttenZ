@push('styles')
    <style>
        .ual-form-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            margin-bottom: 6px;
            display: block;
        }

        .ual-form-wrap .select2-container .select2-selection--single {
            height: 40px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 10px !important;
            display: flex;
            align-items: center;
        }

        .ual-form-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px !important;
            padding-left: 12px !important;
            font-size: 13.5px;
        }

        .ual-form-wrap .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px !important;
        }
    </style>
@endpush

<input type="hidden" name="attendance_location_id" value="{{ $location->id }}">

<div class="row g-3 ual-form-wrap">
    <div class="col-md-4">
        <label for="user_id" class="ual-form-label">
            User / Employee Name <span class="text-danger">*</span>
        </label>
        <select name="user_id" id="user_id" class="form-select searchable-dropdown" required>
            <option value="">Select User / Employee</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}"
                    {{ old('user_id', $userAttendanceLocation->user_id ?? '') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        @error('user_id')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-5">
        <label for="shift_schedule_id" class="ual-form-label">
            Shift Schedule <span class="text-danger">*</span>
        </label>
        <select name="shift_schedule_id" id="shift_schedule_id" class="form-select searchable-dropdown" required>
            <option value="">Select Shift Schedule</option>
            @foreach ($shifts as $shift)
                <option value="{{ $shift->id }}"
                    {{ old('shift_schedule_id', $userAttendanceLocation->shift_schedule_id ?? '') == $shift->id ? 'selected' : '' }}>
                    {{ $shift->shift_schedule }}
                </option>
            @endforeach
        </select>
        @error('shift_schedule_id')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="status" class="ual-form-label">
            Status <span class="text-danger">*</span>
        </label>
        <select name="status" id="status" class="form-select rounded-3" style="height: 40px;">
            <option value="active"
                {{ old('status', $userAttendanceLocation->status ?? 'active') == 'active' ? 'selected' : '' }}>
                Active
            </option>
            <option value="inactive"
                {{ old('status', $userAttendanceLocation->status ?? '') == 'inactive' ? 'selected' : '' }}>
                Inactive
            </option>
        </select>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#user_id').select2({
                width: '100%',
                placeholder: 'Search and select employee',
                allowClear: true,
                minimumResultsForSearch: 0
            });

            $('#shift_schedule_id').select2({
                width: '100%',
                placeholder: 'Search and select shift schedule',
                allowClear: true,
                minimumResultsForSearch: 0
            });
        });
    </script>
@endpush
