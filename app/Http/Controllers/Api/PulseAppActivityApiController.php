<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssetMaster;
use App\Models\PulseAppActivity;
use App\Models\PulseUserMapping;
use App\Models\User;
use App\Services\PulseLivestreamTenantService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PulseAppActivityApiController extends Controller
{
    /**
     * Store incoming application and software activity telemetry.
     */
    public function store(Request $request): JsonResponse
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);
        $validator = Validator::make($request->all(), [
            'app_name'         => ['required', 'string', 'max:150'],
            'asset_id'         => ['nullable'],
            'user_id'          => ['nullable'],
            'asset_user_id'    => ['nullable', 'string', 'max:255'],
            'logged_in_user'   => ['nullable', 'string', 'max:255'],
            'device_name'      => ['nullable', 'string', 'max:255'],
            'process_name'     => ['nullable', 'string', 'max:100'],
            'window_title'     => ['nullable', 'string', 'max:500'],
            'duration_seconds' => ['nullable', 'integer', 'min:0'],
            'captured_at'      => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            // 1. Resolve User ID
            $userId = $request->input('user_id') ?? auth('sanctum')->id();
            if (!$userId && $request->filled('logged_in_user')) {
                $matchedUser = User::where('email', $request->logged_in_user)
                    ->orWhere('name', $request->logged_in_user)
                    ->first();
                if ($matchedUser) {
                    $userId = $matchedUser->id;
                }
            }
            if (!$userId) {
                $userId = User::value('id') ?? 1;
            }

            // 2. Resolve Asset ID
            $assetId = $request->input('asset_id');
            if (!$assetId && $request->filled('device_name')) {
                $matchedAsset = AssetMaster::where('asset_code', $request->device_name)
                    ->orWhere('asset_name', $request->device_name)
                    ->first();
                if ($matchedAsset) {
                    $assetId = $matchedAsset->id;
                }
            }
            if (!$assetId) {
                $assetId = AssetMaster::value('id') ?? 1;
            }

            // 3. Resolve Asset User Name (e.g. shikhar_shikh)
            $assetUserId = 'user_' . $userId;
            $userInput = $request->input('asset_user_id') ?? $request->input('logged_in_user');
            if (!empty($userInput)) {
                $cleaned = Str::slug($userInput, '_');
                if (!empty($cleaned)) {
                    $assetUserId = $cleaned;
                }
            }

            // Map asset_user_id to registered User in pulse_user_mappings
            $mappedUserId = PulseUserMapping::resolveOrRegister($assetUserId, $request->input('hostname') ?? $request->input('machine_name'));
            if ($mappedUserId) {
                $userId = $mappedUserId;
            }

            // 4. Capture Time
            $capturedAt = $request->filled('captured_at')
                ? Carbon::parse($request->captured_at)->setTimezone(config('app.timezone', 'Asia/Kolkata'))
                : now();

            // 5. Store Event
            $activity = PulseAppActivity::create([
                'asset_id'         => $assetId,
                'user_id'          => $userId,
                'asset_user_id'    => $assetUserId,
                'app_name'         => $request->input('app_name'),
                'process_name'     => $request->input('process_name'),
                'window_title'     => $request->input('window_title'),
                'duration_seconds' => (int)$request->input('duration_seconds', 0),
                'captured_at'      => $capturedAt,
                'created_on'       => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Application activity logged successfully.',
                'data'    => $activity,
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save application activity log.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Retrieve application activity with KPI summary cards and clubbed applications data.
     *
     * GET /api/v1/pulse-app-activity
     * Optional Query Filters:
     * - user_id: ID from AttenZ users table
     * - asset_user_id (or user): Windows username
     * - app (or app_name): Filter by application name
     * - from_date: Start date (YYYY-MM-DD)
     * - to_date: End date (YYYY-MM-DD)
     * - view: 'clubbed' (default) or 'sessions' (raw chronological logs)
     */
    public function index(Request $request): JsonResponse
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);
        try {
            // Helper function to format seconds into "9h 17m 56s"
            $formatDuration = function ($seconds) {
                $seconds = (int)$seconds;
                if ($seconds <= 0) return '0s';
                $h = floor($seconds / 3600);
                $m = floor(($seconds % 3600) / 60);
                $s = $seconds % 60;
                $out = [];
                if ($h > 0) $out[] = "{$h}h";
                if ($m > 0) $out[] = "{$m}m";
                if ($s > 0 || empty($out)) $out[] = "{$s}s";
                return implode(' ', $out);
            };

            // 1. Resolve user filter (handles user_id from AttenZ users table or asset_user_id)
            $userIdFilter = $request->input('user_id');
            $assetUserFilter = $request->input('asset_user_id') ?? $request->input('user');

            if ($userIdFilter && !$assetUserFilter) {
                $mappedUser = PulseUserMapping::where('user_id', (int)$userIdFilter)->value('asset_user_id');
                if ($mappedUser) {
                    $assetUserFilter = $mappedUser;
                }
            }

            $appNameFilter = $request->input('app') ?? $request->input('app_name');
            $fromDate = $request->input('from_date');
            $toDate = $request->input('to_date');

            // 2. Base Query
            $baseQuery = PulseAppActivity::query()
                ->when($assetUserFilter, fn($q) => $q->where('asset_user_id', $assetUserFilter))
                ->when(!$assetUserFilter && $userIdFilter, fn($q) => $q->where('user_id', (int)$userIdFilter))
                ->when($appNameFilter, fn($q) => $q->where('app_name', 'like', '%' . $appNameFilter . '%'))
                ->when($request->filled('process_name'), fn($q) => $q->where('process_name', $request->process_name))
                ->when($fromDate, fn($q) => $q->whereDate('captured_at', '>=', $fromDate))
                ->when($toDate, fn($q) => $q->whereDate('captured_at', '<=', $toDate));

            // 3. Compute Clubbed Applications Aggregation
            $clubbedRaw = (clone $baseQuery)
                ->selectRaw('
                    app_name,
                    MAX(process_name) as process_name,
                    SUM(duration_seconds) as total_duration,
                    COUNT(*) as total_sessions,
                    COUNT(DISTINCT asset_user_id) as active_users,
                    MAX(captured_at) as last_active
                ')
                ->groupBy('app_name')
                ->orderByDesc('total_duration')
                ->get();

            // 4. Calculate KPI Card Summary Metrics
            $totalMonitoredSeconds = $clubbedRaw->sum('total_duration') ?: 0;
            $idleSecondsTotal = $clubbedRaw->filter(fn($a) => stripos($a->app_name, 'idle') !== false)->sum('total_duration');
            $activeWorkSeconds = max(0, $totalMonitoredSeconds - $idleSecondsTotal);
            $activeRatio = $totalMonitoredSeconds > 0 ? round(($activeWorkSeconds / $totalMonitoredSeconds) * 100, 1) : 100.0;
            $uniqueAppsCount = $clubbedRaw->count();

            $summaryCards = [
                'total_monitored_time' => [
                    'seconds'   => $totalMonitoredSeconds,
                    'formatted' => $formatDuration($totalMonitoredSeconds),
                    'label'     => 'Across all software & idle time',
                ],
                'active_work_time'     => [
                    'seconds'    => $activeWorkSeconds,
                    'formatted'  => $formatDuration($activeWorkSeconds),
                    'percentage' => $activeRatio,
                    'badge'      => "{$activeRatio}% Active",
                ],
                'idle_away_time'       => [
                    'seconds'    => $idleSecondsTotal,
                    'formatted'  => $formatDuration($idleSecondsTotal),
                    'percentage' => $totalMonitoredSeconds > 0 ? round(($idleSecondsTotal / $totalMonitoredSeconds) * 100, 1) : 0,
                    'label'      => 'Inactive > 5 mins',
                ],
                'software_tracked'     => [
                    'count'      => $uniqueAppsCount,
                    'formatted'  => "{$uniqueAppsCount} Apps",
                    'label'      => 'Unique applications used',
                ],
            ];

            // 5. Build Clubbed Applications List with percentages and formatted times
            $clubbedApps = $clubbedRaw->map(function ($app, $idx) use ($totalMonitoredSeconds, $formatDuration) {
                $durationSec = (int)$app->total_duration;
                $percent = $totalMonitoredSeconds > 0 ? round(($durationSec / $totalMonitoredSeconds) * 100, 1) : 0.0;
                $isIdle = stripos($app->app_name, 'idle') !== false;
                $lastActiveCarbon = $app->last_active ? Carbon::parse($app->last_active) : null;

                return [
                    'rank'               => $idx + 1,
                    'app_name'           => $app->app_name,
                    'process_executable' => $app->process_name ?: '--',
                    'clubbed_seconds'    => $durationSec,
                    'clubbed_time_spent' => $formatDuration($durationSec),
                    'percentage'         => $percent,
                    'is_idle'            => $isIdle,
                    'total_sessions'     => (int)$app->total_sessions,
                    'active_users'       => (int)$app->active_users,
                    'last_active'        => $lastActiveCarbon ? $lastActiveCarbon->format('Y-m-d H:i:s') : null,
                    'last_active_human'  => $lastActiveCarbon ? $lastActiveCarbon->diffForHumans() : null,
                ];
            });

            // If user explicitly asks for raw sessions breakdown:
            $viewMode = $request->input('view', 'clubbed');
            if ($viewMode === 'sessions') {
                $sessions = (clone $baseQuery)
                    ->with(['user:id,name,email', 'userMapping.user:id,name,email'])
                    ->orderByDesc('captured_at')
                    ->paginate((int)$request->input('per_page', 25));

                return response()->json([
                    'success'       => true,
                    'view'          => 'sessions',
                    'summary_cards' => $summaryCards,
                    'data'          => $sessions,
                ], 200);
            }

            return response()->json([
                'success'       => true,
                'view'          => 'clubbed',
                'summary_cards' => $summaryCards,
                'total_apps'    => $uniqueAppsCount,
                'data'          => $clubbedApps,
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve application activity logs.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
