<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">
            Team Name <span class="text-danger">*</span>
        </label>

        <input type="text" name="team_name" class="form-control @error('team_name') is-invalid @enderror"
            value="{{ old('team_name', $team->team_name ?? '') }}" placeholder="Enter Team Name">

        @error('team_name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    {{-- <div class="col-md-3 mb-3">

        <label class="form-label">
            Status <span class="text-danger">*</span>
        </label>

        <select name="status" class="form-select @error('status') is-invalid @enderror">

            <option value="1" {{ old('status', $team->status ?? 1) == 1 ? 'selected' : '' }}>
                Active
            </option>

            <option value="0" {{ old('status', $team->status ?? 1) == 0 ? 'selected' : '' }}>
                Inactive
            </option>

        </select>

        @error('status')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div> --}}

    {{-- <div class="col-md-12 mb-3">

        <label class="form-label">
            Status Message
        </label>

        <textarea name="status_message" rows="3" class="form-control @error('status_message') is-invalid @enderror"
            placeholder="Enter Status Message">{{ old('status_message', $team->status_message ?? '') }}</textarea>

        @error('status_message')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror --}}

    {{-- </div> --}}

</div>
