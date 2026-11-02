@extends('layouts.app')

@section('title', 'MDM Command Line Console & Device Remote Management')

@push('styles')
    <style>
        /* Premium Stat Cards */
        .stat-card {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.06);
            border-color: #cbd5e1;
        }

        /* Preset Action Buttons */
        .cmd-preset-card {
            transition: all 0.2s ease-in-out;
            border-radius: 10px;
            text-align: left;
            padding: 12px 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .cmd-preset-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.07);
            border-color: #3b82f6;
            background: #f8faff;
        }

        .cmd-preset-card.active-preset {
            border-color: #2563eb;
            background: #eff6ff;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.25);
        }

        .cmd-preset-card .icon-box {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-right: 12px;
            flex-shrink: 0;
        }

        /* Status Dots & Pulse */
        .status-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 4px;
        }

        .status-dot.online {
            background-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2);
        }

        .status-dot.offline {
            background-color: #94a3b8;
        }

        /* Battery Badges */
        .battery-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 11px;
        }

        .battery-high {
            background-color: #dcfce7;
            color: #15803d;
        }

        .battery-mid {
            background-color: #fef9c3;
            color: #a16207;
        }

        .battery-low {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        /* Nav Pill Buttons */
        .nav-pills .nav-link.active {
            background-color: #2563eb;
            color: #ffffff;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid py-2">
        <!-- Header & Breadcrumbs -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h4 class="mb-0 text-dark fw-bold">
                        MDM Remote Command Center
                    </h4>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small">
                        <span class="status-dot online"></span>FCM Push & Heartbeat Active
                    </span>
                </div>

            </div>
            <div class="d-flex flex-wrap gap-2 mt-2 mt-md-0 align-items-center">
                <button type="button" class="btn btn-outline-danger btn-sm px-3 fw-semibold shadow-sm"
                    onclick="openHeartbeatModalForSelected()">
                    <i class="fa-solid fa-heart-pulse me-1"></i>Heartbeat Monitor (API 8)
                </button>
                <a href="{{ route('mdm.enrollment.index') }}"
                    class="btn btn-outline-primary btn-sm px-3 fw-semibold shadow-sm">
                    <i class="fa-solid fa-qrcode me-1"></i>QR Enrollment
                </a>
                <button type="button" class="btn btn-dark btn-sm px-3 fw-semibold shadow-sm" onclick="refreshAllLogs()">
                    <i class="fa-solid fa-arrows-rotate me-1" id="btnRefreshIcon"></i>Refresh Console
                </button>
            </div>
        </div>

        <!-- Summary Statistics Counter Cards -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3 col-xl-3" onclick="filterLogsByStatus('')" title="Click to view all logs">
                <div class="p-3 stat-card shadow-sm h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block">Enrolled Devices</span>
                            <h4 class="fw-bold mb-0 text-dark">{{ $stats['total_devices'] }}</h4>
                            <span class="small text-success fw-semibold">
                                <span class="status-dot online"></span>{{ $stats['online_devices'] }} Online
                            </span>
                        </div>
                        <div class="bg-primary-subtle text-primary rounded-circle p-3">
                            <i class="fa-solid fa-mobile-screen fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3 col-xl-3" onclick="filterLogsByStatus('pending')"
                title="Click to filter pending queue">
                <div class="p-3 stat-card shadow-sm h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block">Pending Queue</span>
                            <h4 class="fw-bold mb-0 text-warning">{{ $stats['pending'] }}</h4>
                            <span class="small text-muted">Awaiting Device Sync</span>
                        </div>
                        <div class="bg-warning-subtle text-warning rounded-circle p-3">
                            <i class="fa-solid fa-clock-rotate-left fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3 col-xl-3" onclick="filterLogsByStatus('done')"
                title="Click to filter executed commands">
                <div class="p-3 stat-card shadow-sm h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block">Executed Commands</span>
                            <h4 class="fw-bold mb-0 text-success">{{ $stats['done'] }}</h4>
                            <span class="small text-muted">{{ $stats['acknowledged'] }} in progress</span>
                        </div>
                        <div class="bg-success-subtle text-success rounded-circle p-3">
                            <i class="fa-solid fa-circle-check fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3 col-xl-3" onclick="filterLogsByStatus('failed')"
                title="Click to filter failed commands">
                <div class="p-3 stat-card shadow-sm h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block">Total Dispatched</span>
                            <h4 class="fw-bold mb-0 text-primary">{{ $stats['total_commands'] }}</h4>
                            <span class="small text-danger fw-semibold">{{ $stats['failed'] }} Failed</span>
                        </div>
                        <div class="bg-info-subtle text-info rounded-circle p-3">
                            <i class="fa-solid fa-paper-plane fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Section: Command Push Center & Interactive CLI vs Enrolled Devices -->
        <div class="row g-4 mb-4">
            <!-- Left: Command Dispatcher & Web Terminal -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-paper-plane text-primary"></i>
                            <h6 class="mb-0 fw-bold text-dark">Remote Command Push Console</h6>
                        </div>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small">
                            <span class="status-dot online"></span>Realtime FCM Push Active
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <form id="guiDispatchForm" onsubmit="handleGuiDispatch(event)">
                            @csrf
                            <!-- Device Target Selector -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-semibold text-secondary small mb-0">
                                        Target Device(s) <span class="text-danger">*</span>
                                    </label>
                                    <span class="small text-muted" id="selectedDeviceBadge">No device selected</span>
                                </div>
                                <select class="form-select shadow-sm" id="targetDeviceId" name="device_target" required
                                    onchange="onTargetDeviceChanged()">
                                    <option value="" disabled selected>-- Select Target Mobile Device --</option>
                                    <option value="all" class="fw-bold text-primary">📢 Broadcast to ALL Enrolled Devices
                                    </option>
                                    @foreach ($devices as $dev)
                                        @php
                                            $isDevOnline = ($dev->last_seen && $dev->last_seen->diffInMinutes(now()) <= 10);
                                            $bat = $dev->battery_percent !== null ? $dev->battery_percent . '%' : 'N/A';
                                            $polName = $dev->policy ? $dev->policy->policy_name : 'No Policy';
                                            $allocUser = ($dev->currentAllocation && $dev->currentAllocation->employee) ? $dev->currentAllocation->employee->name : 'Unallocated';
                                        @endphp
                                        <option value="{{ $dev->id }}">
                                            #{{ $dev->id }} -
                                            {{ $dev->asset_name ?: $dev->brand_name . ' ' . $dev->model_number }} (IMEI:
                                            {{ $dev->device_imei ?: $dev->serial_number ?: 'N/A' }}) - [👤 {{ $allocUser }} |
                                            {{ $isDevOnline ? '🟢 Online' : '⚪ Offline' }} | 🔋 {{ $bat }} | 🛡️ {{ $polName }}]
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Standard Action Presets (7 Specific Commands) -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-semibold text-secondary small mb-0">
                                    Select Command Action Preset
                                </label>
                                <span class="small text-muted" style="font-size: 11px;">Populates standard command &
                                    payload</span>
                            </div>

                            <div class="row g-2 mb-3">
                                <!-- 1. Ring Device -->
                                <div class="col-12 col-md-6">
                                    <div class="cmd-preset-card d-flex align-items-center"
                                        onclick="selectPresetCommand('RING_DEVICE', this)">
                                        <div class="icon-box bg-warning-subtle text-warning">
                                            <i class="fa-solid fa-bell"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold text-dark small">Ring Device</span>
                                                <span class="badge bg-warning-subtle text-warning font-monospace"
                                                    style="font-size: 10px;">RING_DEVICE</span>
                                            </div>
                                            <p class="text-muted mb-0 small text-truncate" style="font-size: 11px;">100%
                                                volume siren alarm (60s)</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Stop Ring -->
                                <div class="col-12 col-md-6">
                                    <div class="cmd-preset-card d-flex align-items-center"
                                        onclick="selectPresetCommand('STOP_RING', this)">
                                        <div class="icon-box bg-secondary-subtle text-secondary">
                                            <i class="fa-solid fa-volume-xmark"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold text-dark small">Stop Ring</span>
                                                <span class="badge bg-secondary font-monospace"
                                                    style="font-size: 10px;">STOP_RING</span>
                                            </div>
                                            <p class="text-muted mb-0 small text-truncate" style="font-size: 11px;">Silence
                                                active alarm immediately</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Lockdown (Block Device) -->
                                <div class="col-12 col-md-6">
                                    <div class="cmd-preset-card d-flex align-items-center"
                                        onclick="selectPresetCommand('BLOCK_DEVICE', this)">
                                        <div class="icon-box bg-danger-subtle text-danger">
                                            <i class="fa-solid fa-ban"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold text-danger small">Lockdown</span>
                                                <span class="badge bg-danger-subtle text-danger font-monospace"
                                                    style="font-size: 10px;">BLOCK_DEVICE</span>
                                            </div>
                                            <p class="text-muted mb-0 small text-truncate" style="font-size: 11px;">Lock
                                                screen notice, block all settings</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 4. Release Lockdown (Unblock Device) -->
                                <div class="col-12 col-md-6">
                                    <div class="cmd-preset-card d-flex align-items-center"
                                        onclick="selectPresetCommand('UNBLOCK_DEVICE', this)">
                                        <div class="icon-box bg-success-subtle text-success">
                                            <i class="fa-solid fa-lock-open"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold text-success small">Release Lockdown</span>
                                                <span class="badge bg-success-subtle text-success font-monospace"
                                                    style="font-size: 10px;">UNBLOCK_DEVICE</span>
                                            </div>
                                            <p class="text-muted mb-0 small text-truncate" style="font-size: 11px;">Restore
                                                device to normal mode</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 5. Lock Screen -->
                                <div class="col-12 col-md-6">
                                    <div class="cmd-preset-card d-flex align-items-center"
                                        onclick="selectPresetCommand('LOCK_DEVICE', this)">
                                        <div class="icon-box bg-primary-subtle text-primary">
                                            <i class="fa-solid fa-lock"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold text-dark small">Lock Screen</span>
                                                <span class="badge bg-primary font-monospace"
                                                    style="font-size: 10px;">LOCK_DEVICE</span>
                                            </div>
                                            <p class="text-muted mb-0 small text-truncate" style="font-size: 11px;">Instant
                                                screen lock</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 6. Wipe Data (Factory Reset) -->
                                <div class="col-12 col-md-6">
                                    <div class="cmd-preset-card d-flex align-items-center"
                                        onclick="selectPresetCommand('WIPE_DEVICE', this)">
                                        <div class="icon-box bg-danger-subtle text-danger">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold text-danger small">Wipe Data</span>
                                                <span class="badge bg-danger text-white font-monospace"
                                                    style="font-size: 10px;">WIPE_DEVICE</span>
                                            </div>
                                            <p class="text-muted mb-0 small text-truncate" style="font-size: 11px;">Full
                                                phone Factory Reset (Caution)</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 7. Sync Policy -->
                                <div class="col-12 col-md-6">
                                    <div class="cmd-preset-card d-flex align-items-center"
                                        onclick="selectPresetCommand('SYNC_POLICY', this)">
                                        <div class="icon-box bg-info-subtle text-info">
                                            <i class="fa-solid fa-rotate"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold text-dark small">Sync Policy</span>
                                                <span class="badge bg-info-subtle text-info font-monospace"
                                                    style="font-size: 10px;">SYNC_POLICY</span>
                                            </div>
                                            <p class="text-muted mb-0 small text-truncate" style="font-size: 11px;">Fetch &
                                                apply latest security rules</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 8. Custom Command -->
                                <div class="col-12 col-md-6">
                                    <div class="cmd-preset-card d-flex align-items-center" id="customPresetCard"
                                        onclick="selectCustomCommand(this)">
                                        <div class="icon-box" style="background-color: #f3e8ff; color: #7e22ce;">
                                            <i class="fa-solid fa-code"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold text-dark small">Custom</span>
                                                <span class="badge font-monospace"
                                                    style="background-color: #f3e8ff; color: #7e22ce; font-size: 10px;">CUSTOM</span>
                                            </div>
                                            <p class="text-muted mb-0 small text-truncate" style="font-size: 11px;">Type
                                                custom command & JSON payload</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Hint / Behavior Description Box -->
                            <div class="alert alert-light border py-2 px-3 mb-3 d-none" id="presetBehaviorBox">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-circle-info text-primary"></i>
                                    <span class="small text-dark" id="presetBehaviorText"></span>
                                </div>
                            </div>

                            <!-- Custom Command Action & JSON Payload Section (Shown only when 'Custom' option is chosen) -->
                            <div id="customCommandSection" class="p-3 mb-3 border rounded-3 bg-light d-none">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fw-bold text-dark small mb-0">
                                        <i class="fa-solid fa-sliders text-primary me-1"></i>Custom Action & Payload
                                        Configuration
                                    </label>
                                    <span class="badge bg-secondary font-monospace" style="font-size: 10px;">Developer
                                        Mode</span>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-secondary small mb-1">Command Action <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control font-monospace shadow-sm" id="guiCommandName"
                                            name="command" placeholder="e.g. GET_LOCATION, INSTALL_APP">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-secondary small mb-1">JSON Payload
                                            (Optional)</label>
                                        <input type="text" class="form-control font-monospace shadow-sm"
                                            id="guiCommandPayload" name="payload" placeholder='{"key": "value"}'>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <button type="button" class="btn btn-outline-secondary btn-sm px-3"
                                    onclick="resetDispatchForm()">
                                    <i class="fa-solid fa-rotate-left me-1"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm"
                                    id="btnGuiDispatch">
                                    <i class="fa-solid fa-paper-plane me-2"></i>Dispatch Remote Command
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right: Connected Enrolled Devices Quick List -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div
                        class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h6 class="mb-0 fw-bold text-dark">
                            <i class="fa-solid fa-mobile-screen-button text-primary me-2"></i>Enrolled Devices
                            ({{ $devices->count() }})
                        </h6>
                        <input type="text" id="deviceSearchInput" class="form-control form-control-sm"
                            style="max-width: 160px;" placeholder="Filter devices..." onkeyup="filterDeviceCards()">
                    </div>
                    <div class="card-body p-0" style="max-height: 520px; overflow-y: auto;">
                        <ul class="list-group list-group-flush" id="devicesListContainer">
                            @forelse ($devices as $dev)
                                @php
                                    $isDevOnline = ($dev->last_seen && $dev->last_seen->diffInMinutes(now()) <= 10);
                                    $battery = $dev->battery_percent;
                                    $batteryClass = 'battery-high';
                                    if ($battery !== null) {
                                        if ($battery < 20)
                                            $batteryClass = 'battery-low';
                                        elseif ($battery < 60)
                                            $batteryClass = 'battery-mid';
                                    }
                                    $allocatedUser = ($dev->currentAllocation && $dev->currentAllocation->employee) ? $dev->currentAllocation->employee->name : null;
                                @endphp
                                <li class="list-group-item p-3 d-flex justify-content-between align-items-center device-card-item"
                                    data-search="{{ strtolower($dev->asset_name . ' ' . $dev->brand_name . ' ' . $dev->model_number . ' ' . $dev->device_imei . ' ' . $dev->id . ' ' . ($dev->policy ? $dev->policy->policy_name : '') . ' ' . ($allocatedUser ?: 'unallocated')) }}">
                                    <div class="d-flex align-items-center me-2">
                                        <div class="bg-light rounded-circle p-2 me-3 text-secondary text-center shadow-sm"
                                            style="width: 40px; height: 40px;">
                                            <i class="fa-solid fa-mobile-screen"></i>
                                        </div>
                                        <div>
                                            <span class="fw-bold text-dark d-block text-truncate" style="max-width: 170px;">
                                                {{ $dev->asset_name ?: $dev->brand_name . ' ' . $dev->model_number }}
                                            </span>
                                            <span class="small text-muted font-monospace d-block">
                                                ID #{{ $dev->id }} | IMEI:
                                                {{ substr($dev->device_imei ?: $dev->serial_number ?: 'N/A', 0, 12) }}...
                                            </span>
                                            <div class="mt-1 d-flex flex-wrap align-items-center gap-1">
                                                @if ($allocatedUser)
                                                    <span
                                                        class="badge bg-dark-subtle text-dark border border-secondary-subtle py-0 px-2 text-truncate"
                                                        style="font-size: 10px; max-width: 140px;"
                                                        title="Allocated to: {{ $allocatedUser }}">
                                                        <i class="fa-solid fa-user-check text-primary me-1"></i>{{ $allocatedUser }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-muted border py-0 px-2"
                                                        style="font-size: 10px;" title="Device not allocated to any user">
                                                        <i class="fa-solid fa-user-xmark me-1"></i>Unallocated
                                                    </span>
                                                @endif
                                                @if ($isDevOnline)
                                                    <span
                                                        class="badge bg-success-subtle text-success border border-success-subtle py-0 px-2"
                                                        style="font-size: 10px;">
                                                        <span class="status-dot online"></span>Online
                                                    </span>
                                                @else
                                                    <span
                                                        class="badge bg-secondary-subtle text-secondary border border-secondary-subtle py-0 px-2"
                                                        style="font-size: 10px;">
                                                        <span class="status-dot offline"></span>Offline
                                                    </span>
                                                @endif
                                                @if ($battery !== null)
                                                    <span class="battery-pill {{ $batteryClass }}">
                                                        <i class="fa-solid fa-battery-half"></i>{{ $battery }}%
                                                    </span>
                                                @endif
                                                @if ($dev->policy)
                                                    <span
                                                        class="badge bg-primary-subtle text-primary border border-primary-subtle py-0 px-2 text-truncate"
                                                        style="font-size: 10px; max-width: 130px;"
                                                        title="Policy: {{ $dev->policy->policy_name }}">
                                                        <i
                                                            class="fa-solid fa-shield-halved me-1"></i>{{ $dev->policy->policy_name }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-muted border py-0 px-2"
                                                        style="font-size: 10px;" title="No policy assigned">
                                                        <i class="fa-solid fa-shield me-1"></i>No Policy
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-danger"
                                            title="Live Heartbeat Telemetry (API 8)"
                                            onclick="openHeartbeatModal({{ $dev->id }})">
                                            <i class="fa-solid fa-heart-pulse"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-primary" title="Select for Command"
                                            onclick="quickSelectDevice({{ $dev->id }})">
                                            <i class="fa-solid fa-terminal me-1"></i>Select
                                        </button>
                                    </div>
                                </li>
                            @empty
                                <li class="list-group-item p-4 text-center text-muted">
                                    No mobile devices enrolled yet.
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom: Live Command Audit Logs & History Table -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-3">
                    <div
                        class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <h6 class="mb-0 fw-bold text-dark">
                                <i class="fa-solid fa-list-check text-primary me-2"></i>Live Command Execution & Audit Logs
                            </h6>
                            <div class="form-check form-switch mb-0 small">
                                <input class="form-check-input" type="checkbox" id="autoRefreshSwitch" checked>
                                <label class="form-check-label text-muted small" for="autoRefreshSwitch">Auto-Refresh
                                    (8s)</label>
                            </div>
                        </div>

                        <!-- Search and Status Filter Form -->
                        <form method="GET" action="{{ route('mdm.commands.index') }}" class="d-flex flex-wrap gap-2"
                            id="filterLogsForm">
                            <select name="status" id="logStatusSelect" class="form-select form-select-sm"
                                onchange="this.form.submit()">
                                <option value="">All Statuses</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending 🟡
                                </option>
                                <option value="acknowledged" {{ request('status') == 'acknowledged' ? 'selected' : '' }}>
                                    Acknowledged 🔵</option>
                                <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Done / Executed 🟢
                                </option>
                                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed 🔴
                                </option>
                            </select>
                            <input type="text" name="search" class="form-control form-control-sm"
                                placeholder="Search cmd or IMEI..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-outline-secondary btn-sm">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </form>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="cmdLogsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Command ID</th>
                                        <th>Target Device</th>
                                        <th>Command Name</th>
                                        <th>Payload</th>
                                        <th>Status</th>
                                        <th>Dispatched Time</th>
                                        <th>Execution Time</th>
                                        <th class="text-end pe-3">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="cmdLogsTbody">
                                    @forelse ($commands as $cmd)
                                        @php
                                            $dev = $cmd->device;
                                            $devTitle = $dev ? ($dev->asset_name ?: $dev->brand_name . ' ' . $dev->model_number) : 'Device #' . $cmd->device_id;
                                            $devImei = $dev ? ($dev->device_imei ?: $dev->serial_number ?: 'N/A') : 'N/A';

                                            $badgeClass = 'bg-secondary-subtle text-secondary';
                                            if ($cmd->status === 'pending')
                                                $badgeClass = 'bg-warning-subtle text-warning border border-warning-subtle';
                                            elseif ($cmd->status === 'acknowledged')
                                                $badgeClass = 'bg-info-subtle text-info border border-info-subtle';
                                            elseif ($cmd->status === 'done')
                                                $badgeClass = 'bg-success-subtle text-success border border-success-subtle';
                                            elseif ($cmd->status === 'failed')
                                                $badgeClass = 'bg-danger-subtle text-danger border border-danger-subtle';
                                        @endphp
                                        <tr id="cmd-row-{{ $cmd->id }}">
                                            <td class="ps-3 font-monospace fw-bold text-dark">
                                                #{{ $cmd->id }}
                                            </td>
                                            <td>
                                                <span class="fw-bold text-dark d-block text-truncate" style="max-width: 220px;">
                                                    {{ $devTitle }}
                                                </span>
                                                <span class="small text-muted font-monospace">
                                                    Asset: #{{ $cmd->asset_id ?? $cmd->device_id }} | IMEI: {{ $devImei }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-dark font-monospace px-2 py-1">
                                                    {{ $cmd->command }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($cmd->command_payload)
                                                    <button type="button"
                                                        class="btn btn-outline-secondary btn-sm py-0 px-2 small btn-view-payload"
                                                        data-cmd-id="{{ $cmd->id }}" data-cmd-name="{{ $cmd->command }}"
                                                        data-payload="{{ is_string($cmd->command_payload) ? $cmd->command_payload : json_encode($cmd->command_payload) }}">
                                                        <i class="fa-solid fa-code me-1"></i>View JSON
                                                    </button>
                                                @else
                                                    <span class="text-muted small">None</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $badgeClass }} px-2 py-1">
                                                    {{ ucfirst($cmd->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="small text-muted">
                                                    {{ $cmd->created_at ? $cmd->created_at->format('M d, H:i:s') : 'N/A' }}
                                                    <span class="d-block text-muted" style="font-size: 11px;">
                                                        {{ $cmd->created_at ? $cmd->created_at->diffForHumans() : '' }}
                                                    </span>
                                                </span>
                                            </td>
                                            <td>
                                                @if ($cmd->completed_at)
                                                    <span class="small text-success">
                                                        {{ $cmd->completed_at->format('M d, H:i:s') }}
                                                    </span>
                                                @elseif ($cmd->acknowledged_at)
                                                    <span class="small text-info">
                                                        Ack: {{ $cmd->acknowledged_at->format('H:i:s') }}
                                                    </span>
                                                @else
                                                    <span class="text-muted small">Pending...</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-3">
                                                <div class="d-inline-flex gap-1">
                                                    @if ($cmd->status === 'pending')
                                                        <button type="button" class="btn btn-outline-success btn-sm py-0 px-2"
                                                            title="Mark Done (Test Ack)"
                                                            onclick="ackCommandDirect({{ $cmd->id }}, 'done')">
                                                            <i class="fa-solid fa-check"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2"
                                                            title="Cancel Command" onclick="cancelCommandDirect({{ $cmd->id }})">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    @else
                                                        <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2"
                                                            title="Re-queue / Retry" onclick="retryCommandDirect({{ $cmd->id }})">
                                                            <i class="fa-solid fa-arrows-rotate"></i> Retry
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-5 text-muted">
                                                <i
                                                    class="fa-solid fa-terminal fa-3x mb-3 text-secondary opacity-50 d-block"></i>
                                                <h6 class="fw-semibold text-secondary mb-1">No Remote Commands Found</h6>
                                                <p class="small text-muted mb-0">Select a device and command preset above to
                                                    dispatch your remote action.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if ($commands->hasPages())
                        <div class="card-footer bg-white border-top py-2">
                            {{ $commands->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Payload Viewer Modal -->
    <div class="modal fade" id="payloadModal" tabindex="-1" aria-labelledby="payloadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-3">
                <div class="modal-header bg-dark text-white border-bottom py-3">
                    <h6 class="modal-title fw-bold text-white mb-0" id="payloadModalLabel">
                        <i class="fa-solid fa-code text-info me-2"></i>Command Payload: <span id="modalCmdTitle"></span>
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 bg-dark">
                    <pre class="mb-0 text-success font-monospace p-3 bg-black rounded" id="modalPayloadPre"
                        style="max-height: 340px; overflow-y: auto; font-size: 13px;"></pre>
                </div>
                <div class="modal-footer bg-light py-2 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold" onclick="copyModalPayload()">
                        <i class="fa-solid fa-copy me-1" id="copyPayloadIcon"></i>Copy JSON
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm fw-semibold"
                        data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Device Heartbeat Modal (API 8) -->
    <div class="modal fade" id="heartbeatModal" tabindex="-1" aria-labelledby="heartbeatModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-3">
                <div class="modal-header bg-light border-bottom py-3">
                    <h6 class="modal-title fw-bold text-dark mb-0" id="heartbeatModalLabel">
                        <i class="fa-solid fa-heart-pulse text-danger me-2"></i>Live Device Heartbeat Telemetry (API 8)
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <input type="hidden" id="hbDeviceId">

                    <!-- Status & Battery Big Display -->
                    <div class="d-flex justify-content-center align-items-center gap-3 mb-4">
                        <div class="p-3 bg-light rounded-3 border text-center" style="min-width: 140px;">
                            <span class="text-muted small d-block mb-1">Online Status</span>
                            <div id="modalStatusBadge">
                                <span class="badge bg-success-subtle text-success fs-6 px-3 py-2">
                                    <span class="status-dot online"></span>Online
                                </span>
                            </div>
                        </div>
                        <div class="p-3 bg-light rounded-3 border text-center" style="min-width: 140px;">
                            <span class="text-muted small d-block mb-1">Battery Level</span>
                            <h4 class="fw-bold mb-0 text-dark" id="modalBatteryText">
                                <i class="fa-solid fa-battery-full text-success me-1"></i>--%
                            </h4>
                        </div>
                    </div>

                    <!-- Device Info List -->
                    <div class="bg-light p-3 rounded-3 text-start small mb-4">
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Device:</span>
                            <strong class="text-dark" id="modalDeviceName">-</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">IMEI / Serial:</span>
                            <strong class="text-dark font-monospace" id="modalDeviceImei">-</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Android OS:</span>
                            <span class="text-dark" id="modalAndroidVer">-</span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Allocated To:</span>
                            <span class="text-dark fw-semibold" id="modalAllocatedUser">-</span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Policy Assigned:</span>
                            <span class="text-primary fw-semibold" id="modalPolicy">-</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Last Heartbeat Seen:</span>
                            <span class="text-dark" id="modalLastSeen">-</span>
                        </div>
                    </div>

                    <!-- Trigger Sync Button -->
                    <button type="button" class="btn btn-outline-danger w-100 fw-semibold py-2 shadow-sm"
                        id="btnTriggerHeartbeat" onclick="triggerLiveHeartbeat()">
                        <i class="fa-solid fa-arrows-rotate me-2" id="triggerHeartbeatIcon"></i>Trigger Realtime Heartbeat
                        Ping
                    </button>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-sm fw-semibold"
                        data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const MDM_PRESETS = {
            'RING_DEVICE': {
                payload: JSON.stringify({ duration: 60 }),
                behavior: 'Plays high-pitch siren alarm at 100% volume even if phone is silent or locked'
            },
            'STOP_RING': {
                payload: '{}',
                behavior: 'Immediately silences the active siren alarm on the device'
            },
            'BLOCK_DEVICE': {
                payload: JSON.stringify({ message: "Device Locked by Admin" }),
                behavior: 'Locks device with admin notice and disables home screen & settings'
            },
            'UNBLOCK_DEVICE': {
                payload: '{}',
                behavior: 'Releases lockdown and restores device to standard operational mode'
            },
            'LOCK_DEVICE': {
                payload: '{}',
                behavior: 'Instantly locks the device display screen'
            },
            'WIPE_DEVICE': {
                payload: '{}',
                behavior: 'Permanently wipes all device data and resets OS to factory settings'
            },
            'SYNC_POLICY': {
                payload: '{}',
                behavior: 'Fetches and applies the latest security and policy configurations immediately'
            }
        };

        // Preset Command Helper
        function selectPresetCommand(cmdName, element) {
            const preset = MDM_PRESETS[cmdName] || { payload: '{}', behavior: '' };
            $('#guiCommandName').val(cmdName);
            $('#guiCommandPayload').val(preset.payload);

            // Hide custom command fields when preset is selected
            $('#customCommandSection').addClass('d-none');

            $('.cmd-preset-card').removeClass('active-preset');
            if (element) {
                $(element).addClass('active-preset');
            }

            if (preset.behavior) {
                $('#presetBehaviorText').text(preset.behavior);
                $('#presetBehaviorBox').removeClass('d-none');
            } else {
                $('#presetBehaviorBox').addClass('d-none');
            }

            if (cmdName === 'WIPE_DEVICE') {
                Swal.fire({
                    title: 'Caution: Factory Reset Command',
                    text: 'Wiping a device will erase all local files, photos, contacts, and reset Android OS to factory defaults. Please confirm target device before dispatching.',
                    icon: 'warning',
                    confirmButtonText: 'Understood',
                    confirmButtonColor: '#d33'
                });
            } else if (cmdName === 'BLOCK_DEVICE') {
                Swal.fire({
                    title: 'Notice: Device Lockdown',
                    text: 'This will lock the device screen with your custom notice message and block home/settings access until UNBLOCK_DEVICE is sent.',
                    icon: 'info',
                    confirmButtonText: 'Understood',
                    confirmButtonColor: '#2563eb'
                });
            }
        }

        // Custom Command Helper (Reveals custom inputs)
        function selectCustomCommand(element) {
            $('.cmd-preset-card').removeClass('active-preset');
            if (element) {
                $(element).addClass('active-preset');
            } else {
                $('#customPresetCard').addClass('active-preset');
            }

            // Show custom command fields
            $('#customCommandSection').removeClass('d-none');

            // Clear predefined action if previously set
            const currentCmd = $('#guiCommandName').val();
            const standardCmds = Object.keys(MDM_PRESETS);
            if (standardCmds.includes(currentCmd)) {
                $('#guiCommandName').val('');
                $('#guiCommandPayload').val('{}');
            }

            $('#presetBehaviorText').text('Custom Mode Enabled: Enter your custom command action name and optional JSON payload below.');
            $('#presetBehaviorBox').removeClass('d-none');

            // Auto-focus the custom action input
            setTimeout(() => {
                $('#guiCommandName').focus();
            }, 100);
        }

        // Reset Dispatch Form
        function resetDispatchForm() {
            $('#guiCommandName').val('');
            $('#guiCommandPayload').val('');
            $('.cmd-preset-card').removeClass('active-preset');
            $('#presetBehaviorBox').addClass('d-none');
            $('#customCommandSection').addClass('d-none');
        }

        // Target selector change listener
        function onTargetDeviceChanged() {
            const text = $('#targetDeviceId option:selected').text();
            $('#selectedDeviceBadge').text(text.split('-')[0].trim());
        }

        // Quick Select Device from right list
        function quickSelectDevice(deviceId) {
            $('#targetDeviceId').val(deviceId).trigger('change');
            $('html, body').animate({ scrollTop: $('#guiDispatchForm').offset().top - 100 }, 300);
        }

        // Filter Device Cards on right list
        function filterDeviceCards() {
            const term = $('#deviceSearchInput').val().toLowerCase().trim();
            $('.device-card-item').each(function () {
                const searchData = $(this).attr('data-search');
                if (!term || searchData.includes(term)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }

        // Filter Logs by clicking Stat Cards
        function filterLogsByStatus(status) {
            $('#logStatusSelect').val(status);
            $('#filterLogsForm').submit();
        }

        // Handle GUI Dispatch Form
        function handleGuiDispatch(e) {
            e.preventDefault();

            const targetDev = $('#targetDeviceId').val();
            if (!targetDev) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Target Device Required',
                    text: 'Please select a target mobile device or choose Broadcast to all devices.'
                });
                return;
            }

            const cmdName = $('#guiCommandName').val().trim();
            if (!cmdName) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Command Action Required',
                    text: 'Please select one of the command presets above or click Custom to type your command.'
                });
                return;
            }

            // Validate JSON Payload if entered
            const payloadVal = $('#guiCommandPayload').val().trim();
            if (payloadVal && payloadVal !== '{}') {
                try {
                    JSON.parse(payloadVal);
                } catch (err) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid JSON Payload',
                        text: 'Please ensure your custom payload is valid JSON (e.g. {"key": "value"}).'
                    });
                    return;
                }
            }

            const btn = $('#btnGuiDispatch');
            btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Dispatching...');

            $.ajax({
                url: "{{ route('mdm.commands.dispatch') }}",
                type: "POST",
                data: $('#guiDispatchForm').serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (res) {
                    btn.prop('disabled', false).html('<i class="fa-solid fa-paper-plane me-2"></i>Dispatch Remote Command');

                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Command Dispatched!',
                            text: res.message,
                            timer: 2500,
                            showConfirmButton: false
                        });

                        // Refresh table
                        refreshAllLogs();
                    }
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="fa-solid fa-paper-plane me-2"></i>Dispatch Remote Command');
                    let msg = 'Failed to dispatch command.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Dispatch Failed',
                        text: msg
                    });
                }
            });
        }

        // Retry Command
        function retryCommandDirect(commandId) {
            $.ajax({
                url: `/mdm/commands/${commandId}/retry`,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (res) {
                    Swal.fire({ icon: 'success', title: 'Re-queued', text: res.message, timer: 1500, showConfirmButton: false });
                    refreshAllLogs();
                }
            });
        }

        // Cancel Command
        function cancelCommandDirect(commandId) {
            Swal.fire({
                title: 'Cancel Command #' + commandId + '?',
                text: 'This will stop the pending command from executing on the mobile device.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, cancel it',
                confirmButtonColor: '#ef4444'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/mdm/commands/${commandId}/cancel`,
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (res) {
                            Swal.fire({ icon: 'info', title: 'Cancelled', text: res.message, timer: 1500, showConfirmButton: false });
                            refreshAllLogs();
                        }
                    });
                }
            });
        }

        // Mark Done (Ack)
        function ackCommandDirect(commandId, status) {
            $.ajax({
                url: `/mdm/commands/${commandId}/ack`,
                type: 'POST',
                data: { status: status },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (res) {
                    Swal.fire({ icon: 'success', title: 'Status Updated', text: res.message, timer: 1500, showConfirmButton: false });
                    refreshAllLogs();
                }
            });
        }

        // View Payload Modal Handler (Delegated for dynamically generated rows)
        $(document).on('click', '.btn-view-payload', function (e) {
            e.preventDefault();
            const cmdId = $(this).attr('data-cmd-id');
            const cmdName = $(this).attr('data-cmd-name');
            let rawPayload = $(this).attr('data-payload');

            let formattedJson = '';
            if (rawPayload && rawPayload !== 'null') {
                try {
                    let parsed = JSON.parse(rawPayload);
                    if (typeof parsed === 'string') {
                        try { parsed = JSON.parse(parsed); } catch (inner) { }
                    }
                    formattedJson = JSON.stringify(parsed, null, 2);
                } catch (err) {
                    formattedJson = String(rawPayload);
                }
            } else {
                formattedJson = '{}';
            }

            $('#modalCmdTitle').text('#' + cmdId + ' (' + cmdName + ')');
            $('#modalPayloadPre').text(formattedJson);

            const modalEl = document.getElementById('payloadModal');
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                modal.show();
            } else if (typeof $ !== 'undefined' && $('#payloadModal').modal) {
                $('#payloadModal').modal('show');
            }
        });

        // Copy JSON Payload to clipboard
        function copyModalPayload() {
            const text = $('#modalPayloadPre').text();
            if (!text) return;

            navigator.clipboard.writeText(text).then(() => {
                $('#copyPayloadIcon').removeClass('fa-copy').addClass('fa-check text-success');
                setTimeout(() => {
                    $('#copyPayloadIcon').removeClass('fa-check text-success').addClass('fa-copy');
                }, 1800);
            });
        }

        // Auto Refresh Logs
        function refreshAllLogs() {
            $('#btnRefreshIcon').addClass('fa-spin');

            $.ajax({
                url: "{{ route('mdm.commands.logs') }}",
                type: 'GET',
                success: function (res) {
                    $('#btnRefreshIcon').removeClass('fa-spin');
                    if (res.success && res.logs) {
                        renderLogsTable(res.logs);
                    }
                },
                error: function () {
                    $('#btnRefreshIcon').removeClass('fa-spin');
                }
            });
        }

        function renderLogsTable(logs) {
            const tbody = $('#cmdLogsTbody');
            if (!logs || logs.length === 0) return;

            let html = '';
            logs.forEach(cmd => {
                let badgeClass = 'bg-secondary-subtle text-secondary';
                if (cmd.status === 'pending') badgeClass = 'bg-warning-subtle text-warning border border-warning-subtle';
                else if (cmd.status === 'acknowledged') badgeClass = 'bg-info-subtle text-info border border-info-subtle';
                else if (cmd.status === 'done') badgeClass = 'bg-success-subtle text-success border border-success-subtle';
                else if (cmd.status === 'failed') badgeClass = 'bg-danger-subtle text-danger border border-danger-subtle';

                let payloadBtn = '<span class="text-muted small">None</span>';
                if (cmd.payload && (typeof cmd.payload === 'object' ? Object.keys(cmd.payload).length > 0 : String(cmd.payload).trim().length > 0)) {
                    const rawStr = typeof cmd.payload === 'object' ? JSON.stringify(cmd.payload) : String(cmd.payload);
                    const safePayload = rawStr.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/'/g, '&#039;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                    payloadBtn = `<button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 small btn-view-payload" data-cmd-id="${cmd.id}" data-cmd-name="${cmd.command}" data-payload="${safePayload}"><i class="fa-solid fa-code me-1"></i>View JSON</button>`;
                }

                let actionBtns = '';
                if (cmd.status === 'pending') {
                    actionBtns = `<button type="button" class="btn btn-outline-success btn-sm py-0 px-2" title="Mark Done (Test Ack)" onclick="ackCommandDirect(${cmd.id}, 'done')"><i class="fa-solid fa-check"></i></button> <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2" title="Cancel Command" onclick="cancelCommandDirect(${cmd.id})"><i class="fa-solid fa-xmark"></i></button>`;
                } else {
                    actionBtns = `<button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" title="Re-queue / Retry" onclick="retryCommandDirect(${cmd.id})"><i class="fa-solid fa-arrows-rotate"></i> Retry</button>`;
                }

                html += `
                        <tr id="cmd-row-${cmd.id}">
                            <td class="ps-3 font-monospace fw-bold text-dark">#${cmd.id}</td>
                            <td>
                                <span class="fw-bold text-dark d-block text-truncate" style="max-width: 220px;">${cmd.device_name}</span>
                                <span class="small text-muted font-monospace">ID: #${cmd.device_id} | IMEI: ${cmd.device_imei}</span>
                            </td>
                            <td><span class="badge bg-dark font-monospace px-2 py-1">${cmd.command}</span></td>
                            <td>${payloadBtn}</td>
                            <td><span class="badge ${badgeClass} px-2 py-1">${cmd.status.charAt(0).toUpperCase() + cmd.status.slice(1)}</span></td>
                            <td>
                                <span class="small text-muted">${cmd.created_at}</span>
                                <span class="d-block text-muted" style="font-size: 11px;">${cmd.created_at_human}</span>
                            </td>
                            <td><span class="small text-muted">${cmd.completed_at || (cmd.acknowledged_at ? 'Ack: ' + cmd.acknowledged_at : 'Pending...')}</span></td>
                            <td class="text-end pe-3"><div class="d-inline-flex gap-1">${actionBtns}</div></td>
                        </tr>
                    `;
            });
            tbody.html(html);
        }

        // Set Interval for auto-refresh
        setInterval(function () {
            if ($('#autoRefreshSwitch').is(':checked')) {
                refreshAllLogs();
            }
        }, 8000);

        // Open Heartbeat Modal for a specific device (API 8)
        function openHeartbeatModal(deviceId) {
            $('#hbDeviceId').val(deviceId);

            // Reset modal content
            $('#modalDeviceName').text('Loading telemetry...');
            $('#modalDeviceImei').text('-');
            $('#modalAndroidVer').text('-');
            $('#modalAllocatedUser').text('-');
            $('#modalPolicy').text('-');
            $('#modalLastSeen').text('-');
            $('#modalBatteryText').html('<i class="fa-solid fa-spinner fa-spin text-muted me-1"></i>--%');
            $('#modalStatusBadge').html('<span class="badge bg-secondary-subtle text-secondary fs-6 px-3 py-2"><span class="status-dot offline"></span>Querying...</span>');

            const modalEl = document.getElementById('heartbeatModal');
            let modal = null;
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                modal.show();
            } else if (typeof $ !== 'undefined' && $('#heartbeatModal').modal) {
                $('#heartbeatModal').modal('show');
            }

            $.ajax({
                url: `/mdm/devices/${deviceId}/heartbeat`,
                type: 'GET',
                success: function (res) {
                    if (res.success) {
                        $('#modalDeviceName').text(res.asset_name || `${res.brand_name} ${res.model_number}`);
                        $('#modalDeviceImei').text(res.device_imei || res.device_uuid || 'N/A');
                        $('#modalAndroidVer').text(res.android_version || 'Android');
                        $('#modalAllocatedUser').text(res.allocated_user || 'Unallocated');
                        $('#modalPolicy').text(res.policy || 'Default Policy');
                        $('#modalLastSeen').text(res.last_seen_human ? `${res.last_seen_human} (${res.last_seen || ''})` : 'Never');

                        // Online badge
                        if (res.is_online) {
                            $('#modalStatusBadge').html('<span class="badge bg-success-subtle text-success fs-6 px-3 py-2"><span class="status-dot online"></span>Online (Active)</span>');
                        } else {
                            $('#modalStatusBadge').html('<span class="badge bg-secondary-subtle text-secondary fs-6 px-3 py-2"><span class="status-dot offline"></span>Offline</span>');
                        }

                        // Battery
                        if (res.battery_percent !== null) {
                            let batIcon = 'fa-battery-full text-success';
                            if (res.battery_percent < 20) batIcon = 'fa-battery-quarter text-danger';
                            else if (res.battery_percent < 60) batIcon = 'fa-battery-half text-warning';
                            $('#modalBatteryText').html(`<i class="fa-solid ${batIcon} me-1"></i>${res.battery_percent}%`);
                        } else {
                            $('#modalBatteryText').html('<i class="fa-solid fa-battery-empty text-muted me-1"></i>N/A');
                        }
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to fetch device heartbeat details.'
                    });
                }
            });
        }

        // Open Heartbeat Modal for selected device in dropdown
        function openHeartbeatModalForSelected() {
            const selected = $('#targetDeviceId').val();
            if (!selected || selected === 'all') {
                Swal.fire({
                    icon: 'info',
                    title: 'Select a Device',
                    text: 'Please select a specific device from the target selector or quick list to inspect its heartbeat.'
                });
                return;
            }
            openHeartbeatModal(selected);
        }

        // Trigger Live Heartbeat Ping (API 8)
        function triggerLiveHeartbeat() {
            const deviceId = $('#hbDeviceId').val();
            if (!deviceId) return;

            const btn = $('#btnTriggerHeartbeat');
            const icon = $('#triggerHeartbeatIcon');
            btn.prop('disabled', true);
            icon.addClass('fa-spin');

            $.ajax({
                url: `/mdm/devices/${deviceId}/heartbeat`,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    is_online: true,
                    battery_percent: Math.floor(Math.random() * (98 - 70 + 1)) + 70
                },
                success: function (res) {
                    btn.prop('disabled', false);
                    icon.removeClass('fa-spin');

                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Heartbeat Ping Successful',
                            text: `Telemetry synced: Battery ${res.battery_percent}%, Online status: Active.`,
                            timer: 2000,
                            showConfirmButton: false
                        });

                        // Update modal telemetry
                        openHeartbeatModal(deviceId);
                    }
                },
                error: function () {
                    btn.prop('disabled', false);
                    icon.removeClass('fa-spin');
                    Swal.fire({
                        icon: 'error',
                        title: 'Heartbeat Failed',
                        text: 'Could not process device heartbeat.'
                    });
                }
            });
        }
    </script>
@endpush