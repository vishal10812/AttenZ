@extends('layouts.app')

@section('title', 'Device QR Enrollment & MDM Devices')

@push('styles')
<style>
    .qr-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    }
    .qr-box {
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
        border-radius: 10px;
        min-height: 360px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 24px;
        position: relative;
    }
    .qr-box canvas, .qr-box img {
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        background: #ffffff;
        padding: 10px;
    }
    .step-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        background: #0284c7;
        color: #ffffff;
        font-weight: bold;
        font-size: 12px;
        border-radius: 50%;
        margin-right: 8px;
        flex-shrink: 0;
    }
    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
    }
    .status-dot.online {
        background-color: #22c55e;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2);
    }
    .status-dot.offline {
        background-color: #94a3b8;
    }
    .battery-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 12px;
    }
    .battery-high { background-color: #dcfce7; color: #15803d; }
    .battery-mid  { background-color: #fef9c3; color: #a16207; }
    .battery-low  { background-color: #fee2e2; color: #b91c1c; }

    /* Command Quick Action Cards */
    .cmd-btn {
        transition: all 0.2s ease-in-out;
        border-radius: 8px;
        text-align: center;
        padding: 12px 8px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        cursor: pointer;
    }
    .cmd-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.06);
        border-color: #3b82f6;
        background: #f0f7ff;
    }
    .cmd-btn i {
        font-size: 20px;
        margin-bottom: 6px;
        display: block;
    }
    .cmd-btn span {
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        display: block;
    }

    @media print {
        body * {
            visibility: hidden;
        }
        #printArea, #printArea * {
            visibility: visible;
        }
        #printArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-2">
    <!-- Breadcrumb & Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 text-dark fw-bold">
                <i class="fa-solid fa-qrcode text-primary me-2"></i>Mobile Device Management (MDM) Console
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">QR Enrollment, Heartbeat & Device Commands</li>
                </ol>
            </nav>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Left Column: Generator Form & Instructions -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-sliders text-primary me-2"></i>Generate Enrollment QR
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form id="enrollmentForm">
                        @csrf
                        <div class="mb-3">
                            <label for="asset_id" class="form-label fw-semibold text-secondary">
                                Select Asset (Hardware / Device) <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg" id="asset_id" name="asset_id" required>
                                <option value="" disabled selected>-- Choose Asset to Enroll --</option>
                                @foreach ($assets as $asset)
                                    <option value="{{ $asset->id }}" {{ $loop->first ? 'selected' : '' }}>
                                        {{ $asset->asset_name ?: ($asset->brand_name . ' ' . $asset->model_number) ?: 'Asset #' . $asset->id }} ({{ $asset->asset_code ?: 'ID: #' . $asset->id }}{{ $asset->serial_number ? ' | SN: ' . $asset->serial_number : '' }}{{ $asset->policy ? ' | Policy: ' . $asset->policy->policy_name : '' }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text text-muted">
                                Policy and configuration are automatically loaded from the selected asset.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="application_name" class="form-label fw-semibold text-secondary">
                                Target Mobile App
                            </label>
                            <input type="text" class="form-control" id="application_name" name="application_name"
                                value="Mobile Provisioning" readonly>
                            <div class="form-text text-muted">
                                Embeds the <strong>Mobile Provisioning</strong> APK download link and token directly into the QR code.
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold" id="btnGenerate">
                            <i class="fa-solid fa-bolt me-2"></i>Generate Provisioning QR
                        </button>
                    </form>
                </div>
            </div>

            <!-- Provisioning Instructions Card -->
            <div class="card border-0 shadow-sm rounded-3 bg-light border-start border-primary border-4">
                <div class="card-body p-3">
                    <h6 class="fw-bold text-primary mb-2">
                        <i class="fa-solid fa-circle-info me-1"></i>How to Provision Mobile Device
                    </h6>
                    <ul class="list-unstyled mb-0 small text-secondary">
                        <li class="mb-2 d-flex align-items-start">
                            <span class="step-pill">1</span>
                            <span>Factory reset the Android device or power on a brand-new device.</span>
                        </li>
                        <li class="mb-2 d-flex align-items-start">
                            <span class="step-pill">2</span>
                            <span>On the initial "Welcome / Hi there" screen, <strong>tap 6 times</strong> on the empty white space.</span>
                        </li>
                        <li class="mb-2 d-flex align-items-start">
                            <span class="step-pill">3</span>
                            <span>The camera scanner will open. Scan the <strong>Provisioning QR Code</strong> generated on the right.</span>
                        </li>
                        <li class="d-flex align-items-start">
                            <span class="step-pill">4</span>
                            <span>Connect to Wi-Fi. The device will automatically download the <strong>Mobile Provisioning</strong> APK and enroll into MDM.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right Column: Interactive Client-Side Provisioning QR Card -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-3 qr-card" id="printArea">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-shield-halved text-primary me-2"></i>Provisioning QR Code
                    </h6>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" id="statusBadge" style="display:none;">
                        <i class="fa-solid fa-check-circle me-1"></i>Active Token
                    </span>
                </div>

                <div class="card-body p-4 text-center">
                    <!-- Placeholder state when not yet generated -->
                    <div id="qrPlaceholder" class="qr-box">
                        <div class="text-muted">
                            <i class="fa-solid fa-qrcode fa-4x mb-3 text-secondary opacity-50"></i>
                            <h6 class="fw-semibold text-secondary">No QR Code Generated Yet</h6>
                            <p class="small text-muted mb-0">Select a customer on the left and click "Generate Provisioning QR".</p>
                        </div>
                    </div>

                    <!-- Active QR Canvas Container -->
                    <div id="qrActiveContainer" style="display:none;">
                        <div class="qr-box mb-3">
                            <div id="provisioningCanvasContainer" class="d-flex justify-content-center align-items-center mb-2"></div>
                            <div class="mt-2 text-dark small fw-semibold">
                                <i class="fa-solid fa-camera me-1 text-primary"></i>
                                Android Zero-Touch Provisioning & Direct APK Download
                            </div>
                        </div>

                        <!-- Details Box -->
                        <div id="tokenDetailsBox" class="p-3 bg-light rounded text-start">
                            <div class="row g-2 small">
                                <div class="col-sm-6">
                                    <span class="text-muted">Target Asset:</span>
                                    <strong class="text-dark d-block text-truncate" id="detAsset">-</strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">Assigned Policy:</span>
                                    <strong class="text-primary d-block text-truncate" id="detPolicy">-</strong>
                                </div>
                                <div class="col-sm-6 mt-2">
                                    <span class="text-muted">Expires In:</span>
                                    <strong class="text-success d-block" id="detExpires">30 Days</strong>
                                </div>
                                <div class="col-12 mt-2">
                                    <span class="text-muted">Enrollment Token:</span>
                                    <div class="input-group input-group-sm mt-1">
                                        <input type="text" class="form-control bg-white font-monospace" id="detToken" readonly>
                                        <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard('#detToken', 'Token copied!')">
                                            <i class="fa-regular fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-12 mt-2">
                                    <span class="text-muted">Latest APK Download Location:</span>
                                    <div class="input-group input-group-sm mt-1">
                                        <input type="text" class="form-control bg-white font-monospace" id="detDownloadUrl" readonly>
                                        <a class="btn btn-outline-primary" id="btnOpenDownload" href="#" target="_blank" title="Download APK Directly">
                                            <i class="fa-solid fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Raw JSON Accordion -->
                            <div class="accordion mt-3" id="jsonAccordion">
                                <div class="accordion-item border-0">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed py-2 px-3 bg-white text-secondary small fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseJson">
                                            <i class="fa-solid fa-code me-2"></i>Inspect Complete QR Payload JSON
                                        </button>
                                    </h2>
                                    <div id="collapseJson" class="accordion-collapse collapse" data-bs-parent="#jsonAccordion">
                                        <div class="accordion-body p-2 bg-dark text-white rounded-bottom font-monospace small">
                                            <pre class="mb-0 text-info" id="detRawJson" style="max-height: 180px; overflow-y: auto; white-space: pre-wrap; font-size: 11px;"></pre>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions Toolbar -->
                        <div class="d-flex justify-content-center gap-2 mt-4">
                            <button type="button" class="btn btn-primary btn-sm px-3 fw-semibold" onclick="downloadQrImage()">
                                <i class="fa-solid fa-download me-1"></i>Save QR as PNG
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3 fw-semibold" onclick="window.print()">
                                <i class="fa-solid fa-print me-1"></i>Print QR Sheet
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom: Enrolled Mobile Devices Table -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-mobile-screen-button text-primary me-2"></i>Enrolled Mobile Devices (Heartbeat & Remote Commands)
                    </h6>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                        Total Devices: {{ $devices->total() }}
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Device Model</th>
                                    <th>IMEI / Serial</th>
                                    <th>Battery Level</th>
                                    <th>Status</th>
                                    <th>Last Heartbeat</th>
                                    <th class="text-end pe-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($devices as $device)
                                    @php
                                        $battery = $device->battery_percent;
                                        $batteryClass = 'battery-high';
                                        $batteryIcon = 'fa-battery-full';
                                        if ($battery !== null) {
                                            if ($battery < 20) {
                                                $batteryClass = 'battery-low';
                                                $batteryIcon = 'fa-battery-quarter';
                                            } elseif ($battery < 60) {
                                                $batteryClass = 'battery-mid';
                                                $batteryIcon = 'fa-battery-half';
                                            }
                                        }

                                        $isOnline = false;
                                        if ($device->last_seen) {
                                            $isOnline = $device->last_seen->diffInMinutes(now()) <= 10;
                                        }

                                        $devTitle = $device->asset_name ?: ($device->brand_name . ' ' . $device->model_number) ?: 'Device #' . $device->id;
                                        $devImei = $device->device_imei ?: $device->serial_number ?: 'N/A';
                                    @endphp
                                    <tr id="device-row-{{ $device->id }}">
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px;">
                                                    <i class="fa-solid fa-mobile-screen"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-bold text-dark d-block">
                                                        {{ $devTitle }}
                                                    </span>
                                                    <span class="small text-muted font-monospace">
                                                        Code: {{ $device->asset_code ?: 'DEV-' . $device->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="font-monospace small text-dark">
                                                {{ $devImei }}
                                            </span>
                                            @if ($device->android_version)
                                                <span class="badge bg-light text-secondary border d-block mt-1" style="width: fit-content; font-size: 11px;">
                                                    <i class="fa-brands fa-android text-success me-1"></i>Android {{ $device->android_version }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($battery !== null)
                                                <span class="battery-pill {{ $batteryClass }}" id="dev-battery-{{ $device->id }}">
                                                    <i class="fa-solid {{ $batteryIcon }}"></i> {{ $battery }}%
                                                </span>
                                            @else
                                                <span class="text-muted small">No data</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($isOnline)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" id="dev-online-{{ $device->id }}">
                                                    <span class="status-dot online"></span>Online
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1" id="dev-online-{{ $device->id }}">
                                                    <span class="status-dot offline"></span>Offline
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="small text-muted" id="dev-lastseen-{{ $device->id }}">
                                                <i class="fa-regular fa-clock me-1"></i>
                                                {{ $device->last_seen ? $device->last_seen->diffForHumans() : ($device->updated_at ? $device->updated_at->diffForHumans() : 'Never') }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="d-inline-flex gap-1">
                                                <button type="button" class="btn btn-outline-primary btn-sm px-2 fw-semibold"
                                                    onclick="openHeartbeatModal({{ $device->id }})" title="Check Heartbeat">
                                                    <i class="fa-solid fa-heart-pulse text-danger me-1"></i>Heartbeat
                                                </button>
                                                <button type="button" class="btn btn-outline-dark btn-sm px-2 fw-semibold"
                                                    onclick="openCommandModal({{ $device->id }}, '{{ addslashes($devTitle) }}', '{{ $devImei }}')" title="Device Command Console">
                                                    <i class="fa-solid fa-terminal text-info me-1"></i>Commands
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-mobile-screen fa-3x mb-3 text-secondary opacity-50 d-block"></i>
                                            <h6 class="fw-semibold text-secondary mb-1">No Enrolled Devices Yet</h6>
                                            <p class="small text-muted mb-0">Use the QR code generator above to enroll your first Android device.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($devices->hasPages())
                    <div class="card-footer bg-white border-top py-2">
                        {{ $devices->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Heartbeat Modal -->
<div class="modal fade" id="heartbeatModal" tabindex="-1" aria-labelledby="heartbeatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-light border-bottom py-3">
                <h6 class="modal-title fw-bold text-dark" id="heartbeatModalLabel">
                    <i class="fa-solid fa-heart-pulse text-danger me-2"></i>Live Device Heartbeat (API 8)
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
                        <span class="text-muted">Policy Assigned:</span>
                        <span class="text-primary fw-semibold" id="modalPolicy">-</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Last Heartbeat:</span>
                        <span class="text-dark fw-semibold" id="modalLastSeen">-</span>
                    </div>
                </div>

                <!-- Trigger Heartbeat Test Button -->
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-primary btn-lg fw-semibold" id="btnPingHeartbeat" onclick="triggerHeartbeatUpdate()">
                        <i class="fa-solid fa-arrows-rotate me-2"></i>Refresh / Ping Heartbeat
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Device Command Console Modal (APIs 5, 6, 7) -->
<div class="modal fade" id="deviceCommandModal" tabindex="-1" aria-labelledby="deviceCommandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-dark text-white border-bottom py-3">
                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-terminal text-info fs-5 me-2"></i>
                    <div>
                        <h6 class="modal-title fw-bold mb-0 text-white" id="deviceCommandModalLabel">Device Command Console</h6>
                        <span class="small text-white-50" id="cmdModalDeviceSub">-</span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="cmdDeviceId">

                <!-- 1. Quick Presets Grid -->
                <h6 class="fw-bold text-dark mb-3">
                    <i class="fa-solid fa-bolt text-warning me-2"></i>Quick Command Presets (1-Click Push)
                </h6>
                <div class="row g-2 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="cmd-btn" onclick="dispatchQuickCommand('LOCK_DEVICE')">
                            <i class="fa-solid fa-lock text-primary"></i>
                            <span>Lock Device</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="cmd-btn" onclick="dispatchQuickCommand('SYNC_POLICY')">
                            <i class="fa-solid fa-rotate text-info"></i>
                            <span>Sync Policy</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="cmd-btn" onclick="dispatchQuickCommand('LOCATE_DEVICE')">
                            <i class="fa-solid fa-location-crosshairs text-success"></i>
                            <span>Locate GPS</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="cmd-btn" onclick="dispatchQuickCommand('RING_ALARM')">
                            <i class="fa-solid fa-bell text-warning"></i>
                            <span>Ring Alarm</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="cmd-btn" onclick="dispatchQuickCommand('DISABLE_CAMERA')">
                            <i class="fa-solid fa-camera-slash text-secondary"></i>
                            <span>Disable Camera</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="cmd-btn" onclick="dispatchQuickCommand('ENABLE_CAMERA')">
                            <i class="fa-solid fa-camera text-primary"></i>
                            <span>Enable Camera</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="cmd-btn" onclick="dispatchQuickCommand('REBOOT_DEVICE')">
                            <i class="fa-solid fa-power-off text-dark"></i>
                            <span>Reboot Device</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="cmd-btn text-danger" onclick="confirmWipeDevice()">
                            <i class="fa-solid fa-trash-can text-danger"></i>
                            <span class="text-danger">Wipe Device</span>
                        </div>
                    </div>
                </div>

                <!-- 2. Custom Command Form (Accordion) -->
                <div class="accordion mb-4" id="customCmdAccordion">
                    <div class="accordion-item border rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed py-2 px-3 bg-light text-dark fw-semibold small" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCustomCmd">
                                <i class="fa-solid fa-code me-2 text-primary"></i>Push Custom Command or JSON Payload
                            </button>
                        </h2>
                        <div id="collapseCustomCmd" class="accordion-collapse collapse" data-bs-parent="#customCmdAccordion">
                            <div class="accordion-body p-3 bg-white">
                                <form id="customCommandForm" onsubmit="submitCustomCommand(event)">
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold text-secondary">Command Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm font-monospace" id="customCmdName" placeholder="e.g. INSTALL_APP or NOTIFICATION" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold text-secondary">Optional JSON Payload</label>
                                            <input type="text" class="form-control form-control-sm font-monospace" id="customCmdPayload" placeholder='{"title": "Notice", "msg": "Hello"}'>
                                        </div>
                                        <div class="col-12 mt-2 text-end">
                                            <button type="submit" class="btn btn-dark btn-sm px-3 fw-semibold" id="btnPushCustom">
                                                <i class="fa-solid fa-paper-plane me-1 text-info"></i>Dispatch Command
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Live Command Logs Table -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="fa-solid fa-list-check text-primary me-2"></i>Command History & Execution Log (API 6 & 7)
                    </h6>
                    <button type="button" class="btn btn-outline-secondary btn-sm py-1 px-2" onclick="refreshCommandLogs()" title="Refresh Logs">
                        <i class="fa-solid fa-arrows-rotate me-1"></i>Refresh
                    </button>
                </div>

                <div class="table-responsive border rounded-3 bg-white" style="max-height: 240px; overflow-y: auto;">
                    <table class="table table-sm table-hover align-middle mb-0" style="font-size: 13px;">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-3">ID</th>
                                <th>Command</th>
                                <th>Payload</th>
                                <th>Status</th>
                                <th>Dispatched</th>
                                <th class="text-end pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody id="commandLogsTableBody">
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fa-solid fa-spinner fa-spin me-2"></i>Loading command history...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Client-Side QRCode.js Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
let currentPayloadString = '';
let currentDownloadUrl = '';

$(document).ready(function() {
    // Handle Enrollment Form Submission via AJAX
    $('#enrollmentForm').on('submit', function(e) {
        e.preventDefault();

        const btn = $('#btnGenerate');
        btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Generating...');

        $.ajax({
            url: "{{ route('mdm.enrollment.generate') }}",
            type: "POST",
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
                btn.prop('disabled', false).html('<i class="fa-solid fa-bolt me-2"></i>Generate Provisioning QR');

                if (res.success) {
                    currentPayloadString = res.json_payload_string;
                    currentDownloadUrl = res.download_url;

                    // 1. Hide placeholder and show active QR container
                    $('#qrPlaceholder').hide();
                    $('#qrActiveContainer').show();
                    $('#statusBadge').show();

                    // 2. Populate details
                    $('#detAsset').text(res.asset_name);
                    $('#detPolicy').text(res.policy_name || 'Default Policy');
                    $('#detToken').val(res.token);
                    $('#detDownloadUrl').val(res.download_url);
                    $('#btnOpenDownload').attr('href', res.download_url);
                    $('#detRawJson').text(JSON.stringify(res.qr_payload, null, 2));

                    // 3. Render Client-Side Provisioning QR Code (320x320)
                    $('#provisioningCanvasContainer').empty();
                    new QRCode(document.getElementById('provisioningCanvasContainer'), {
                        text: currentPayloadString,
                        width: 320,
                        height: 320,
                        colorDark: "#000000",
                        colorLight: "#ffffff",
                        correctLevel: QRCode.CorrectLevel.M
                    });

                    Swal.fire({
                        icon: 'success',
                        title: 'Provisioning QR Ready!',
                        text: 'QR code generated with full provisioning payload and latest app download link.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="fa-solid fa-bolt me-2"></i>Generate Provisioning QR');
                let msg = 'Failed to generate enrollment token.';
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    if (xhr.responseJSON.error) {
                        msg += '\n(' + xhr.responseJSON.error + ')';
                    }
                    if (xhr.responseJSON.errors) {
                        let errDetails = Object.values(xhr.responseJSON.errors).flat().join(', ');
                        msg += '\n' + errDetails;
                    }
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Generation Failed',
                    text: msg
                });
            }
        });
    });
});

function copyToClipboard(elementId, successMsg) {
    const copyText = $(elementId).val();
    navigator.clipboard.writeText(copyText).then(function() {
        Swal.fire({
            icon: 'success',
            title: successMsg || 'Copied!',
            timer: 1500,
            showConfirmButton: false
        });
    });
}

function downloadQrImage() {
    const container = $('#provisioningCanvasContainer');
    const fileName = 'mobile-provisioning-qr.png';

    const canvas = container.find('canvas')[0];
    if (canvas) {
        const link = document.createElement('a');
        link.download = fileName;
        link.href = canvas.toDataURL('image/png');
        link.click();
    } else {
        const img = container.find('img')[0];
        if (img) {
            const link = document.createElement('a');
            link.download = fileName;
            link.href = img.src;
            link.click();
        }
    }
}

// -------------------------------------------------------------
// HEARTBEAT MODAL HANDLERS
// -------------------------------------------------------------
function openHeartbeatModal(deviceId) {
    $('#hbDeviceId').val(deviceId);
    
    // Fetch live device heartbeat
    $.ajax({
        url: `/mdm/devices/${deviceId}/heartbeat`,
        type: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res) {
            if (res.success) {
                $('#modalDeviceName').text(res.asset_name);
                $('#modalDeviceImei').text(res.device_imei);
                $('#modalAndroidVer').text('Android ' + res.android_version);
                $('#modalPolicy').text(res.policy);
                $('#modalLastSeen').text(res.last_seen_human + ' (' + (res.last_seen || 'N/A') + ')');

                // Online badge
                if (res.is_online) {
                    $('#modalStatusBadge').html('<span class="badge bg-success-subtle text-success fs-6 px-3 py-2"><span class="status-dot online"></span>Online</span>');
                } else {
                    $('#modalStatusBadge').html('<span class="badge bg-secondary-subtle text-secondary fs-6 px-3 py-2"><span class="status-dot offline"></span>Offline</span>');
                }

                // Battery text
                if (res.battery_percent !== null) {
                    let bColor = res.battery_percent < 20 ? 'text-danger' : (res.battery_percent < 60 ? 'text-warning' : 'text-success');
                    $('#modalBatteryText').html(`<i class="fa-solid fa-battery-half ${bColor} me-1"></i>${res.battery_percent}%`);
                } else {
                    $('#modalBatteryText').html('<span class="text-muted fs-6">No data</span>');
                }

                const modal = new bootstrap.Modal(document.getElementById('heartbeatModal'));
                modal.show();
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to fetch device heartbeat details.'
            });
        }
    });
}

function triggerHeartbeatUpdate() {
    const deviceId = $('#hbDeviceId').val();
    const btn = $('#btnPingHeartbeat');
    btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Pinging Heartbeat...');

    $.ajax({
        url: `/mdm/devices/${deviceId}/heartbeat`,
        type: 'POST',
        data: {
            battery_percent: Math.floor(Math.random() * (95 - 60 + 1)) + 60,
            is_online: true
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res) {
            btn.prop('disabled', false).html('<i class="fa-solid fa-arrows-rotate me-2"></i>Refresh / Ping Heartbeat');

            if (res.success) {
                // Update modal
                $('#modalStatusBadge').html('<span class="badge bg-success-subtle text-success fs-6 px-3 py-2"><span class="status-dot online"></span>Online</span>');
                $('#modalBatteryText').html(`<i class="fa-solid fa-battery-full text-success me-1"></i>${res.battery_percent}%`);
                $('#modalLastSeen').text(res.last_seen_human + ' (' + res.last_seen + ')');

                // Update table row live
                $(`#dev-battery-${deviceId}`).removeClass('battery-low battery-mid battery-high').addClass('battery-high').html(`<i class="fa-solid fa-battery-full"></i> ${res.battery_percent}%`);
                $(`#dev-online-${deviceId}`).removeClass('bg-secondary-subtle text-secondary border-secondary-subtle').addClass('bg-success-subtle text-success border-success-subtle').html('<span class="status-dot online"></span>Online');
                $(`#dev-lastseen-${deviceId}`).html(`<i class="fa-regular fa-clock me-1"></i>${res.last_seen_human}`);

                Swal.fire({
                    icon: 'success',
                    title: 'Heartbeat Received!',
                    text: `Device heartbeat updated: Battery ${res.battery_percent}%, Online status: Active.`,
                    timer: 1800,
                    showConfirmButton: false
                });
            }
        },
        error: function() {
            btn.prop('disabled', false).html('<i class="fa-solid fa-arrows-rotate me-2"></i>Refresh / Ping Heartbeat');
            Swal.fire({
                icon: 'error',
                title: 'Heartbeat Failed',
                text: 'Could not process device heartbeat.'
            });
        }
    });
}

// -------------------------------------------------------------
// COMMAND CONSOLE MODAL HANDLERS (APIs 5, 6, 7)
// -------------------------------------------------------------
function openCommandModal(deviceId, deviceName, imei) {
    $('#cmdDeviceId').val(deviceId);
    $('#cmdModalDeviceSub').text(`${deviceName} | IMEI: ${imei}`);
    
    // Open modal
    const modal = new bootstrap.Modal(document.getElementById('deviceCommandModal'));
    modal.show();

    // Fetch live command history
    refreshCommandLogs();
}

function refreshCommandLogs() {
    const deviceId = $('#cmdDeviceId').val();
    const tbody = $('#commandLogsTableBody');
    tbody.html('<tr><td colspan="6" class="text-center py-3 text-muted"><i class="fa-solid fa-spinner fa-spin me-2"></i>Fetching command logs...</td></tr>');

    $.ajax({
        url: `/mdm/devices/${deviceId}/commands`,
        type: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res) {
            if (res.success) {
                if (res.commands.length === 0) {
                    tbody.html('<tr><td colspan="6" class="text-center py-4 text-muted">No commands pushed to this device yet. Use the presets above to send one.</td></tr>');
                    return;
                }

                let html = '';
                res.commands.forEach(function(cmd) {
                    let statusBadge = '';
                    let actionBtn = '';

                    if (cmd.status === 'pending') {
                        statusBadge = '<span class="badge bg-warning-subtle text-warning border border-warning-subtle"><i class="fa-solid fa-clock me-1"></i>Pending</span>';
                        actionBtn = `<button type="button" class="btn btn-outline-success btn-sm py-0 px-2" style="font-size:11px;" onclick="ackCommand(${cmd.id}, 'done')">Mark Done</button>`;
                    } else if (cmd.status === 'acknowledged') {
                        statusBadge = '<span class="badge bg-info-subtle text-info border border-info-subtle"><i class="fa-solid fa-circle-info me-1"></i>Ack</span>';
                        actionBtn = `<button type="button" class="btn btn-outline-success btn-sm py-0 px-2" style="font-size:11px;" onclick="ackCommand(${cmd.id}, 'done')">Mark Done</button>`;
                    } else if (cmd.status === 'done') {
                        statusBadge = '<span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fa-solid fa-check me-1"></i>Done</span>';
                        actionBtn = '<span class="text-success small"><i class="fa-solid fa-check-double"></i> Executed</span>';
                    } else {
                        statusBadge = `<span class="badge bg-danger-subtle text-danger border border-danger-subtle">${cmd.status}</span>`;
                        actionBtn = '-';
                    }

                    let payloadStr = cmd.payload ? JSON.stringify(cmd.payload) : '<span class="text-muted small">None</span>';

                    html += `
                        <tr>
                            <td class="ps-3 font-monospace text-muted">#${cmd.id}</td>
                            <td><span class="badge bg-dark font-monospace">${cmd.command}</span></td>
                            <td class="font-monospace text-truncate" style="max-width: 140px;" title='${cmd.payload ? JSON.stringify(cmd.payload) : ""}'>${payloadStr}</td>
                            <td>${statusBadge}</td>
                            <td class="small text-muted">${cmd.created_at_human}</td>
                            <td class="text-end pe-3">${actionBtn}</td>
                        </tr>
                    `;
                });
                tbody.html(html);
            }
        },
        error: function() {
            tbody.html('<tr><td colspan="6" class="text-center py-3 text-danger">Failed to load command logs.</td></tr>');
        }
    });
}

function dispatchQuickCommand(commandName, payload = null) {
    const deviceId = $('#cmdDeviceId').val();

    Swal.fire({
        title: `Dispatch '${commandName}'?`,
        text: `Push command '${commandName}' to device #${deviceId} via MDM Command API?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Send Command',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            pushDeviceCommand(deviceId, commandName, payload);
        }
    });
}

function confirmWipeDevice() {
    const deviceId = $('#cmdDeviceId').val();

    Swal.fire({
        title: '⚠️ Factory Reset Device?',
        text: 'This will issue a remote wipe command to the device. All device data will be permanently erased!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Wipe Device!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            pushDeviceCommand(deviceId, 'WIPE_DATA', { reason: 'Admin remote factory reset' });
        }
    });
}

function submitCustomCommand(e) {
    e.preventDefault();
    const deviceId = $('#cmdDeviceId').val();
    const cmdName = $('#customCmdName').val().trim();
    const payloadRaw = $('#customCmdPayload').val().trim();

    let payload = null;
    if (payloadRaw) {
        try {
            payload = JSON.parse(payloadRaw);
        } catch (err) {
            payload = payloadRaw;
        }
    }

    pushDeviceCommand(deviceId, cmdName, payload, function() {
        $('#customCmdName').val('');
        $('#customCmdPayload').val('');
        $('#collapseCustomCmd').collapse('hide');
    });
}

function pushDeviceCommand(deviceId, command, payload, callback) {
    $.ajax({
        url: `/mdm/devices/${deviceId}/commands`,
        type: 'POST',
        data: {
            command: command,
            payload: payload
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res) {
            if (res.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Command Dispatched!',
                    text: res.message,
                    timer: 1800,
                    showConfirmButton: false
                });

                if (typeof callback === 'function') callback();
                refreshCommandLogs();
            }
        },
        error: function(xhr) {
            let msg = 'Failed to push command.';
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

function ackCommand(commandId, status) {
    const deviceId = $('#cmdDeviceId').val();

    $.ajax({
        url: `/mdm/devices/${deviceId}/commands/${commandId}/ack`,
        type: 'POST',
        data: {
            status: status
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res) {
            if (res.success) {
                refreshCommandLogs();
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Could not update command status.'
            });
        }
    });
}
</script>
@endpush