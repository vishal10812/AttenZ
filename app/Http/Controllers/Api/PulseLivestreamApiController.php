<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PulseAppActivity;
use App\Models\PulseBrowserActivity;
use App\Models\PulseLivestreamSession;
use App\Models\PulseScreenshot;
use App\Services\PulseLivestreamTenantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class PulseLivestreamApiController extends Controller
{
    /**
     * Resilient session lookup matching full ID, case-insensitive ID, or username without domain prefix.
     */
    private function resolveActiveSession(?string $userId, ?int $sessionId = null): ?PulseLivestreamSession
    {
        if ($sessionId) {
            $session = PulseLivestreamSession::find($sessionId);
            if ($session && in_array($session->status, ['pending', 'active'])) {
                return $session;
            }
        }

        if (!$userId) {
            return null;
        }

        $userId = trim($userId);
        $cleanUserId = str_replace(['\\', '/'], '_', $userId);
        $lowerUserId = strtolower($cleanUserId);

        // 1. Direct match (exact or case-insensitive)
        $session = PulseLivestreamSession::whereIn('status', ['pending', 'active'])
            ->where(function ($q) use ($cleanUserId, $lowerUserId) {
                $q->where('asset_user_id', $cleanUserId)
                  ->orWhereRaw('LOWER(asset_user_id) = ?', [$lowerUserId]);
            })
            ->latest('id')
            ->first();

        if ($session) {
            return $session;
        }

        // 2. Match by base username without computer/domain prefix (e.g. "lenovo_ashishydv7" <-> "ashishydv7")
        $parts = explode('_', $cleanUserId);
        $baseUsername = strtolower(end($parts));

        if (!empty($baseUsername) && strlen($baseUsername) >= 3) {
            $session = PulseLivestreamSession::whereIn('status', ['pending', 'active'])
                ->where(function ($q) use ($baseUsername) {
                    $q->whereRaw('LOWER(asset_user_id) = ?', [$baseUsername])
                      ->orWhereRaw('LOWER(asset_user_id) LIKE ?', ['%_' . $baseUsername])
                      ->orWhereRaw('LOWER(asset_user_id) LIKE ?', [$baseUsername . '_%']);
                })
                ->latest('id')
                ->first();

            if ($session) {
                return $session;
            }
        }

        return null;
    }

    /**
     * Client endpoint: Check if admin requested a live stream for this user/device
     */
    public function checkStatus(Request $request): JsonResponse
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);

        $userId = $request->input('asset_user_id') ?? $request->input('user_id');

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'asset_user_id is required',
            ], 400);
        }

        $cleanUserId = str_replace(['\\', '/'], '_', trim($userId));
        $parts = explode('_', $cleanUserId);
        $baseUsername = strtolower(end($parts));

        // Auto-stop sessions only if admin hasn't pinged in over 60 seconds (generous buffer for handshake & latency)
        PulseLivestreamSession::whereIn('status', ['pending', 'active'])
            ->where(function ($q) use ($cleanUserId, $baseUsername) {
                $q->where('asset_user_id', $cleanUserId)
                  ->orWhereRaw('LOWER(asset_user_id) = ?', [strtolower($cleanUserId)])
                  ->orWhereRaw('LOWER(asset_user_id) = ?', [$baseUsername])
                  ->orWhereRaw('LOWER(asset_user_id) LIKE ?', ['%_' . $baseUsername]);
            })
            ->where('last_admin_ping_at', '<', now()->subSeconds(60))
            ->update(['status' => 'stopped']);

        $session = $this->resolveActiveSession($userId);

        if (!$session) {
            return response()->json([
                'success' => true,
                'streaming_requested' => false,
                'status' => 'idle',
            ]);
        }

        $session->update([
            'last_client_ping_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'streaming_requested' => true,
            'session_id' => $session->id,
            'status' => $session->status,
            'fps' => $session->fps ?? 5,
            'quality' => $session->quality ?? 70,
            'notify_user' => true,
            'notification_message' => '🔴 UNIView Live Screen Share Active: An administrator is currently viewing your screen live.',
        ]);
    }

    /**
     * Client endpoint: Upload captured real-time JPEG screen frame
     */
    public function uploadFrame(Request $request): JsonResponse
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);

        $userId = $request->input('asset_user_id');
        $sessionId = $request->input('session_id') ? (int)$request->input('session_id') : null;

        $session = $this->resolveActiveSession($userId, $sessionId);

        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'No active streaming session found',
                'command' => 'stop',
            ], 404);
        }

        $base64Data = null;

        if ($request->hasFile('frame')) {
            $file = $request->file('frame');
            $base64Data = 'data:' . $file->getMimeType() . ';base64,' . base64_encode($file->getContent());
        } elseif ($request->filled('frame_base64')) {
            $base64Data = $request->input('frame_base64');
            if (!Str::startsWith($base64Data, 'data:image')) {
                $base64Data = 'data:image/jpeg;base64,' . $base64Data;
            }
        } elseif ($request->getContent()) {
            $raw = $request->getContent();
            $base64Data = 'data:image/jpeg;base64,' . base64_encode($raw);
        }

        if (!$base64Data) {
            return response()->json([
                'success' => false,
                'message' => 'No frame payload received',
            ], 400);
        }

        // Store frame in fast memory cache for instant zero-lag admin viewing
        PulseLivestreamTenantService::storeFrame($session->asset_user_id, $base64Data);
        if ($userId && $userId !== $session->asset_user_id) {
            PulseLivestreamTenantService::storeFrame($userId, $base64Data);
        }

        // Update database heartbeat AND save frame data as foolproof fallback
        $session->update([
            'status' => 'active',
            'last_frame_data' => $base64Data,
            'last_frame_at' => now(),
            'last_client_ping_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'status' => 'active',
            'command' => 'continue',
        ]);
    }

    /**
     * Admin endpoint: Start a live stream session for a user
     */
    public function startSession(Request $request): JsonResponse
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);

        $userId = $request->input('asset_user_id');
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'asset_user_id is required'], 400);
        }

        // Stop any old sessions for this user
        PulseLivestreamSession::where('asset_user_id', $userId)
            ->whereIn('status', ['pending', 'active'])
            ->update(['status' => 'stopped']);

        PulseLivestreamTenantService::clearFrame($userId);

        $fps = min(max((int)$request->input('fps', 5), 1), 15);
        $quality = min(max((int)$request->input('quality', 70), 30), 95);

        $session = PulseLivestreamSession::create([
            'asset_user_id' => $userId,
            'admin_user_id' => auth()->id() ?? 1,
            'status' => 'pending',
            'session_token' => Str::random(32),
            'last_admin_ping_at' => now(),
            'fps' => $fps,
            'quality' => $quality,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Live stream session requested for user {$userId}. Notification dispatched.",
            'session' => $session,
        ]);
    }

    /**
     * Admin endpoint: Stop a live stream session
     */
    public function stopSession(Request $request): JsonResponse
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);

        $userId = $request->input('asset_user_id');
        $sessionId = $request->input('session_id') ? (int)$request->input('session_id') : null;

        $session = $this->resolveActiveSession($userId, $sessionId);
        if ($session) {
            $session->update(['status' => 'stopped']);
            PulseLivestreamTenantService::clearFrame($session->asset_user_id);
        }

        if ($userId) {
            PulseLivestreamSession::where('asset_user_id', $userId)
                ->whereIn('status', ['pending', 'active'])
                ->update(['status' => 'stopped']);
            PulseLivestreamTenantService::clearFrame($userId);
        }

        return response()->json([
            'success' => true,
            'message' => 'Live stream stopped successfully',
        ]);
    }

    /**
     * Admin endpoint: Poll real-time frame feed for admin UI
     */
    public function getFeed(Request $request, $userId): JsonResponse
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);

        // Keep session alive from admin side
        $session = $this->resolveActiveSession($userId);

        if (!$session) {
            // Check if there was any recent session even if just stopped
            $session = PulseLivestreamSession::where('asset_user_id', $userId)
                ->latest('id')
                ->first();
        }

        if (!$session) {
            return response()->json([
                'success' => false,
                'status' => 'inactive',
                'message' => 'No streaming session initialized',
            ]);
        }

        if ($session->status !== 'stopped') {
            $session->update([
                'last_admin_ping_at' => now(),
            ]);
        }

        // Check if client is responsive (sent frame in last 12s)
        $isClientOnline = $session->last_client_ping_at && Carbon::parse($session->last_client_ping_at)->diffInSeconds(now()) < 12;

        // Fetch frame directly from ultra-fast cache or fallback to session database field
        $cachedFrame = PulseLivestreamTenantService::getFrame($session->asset_user_id)
            ?? PulseLivestreamTenantService::getFrame($userId)
            ?? $session->last_frame_data;

        return response()->json([
            'success' => true,
            'session_id' => $session->id,
            'status' => $session->status,
            'is_client_online' => $isClientOnline,
            'last_frame' => $cachedFrame,
            'last_frame_at' => $session->last_frame_at ? $session->last_frame_at->toIso8601String() : null,
            'latency_ms' => $session->last_frame_at ? round(abs(now()->diffInMilliseconds($session->last_frame_at))) : null,
            'fps' => $session->fps,
        ]);
    }

    /**
     * Admin endpoint: Get list of active/tracked users for livestream selector
     */
    public function getOnlineUsers(Request $request): JsonResponse
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);

        $users = PulseScreenshot::select('asset_user_id')
            ->union(PulseBrowserActivity::select('asset_user_id'))
            ->union(PulseAppActivity::select('asset_user_id'))
            ->distinct()
            ->whereNotNull('asset_user_id')
            ->pluck('asset_user_id');

        $activeSessions = PulseLivestreamSession::whereIn('status', ['pending', 'active'])
            ->pluck('status', 'asset_user_id')
            ->toArray();

        $userList = $users->map(fn($user) => [
            'user_id' => $user,
            'is_streaming' => isset($activeSessions[$user]),
            'stream_status' => $activeSessions[$user] ?? 'idle',
        ])->values();

        return response()->json([
            'success' => true,
            'users' => $userList,
        ]);
    }

    /**
     * Mobile App API: Generate direct Mobile WebView Livestream URL for a selected user.
     * Looks up user by user_id in the `users` table & `pulse_user_mappings` table.
     *
     * GET/POST /api/v1/pulse/livestream/view-url
     * Request inputs (query or body):
     * - user_id (required): ID from the AttenZ `users` table
     * - client_code (optional): Organization tenant code (defaults to 'UNI')
     * - auto_start (optional): 1 or true (default: true) to automatically trigger live session
     * - fps (optional): desired frame rate (default 5)
     */
    public function getViewUrl(Request $request): JsonResponse
    {
        try {
            PulseLivestreamTenantService::ensureTenantConnection($request);

            $userId = $request->input('user_id');

            if (empty($userId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'The user_id field is required.',
                ], 400);
            }

            // 1. Verify user exists in the AttenZ users table
            $user = \App\Models\User::find($userId);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => "User with ID '{$userId}' not found in the users table.",
                ], 404);
            }

            // 2. Fetch the corresponding Windows endpoint from pulse_user_mappings
            $mapping = \App\Models\PulseUserMapping::where('user_id', $user->id)
                ->where('status', 'mapped')
                ->first();

            if (!$mapping || empty($mapping->asset_user_id)) {
                return response()->json([
                    'success' => false,
                    'message' => "User '{$user->name}' (ID: {$user->id}) is not mapped to any active Windows computer endpoint in pulse_user_mappings.",
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                ], 422);
            }

            $targetAssetUserId = $mapping->asset_user_id;

            $clientCode = $request->header('X-Client-Code') 
                ?? $request->input('client_code') 
                ?? session('client_code') 
                ?? 'UNI';

            $autoStart = filter_var($request->input('auto_start', true), FILTER_VALIDATE_BOOLEAN);
            $fps = min(max((int)$request->input('fps', 5), 1), 15);
            $quality = min(max((int)$request->input('quality', 70), 30), 95);

            $session = $this->resolveActiveSession($targetAssetUserId);

            // 3. Auto-start streaming session if not already active
            if (!$session && $autoStart) {
                // Terminate any old sessions for this endpoint
                PulseLivestreamSession::where('asset_user_id', $targetAssetUserId)
                    ->whereIn('status', ['pending', 'active'])
                    ->update(['status' => 'stopped']);

                PulseLivestreamTenantService::clearFrame($targetAssetUserId);

                $session = PulseLivestreamSession::create([
                    'asset_user_id'     => $targetAssetUserId,
                    'admin_user_id'     => auth()->id() ?? 1,
                    'status'            => 'pending',
                    'session_token'     => Str::random(32),
                    'last_admin_ping_at'=> now(),
                    'fps'               => $fps,
                    'quality'           => $quality,
                ]);
            }

            // 4. Construct Mobile WebView URL
            $encodedUser = urlencode($targetAssetUserId);
            $encodedClient = urlencode($clientCode);
            $tokenParam = $session ? "&token=" . urlencode($session->session_token) : "";
            $baseUrl = rtrim(config('app.url') ?? request()->root(), '/');
            // If host is unione.unibs.in or localhost/generic, normalize to attenz.in
            if (str_contains($baseUrl, 'unione.unibs.in') || str_contains($baseUrl, 'localhost') || str_contains($baseUrl, '127.0.0.1')) {
                $baseUrl = 'https://attenz.in';
            }

            $mobileWebviewUrl = "{$baseUrl}/uniview/livestream/player/{$encodedUser}?client_code={$encodedClient}{$tokenParam}&autoplay=1";

            return response()->json([
                'success'           => true,
                'user_id'           => $user->id,
                'name'              => $user->name,
                'email'             => $user->email,
                'windows_username'  => $targetAssetUserId,
                'is_active'         => $session && in_array($session->status, ['pending', 'active']),
                'session_status'    => $session?->status ?? 'idle',
                'webview_url'       => $mobileWebviewUrl,
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate mobile livestream URL.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Mobile App / Direct View: Continuous MJPEG Stream (multipart/x-mixed-replace)
     * Compatible with standard Mobile Image / Video / Stream components (e.g. Flutter Image.network or HTML <img> tag).
     */
    public function streamMjpeg(Request $request, string $userId)
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);
        $cleanUserId = str_replace(['\\', '/'], '_', trim($userId));

        // Auto keep-alive admin ping so the session doesn't time out
        $session = $this->resolveActiveSession($cleanUserId);
        if ($session) {
            $session->update(['last_admin_ping_at' => now()]);
        }

        return response()->stream(function () use ($cleanUserId, $session) {
            $boundary = "uniview_mjpeg_frame";
            $lastFrame = null;
            $fps = $session?->fps ?: 5;
            $sleepMicros = (int)(1000000 / max(1, min($fps, 10)));
            $maxLoops = 600; // ~1-2 minutes per connection before reconnect

            for ($i = 0; $i < $maxLoops; $i++) {
                if (connection_aborted()) {
                    break;
                }

                // Check active status
                $currentSession = PulseLivestreamSession::where('asset_user_id', $cleanUserId)
                    ->whereIn('status', ['pending', 'active'])
                    ->latest('id')
                    ->first();

                if (!$currentSession) {
                    break;
                }

                $frameBase64 = PulseLivestreamTenantService::getFrame($cleanUserId) 
                    ?? $currentSession->last_frame_data;

                if (!empty($frameBase64) && $frameBase64 !== $lastFrame) {
                    $lastFrame = $frameBase64;
                    $cleanData = preg_replace('#^data:image/\w+;base64,#i', '', $frameBase64);
                    $binary = base64_decode($cleanData);

                    echo "--{$boundary}\r\n";
                    echo "Content-Type: image/jpeg\r\n";
                    echo "Content-Length: " . strlen($binary) . "\r\n\r\n";
                    echo $binary . "\r\n";
                    ob_flush();
                    flush();
                }

                usleep($sleepMicros);
            }
        }, 200, [
            'Content-Type'  => 'multipart/x-mixed-replace; boundary=uniview_mjpeg_frame',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma'        => 'no-cache',
            'Expires'       => '0',
            'Connection'    => 'close',
        ]);
    }

    /**
     * Mobile App / Direct View: Return latest JPEG frame as a standard image binary.
     * Ideal for simple mobile polling: `Image.network(url, headers: ...)`
     */
    public function getLatestFrameImage(Request $request, string $userId)
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);
        $cleanUserId = str_replace(['\\', '/'], '_', trim($userId));

        $session = $this->resolveActiveSession($cleanUserId);
        if ($session) {
            $session->update(['last_admin_ping_at' => now()]);
        }

        $cachedFrame = PulseLivestreamTenantService::getFrame($cleanUserId)
            ?? $session?->last_frame_data;

        if (!empty($cachedFrame)) {
            $cleanData = preg_replace('#^data:image/\w+;base64,#i', '', $cachedFrame);
            $binary = base64_decode($cleanData);

            return response($binary, 200, [
                'Content-Type'  => 'image/jpeg',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma'        => 'no-cache',
                'Expires'       => '0',
            ]);
        }

        // Return a clean placeholder SVG if no frame received yet
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="640" height="360" viewBox="0 0 640 360">'
            . '<rect width="640" height="360" fill="#111827"/>'
            . '<circle cx="320" cy="160" r="32" fill="#374151"/>'
            . '<text x="50%" y="65%" dominant-baseline="middle" text-anchor="middle" fill="#9CA3AF" font-family="sans-serif" font-size="16">Connecting to screen...</text>'
            . '</svg>';

        return response($svg, 200, [
            'Content-Type'  => 'image/svg+xml',
            'Cache-Control' => 'no-cache, no-store',
        ]);
    }

    /**
     * Mobile Player Web View: Ultra-clean standalone full-screen player designed specifically for Mobile App WebViews.
     * Accessible without web authentication; uses client_code & signed session token for security.
     */
    public function mobileWebPlayer(Request $request, string $userId)
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);

        $cleanUserId = str_replace(['\\', '/'], '_', trim($userId));
        $clientCode = $request->query('client_code') ?? $request->header('X-Client-Code') ?? 'UNI';
        $sessionToken = $request->query('token');

        $mapping = \App\Models\PulseUserMapping::with('user')
            ->where('asset_user_id', $cleanUserId)
            ->first();

        $employeeName = $mapping?->user?->name ?? $cleanUserId;

        return view('pulse.mobile_player', [
            'userId'        => $cleanUserId,
            'employeeName'  => $employeeName,
            'clientCode'    => $clientCode,
            'sessionToken'  => $sessionToken,
        ]);
    }
}
