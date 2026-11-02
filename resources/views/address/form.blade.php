<input type="hidden" name="user_id" value="{{ $user->id }}">

<div class="row">

    <div class="col-md-4 mb-3">
        <label>Current Address</label>
        <textarea name="current_address" class="form-control" rows="3">{{ old('current_address', $contactInfo->current_address ?? '') }}</textarea>
    </div>

    <div class="col-md-4 mb-3">
        <label>Permanent Address</label>
        <textarea name="permanent_address" class="form-control" rows="3">{{ old('permanent_address', $contactInfo->permanent_address ?? '') }}</textarea>
    </div>

    <div class="col-md-4 mb-3">
        <label>Emergency Address</label>
        <textarea name="emergency_address" class="form-control" rows="3">{{ old('emergency_address', $contactInfo->emergency_address ?? '') }}</textarea>
    </div>

    <div class="col-md-4 mb-3">
        <label>Emergency Contact Name</label>
        <input type="text" name="emergency_name" class="form-control"
            value="{{ old('emergency_name', $contactInfo->emergency_name ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">
        <label>Emergency Mobile</label>
        <input type="text" name="emergency_mobile" class="form-control"
            value="{{ old('emergency_mobile', $contactInfo->emergency_mobile ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">
        <label>Email Address</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $contactInfo->email ?? '') }}">
    </div>

</div>
