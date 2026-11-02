<div class="row">

    <input type="hidden" name="employee_id"
        value="{{ old('employee_id', request('employee_id') ?? ($employeeFamily->employee_id ?? '')) }}">

    <div class="col-md-4 mb-3">
        <label class="form-label">Relationship <span class="text-danger">*</span></label>

        <select name="relationship_id" class="form-control" required>
            <option value="">Select Relationship</option>

            @foreach ($relationships as $relationship)
                <option value="{{ $relationship->id }}"
                    {{ old('relationship_id', $employeeFamily->relationship_id ?? '') == $relationship->id ? 'selected' : '' }}>
                    {{ $relationship->relationship_code }}
                </option>
            @endforeach
        </select>

        @error('relationship_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Member Name <span class="text-danger">*</span></label>

        <input type="text" name="member_name" class="form-control"
            value="{{ old('member_name', $employeeFamily->member_name ?? '') }}" required>

        @error('member_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Gender</label>

        <select name="gender" class="form-control">

            <option value="">Select Gender</option>

            <option value="Male" {{ old('gender', $employeeFamily->gender ?? '') == 'Male' ? 'selected' : '' }}>
                Male
            </option>

            <option value="Female" {{ old('gender', $employeeFamily->gender ?? '') == 'Female' ? 'selected' : '' }}>
                Female
            </option>

            <option value="Other" {{ old('gender', $employeeFamily->gender ?? '') == 'Other' ? 'selected' : '' }}>
                Other
            </option>

        </select>
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Date of Birth</label>

        <input type="date" name="date_of_birth" class="form-control"
            value="{{ old('date_of_birth', $employeeFamily->date_of_birth ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Mobile No</label>

        <input type="text" name="mobile_no" class="form-control"
            value="{{ old('mobile_no', $employeeFamily->mobile_no ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Occupation</label>

        <input type="text" name="occupation" class="form-control"
            value="{{ old('occupation', $employeeFamily->occupation ?? '') }}">
    </div>

    <div class="col-md-6 mb-3 d-flex align-items-center">

        <div class="col-md-4 mb-3">

            <input class="form-check-input" type="checkbox" name="is_dependent" value="1"
                {{ old('is_dependent', $employeeFamily->is_dependent ?? 1) ? 'checked' : '' }}>

            <label class="form-check-label">
                Is Dependent
            </label>

        </div>

    </div>

</div>
