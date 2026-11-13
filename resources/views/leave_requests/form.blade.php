
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

<style>
    .select2-container {
        width: 100% !important;
    }

    .select2-container .select2-selection--single {
        height: 38px !important;
        border: 1px solid #ced4da !important;
        border-radius: 0.375rem !important;
    }

    .select2-container .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
        padding-left: 12px !important;
    }

    .select2-container .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }
</style>

<div class="row">

    @if(auth()->user()->hasRole(['admin', 'hr']))
        <div class="col-md-12 mb-3">
            <label class="form-label fw-bold text-primary">Apply On Behalf Of (Employee)</label>

            <select name="user_id"
                    id="behalf_user_id"
                    class="form-select select2 @error('user_id') is-invalid @enderror"
                    required>

                <option value="">-- Select Employee --</option>

                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ old('user_id', $userId ?? '') == $u->id ? 'selected' : '' }}>
                        {{ $u->name }} ({{ $u->email }})
                    </option>
                @endforeach

            </select>

            @error('user_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const behalfUserSelect = $('#behalf_user_id');

                if (behalfUserSelect.length) {

                    behalfUserSelect.select2({
                        placeholder: "Search Employee",
                        allowClear: true,
                        width: '100%'
                    });

                    behalfUserSelect.on('change', function() {

                        let val = this.value;
                        let url = new URL(window.location.href);

                        if (val) {
                            url.searchParams.set('user_id', val);
                        } else {
                            url.searchParams.delete('user_id');
                        }

                        window.location.href = url.toString();

                    });
                }
            });
        </script>
    @endif

    <div class="col-md-3 mb-3">
        <label class="form-label">Leave Type</label>

        <select name="leave_type_id" id="leave_type_id" class="form-control @error('leave_type_id') is-invalid @enderror"
            required>

            <option value="">Select Leave Type</option>
            @foreach ($leaveTypes as $leaveType)
                <option value="{{ $leaveType->id }}"
                    data-balance="{{ $leaveType->balance ?? 0 }}"
                    data-require-balance="{{ $leaveType->require_balance }}"
                    {{ old('leave_type_id', $leaveRequest->leave_type_id ?? '') == $leaveType->id ? 'selected' : '' }}>

                    @if ($leaveType->require_balance)
                        {{ $leaveType->leave_name }}
                        (Balance: {{ $leaveType->balance ?? 0 }})
                    @else
                        {{ $leaveType->leave_name }} (No Balance Limit)
                    @endif

                </option>
            @endforeach

        </select>

        @error('leave_type_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Duration</label>

        <select name="duration" id="leave_duration" class="form-control @error('duration') is-invalid @enderror" required>
            <option value="">Select Duration</option>
            <option value="Full Day" {{ old('duration', $leaveRequest->duration ?? '') == 'Full Day' ? 'selected' : '' }}>Full Day</option>
            <option value="First Half" {{ old('duration', $leaveRequest->duration ?? '') == 'First Half' ? 'selected' : '' }}>First Half</option>
            <option value="Second Half" {{ old('duration', $leaveRequest->duration ?? '') == 'Second Half' ? 'selected' : '' }}>Second Half</option>
        </select>

        @error('duration')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3 mb-3" id="start_date_container">
        <label class="form-label">Start Date</label>

        <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror"
            value="{{ old('start_date', isset($leaveRequest) ? ($leaveRequest->start_date instanceof \Carbon\Carbon ? $leaveRequest->start_date->format('Y-m-d') : substr($leaveRequest->start_date, 0, 10)) : '') }}" required>

        @error('start_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3 mb-3" id="end_date_container">
        <label class="form-label">End Date</label>

        <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror"
            value="{{ old('end_date', isset($leaveRequest) ? ($leaveRequest->end_date instanceof \Carbon\Carbon ? $leaveRequest->end_date->format('Y-m-d') : substr($leaveRequest->end_date, 0, 10)) : '') }}" required>

        @error('end_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">User Remarks</label>

        <textarea name="remarks" class="form-control" rows="3">{{ old('remarks', $leaveRequest->remarks ?? '') }}</textarea>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const leaveTypeSelect = document.getElementById('leave_type_id');
        const durationSelect = document.getElementById('leave_duration');
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');
        const endDateContainer = document.getElementById('end_date_container');
        const submitBtn = document.querySelector('button[type="submit"]');

        // Create balance warning element if not exists
        let warningDiv = document.getElementById('balance_warning');

        if (!warningDiv) {
            warningDiv = document.createElement('div');
            warningDiv.id = 'balance_warning';
            warningDiv.className = 'alert alert-danger mt-2 d-none';

            // Append it inside the form row
            document.querySelector('.row').appendChild(warningDiv);
        }

        function checkBalance() {

            const selectedOpt = leaveTypeSelect.options[leaveTypeSelect.selectedIndex];

            if (!selectedOpt || !selectedOpt.value) {

                warningDiv.classList.add('d-none');

                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('disabled');
                }

                return;
            }

            const balance = parseFloat(selectedOpt.getAttribute('data-balance') || 0);
            const requireBalance = selectedOpt.getAttribute('data-require-balance') === '1';
            const duration = durationSelect.value;

            if (!requireBalance) {

                warningDiv.classList.add('d-none');

                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('disabled');
                }

                return;
            }

            let requestedDays = 0;

            if (duration === 'First Half' || duration === 'Second Half') {
                requestedDays = 0.5;

            } else if (duration === 'Full Day') {

                const startVal = startDateInput.value;
                const endVal = endDateInput.value;

                if (startVal && endVal) {

                    const start = new Date(startVal);
                    const end = new Date(endVal);

                    if (end >= start) {

                        const diffTime = Math.abs(end - start);

                        requestedDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                    }
                }
            }

            if (requestedDays > balance) {

                warningDiv.innerText = `Not enough leave balance. Available: ${balance} days, Requested: ${requestedDays} days.`;

                warningDiv.classList.remove('d-none');

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('disabled');
                }

            } else {

                warningDiv.classList.add('d-none');

                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('disabled');
                }
            }
        }

        function updateDurationFields() {

            const duration = durationSelect.value;

            if (duration === 'First Half' || duration === 'Second Half') {

                endDateContainer.style.display = 'none';

                endDateInput.removeAttribute('required');

                endDateInput.value = startDateInput.value;

            } else {

                endDateContainer.style.display = 'block';

                endDateInput.setAttribute('required', 'required');
            }

            checkBalance();
        }

        if (durationSelect) {
            durationSelect.addEventListener('change', updateDurationFields);
        }

        if (leaveTypeSelect) {
            leaveTypeSelect.addEventListener('change', checkBalance);
        }

        if (startDateInput) {

            startDateInput.addEventListener('change', function() {

                if (durationSelect.value === 'First Half' || durationSelect.value === 'Second Half') {
                    endDateInput.value = this.value;
                }

                checkBalance();
            });
        }

        if (endDateInput) {
            endDateInput.addEventListener('change', checkBalance);
        }

        // Initialize state
        if (durationSelect) {
            updateDurationFields();
        }

    });
</script>