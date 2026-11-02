
<div class="row g-4">

    {{-- Name --}}
    <div class="col-md-4">
        <label class="form-label fw-semibold">
            Name <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light">
                <i class="fa fa-user"></i>
            </span>
            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}"
                class="form-control @error('name') is-invalid @enderror">

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Email --}}
    <div class="col-md-4">
        <label class="form-label fw-semibold">
            Email <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light">
                <i class="fa fa-envelope"></i>
            </span>
            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
                class="form-control @error('email') is-invalid @enderror">

            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Status --}}
    <div class="col-md-4">
        <label class="form-label fw-semibold">
            Status <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <span class="input-group-text bg-light">
                <i class="fa fa-toggle-on"></i>
            </span>

            <select name="status" class="form-select">
                <option value="active" @selected(old('status', $user->status ?? '') == 'active')>
                    Active
                </option>

                <option value="inactive" @selected(old('status', $user->status ?? '') == 'inactive')>
                    Inactive
                </option>

                <option value="onboarding" @selected(old('status', $user->status ?? '') == 'onboarding')>
                    Onboarding
                </option>

                <option value="resigned" @selected(old('status', $user->status ?? '') == 'resigned')>
                    Resigned
                </option>
            </select>
        </div>
    </div>

    {{-- Personal Mobile --}}
    <div class="col-md-4">
        <label class="form-label fw-semibold">Personal Mobile <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text bg-light">
                <i class="fa fa-phone"></i>
            </span>
            <input type="text" name="personal_mobile"
                value="{{ old('personal_mobile', $user->personal_mobile ?? '') }}"
                class="form-control @error('personal_mobile') is-invalid @enderror">

            @error('personal_mobile')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Official Mobile --}}
    <div class="col-md-4">
        <label class="form-label fw-semibold">Offical Mobile <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text bg-light">
                <i class="fa fa-phone"></i>
            </span>
            <input type="text" name="offical_mobile"
                value="{{ old('offical_mobile', $user->offical_mobile ?? '') }}"
                class="form-control @error('offical_mobile') is-invalid @enderror">

            @error('offical_mobile')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Roles --}}
    @php
        $allRoles = [
            'Admin',
            'Manager',
            'Office Admin',
            'IT Admin',
            'HR',
            'Accounts',
            'Contractor',
            'Employee',
            'API User',
        ];

        $selectedRoles = (array) old('roles', $user->roles ?? []);
        $selectedCustomers = (array) old('customers', $user->customers ?? []);

        $personalApps = (array) old('personal_mobile_app', $user->personal_mobile_app ?? []);
        $officialApps = (array) old('official_mobile_app', $user->offical_mobile_app ?? []);
    @endphp

    <div class="col-md-4">
        <label class="form-label fw-semibold">
            Roles <span class="text-danger">*</span>
        </label>

        <div class="dropdown">
            <button id="rolesDropdownBtn"
                class="btn btn-outline-secondary dropdown-toggle w-100 text-start @error('roles') border-danger @enderror"
                type="button" data-bs-toggle="dropdown">
                Select Roles
            </button>

            <ul class="dropdown-menu w-100 p-3" style="max-height:250px;overflow-y:auto;">
                @foreach ($allRoles as $role)
                    <li>
                        <div class="form-check">
                            <input class="form-check-input role-checkbox" type="checkbox" name="roles[]"
                                value="{{ strtolower($role) }}" id="role_{{ Str::slug($role) }}"
                                {{ in_array(strtolower($role), $selectedRoles) ? 'checked' : '' }}>

                            <label class="form-check-label" for="role_{{ Str::slug($role) }}">
                                {{ $role }}
                            </label>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        @error('roles')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- Team --}}
    <div class="col-md-4">
        <label class="form-label fw-semibold">Team</label>

        <div class="input-group">
            <span class="input-group-text bg-light">
                <i class="fa fa-users"></i>
            </span>

            <select name="team_id" class="form-select @error('team_id') is-invalid @enderror">
                <option value="">-- Select Team --</option>

                @foreach ($teams as $team)
                    <option value="{{ $team->id }}"
                        @selected(old('team_id', $user->team_id ?? '') == $team->id)>
                        {{ $team->team_name }}
                    </option>
                @endforeach
            </select>

            @error('team_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Branch --}}
    <div class="col-md-4">
        <label class="form-label fw-semibold">
            Branch <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <span class="input-group-text bg-light">
                <i class="fa fa-code-branch"></i>
            </span>

            <select name="branch_id" id="branch_id"
                class="form-select @error('branch_id') is-invalid @enderror" required>
                <option value="">-- Select Branch --</option>

                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}"
                        @selected(old('branch_id', $user->branch_id ?? '') == $branch->id)>
                        {{ $branch->branch_name }}
                    </option>
                @endforeach
            </select>

            @error('branch_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Base Location --}}
    <div class="col-md-4">
        <label class="form-label fw-semibold">Base Location</label>

        <div class="input-group">
            <span class="input-group-text bg-light">
                <i class="fa fa-map-marker-alt"></i>
            </span>

            <select name="base_location_id" id="base_location_id"
                class="form-select @error('base_location_id') is-invalid @enderror">
                <option value="">-- Select Base Location --</option>

                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}"
                        @selected(old('base_location_id', $user->base_location_id ?? '') == $branch->id)>
                        {{ $branch->branch_name }}
                    </option>
                @endforeach
            </select>

            @error('base_location_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Current Location --}}
    <div class="col-md-4">
        <label class="form-label fw-semibold">Current Location</label>

        <div class="input-group">
            <span class="input-group-text bg-light">
                <i class="fa fa-map-marker-alt"></i>
            </span>

            <select name="current_location_id" id="current_location_id"
                class="form-select @error('current_location_id') is-invalid @enderror">
                <option value="">-- Select Current Location --</option>

                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}"
                        @selected(old('current_location_id', $user->current_location_id ?? '') == $branch->id)>
                        {{ $branch->branch_name }}
                    </option>
                @endforeach
            </select>

            @error('current_location_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Customers --}}
    <!--<div class="col-md-4">-->
    <!--    <label class="form-label fw-semibold">-->
    <!--        Customers <span class="text-danger">*</span>-->
    <!--    </label>-->
    <!--    <div class="dropdown">-->
    <!--        <button id="customersDropdownBtn" class="btn btn-outline-secondary dropdown-toggle w-100 text-start"-->
    <!--            type="button" data-bs-toggle="dropdown">-->
    <!--            Select Customers-->
    <!--        </button>-->
    <!--        <ul class="dropdown-menu w-100 p-3" style="max-height:250px;overflow-y:auto;">-->
    <!--            @foreach ($customers as $customer)-->
    <!--                <li>-->
    <!--                    <div class="form-check">-->
    <!--                        <input class="form-check-input customer-checkbox" type="checkbox" name="customers[]"-->
    <!--                            value="{{ $customer->id }}" id="customer_{{ $customer->id }}"-->
    <!--                            {{ in_array($customer->id, $selectedCustomers) ? 'checked' : '' }}>-->
    <!--                        <label class="form-check-label" for="customer_{{ $customer->id }}">-->
    <!--                            {{ $customer->customer }}-->
    <!--                        </label>-->
    <!--                    </div>-->
    <!--                </li>-->
    <!--            @endforeach-->
    <!--        </ul>-->
    <!--    </div>-->
    <!--</div>-->

    {{-- Manager --}}
    <div class="col-md-4">
      <label class="form-label fw-semibold">Manager</label>
      
        <div class="input-group">
            <span class="input-group-text bg-light">
                <i class="fa fa-users"></i>
            </span>

            <select name="manager_id" class="form-select @error('manager_id') is-invalid @enderror">
                <option value="">-- None --</option>

                @foreach ($managers as $manager)
                    <option value="{{ $manager->id }}"
                        @selected(old('manager_id', $user->manager_id ?? '') == $manager->id)>
                        {{ $manager->name }}
                    </option>
                @endforeach
            </select>

            @error('manager_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Password --}}
    <div class="col-md-4">
       <label class="form-label fw-semibold">
    Password <span class="text-danger">*</span>
</label>

        <div class="input-group">
            <span class="input-group-text bg-light">
                <i class="fa fa-lock"></i>
            </span>

            <input type="password" name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="••••••••" value="" autocomplete="new-password">

            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Confirm Password --}}
    <div class="col-md-4">
       <label class="form-label fw-semibold">
    Confirm Password <span class="text-danger">*</span>
