<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Shift Schedule <span class="text-danger">*</span></label>
        <input type="hidden" name="shift_schedule_id"
            value="{{ old('shift_schedule_id', $dayshift->shift_schedule_id ?? $shift->id) }}">
        <input type="text" class="form-control bg-light"
            value="{{ $dayshift->shiftSchedule->shift_schedule ?? $shift->shift_schedule }}" readonly>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Day <span class="text-danger">*</span></label>

        @php
            $weekDays = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            $defaultDays = isset($dayshift) && $dayshift->day ? [$dayshift->day] : [];
            $selectedDays = old('days', $defaultDays);
            if (in_array('All Days', $selectedDays, true)) {
                $selectedDays = $weekDays;
            }
        @endphp

        <div class="dropdown w-100">
            <button
                class="form-control text-start d-flex align-items-center justify-content-between dropdown-toggle @error('days') is-invalid @enderror"
                type="button" id="dayDropdownBtn" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                aria-expanded="false">
                <span id="dayDropdownText" class="text-truncate">Select Day / All Days</span>
            </button>

            <div class="dropdown-menu w-100 p-2 shadow" aria-labelledby="dayDropdownBtn"
                style="max-height: 290px; overflow-y: auto;">
                <label class="dropdown-item rounded-2 d-flex align-items-center gap-2 py-2 border-bottom mb-1 fw-bold text-primary"
                    for="allDaysCheckbox" style="cursor: pointer;">
                    <input class="form-check-input m-0" type="checkbox" id="allDaysCheckbox">
                    <span>All Days</span>
                </label>

                @foreach ($weekDays as $day)
                    <label class="dropdown-item rounded-2 d-flex align-items-center gap-2 py-2"
                        for="dayCheckbox_{{ $loop->index }}" style="cursor: pointer;">
                        <input class="form-check-input m-0 day-checkbox" type="checkbox"
                            name="days[]" value="{{ $day }}" id="dayCheckbox_{{ $loop->index }}"
                            {{ in_array($day, $selectedDays, true) ? 'checked' : '' }}>
                        <span>{{ $day }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        @error('days')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
        @error('days.*')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Start Time <span class="text-danger">*</span></label>
        <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror"
            value="{{ old('start_time', $dayshift->start_time ?? '') }}" required>
        @error('start_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">End Time <span class="text-danger">*</span></label>
        <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror"
            value="{{ old('end_time', $dayshift->end_time ?? '') }}" required>
        @error('end_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Grace Minutes <span class="text-danger">*</span></label>
        <input type="number" name="grace_minutes" min="0"
            class="form-control @error('grace_minutes') is-invalid @enderror"
            placeholder="Enter Grace Minutes"
            value="{{ old('grace_minutes', $dayshift->grace_minutes ?? '') }}" required>
        @error('grace_minutes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const allDays = document.getElementById('allDaysCheckbox');
            const dayCheckboxes = document.querySelectorAll('.day-checkbox');
            const text = document.getElementById('dayDropdownText');

            function syncDayDropdown() {
                const selected = Array.from(dayCheckboxes)
                    .filter(cb => cb.checked)
                    .map(cb => cb.value);

                const total = dayCheckboxes.length;

                if (selected.length === total && total > 0) {
                    text.textContent = 'All Days (7 selected)';
                } else if (selected.length > 0) {
                    text.textContent = selected.join(', ');
                } else {
                    text.textContent = 'Select Day / All Days';
                }

                if (allDays) {
                    allDays.checked = total > 0 && selected.length === total;
                    allDays.indeterminate = selected.length > 0 && selected.length < total;
                }
            }

            allDays?.addEventListener('change', function () {
                dayCheckboxes.forEach(cb => {
                    cb.checked = allDays.checked;
                });
                syncDayDropdown();
            });

            dayCheckboxes.forEach(cb => {
                cb.addEventListener('change', syncDayDropdown);
            });

            syncDayDropdown();
        });
    </script>
@endpush
