<div class="row g-4">

    <div class="col-12">
        <div class="d-flex align-items-center gap-2 pb-2 border-bottom">
            <i class="fa-solid fa-building text-primary"></i>
            <span class="fw-bold text-dark" style="font-size: 13.5px;">General Information</span>
        </div>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold text-uppercase"
            style="font-size: 11.5px; letter-spacing: 0.04em; color: #475569;">
            Location Name <span class="text-danger">*</span>
        </label>
        <input type="text" name="location_name"
            class="form-control rounded-3 @error('location_name') is-invalid @enderror"
            style="height: 40px;"
            placeholder="e.g. Head Office - Delhi"
            value="{{ old('location_name', $attendanceLocation->location_name ?? '') }}">
        @error('location_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold text-uppercase"
            style="font-size: 11.5px; letter-spacing: 0.04em; color: #475569;">
            Location Type <span class="text-danger">*</span>
        </label>
        <select name="type" class="form-select rounded-3 @error('type') is-invalid @enderror" style="height: 40px;">
            <option value="office" {{ old('type', $attendanceLocation->type ?? '') == 'office' ? 'selected' : '' }}>
                Office
            </option>
            <option value="home" {{ old('type', $attendanceLocation->type ?? '') == 'home' ? 'selected' : '' }}>
                Home
            </option>
        </select>
        @error('type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check form-switch border rounded-3 px-3 py-2 w-100 d-flex align-items-center justify-content-between"
            style="height: 40px;">
            <label class="form-check-label fw-semibold mb-0" for="is_active" style="font-size: 13.5px;">
                Active Location
            </label>
            <input type="checkbox" class="form-check-input ms-0" name="is_active" id="is_active" value="1"
                {{ old('is_active', $attendanceLocation->is_active ?? true) ? 'checked' : '' }}>
        </div>
    </div>

    <div class="col-12 pt-2">
        <div class="d-flex align-items-center gap-2 pb-2 border-bottom">
            <i class="fa-solid fa-crosshairs text-primary"></i>
            <span class="fw-bold text-dark" style="font-size: 13.5px;">Geofence Coordinates &amp; Radius</span>
        </div>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold text-uppercase"
            style="font-size: 11.5px; letter-spacing: 0.04em; color: #475569;">
            Latitude <span class="text-danger">*</span>
        </label>
        <input type="text" name="latitude"
            class="form-control rounded-3 @error('latitude') is-invalid @enderror"
            style="height: 40px;"
            placeholder="e.g. 28.6139"
            value="{{ old('latitude', $attendanceLocation->latitude ?? '') }}">
        @error('latitude')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold text-uppercase"
            style="font-size: 11.5px; letter-spacing: 0.04em; color: #475569;">
            Longitude <span class="text-danger">*</span>
        </label>
        <input type="text" name="longitude"
            class="form-control rounded-3 @error('longitude') is-invalid @enderror"
            style="height: 40px;"
            placeholder="e.g. 77.2090"
            value="{{ old('longitude', $attendanceLocation->longitude ?? '') }}">
        @error('longitude')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold text-uppercase"
            style="font-size: 11.5px; letter-spacing: 0.04em; color: #475569;">
            Radius (Meters) <span class="text-danger">*</span>
        </label>
        <input type="number" name="radius"
            class="form-control rounded-3 @error('radius') is-invalid @enderror"
            style="height: 40px;"
            min="1"
            value="{{ old('radius', $attendanceLocation->radius ?? 100) }}">
        @error('radius')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>
