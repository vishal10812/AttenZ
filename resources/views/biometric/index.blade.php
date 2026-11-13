@extends('layouts.app')

@push('styles')
<style>
    .biometric-page .table-scroll { max-height: 390px; overflow: auto; }
    .biometric-page .table-scroll thead th { position: sticky; top: 0; z-index: 2; background: #f8f9fa; white-space: nowrap; }
    .biometric-page .table { min-width: 680px; }
    .biometric-page #registered-devices-table { min-width: 1050px; }
    .biometric-page .pagination { margin: .75rem 0 0; }
    .biometric-tabs { flex-wrap: nowrap; overflow-x: auto; white-space: nowrap; }
    .biometric-tabs .nav-link { color: #495057; }
    .biometric-tabs .nav-link.active { font-weight: 600; }
    .biometric-page .select2-container { width: 100% !important; }
    .biometric-page .select2-selection--single { height: 38px; border-color: #dee2e6; }
    .biometric-page .select2-selection__rendered { line-height: 36px !important; }
    .biometric-page .select2-selection__arrow { height: 36px !important; }
    @media (max-width: 767.98px) { .biometric-page .table-scroll { max-height: 300px; } }
</style>
@endpush

@section('content')
<div class="container-fluid py-3 biometric-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Biometric Attendance</h1>
            <p class="text-muted mb-0">Manage devices by floor, map employee codes, and import device punch files.</p>
        </div>
        <span class="badge text-bg-light border"><i class="fa-solid fa-database me-1"></i> Raw device logs are retained</span>
    </div>

    <ul class="nav nav-tabs biometric-tabs mb-3" role="tablist" aria-label="Biometric sections">
        <li class="nav-item" role="presentation"><button class="nav-link {{ request('tab', 'setup') === 'setup' ? 'active' : '' }}" id="bio-setup-tab" data-bs-toggle="tab" data-bs-target="#bio-setup-pane" type="button" role="tab" aria-controls="bio-setup-pane">Setup</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link {{ request('tab') === 'users' ? 'active' : '' }}" id="bio-users-tab" data-bs-toggle="tab" data-bs-target="#bio-users-pane" type="button" role="tab" aria-controls="bio-users-pane">Biometric users</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link {{ request('tab') === 'import' ? 'active' : '' }}" id="bio-import-tab" data-bs-toggle="tab" data-bs-target="#bio-import-pane" type="button" role="tab" aria-controls="bio-import-pane">Import / export</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link {{ request('tab') === 'records' ? 'active' : '' }}" id="bio-records-tab" data-bs-toggle="tab" data-bs-target="#bio-records-pane" type="button" role="tab" aria-controls="bio-records-pane">Records</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link {{ request('tab') === 'providers' ? 'active' : '' }}" id="bio-providers-tab" data-bs-toggle="tab" data-bs-target="#bio-providers-pane" type="button" role="tab" aria-controls="bio-providers-pane">Providers</button></li>
    </ul>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the form:</strong>
            <ul class="mb-0 mt-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if ($result = session('import_result'))
        <div class="alert alert-info">
            <strong>Import finished.</strong>
            Received {{ $result['received'] }}; added to Attendance {{ $result['imported'] }}; unmapped {{ $result['unmapped'] }};
            invalid {{ $result['invalid'] }}; already stored / duplicate {{ $result['duplicates'] }}.
            <div class="small mt-1">Duplicate punches are skipped from creating a second entry. Raw device rows are under Records; Attendance entries require the biometric employee code to be linked to an app user.</div>
            <div class="d-flex flex-wrap gap-2 mt-2">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('biometric.index', ['tab' => 'records']) }}">View raw logs</a>
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('biometric.index', ['tab' => 'users']) }}">Link biometric users</a>
            </div>
            @if (!empty($result['messages']))
                <ul class="mb-0 mt-2">@foreach ($result['messages'] as $message)<li>{{ $message }}</li>@endforeach</ul>
            @endif
        </div>
    @endif

    <div class="tab-content">
    <div class="tab-pane fade {{ request('tab', 'setup') === 'setup' ? 'show active' : '' }}" id="bio-setup-pane" role="tabpanel" aria-labelledby="bio-setup-tab" tabindex="0">
    <div class="row g-3 mb-4" id="biometric-setup">
        <div class="col-xl-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white"><strong><i class="fa-solid fa-building me-2 text-primary"></i>Floors and locations</strong></div>
                <div class="card-body">
                    <form method="POST" action="{{ $editingLocation ? route('biometric.locations.update', $editingLocation->id) : route('biometric.locations.store') }}" class="row g-3">
                        @csrf
                        @if ($editingLocation) @method('PUT') @endif
                        <div class="col-md-6">
                            <label class="form-label">Location name</label>
                            <input name="location_name" class="form-control" value="{{ old('location_name', $editingLocation->location_name ?? '') }}" placeholder="Head Office" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Floor / area</label>
                            <input name="floor_name" class="form-control" value="{{ old('floor_name', $editingLocation->floor_name ?? '') }}" placeholder="Floor 1">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <input name="address" class="form-control" value="{{ old('address', $editingLocation->address ?? '') }}" placeholder="Optional address">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Attendance location (optional)</label>
                            <input name="attendance_location_label" class="form-control mb-2" value="{{ old('attendance_location_label', $editingLocation->attendance_location_label ?? '') }}" placeholder="Manually enter location (optional)">
                            <select name="attendance_location_id" class="form-select bio-enhanced-select">
                                <option value="">Or select an existing attendance location</option>
                                @foreach ($attendanceLocations as $attendanceLocation)
                                    <option value="{{ $attendanceLocation->id }}" @selected((string) old('attendance_location_id', $editingLocation->attendance_location_id ?? '') === (string) $attendanceLocation->id)>{{ $attendanceLocation->location_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 d-flex gap-2"><button class="btn btn-primary">{{ $editingLocation ? 'Update location' : 'Add floor/location' }}</button>@if ($editingLocation)<a class="btn btn-outline-secondary" href="{{ route('biometric.index', ['tab' => 'setup']) }}">Cancel</a>@endif</div>
                    </form>

                    @if ($locations->isNotEmpty())
                        <hr>
                        <div class="table-responsive table-scroll">
                            <table class="table table-sm align-middle mb-0">
                                <thead><tr><th>Location</th><th>Floor</th><th>Action</th></tr></thead>
                                <tbody>@forelse ($locationRows as $location)
                                    <tr><td>{{ $location->location_name }}</td><td>{{ $location->floor_name ?: '—' }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('biometric.index', ['tab' => 'setup', 'edit_location' => $location->id]) }}">Edit</a></td></tr>
                                @empty<tr><td colspan="3" class="text-muted text-center">No locations yet.</td></tr>@endforelse</tbody>
                            </table>
                        </div>
                        {{ $locationRows->links() }}
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white"><strong><i class="fa-solid fa-fingerprint me-2 text-primary"></i>{{ $editingDevice ? 'Edit registered device' : 'Register a device' }}</strong></div>
                <div class="card-body">
                    <form method="POST" action="{{ $editingDevice ? route('biometric.devices.update', $editingDevice->id) : route('biometric.devices.store') }}" class="row g-3">
                        @csrf
                        @if ($editingDevice) @method('PUT') @endif
                        <div class="col-md-4">
                            <label class="form-label">Device name</label>
                            <input name="device_name" class="form-control" value="{{ old('device_name', $editingDevice->device_name ?? '') }}" placeholder="Floor 1 Gate" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Device ID / code</label>
                            <input name="device_code" class="form-control" value="{{ old('device_code', $editingDevice->device_code ?? '') }}" placeholder="ATT001" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Provider</label>
                            <select name="provider_id" class="form-select" required>
                                <option value="">Select provider</option>
                                @foreach ($providers as $provider)
                                    @if ($provider->status || ($editingDevice && (int) $editingDevice->provider_id === (int) $provider->id))
                                        <option value="{{ $provider->id }}" @selected((string) old('provider_id', $editingDevice->provider_id ?? '') === (string) $provider->id)>{{ $provider->provider_name }}{{ $provider->status ? '' : ' (inactive)' }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Floor / location</label>
                            <select name="location_id" class="form-select">
                                <option value="">Select later</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}" @selected((string) old('location_id', $editingDevice->location_id ?? '') === (string) $location->id)>{{ $location->location_name }}{{ $location->floor_name ? ' — ' . $location->floor_name : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Serial number</label>
                            <input name="serial_number" class="form-control" value="{{ old('serial_number', $editingDevice->serial_number ?? '') }}" placeholder="Optional">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Device timezone</label>
                            <input name="timezone" class="form-control" value="{{ old('timezone', $editingDevice->timezone ?? 'Asia/Kolkata') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">IP address (optional)</label>
                            <input name="ip_address" class="form-control" value="{{ old('ip_address', $editingDevice->ip_address ?? '') }}" placeholder="192.168.1.10">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Port (optional)</label>
                            <input name="port" class="form-control" value="{{ old('port', $editingDevice->port ?? '') }}" placeholder="4370">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Data method</label>
                            <select name="sync_method" class="form-select" required>
                                <option value="CSV_IMPORT" @selected(old('sync_method', $editingDevice->sync_method ?? 'CSV_IMPORT') === 'CSV_IMPORT')>CSV import</option>
                                <option value="MANUAL" @selected(old('sync_method', $editingDevice->sync_method ?? '') === 'MANUAL')>Manual file import</option>
                                <option value="REALTIME_PUSH" @selected(old('sync_method', $editingDevice->sync_method ?? '') === 'REALTIME_PUSH')>Realtime push (future setup)</option>
                                <option value="SCHEDULED_SYNC" @selected(old('sync_method', $editingDevice->sync_method ?? '') === 'SCHEDULED_SYNC')>Scheduled sync (future setup)</option>
                                <option value="DB_SYNC" @selected(old('sync_method', $editingDevice->sync_method ?? '') === 'DB_SYNC')>Database sync (future setup)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="1" @selected((string) old('status', (string) ($editingDevice->status ?? 1)) === '1')>Active</option>
                                <option value="0" @selected((string) old('status', (string) ($editingDevice->status ?? 1)) === '0')>Inactive</option>
                            </select>
                        </div>
                        <div class="col-12 d-flex gap-2"><button class="btn btn-primary">{{ $editingDevice ? 'Update device' : 'Add device' }}</button>@if ($editingDevice)<a class="btn btn-outline-secondary" href="{{ route('biometric.index', ['tab' => 'setup']) }}">Cancel</a>@endif</div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    </div>

    <div class="tab-pane fade {{ request('tab') === 'users' ? 'show active' : '' }}" id="bio-users-pane" role="tabpanel" aria-labelledby="bio-users-tab" tabindex="0">
    <div class="row g-3 mb-4">
        <div class="col-12" id="biometric-users">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center"><strong><i class="fa-solid fa-user-tag me-2 text-primary"></i>{{ $editingBiometricUser ? 'Edit biometric user' : 'Biometric users' }}</strong><span class="badge text-bg-light border">{{ $biometricUsers->total() }} total</span></div>
                <div class="card-body">
                    <p class="small text-muted">Biometric users are saved separately. Linking an app user is optional; it is needed only to write punches into attendance.</p>
                    <form method="POST" action="{{ $editingBiometricUser ? route('biometric.users.update', $editingBiometricUser->id) : route('biometric.mappings.store') }}" class="row g-3">
                        @csrf
                        @if ($editingBiometricUser) @method('PUT') @endif
                        <div class="col-md-6">
                            <label class="form-label">Employee name</label>
                            <input name="employee_name" class="form-control" value="{{ old('employee_name', $editingBiometricUser->name ?? '') }}" required placeholder="Name from device">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Biometric employee code</label>
                            <input name="biometric_code" class="form-control" value="{{ old('biometric_code', $editingBiometricUser->biometric_code ?? '') }}" placeholder="E1001 / 1001" {{ $editingBiometricUser ? 'readonly' : 'required' }}>
                        </div>
                        <div class="col-md-6"><label class="form-label">Email (optional)</label><input name="employee_email" type="email" value="{{ old('employee_email', $editingBiometricUser->email ?? '') }}" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Mobile (optional)</label><input name="employee_mobile" value="{{ old('employee_mobile', $editingBiometricUser->mobile ?? '') }}" class="form-control"></div>
                        <div class="col-md-6">
                            @if ($editingBiometricUser)
                                <label class="form-label">Device</label>
                                <input class="form-control" value="{{ $editingBiometricUser->device_id ? ($editingBiometricUser->device_name ?? 'Device #' . $editingBiometricUser->device_id) : 'Any device' }}" readonly>
                            @else
                                <label class="form-label">Device (optional)</label>
                                <select name="device_id" class="form-select bio-enhanced-select">
                                    <option value="">Choose later / any device</option>
                                    @foreach ($devices as $device)
                                        <option value="{{ $device->id }}">{{ $device->device_name }} ({{ $device->device_code }})</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Link app user (optional)</label>
                            <select name="employee_id" class="form-select bio-enhanced-select">
                                <option value="">Search by name, email, or ID</option>
                                @if ($editingBiometricUser && $editingBiometricUser->attendance_user_id)
                                    <option value="{{ $editingBiometricUser->attendance_user_id }}" selected>{{ $editingBiometricUser->linked_user_name }}{{ $editingBiometricUser->linked_user_email ? ' — ' . $editingBiometricUser->linked_user_email : '' }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-12 d-flex gap-2"><button class="btn btn-primary">{{ $editingBiometricUser ? 'Update biometric user' : 'Save biometric user' }}</button>@if ($editingBiometricUser)<a class="btn btn-outline-secondary" href="{{ route('biometric.index', ['tab' => 'users']) }}">Cancel</a>@endif</div>
                    </form>
                    @if ($biometricUsers->total() > 0)
                        <hr>
                        <div class="table-responsive table-scroll">
                            <table class="table table-sm mb-0">
                                <thead><tr><th>Code</th><th>Biometric user</th><th>Device</th><th>Attendance user</th><th>Action</th></tr></thead>
                                <tbody>@foreach ($biometricUsers as $biometricUser)
                                    <tr><td>{{ $biometricUser->biometric_code }}</td><td>{{ $biometricUser->name }}</td><td>{{ $biometricUser->device_name ?: 'Any' }}</td><td>{{ $biometricUser->linked_user_name ?: 'Not linked' }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('biometric.index', ['tab' => 'users', 'edit_biometric_user' => $biometricUser->id]) }}">Edit</a></td></tr>
                                @endforeach</tbody>
                            </table>
                        </div>
                        {{ $biometricUsers->links() }}
                    @endif
                </div>
            </div>
        </div>

    </div>
    </div>

    <div class="tab-pane fade {{ request('tab') === 'import' ? 'show active' : '' }}" id="bio-import-pane" role="tabpanel" aria-labelledby="bio-import-tab" tabindex="0">
    <div class="row g-3 mb-4">
        <div class="col-12" id="biometric-import">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white"><strong><i class="fa-solid fa-file-csv me-2 text-primary"></i>Import device CSV</strong></div>
                <div class="card-body">
                    <p class="small text-muted">CSV, TXT, XLS and XLSX files are supported. Common vendor column names and column order are detected automatically. If a header is unusual or missing, enter its header name or 1-based column number (for example, 2).</p>
                    <form method="POST" action="{{ route('biometric.import') }}" enctype="multipart/form-data" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label">Device</label>
                            <select name="device_id" class="form-select bio-enhanced-select" required>
                                <option value="">Select device</option>
                                @foreach ($devices as $device)
                                    <option value="{{ $device->id }}">{{ $device->device_name }} — {{ $device->device_code }}{{ $device->floor_name ? ' — ' . $device->floor_name : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">CSV / TXT / Excel file</label>
                            <input type="file" name="file" class="form-control" accept=".csv,.txt,.xls,.xlsx,text/csv,text/plain" required>
                        </div>
                        <div class="col-md-3"><label class="form-label">Employee ID column</label><input name="employee_code_column" class="form-control" placeholder="Auto-detect / e.g. 2"></div>
                        <div class="col-md-3"><label class="form-label">Punch time column</label><input name="punch_time_column" class="form-control" placeholder="Auto-detect / e.g. 4"></div>
                        <div class="col-md-3"><label class="form-label">IN / OUT column</label><input name="punch_type_column" class="form-control" placeholder="Auto-detect / e.g. 5"></div>
                        <div class="col-md-3"><label class="form-label">Verify mode column</label><input name="verify_mode_column" class="form-control" placeholder="Optional"></div>
                        <div class="col-12"><button class="btn btn-primary"><i class="fa-solid fa-upload me-1"></i>Import punches</button></div>
                    </form>
                    <hr>
                    <form method="GET" action="{{ route('biometric.export') }}" class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">Export device CSV</label>
                            <select name="device_id" class="form-select bio-enhanced-select" required>
                                <option value="">Select device</option>
                                @foreach ($devices as $device)
                                    <option value="{{ $device->id }}">{{ $device->device_name }} — {{ $device->device_code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3"><label class="form-label">From</label><input type="date" name="from" class="form-control"></div>
                        <div class="col-md-3"><label class="form-label">To</label><input type="date" name="to" class="form-control"></div>
                        <div class="col-md-1"><button class="btn btn-outline-primary" title="Export CSV"><i class="fa-solid fa-download"></i></button></div>
                    </form>
                    <div class="small text-muted mt-2">Export uses a standard device-style CSV header. Vendor-specific proprietary formats may need a separate formatter.</div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <div class="tab-pane fade {{ request('tab') === 'records' ? 'show active' : '' }}" id="bio-records-pane" role="tabpanel" aria-labelledby="bio-records-tab" tabindex="0">
    <div class="card border-0 shadow-sm mb-4" id="biometric-records">
        <div class="card-header bg-white d-flex justify-content-between align-items-center"><strong>Registered devices</strong><span class="small text-muted">{{ $deviceRows->total() }} matching devices</span></div>
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('biometric.index') }}" class="row g-2 align-items-end">
                <input type="hidden" name="tab" value="records">
                <div class="col-12 col-md-3"><label class="form-label small mb-1">Search device</label><input name="device_search" value="{{ $logFilters['device_search'] ?? '' }}" class="form-control" placeholder="Name, code, serial or IP"></div>
                <div class="col-6 col-md-2"><label class="form-label small mb-1">Provider</label><select name="device_provider" class="form-select"><option value="">All providers</option>@foreach ($providers as $provider)<option value="{{ $provider->id }}" @selected((string) ($logFilters['device_provider'] ?? '') === (string) $provider->id)>{{ $provider->provider_name }}</option>@endforeach</select></div>
                <div class="col-6 col-md-2"><label class="form-label small mb-1">Location</label><select name="device_location" class="form-select"><option value="">All locations</option>@foreach ($locations as $location)<option value="{{ $location->id }}" @selected((string) ($logFilters['device_location'] ?? '') === (string) $location->id)>{{ $location->location_name }}{{ $location->floor_name ? ' — ' . $location->floor_name : '' }}</option>@endforeach</select></div>
                <div class="col-6 col-md-2"><label class="form-label small mb-1">Method</label><select name="device_method" class="form-select"><option value="all">All methods</option><option value="CSV_IMPORT" @selected(($logFilters['device_method'] ?? 'all') === 'CSV_IMPORT')>CSV import</option><option value="MANUAL" @selected(($logFilters['device_method'] ?? '') === 'MANUAL')>Manual</option><option value="REALTIME_PUSH" @selected(($logFilters['device_method'] ?? '') === 'REALTIME_PUSH')>Realtime push</option><option value="SCHEDULED_SYNC" @selected(($logFilters['device_method'] ?? '') === 'SCHEDULED_SYNC')>Scheduled sync</option><option value="DB_SYNC" @selected(($logFilters['device_method'] ?? '') === 'DB_SYNC')>Database sync</option></select></div>
                <div class="col-6 col-md-1"><label class="form-label small mb-1">Status</label><select name="device_status" class="form-select"><option value="all">All</option><option value="active" @selected(($logFilters['device_status'] ?? 'all') === 'active')>Active</option><option value="inactive" @selected(($logFilters['device_status'] ?? '') === 'inactive')>Inactive</option></select></div>
                <div class="col-6 col-md-1"><button class="btn btn-primary w-100"><i class="fa-solid fa-filter me-1"></i>Filter</button></div>
                <div class="col-6 col-md-1"><a class="btn btn-outline-secondary w-100" href="{{ route('biometric.index', ['tab' => 'records']) }}">Clear</a></div>
            </form>
        </div>
        <div class="table-responsive table-scroll">
            <table id="registered-devices-table" class="table table-hover align-middle mb-0">
                <thead><tr><th>Device</th><th>Provider</th><th>Code</th><th>Location / floor</th><th>Method</th><th>Last import</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    @forelse ($deviceRows as $device)
                        <tr>
                            <td>{{ $device->device_name }}</td><td>{{ $device->provider_name }}</td><td>{{ $device->device_code }}</td>
                            <td>{{ $device->location_name ?: '—' }}{{ $device->floor_name ? ' / ' . $device->floor_name : '' }}</td>
                            <td>{{ str_replace('_', ' ', $device->sync_method) }}</td>
                            <td>{{ $device->last_sync_at ?: 'Never' }}</td>
                            <td><span class="badge {{ $device->status ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $device->status ? 'Active' : 'Inactive' }}</span></td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('biometric.index', ['tab' => 'setup', 'edit_device' => $device->id]) }}">Edit</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No devices match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body py-0">{{ $deviceRows->links() }}</div>
    </div>

    <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center"><div><strong>Raw device logs</strong><span class="small text-muted ms-2">Original imported rows are kept for audit.</span></div><span class="small text-muted">{{ $recentLogs->total() }} matching logs</span></div>
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('biometric.index') }}" class="row g-2 align-items-end">
                <input type="hidden" name="tab" value="records">
                <input type="hidden" name="apply_logs_filter" value="1">
                <div class="col-12 col-lg-3">
                    <label class="form-label small mb-1">Devices (select one or more)</label>
                    <select name="device_ids[]" class="form-select bio-enhanced-select" multiple data-placeholder="All devices">
                        @foreach ($devices as $device)
                            <option value="{{ $device->id }}" {{ in_array((int) $device->id, $selectedDeviceIds, true) ? 'selected' : '' }}>{{ $device->device_name }} — {{ $device->device_code }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label small mb-1">From</label>
                    <input type="date" name="log_from" value="{{ $logFilters['log_from'] ?? '' }}" class="form-control">
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label small mb-1">To</label>
                    <input type="date" name="log_to" value="{{ $logFilters['log_to'] ?? '' }}" class="form-control">
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label small mb-1">Employee code</label>
                    <input name="employee_code" value="{{ $logFilters['employee_code'] ?? '' }}" class="form-control" placeholder="e.g. E1001">
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label small mb-1">Import status</label>
                    <select name="log_status" class="form-select">
                        <option value="all" @selected(($logFilters['log_status'] ?? 'all') === 'all')>All statuses</option>
                        <option value="processed" @selected(($logFilters['log_status'] ?? '') === 'processed')>Processed</option>
                        <option value="unmapped" @selected(($logFilters['log_status'] ?? '') === 'unmapped')>Unmapped user</option>
                        <option value="invalid" @selected(($logFilters['log_status'] ?? '') === 'invalid')>Invalid punch</option>
                        <option value="raw" @selected(($logFilters['log_status'] ?? '') === 'raw')>Raw / pending</option>
                    </select>
                </div>
                <div class="col-12 col-lg-1 d-flex gap-2">
                    <button class="btn btn-primary flex-grow-1" title="Apply filters"><i class="fa-solid fa-filter"></i></button>
                </div>
                <div class="col-12"><a class="small" href="{{ route('biometric.index', ['tab' => 'records']) }}">Clear filters</a></div>
            </form>
        </div>
        <div class="table-responsive table-scroll">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Punch time</th><th>Device</th><th>Employee code</th><th>Employee</th><th>State</th><th>Verify</th><th>Import status</th></tr></thead>
                <tbody>
                    @forelse ($recentLogs as $log)
                        <tr>
                            <td>{{ $log->punch_time }}</td><td>{{ $log->device_name }}</td><td>{{ $log->biometric_code }}</td>
                            <td>{{ $log->employee_name ?: ($log->biometric_user_name ?: 'Unmapped') }}</td><td>{{ $log->punch_type ?: '—' }}</td><td>{{ $log->verify_mode ?: '—' }}</td>
                            <td>
                                @if ($log->processed)<span class="badge text-bg-success">Imported</span>
                                @elseif ($log->processing_error)<span class="badge text-bg-warning" title="{{ $log->processing_error }}">Needs attention</span>
                                @else<span class="badge text-bg-secondary">Raw</span>@endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">@if ($logsFilterApplied) No logs match these filters. Widen the date range or clear the filters. @else Select filters and click Filter to load records. @endif</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body py-0">{{ $recentLogs->links() }}</div>
    </div>
    </div>

    <div class="tab-pane fade {{ request('tab') === 'providers' ? 'show active' : '' }}" id="bio-providers-pane" role="tabpanel" aria-labelledby="bio-providers-tab" tabindex="0">
        <div class="row g-3 mb-4">
            <div class="col-xl-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-white"><strong>{{ $editingProvider ? 'Edit provider' : 'Add provider' }}</strong></div>
                    <div class="card-body">
                        <form method="POST" action="{{ $editingProvider ? route('biometric.providers.update', $editingProvider->id) : route('biometric.providers.store') }}" class="row g-3">
                            @csrf
                            @if ($editingProvider) @method('PUT') @endif
                            <div class="col-12"><label class="form-label">Provider name</label><input name="provider_name" class="form-control" value="{{ old('provider_name', $editingProvider->provider_name ?? '') }}" placeholder="BioMax / eSSL" required></div>
                            <div class="col-12"><label class="form-label">Provider code</label><input name="provider_code" class="form-control text-uppercase" value="{{ old('provider_code', $editingProvider->provider_code ?? '') }}" placeholder="BIOMAX" pattern="[A-Za-z0-9_-]+" maxlength="50" required><div class="form-text">Unique code, letters/numbers/dash/underscore only.</div></div>
                            <div class="col-12"><label class="form-label">Provider type (optional)</label><input name="provider_type" class="form-control" value="{{ old('provider_type', $editingProvider->provider_type ?? '') }}" placeholder="FINGERPRINT / FACE / CUSTOM" maxlength="50"></div>
                            <div class="col-12"><label class="form-label">Website (optional)</label><input name="website" type="url" class="form-control" value="{{ old('website', $editingProvider->website ?? '') }}" placeholder="https://example.com"></div>
                            <div class="col-12"><label class="form-label">Status</label><select name="status" class="form-select" required><option value="1" @selected((string) old('status', (string) ($editingProvider->status ?? 1)) === '1')>Active</option><option value="0" @selected((string) old('status', (string) ($editingProvider->status ?? 1)) === '0')>Inactive</option></select></div>
                            <div class="col-12 d-flex gap-2"><button class="btn btn-primary">{{ $editingProvider ? 'Update provider' : 'Add provider' }}</button>@if ($editingProvider)<a class="btn btn-outline-secondary" href="{{ route('biometric.index', ['tab' => 'providers']) }}">Cancel</a>@endif</div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center"><strong>Provider catalog</strong><span class="small text-muted">{{ $providers->count() }} providers</span></div>
                    <div class="table-responsive table-scroll">
                        <table class="table table-hover align-middle mb-0">
                            <thead><tr><th>Provider</th><th>Code</th><th>Type</th><th>Website</th><th>Devices</th><th>Status</th><th>Actions</th></tr></thead>
                            <tbody>
                                @forelse ($providers as $provider)
                                    <tr>
                                        <td>{{ $provider->provider_name }}</td><td>{{ $provider->provider_code }}</td><td>{{ $provider->provider_type ?: '—' }}</td>
                                        <td>@if ($provider->website)<a href="{{ $provider->website }}" target="_blank" rel="noopener">Open</a>@else—@endif</td>
                                        <td>{{ $provider->devices_count }}</td>
                                        <td><span class="badge {{ $provider->status ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $provider->status ? 'Active' : 'Inactive' }}</span></td>
                                        <td class="d-flex gap-1">
                                            <a class="btn btn-sm btn-outline-primary" href="{{ route('biometric.index', ['tab' => 'providers', 'edit_provider' => $provider->id]) }}">Edit</a>
                                            <form method="POST" action="{{ route('biometric.providers.destroy', $provider->id) }}" onsubmit="return confirm('Delete this provider?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" @disabled($provider->devices_count > 0) title="{{ $provider->devices_count ? 'Used by registered devices' : 'Delete provider' }}">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center text-muted py-4">No providers found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('.bio-enhanced-select:not([name="employee_id"])').each(function () {
            $(this).select2({ width: '100%', placeholder: $(this).data('placeholder') || '' });
        });
        $('[name="employee_id"]').select2({
            width: '100%',
            allowClear: true,
            placeholder: 'Search by name, email, or ID',
            minimumInputLength: 1,
            ajax: {
                url: @json(route('biometric.users.search')),
                dataType: 'json',
                delay: 250,
                data: function (params) { return { q: params.term || '', page: params.page || 1 }; },
                processResults: function (data) { return data; },
                cache: true
            }
        });

        const tabButtons = document.querySelectorAll('[data-bs-toggle="tab"][id^="bio-"]');
        const tabFromUrl = new URLSearchParams(window.location.search).get('tab');
        const storedTab = sessionStorage.getItem('biometricActiveTab');
        const initialTab = tabFromUrl || storedTab;
        if (initialTab && !tabFromUrl) {
            const targetButton = document.getElementById('bio-' + initialTab + '-tab');
            if (targetButton) bootstrap.Tab.getOrCreateInstance(targetButton).show();
        }

        tabButtons.forEach(function (button) {
            button.addEventListener('shown.bs.tab', function () {
                const tab = button.id.replace('bio-', '').replace('-tab', '');
                sessionStorage.setItem('biometricActiveTab', tab);
                const url = new URL(window.location.href);
                url.searchParams.set('tab', tab);
                window.history.replaceState({}, '', url);
            });
        });

        document.querySelectorAll('.biometric-page .pagination a').forEach(function (link) {
            link.addEventListener('click', function () {
                const activeButton = document.querySelector('[data-bs-toggle="tab"][id^="bio-"].active');
                if (!activeButton) return;
                const tab = activeButton.id.replace('bio-', '').replace('-tab', '');
                const url = new URL(link.href, window.location.href);
                url.searchParams.set('tab', tab);
                link.href = url.toString();
            });
        });

        document.querySelectorAll('.biometric-page form').forEach(function (form) {
            form.addEventListener('submit', function () {
                const activeButton = document.querySelector('[data-bs-toggle="tab"][id^="bio-"].active');
                if (activeButton) sessionStorage.setItem('biometricActiveTab', activeButton.id.replace('bio-', '').replace('-tab', ''));
            });
        });
    });
</script>
@endpush