</label>

        <div class="input-group">
            <span class="input-group-text bg-light">
                <i class="fa fa-lock"></i>
            </span>

            <input type="password" name="password_confirmation"
                class="form-control @error('password_confirmation') is-invalid @enderror"
                placeholder="••••••••" value="" autocomplete="new-password">

            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Show selected role names in the Roles dropdown button.
            const rolesDropdownBtn = document.getElementById('rolesDropdownBtn');
            const roleCheckboxes = document.querySelectorAll('.role-checkbox');

            function updateRolesDropdownButton() {
                if (!rolesDropdownBtn) return;

                const selectedRoleNames = Array.from(roleCheckboxes)
                    .filter(checkbox => checkbox.checked)
                    .map(checkbox => {
                        const label = document.querySelector('label[for="' + checkbox.id + '"]');
                        return label ? label.textContent.trim() : checkbox.value;
                    });

                rolesDropdownBtn.textContent = selectedRoleNames.length
                    ? selectedRoleNames.join(', ')
                    : 'Select Roles';
            }

            roleCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateRolesDropdownButton);
            });

            updateRolesDropdownButton();

            const personalAttendance = document.getElementById('personal_attendance');
            const officialAttendance = document.getElementById('official_attendance');

            const personalCallReview = document.getElementById('personal_call_review');
            const officialCallReview = document.getElementById('official_call_review');

            function toggleApps() {

                // Attendance
                if (personalAttendance.checked) {
                    officialAttendance.checked = false;
                    officialAttendance.disabled = true;
                } else {
                    officialAttendance.disabled = false;
                }

                // Call Review
                if (personalCallReview.checked) {
                    officialCallReview.checked = false;
                    officialCallReview.disabled = true;
                } else {
                    officialCallReview.disabled = false;
                }
            }

            document.querySelectorAll('.personal-app').forEach(radio => {
                radio.addEventListener('change', toggleApps);
            });

            toggleApps(); // page load
        });
    </script>
@endpush