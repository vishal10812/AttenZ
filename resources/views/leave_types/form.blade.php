<div class="row">

    {{-- Leave Name --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">
            Leave Name <span class="text-danger">*</span>
        </label>

        <input type="text" name="leave_name" class="form-control @error('leave_name') is-invalid @enderror"
            value="{{ old('leave_name', $leaveType->leave_name ?? '') }}" placeholder="Enter Leave Name" required>

        @error('leave_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Status --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">
            Status <span class="text-danger">*</span>
        </label>

        <select name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="active" {{ old('status', $leaveType->status ?? 'active') == 'active' ? 'selected' : '' }}>
                Active
            </option>
            <option value="inactive" {{ old('status', $leaveType->status ?? '') == 'inactive' ? 'selected' : '' }}>
                Inactive
            </option>
        </select>

        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Require Balance Option --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">
            Require Balance <span class="text-danger">*</span>
        </label>

        <select name="require_balance" id="require_balance" class="form-select @error('require_balance') is-invalid @enderror">
            <option value="1" {{ old('require_balance', isset($leaveType) ? $leaveType->require_balance : 1) == 1 ? 'selected' : '' }}>
                Yes (Track balance & limit applications)
            </option>
            <option value="0" {{ old('require_balance', isset($leaveType) ? $leaveType->require_balance : 1) == 0 ? 'selected' : '' }}>
                No (No balance required - unlimited applications)
            </option>
        </select>
        <small class="text-muted d-block mt-1">If Off, employees can apply without balance checks or deductions.</small>

        @error('require_balance')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Paid Leave Option --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">
            Leave Nature (Paid / Unpaid) <span class="text-danger">*</span>
        </label>

        <select name="paid" class="form-select @error('paid') is-invalid @enderror">
            <option value="1" {{ old('paid', isset($leaveType) ? $leaveType->paid : 1) == 1 ? 'selected' : '' }}>
                Paid Leave
            </option>
            <option value="0" {{ old('paid', isset($leaveType) ? $leaveType->paid : 1) == 0 ? 'selected' : '' }}>
                Unpaid Leave (Leave Without Pay)
            </option>
        </select>

        @error('paid')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Conditional Balance & Accrual Container --}}
    <div class="col-12" id="balance_config_section">
        <div class="card bg-light border-0 p-3 mb-3">
            <h6 class="fw-semibold text-secondary mb-3">Balance & Accrual Settings</h6>
            <div class="row">
                {{-- Accrual Type --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Accrual Type</label>
                    <select name="accrual_type" id="accrual_type" class="form-select @error('accrual_type') is-invalid @enderror">
                        @foreach (['Monthly', 'Quarterly', 'Yearly'] as $type)
                            <option value="{{ $type }}"
                                {{ old('accrual_type', $leaveType->accrual_type ?? 'Monthly') == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                    @error('accrual_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Accrual Amount --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Accrual (Days per cycle)</label>
                    <input type="number" step="0.01" name="accrual" id="accrual" class="form-control @error('accrual') is-invalid @enderror"
                        value="{{ old('accrual', $leaveType->accrual ?? '0.00') }}" placeholder="e.g. 1.50">
                    @error('accrual')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Max Balance --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Max Balance Limit</label>
                    <input type="number" step="0.01" name="max_balance" id="max_balance"
                        class="form-control @error('max_balance') is-invalid @enderror"
                        value="{{ old('max_balance', $leaveType->max_balance ?? '0.00') }}" placeholder="e.g. 18.00">
                    @error('max_balance')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const requireBalanceSelect = document.getElementById('require_balance');
        const balanceSection = document.getElementById('balance_config_section');

        function toggleBalanceSection() {
            if (requireBalanceSelect.value === '1') {
                balanceSection.style.display = 'block';
            } else {
                balanceSection.style.display = 'none';
            }
        }

        if (requireBalanceSelect && balanceSection) {
            requireBalanceSelect.addEventListener('change', toggleBalanceSection);
            toggleBalanceSection();
        }
    });
</script>