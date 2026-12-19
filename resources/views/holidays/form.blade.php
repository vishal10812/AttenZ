<div class="row g-3">

    {{-- Holiday Date --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold text-uppercase"
            style="font-size: 11.5px; letter-spacing: 0.04em; color: #475569;">
            Holiday Date <span class="text-danger">*</span>
        </label>
        <input type="date" name="holiday_date" id="holiday_date"
            class="form-control rounded-3 @error('holiday_date') is-invalid @enderror"
            style="height: 40px;"
            value="{{ old('holiday_date', isset($holiday) ? \Carbon\Carbon::parse($holiday->holiday_date)->format('Y-m-d') : '') }}"
            required>
        <small id="day_name" class="text-primary fw-semibold mt-1 d-block" style="font-size: 12px;"></small>
        @error('holiday_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Holiday Year --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold text-uppercase"
            style="font-size: 11.5px; letter-spacing: 0.04em; color: #475569;">
            Holiday Year <span class="text-danger">*</span>
        </label>
        <input type="number" name="holiday_year" id="holiday_year"
            class="form-control rounded-3 @error('holiday_year') is-invalid @enderror"
            style="height: 40px;"
            value="{{ old('holiday_year', $holiday->holiday_year ?? date('Y')) }}"
            placeholder="e.g. {{ date('Y') }}" required>
        @error('holiday_year')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Description --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold text-uppercase"
            style="font-size: 11.5px; letter-spacing: 0.04em; color: #475569;">
            Description <span class="text-danger">*</span>
        </label>
        <input type="text" name="description"
            class="form-control rounded-3 @error('description') is-invalid @enderror"
            style="height: 40px;"
            value="{{ old('description', $holiday->description ?? '') }}"
            placeholder="e.g. Republic Day" required>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Holiday Type --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold text-uppercase"
            style="font-size: 11.5px; letter-spacing: 0.04em; color: #475569;">
            Holiday Type <span class="text-danger">*</span>
        </label>
        <select name="holiday_type"
            class="form-select rounded-3 @error('holiday_type') is-invalid @enderror"
            style="height: 40px;" required>
            <option value="">Select Holiday Type</option>
            @foreach (['National', 'State', 'Others'] as $type)
                <option value="{{ $type }}"
                    {{ old('holiday_type', $holiday->holiday_type ?? '') === $type ? 'selected' : '' }}>
                    {{ $type }}
                </option>
            @endforeach
        </select>
        @error('holiday_type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>

@push('scripts')
    <script>
        (function () {
            const dateInput = document.getElementById('holiday_date');
            const yearInput = document.getElementById('holiday_year');
            const dayNameEl = document.getElementById('day_name');

            function syncHolidayDateMeta() {
                if (!dateInput || !dateInput.value) {
                    if (dayNameEl) dayNameEl.textContent = '';
                    return;
                }
                const parts = dateInput.value.split('-');
                const dateObj = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
                if (!isNaN(dateObj.getTime())) {
                    if (dayNameEl) {
                        dayNameEl.textContent = dateObj.toLocaleDateString('en-US', { weekday: 'long' });
                    }
                    if (yearInput && parts[0]) {
                        yearInput.value = parts[0];
                    }
                }
            }

            if (dateInput) {
                dateInput.addEventListener('change', syncHolidayDateMeta);
                syncHolidayDateMeta();
            }
        })();
    </script>
@endpush
