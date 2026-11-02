<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>UNIView Screen - {{ $employeeName }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            background-color: #0b0f19;
            color: #f3f4f6;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            display: flex;
            flex-direction: column;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            background: rgba(17, 24, 39, 0.9);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            z-index: 10;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
            overflow: hidden;
        }
        .live-dot {
            width: 9px;
            height: 9px;
            background-color: #ef4444;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 8px #ef4444;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(0.95); opacity: 0.8; }
            50% { transform: scale(1.15); opacity: 1; }
            100% { transform: scale(0.95); opacity: 0.8; }
        }
        .user-name {
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .endpoint-sub {
            font-size: 10px;
            color: #9ca3af;
        }
        .badge {
            font-size: 10px;
            padding: 3px 8px;
            border-radius: 999px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-live {
            background-color: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.4);
        }
        .player-viewport {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background-color: #000;
            overflow: hidden;
        }
        #screenImage {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: none;
        }
        .status-card {
            text-align: center;
            padding: 24px;
            max-width: 80%;
        }
        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid rgba(255, 255, 255, 0.1);
            border-top-color: #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 16px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .status-title {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .status-sub {
            font-size: 12px;
            color: #9ca3af;
            line-height: 1.4;
        }
        .footer-bar {
            padding: 6px 14px;
            background: rgba(17, 24, 39, 0.9);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            color: #6b7280;
        }
        .btn-refresh {
            background: #1f2937;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #e5e7eb;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="user-info">
            <span class="live-dot" id="liveDot"></span>
            <div>
                <div class="user-name">{{ $employeeName }}</div>
                <div class="endpoint-sub">{{ $userId }}</div>
            </div>
        </div>
        <div>
            <span class="badge badge-live" id="streamBadge">CONNECTING</span>
        </div>
    </div>

    <div class="player-viewport">
        <!-- Connecting Spinner -->
        <div id="loaderCard" class="status-card">
            <div class="spinner"></div>
            <div class="status-title">Requesting Screen Stream</div>
            <div class="status-sub">Connecting to {{ $employeeName }}'s desktop...</div>
        </div>

        <!-- Live Image Feed -->
        <img id="screenImage" alt="Live Desktop Screen">
    </div>

    <div class="footer-bar">
        <span id="latencyText">Latency: -- ms</span>
        <button class="btn-refresh" onclick="restartStream()">Reconnect</button>
    </div>

    <script>
        const userId = @json($userId);
        const clientCode = @json($clientCode);
        const img = document.getElementById('screenImage');
        const loader = document.getElementById('loaderCard');
        const streamBadge = document.getElementById('streamBadge');
        const latencyText = document.getElementById('latencyText');

        let intervalId = null;
        let isFetching = false;

        async function fetchFrame() {
            if (isFetching) return;
            isFetching = true;
            const startTime = Date.now();

            try {
                const res = await fetch(`/api/v1/pulse/livestream/feed/${encodeURIComponent(userId)}?client_code=${encodeURIComponent(clientCode)}&t=${Date.now()}`);
                const data = await res.json();

                if (data.success && data.last_frame) {
                    img.src = data.last_frame;
                    img.style.display = 'block';
                    loader.style.display = 'none';
                    streamBadge.innerText = 'LIVE';
                    streamBadge.style.color = '#34d399';
                    streamBadge.style.backgroundColor = 'rgba(52, 211, 153, 0.15)';
                    streamBadge.style.borderColor = 'rgba(52, 211, 153, 0.3)';

                    const latency = Date.now() - startTime;
                    latencyText.innerText = `Latency: ${latency} ms (${data.fps || 5} FPS)`;
                } else if (data.status === 'inactive' || data.status === 'stopped') {
                    streamBadge.innerText = 'WAITING';
                }
            } catch (err) {
                console.error("Frame poll error:", err);
            } finally {
                isFetching = false;
            }
        }

        async function startSession() {
            try {
                await fetch('/api/v1/pulse/livestream/start', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Client-Code': clientCode
                    },
                    body: JSON.stringify({
                        asset_user_id: userId,
                        fps: 5,
                        quality: 70
                    })
                });
            } catch (e) {}
        }

        function restartStream() {
            if (intervalId) clearInterval(intervalId);
            loader.style.display = 'block';
            img.style.display = 'none';
            streamBadge.innerText = 'CONNECTING';
            startSession().then(() => {
                intervalId = setInterval(fetchFrame, 350);
            });
        }

        // Auto-start on load
        restartStream();

        // Cleanup on page hide/close
        window.addEventListener('beforeunload', () => {
            if (intervalId) clearInterval(intervalId);
        });
    </script>
</body>
</html>
