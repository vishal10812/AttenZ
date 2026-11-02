@extends('layouts.app')

@section('title', 'UNIView - Live Screen Stream')

@section('content')
<div class="container-fluid py-2">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fa-solid fa-tower-broadcast text-danger me-2"></i>Live Screen Stream
                <span class="badge bg-danger ms-2 px-2 py-1 small animate-pulse">LIVE</span>
            </h4>
            <p class="text-muted mb-0">Select any user endpoint to monitor live screen activity in real time with user notification.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('uniview.user-mappings') }}" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-users-gear me-1"></i> User Mappings
            </a>
            <a href="{{ route('uniview.overview') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Overview
            </a>
            <a href="{{ route('uniview.screenshots') }}" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-images me-1"></i> Screenshots Gallery
            </a>
        </div>
    </div>

    {{-- User Transparency & Notification Callout Alert --}}
    <div class="alert alert-primary bg-primary bg-opacity-10 border-primary border-opacity-25 py-2 px-3 mb-4 rounded-3 d-flex align-items-center">
        <i class="fa-solid fa-shield-halved text-primary fs-4 me-3"></i>
        <div class="small">
            <strong class="text-dark">User Notification & Privacy Compliance:</strong>
            <span class="text-muted">Whenever a live stream is initiated, an explicit on-screen banner notification is shown on the target user's desktop: <em>"🔴 UNIView Live Screen Share Active: An administrator is currently viewing your screen."</em></span>
        </div>
    </div>

    {{-- Control Panel Card --}}
    <div class="card shadow-sm border-0 mb-4 bg-white">
        <div class="card-body py-3">
            <div class="row g-3 align-items-center">
                {{-- User Select --}}
                <div class="col-lg-4 col-md-5">
                    <label class="form-label small fw-semibold text-muted mb-1">Select Target User / Endpoint</label>
                    <select id="userSelector" class="form-select form-select-sm">
                        <option value="">-- Choose User Endpoint --</option>
                        @foreach($users as $u)
                            @php
                                $map = $userMappings[$u] ?? null;
                                $display = $map && $map->user ? "👤 {$map->user->name} ({$u})" : "💻 {$u}";
                            @endphp
                            <option value="{{ $u }}" {{ (request('user', $selectedUser) == $u) ? 'selected' : '' }}>
                                {{ $display }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- FPS Settings --}}
                <div class="col-lg-2 col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Frame Rate</label>
                    <select id="fpsSelector" class="form-select form-select-sm">
                        <option value="3">3 FPS (Low Bandwidth)</option>
                        <option value="5" selected>5 FPS (Balanced)</option>
                        <option value="10">10 FPS (Smooth)</option>
                    </select>
                </div>

                {{-- Stream Quality --}}
                <div class="col-lg-2 col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Quality</label>
                    <select id="qualitySelector" class="form-select form-select-sm">
                        <option value="60">60% (Fast)</option>
                        <option value="75" selected>75% (High Quality)</option>
                        <option value="90">90% (Crisp)</option>
                    </select>
                </div>

                {{-- Action Buttons --}}
                <div class="col-lg-4 col-md-12 d-flex gap-2 align-items-end mt-auto pt-2 pt-md-0">
                    <button id="btnStartStream" type="button" class="btn btn-danger btn-sm px-4 fw-semibold flex-grow-1">
                        <i class="fa-solid fa-play me-1"></i> Start Live Stream
                    </button>
                    <button id="btnStopStream" type="button" class="btn btn-outline-secondary btn-sm px-3" disabled>
                        <i class="fa-solid fa-stop me-1"></i> Stop Stream
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Live Player Viewport Card --}}
    <div class="card shadow-sm border-0 overflow-hidden bg-dark text-white rounded-3 mb-4">
        {{-- Player Top Bar --}}
        <div class="card-header bg-black bg-opacity-50 py-2 px-3 d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-50">
            <div class="d-flex align-items-center gap-2">
                <span id="streamStatusBadge" class="badge bg-secondary text-uppercase px-2 py-1">
                    <i class="fa-solid fa-circle fa-xs me-1"></i> Standby
                </span>
                <span id="streamingUserLabel" class="text-white small fw-bold">No user connected</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="small text-muted d-none d-md-flex align-items-center gap-2">
                    <span><i class="fa-solid fa-stopwatch me-1"></i> Latency: <strong id="latencyDisplay" class="text-info">-- ms</strong></span>
                    <span>|</span>
                    <span><i class="fa-solid fa-gauge me-1"></i> Target: <strong id="fpsDisplay" class="text-warning">-- FPS</strong></span>
                    <span>|</span>
                    <span><i class="fa-regular fa-clock me-1"></i> <span id="lastFrameTime">--:--:--</span></span>
                </div>
                <div class="d-flex gap-1">
                    <button id="btnSnapshot" type="button" class="btn btn-dark btn-sm border-secondary text-light py-0 px-2" title="Capture Snapshot" disabled>
                        <i class="fa-solid fa-camera"></i>
                    </button>
                    <button id="btnFullscreen" type="button" class="btn btn-dark btn-sm border-secondary text-light py-0 px-2" title="Fullscreen">
                        <i class="fa-solid fa-expand"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Video Viewport Area --}}
        <div id="playerContainer" class="position-relative d-flex justify-content-center align-items-center bg-black" style="min-height: 520px; max-height: 80vh;">
            
            {{-- Standby State Screen --}}
            <div id="standbyScreen" class="text-center p-5">
                <div class="mb-3">
                    <span class="rounded-circle p-4 bg-dark bg-opacity-75 border border-secondary d-inline-block text-secondary">
                        <i class="fa-solid fa-desktop fa-3x"></i>
                    </span>
                </div>
                <h5 class="fw-bold text-white mb-1">Live Screen Streaming Standby</h5>
                <p class="text-muted small mb-3">Select an active user from the dropdown above and click <strong>Start Live Stream</strong>.</p>
                <!--<div class="badge bg-dark border border-secondary text-secondary px-3 py-2">-->
                <!--    <i class="fa-solid fa-bell me-1 text-primary"></i> Target user will receive an on-screen live viewing alert.-->
                <!--</div>-->
            </div>

            {{-- Connecting State Spinner --}}
            <div id="connectingScreen" class="text-center p-5 d-none">
                <div class="spinner-border text-danger mb-3" style="width: 3.5rem; height: 3.5rem;" role="status">
                    <span class="visually-hidden">Connecting...</span>
                </div>
                <h5 class="fw-bold text-white mb-1">Connecting to Remote Desktop...</h5>
                <p id="connectingSubtext" class="text-muted small mb-0">Dispatching session signal & notifying user on their desktop screen.</p>
                <div class="mt-3">
                    <span id="connectingTimerBadge" class="badge bg-secondary bg-opacity-50 text-light px-3 py-1 small">Waiting for client agent response...</span>
                </div>
            </div>

            {{-- Live Frame Image --}}
            <img id="liveStreamFrame" src="" alt="Live Stream" class="img-fluid d-none w-100 h-100 object-fit-contain" style="max-height: 75vh;">
            
            {{-- Live Indicator Overlay --}}
            <div id="liveOverlay" class="position-absolute top-0 start-0 m-3 d-none">
                <span class="badge bg-danger bg-opacity-90 px-3 py-2 shadow fw-bold d-flex align-items-center gap-2">
                    <span class="spinner-grow spinner-grow-sm text-light" style="width: 8px; height: 8px;" role="status"></span>
                    <span>LIVE STREAMING</span>
                </span>
            </div>
        </div>

        {{-- Player Footer Info --}}
        <div class="card-footer bg-black bg-opacity-75 py-2 px-3 d-flex justify-content-between align-items-center border-top border-secondary border-opacity-50 small text-muted">
            <div>
                <i class="fa-solid fa-info-circle me-1 text-primary"></i>
                <span id="streamFooterText">Streaming is secured with automatic idle timeout if left unattended.</span>
            </div>
            <div>
                <span id="streamDurationTimer" class="badge bg-dark border border-secondary text-secondary">00:00</span>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const userSelector = document.getElementById('userSelector');
    const fpsSelector = document.getElementById('fpsSelector');
    const qualitySelector = document.getElementById('qualitySelector');
    const btnStart = document.getElementById('btnStartStream');
    const btnStop = document.getElementById('btnStopStream');
    const btnSnapshot = document.getElementById('btnSnapshot');
    const btnFullscreen = document.getElementById('btnFullscreen');

    const standbyScreen = document.getElementById('standbyScreen');
    const connectingScreen = document.getElementById('connectingScreen');
    const liveStreamFrame = document.getElementById('liveStreamFrame');
    const liveOverlay = document.getElementById('liveOverlay');
    const playerContainer = document.getElementById('playerContainer');

    const streamStatusBadge = document.getElementById('streamStatusBadge');
    const streamingUserLabel = document.getElementById('streamingUserLabel');
    const latencyDisplay = document.getElementById('latencyDisplay');
    const fpsDisplay = document.getElementById('fpsDisplay');
    const lastFrameTime = document.getElementById('lastFrameTime');
    const streamFooterText = document.getElementById('streamFooterText');
    const streamDurationTimer = document.getElementById('streamDurationTimer');
    const connectingTimerBadge = document.getElementById('connectingTimerBadge');
    const connectingSubtext = document.getElementById('connectingSubtext');

    let streamInterval = null;
    let timerInterval = null;
    let isStreaming = false;
    let currentUserId = null;
    let streamSeconds = 0;

    // Start Live Stream Action
    btnStart.addEventListener('click', function () {
        const user = userSelector.value;
        if (!user) {
            alert('Please select a user endpoint to start live streaming.');
            return;
        }

        currentUserId = user;
        const fps = fpsSelector.value;
        const quality = qualitySelector.value;

        // UI State: Connecting
        btnStart.disabled = true;
        btnStop.disabled = false;
        userSelector.disabled = true;
        fpsSelector.disabled = true;
        qualitySelector.disabled = true;

        standbyScreen.classList.add('d-none');
        connectingScreen.classList.remove('d-none');
        liveStreamFrame.classList.add('d-none');
        liveOverlay.classList.add('d-none');
        if (connectingTimerBadge) connectingTimerBadge.innerText = 'Waiting for client agent response...';

        streamStatusBadge.className = 'badge bg-warning text-dark text-uppercase px-2 py-1';
        streamStatusBadge.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Requesting';
        streamingUserLabel.innerText = 'Connecting to ' + user + '...';
        const currentClientCode = '{{ session("client_code") ?? session("tenant_config.client.client_code") ?? session("tenant_config.system_config.client_code") ?? "UNI" }}';

        // Call Start API
        fetch('{{ route("uniview.livestream.start") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Client-Code': currentClientCode
            },
            body: JSON.stringify({
                client_code: currentClientCode,
                asset_user_id: user,
                fps: parseInt(fps),
                quality: parseInt(quality)
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                isStreaming = true;
                startPollingFeed();
                startDurationTimer();
            } else {
                alert('Could not initiate stream: ' + (data.message || 'Unknown error'));
                resetPlayerState();
            }
        })
        .catch(err => {
            console.error('Stream Start Error:', err);
            alert('Error contacting server to initiate live stream.');
            resetPlayerState();
        });
    });

    // Stop Live Stream Action
    btnStop.addEventListener('click', function () {
        stopLiveStream();
    });

    function stopLiveStream() {
        if (!currentUserId && !isStreaming) return;

        const stoppingUser = currentUserId;
        const currentClientCode = '{{ session("client_code") ?? session("tenant_config.client.client_code") ?? session("tenant_config.system_config.client_code") ?? "UNI" }}';
        resetPlayerState();

        if (stoppingUser) {
            fetch('{{ route("uniview.livestream.stop") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Client-Code': currentClientCode
                },
                body: JSON.stringify({
                    client_code: currentClientCode,
                    asset_user_id: stoppingUser
                })
            }).catch(e => console.error(e));
        }
    }

    function startPollingFeed() {
        if (streamInterval) clearInterval(streamInterval);

        const targetFps = parseInt(fpsSelector.value) || 5;
        const currentClientCode = '{{ session("client_code") ?? session("tenant_config.client.client_code") ?? session("tenant_config.system_config.client_code") ?? "UNI" }}';
        fpsDisplay.innerText = targetFps + ' FPS';
        const pollMs = Math.max(Math.floor(1000 / targetFps), 150);

        let consecutiveEmptyFrames = 0;

        streamInterval = setInterval(() => {
            if (!isStreaming || !currentUserId) return;

            const startTime = performance.now();

            fetch('/uniview/livestream/feed/' + encodeURIComponent(currentUserId) + '?client_code=' + encodeURIComponent(currentClientCode) + '&t=' + Date.now(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-Client-Code': currentClientCode
                }
            })
                .then(res => res.json())
                .then(feed => {
                    const elapsed = Math.round(performance.now() - startTime);

                    if (!feed.success || feed.status === 'stopped') {
                        stopLiveStream();
                        return;
                    }

                    if (feed.last_frame) {
                        connectingScreen.classList.add('d-none');
                        standbyScreen.classList.add('d-none');
                        liveStreamFrame.classList.remove('d-none');
                        liveOverlay.classList.remove('d-none');
                        btnSnapshot.disabled = false;

                        liveStreamFrame.src = feed.last_frame;

                        streamStatusBadge.className = 'badge bg-danger text-uppercase px-2 py-1';
                        streamStatusBadge.innerHTML = '<i class="fa-solid fa-circle fa-xs me-1"></i> Live';
                        streamingUserLabel.innerText = 'Streaming: ' + currentUserId;

                        latencyDisplay.innerText = (feed.latency_ms ? feed.latency_ms : elapsed) + ' ms';
                        lastFrameTime.innerText = new Date().toLocaleTimeString();
                        consecutiveEmptyFrames = 0;
                    } else {
                        consecutiveEmptyFrames++;
                        const elapsedSecs = Math.round((consecutiveEmptyFrames * pollMs) / 1000);
                        if (connectingTimerBadge) {
                            connectingTimerBadge.innerText = `Waiting for desktop client agent (${elapsedSecs}s elapsed)...`;
                        }
                        if (consecutiveEmptyFrames > 20) {
                            streamFooterText.innerText = `Waiting for client (${currentUserId}) desktop service to stream initial frame...`;
                        }
                        if (consecutiveEmptyFrames > 50) {
                            if (connectingSubtext) {
                                connectingSubtext.innerHTML = `<span class="text-warning">⚠️ Still waiting for <strong>${currentUserId}</strong>. Ensure UNIView agent is running on that machine with Client Code: <strong>${currentClientCode.toUpperCase()}</strong></span>`;
                            }
                        }
                    }
                })
                .catch(err => {
                    console.error('Feed Poll Error:', err);
                });
        }, pollMs);
    }

    function startDurationTimer() {
        streamSeconds = 0;
        if (timerInterval) clearInterval(timerInterval);
        timerInterval = setInterval(() => {
            streamSeconds++;
            const mins = String(Math.floor(streamSeconds / 60)).padStart(2, '0');
            const secs = String(streamSeconds % 60).padStart(2, '0');
            streamDurationTimer.innerText = `${mins}:${secs}`;
            streamDurationTimer.className = 'badge bg-danger text-white';
        }, 1000);
    }

    function resetPlayerState() {
        isStreaming = false;
        if (streamInterval) clearInterval(streamInterval);
        if (timerInterval) clearInterval(timerInterval);

        btnStart.disabled = false;
        btnStop.disabled = true;
        btnSnapshot.disabled = true;
        userSelector.disabled = false;
        fpsSelector.disabled = false;
        qualitySelector.disabled = false;

        standbyScreen.classList.remove('d-none');
        connectingScreen.classList.add('d-none');
        liveStreamFrame.classList.add('d-none');
        liveOverlay.classList.add('d-none');

        streamStatusBadge.className = 'badge bg-secondary text-uppercase px-2 py-1';
        streamStatusBadge.innerHTML = '<i class="fa-solid fa-circle fa-xs me-1"></i> Standby';
        streamingUserLabel.innerText = 'No user connected';
        latencyDisplay.innerText = '-- ms';
        fpsDisplay.innerText = '-- FPS';
        lastFrameTime.innerText = '--:--:--';
        streamDurationTimer.innerText = '00:00';
        streamDurationTimer.className = 'badge bg-dark border border-secondary text-secondary';
        streamFooterText.innerText = 'Streaming is secured with automatic idle timeout if left unattended.';
    }

    // Take Snapshot Action
    btnSnapshot.addEventListener('click', function () {
        if (!liveStreamFrame.src) return;
        const link = document.createElement('a');
        link.href = liveStreamFrame.src;
        link.download = `snapshot_${currentUserId}_${Date.now()}.jpg`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });

    // Fullscreen Toggle
    btnFullscreen.addEventListener('click', function () {
        if (!document.fullscreenElement) {
            playerContainer.requestFullscreen().catch(err => {
                console.error('Error enabling fullscreen:', err);
            });
        } else {
            document.exitFullscreen();
        }
    });

    // Stop stream on page exit/navigate
    window.addEventListener('beforeunload', function () {
        if (isStreaming && currentUserId) {
            navigator.sendBeacon('/api/v1/pulse/livestream/stop', JSON.stringify({ asset_user_id: currentUserId }));
        }
    });
});
</script>

<style>
@keyframes pulseGlow {
    0% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.6; transform: scale(1.05); }
    100% { opacity: 1; transform: scale(1); }
}
.animate-pulse {
    animation: pulseGlow 1.8s infinite;
}
</style>
@endpush
@endsection