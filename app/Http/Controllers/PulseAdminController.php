<?php

namespace App\Http\Controllers;

use App\Models\PulseAppActivity;
use App\Models\PulseBrowserActivity;
use App\Models\PulseLivestreamSession;
use App\Models\PulseScreenshot;
use App\Models\PulseUserMapping;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PulseAdminController extends Controller
{
    /**
     * Helper to load all user mappings keyed by asset_user_id with user relations.
     */
    protected function getUserMappingsMap()
    {
        return PulseUserMapping::with('user.team', 'user.designation')
            ->get()
            ->keyBy('asset_user_id');
    }

    /**
     * Unified UNIView Admin Dashboard Overview
     */
    public function overview(Request $request)
    {
        $today = Carbon::today();

        // Auto-sync discovered endpoints
        PulseUserMapping::syncFromTelemetryLogs();

        $screenshotQuery = PulseScreenshot::query()
            ->when($request->filled('user'), fn($q) => $q->where('asset_user_id', $request->user))
            ->when($request->filled('from_date'), fn($q) => $q->whereDate('created_on', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn($q) => $q->whereDate('created_on', '<=', $request->to_date));

        $browserQuery = PulseBrowserActivity::query()
            ->when($request->filled('user'), fn($q) => $q->where('asset_user_id', $request->user))
            ->when($request->filled('from_date'), fn($q) => $q->whereDate('captured_at', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn($q) => $q->whereDate('captured_at', '<=', $request->to_date));

        $appQuery = PulseAppActivity::query()
            ->when($request->filled('user'), fn($q) => $q->where('asset_user_id', $request->user))
            ->when($request->filled('from_date'), fn($q) => $q->whereDate('captured_at', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn($q) => $q->whereDate('captured_at', '<=', $request->to_date));

        // 1. High-level Statistics
        $totalScreenshots = (clone $screenshotQuery)->count();
        $todayScreenshots = PulseScreenshot::whereDate('created_on', $today)->count();

        $totalBrowserLogs = (clone $browserQuery)->count();
        $todayBrowserLogs = PulseBrowserActivity::whereDate('captured_at', $today)->count();

        $totalAppLogs = (clone $appQuery)->count();
        $todayAppLogs = PulseAppActivity::whereDate('captured_at', $today)->count();

        $trackedUsers = PulseScreenshot::select('asset_user_id')
            ->union(PulseBrowserActivity::select('asset_user_id'))
            ->union(PulseAppActivity::select('asset_user_id'))
            ->distinct()
            ->whereNotNull('asset_user_id')
            ->pluck('asset_user_id');

        // 2. Top Applications Used
        $topApps = (clone $appQuery)->selectRaw('app_name, COUNT(*) as count, SUM(duration_seconds) as total_seconds')
            ->groupBy('app_name')
            ->orderByDesc('count')
            ->take(5)
            ->get();

        // 3. Top Searched Queries
        $topSearches = (clone $browserQuery)->selectRaw('search_query, search_engine, COUNT(*) as count')
            ->whereNotNull('search_query')
            ->where('search_query', '!=', '')
            ->groupBy('search_query', 'search_engine')
            ->orderByDesc('count')
            ->take(5)
            ->get();

        // 4. Recent Screenshots with Relations
        $recentScreenshots = (clone $screenshotQuery)
            ->with(['user', 'userMapping.user.team'])
            ->orderByDesc('created_on')
            ->take(8)
            ->get();

        // 5. Recent App Activities with Relations
        $recentAppActivities = (clone $appQuery)
            ->with(['user', 'userMapping.user.team'])
            ->orderByDesc('captured_at')
            ->take(10)
            ->get();

        // 6. Recent Browser Searches with Relations
        $recentBrowserSearches = (clone $browserQuery)
            ->with(['user', 'userMapping.user.team'])
            ->orderByDesc('captured_at')
            ->take(10)
            ->get();

        // 7. User Mapping Dictionary & Counters
        $userMappings = $this->getUserMappingsMap();
        $mappedCount = PulseUserMapping::where('status', 'mapped')->whereNotNull('user_id')->count();
        $unmappedCount = PulseUserMapping::where('status', 'unmapped')->orWhereNull('user_id')->count();

        return view('pulse.overview', compact(
            'totalScreenshots',
            'todayScreenshots',
            'totalBrowserLogs',
            'todayBrowserLogs',
            'totalAppLogs',
            'todayAppLogs',
            'trackedUsers',
            'topApps',
            'topSearches',
            'recentScreenshots',
            'recentAppActivities',
            'recentBrowserSearches',
            'userMappings',
            'mappedCount',
            'unmappedCount'
        ));
    }

    /**
     * Screenshots Review Gallery
     */
    public function screenshots(Request $request)
    {
        $screenshots = PulseScreenshot::query()
            ->with(['user', 'userMapping.user.team'])
            ->when($request->filled('user'), fn($q) => $q->where('asset_user_id', $request->user))
            ->when($request->filled('from_date'), fn($q) => $q->whereDate('created_on', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn($q) => $q->whereDate('created_on', '<=', $request->to_date))
            ->orderByDesc('created_on')
            ->paginate(24)
            ->withQueryString();

        $users = PulseScreenshot::select('asset_user_id')
            ->distinct()
            ->whereNotNull('asset_user_id')
            ->pluck('asset_user_id');

        $userMappings = $this->getUserMappingsMap();

        return view('pulse.screenshots', compact('screenshots', 'users', 'userMappings'));
    }

    /**
     * Safely serve screenshot image file using Laravel response
     */
    public function viewScreenshot($id)
    {
        $screenshot = PulseScreenshot::findOrFail($id);

        // 1. Check Public Storage Disk (storage/app/public/...)
        if (Storage::disk('public')->exists($screenshot->file_path)) {
            return response()->file(Storage::disk('public')->path($screenshot->file_path));
        }

        // 2. Check Local Storage Disk (storage/app/...)
        if (Storage::disk('local')->exists($screenshot->file_path)) {
            return response()->file(Storage::disk('local')->path($screenshot->file_path));
        }

        // 3. Check fallback storage paths
        $fallbackPaths = [
            storage_path('app/public/' . $screenshot->file_path),
            storage_path('app/' . $screenshot->file_path),
        ];

        foreach ($fallbackPaths as $path) {
            if (File::exists($path)) {
                return response()->file($path);
            }
        }

        // Return inline SVG placeholder response if file not on disk
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="350" viewBox="0 0 600 350">'
            . '<rect width="600" height="350" fill="#212529"/>'
            . '<text x="50%" y="45%" dominant-baseline="middle" text-anchor="middle" fill="#dc3545" font-family="sans-serif" font-size="20" font-weight="bold">Screenshot File Not Found</text>'
            . '<text x="50%" y="58%" dominant-baseline="middle" text-anchor="middle" fill="#6c757d" font-family="sans-serif" font-size="14">' . htmlspecialchars($screenshot->file_name ?? 'image.jpg') . '</text>'
            . '</svg>';

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    /**
     * Browser & Search Activity Logs Review
     */
    public function browserActivity(Request $request)
    {
        $activities = PulseBrowserActivity::query()
            ->with(['user', 'userMapping.user.team'])
            ->when($request->filled('user'), fn($q) => $q->where('asset_user_id', $request->user))
            ->when($request->filled('browser'), fn($q) => $q->where('browser_name', $request->browser))
            ->when($request->filled('search'), function ($q) use ($request) {
                $searchTerm = '%' . $request->search . '%';
                $q->where(function ($sub) use ($searchTerm) {
                    $sub->where('search_query', 'like', $searchTerm)
                        ->orWhere('tab_title', 'like', $searchTerm)
                        ->orWhere('url', 'like', $searchTerm);
                });
            })
            ->when($request->filled('from_date'), fn($q) => $q->whereDate('captured_at', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn($q) => $q->whereDate('captured_at', '<=', $request->to_date))
            ->orderByDesc('captured_at')
            ->paginate(30)
            ->withQueryString();

        $users = PulseBrowserActivity::select('asset_user_id')
            ->distinct()
            ->whereNotNull('asset_user_id')
            ->pluck('asset_user_id');

        $browsers = PulseBrowserActivity::select('browser_name')
            ->distinct()
            ->whereNotNull('browser_name')
            ->pluck('browser_name');

        $userMappings = $this->getUserMappingsMap();

        return view('pulse.browser_activity', compact('activities', 'users', 'browsers', 'userMappings'));
    }

    /**
     * Application & Software Activity Logs Review
     */
    public function appActivity(Request $request)
    {
        $baseQuery = PulseAppActivity::query()
            ->when($request->filled('user'), fn($q) => $q->where('asset_user_id', $request->user))
            ->when($request->filled('app'), fn($q) => $q->where('app_name', 'like', '%' . $request->app . '%'))
            ->when($request->filled('from_date'), fn($q) => $q->whereDate('captured_at', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn($q) => $q->whereDate('captured_at', '<=', $request->to_date));

        // 1. Clubbed Applications (Grouped together by app_name)
        $clubbedApps = (clone $baseQuery)
            ->selectRaw('
                app_name,
                MAX(process_name) as process_name,
                SUM(duration_seconds) as total_duration,
                COUNT(*) as session_count,
                COUNT(DISTINCT asset_user_id) as user_count,
                MAX(captured_at) as last_captured_at
            ')
            ->groupBy('app_name')
            ->orderByDesc('total_duration')
            ->get();

        // 2. High-level aggregates
        $totalSecondsAll = $clubbedApps->sum('total_duration') ?: 0;
        $idleSecondsTotal = $clubbedApps->filter(fn($a) => stripos($a->app_name, 'idle') !== false)->sum('total_duration');
        $activeSecondsTotal = max(0, $totalSecondsAll - $idleSecondsTotal);
        $activeRatio = $totalSecondsAll > 0 ? round(($activeSecondsTotal / $totalSecondsAll) * 100, 1) : 100;

        // 3. Paginated raw session logs with user relationships
        $activities = (clone $baseQuery)
            ->with(['user', 'userMapping.user.team'])
            ->orderByDesc('captured_at')
            ->paginate(30)
            ->withQueryString();

        // 4. Dropdown options
        $users = PulseAppActivity::select('asset_user_id')
            ->distinct()
            ->whereNotNull('asset_user_id')
            ->pluck('asset_user_id');

        $apps = PulseAppActivity::select('app_name')
            ->distinct()
            ->whereNotNull('app_name')
            ->pluck('app_name');

        $userMappings = $this->getUserMappingsMap();

        return view('pulse.app_activity', compact(
            'clubbedApps',
            'activities',
            'users',
            'apps',
            'totalSecondsAll',
            'idleSecondsTotal',
            'activeSecondsTotal',
            'activeRatio',
            'userMappings'
        ));
    }

    /**
     * Detailed Overview for a specific application (Ajax / Modal Drilldown)
     */
    public function appDetails(Request $request)
    {
        $appName = $request->input('app');
        if (!$appName) {
            return response()->json(['success' => false, 'message' => 'Application name is required.'], 400);
        }

        $baseQuery = PulseAppActivity::where('app_name', $appName)
            ->when($request->filled('user'), fn($q) => $q->where('asset_user_id', $request->user))
            ->when($request->filled('from_date'), fn($q) => $q->whereDate('captured_at', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn($q) => $q->whereDate('captured_at', '<=', $request->to_date));

        $totalDuration = (clone $baseQuery)->sum('duration_seconds') ?: 0;
        $sessionCount = (clone $baseQuery)->count();
        $rawUsers = (clone $baseQuery)->distinct()->pluck('asset_user_id');
        $processName = (clone $baseQuery)->whereNotNull('process_name')->value('process_name') ?? $appName;
        $firstSeen = (clone $baseQuery)->min('captured_at');
        $lastSeen = (clone $baseQuery)->max('captured_at');

        $userMappings = $this->getUserMappingsMap();

        // Detailed user list with mapped employee info
        $detailedUsers = $rawUsers->map(function ($endpointUser) use ($userMappings) {
            $mapped = $userMappings[$endpointUser] ?? null;
            return [
                'endpoint_user' => $endpointUser,
                'employee_name' => $mapped?->user?->name ?? null,
                'employee_email'=> $mapped?->user?->email ?? null,
                'is_mapped'     => $mapped && $mapped->user_id,
            ];
        });

        // Group by window / document title
        $windowBreakdown = (clone $baseQuery)
            ->selectRaw('COALESCE(NULLIF(window_title, ""), "(No title / Background)") as title, SUM(duration_seconds) as total_duration, COUNT(*) as count, MAX(captured_at) as last_seen')
            ->groupBy('window_title')
            ->orderByDesc('total_duration')
            ->take(30)
            ->get();

        // Recent session logs (up to 50) with employee data
        $recentSessions = (clone $baseQuery)
            ->with(['user', 'userMapping.user'])
            ->orderByDesc('captured_at')
            ->take(50)
            ->get()
            ->map(function ($s) use ($userMappings) {
                $mapped = $userMappings[$s->asset_user_id] ?? null;
                $empName = $mapped?->user?->name ?? ($s->user?->name ?? null);
                $empEmail = $mapped?->user?->email ?? ($s->user?->email ?? null);

                return [
                    'id'               => $s->id,
                    'user'             => $s->asset_user_id ?? 'Unknown',
                    'employee_name'    => $empName,
                    'employee_email'   => $empEmail,
                    'window_title'     => $s->window_title ?: '(No window title)',
                    'process_name'     => $s->process_name ?: '--',
                    'duration_seconds' => $s->duration_seconds,
                    'captured_at'      => $s->captured_at ? Carbon::parse($s->captured_at)->format('Y-m-d H:i:s') : '',
                    'time_ago'         => $s->captured_at ? Carbon::parse($s->captured_at)->diffForHumans() : '',
                ];
            });

        return response()->json([
            'success'          => true,
            'app_name'         => $appName,
            'process_name'     => $processName,
            'total_duration'   => $totalDuration,
            'session_count'    => $sessionCount,
            'user_count'       => $rawUsers->count(),
            'users'            => $detailedUsers,
            'first_seen'       => $firstSeen ? Carbon::parse($firstSeen)->format('Y-m-d H:i') : null,
            'last_seen'        => $lastSeen ? Carbon::parse($lastSeen)->format('Y-m-d H:i') : null,
            'window_breakdown' => $windowBreakdown,
            'recent_sessions'  => $recentSessions,
        ]);
    }

    /**
     * Admin Live Stream Screen Monitoring Panel
     */
    public function livestream(Request $request)
    {
        $users = PulseScreenshot::select('asset_user_id')
            ->union(PulseBrowserActivity::select('asset_user_id'))
            ->union(PulseAppActivity::select('asset_user_id'))
            ->distinct()
            ->whereNotNull('asset_user_id')
            ->pluck('asset_user_id');

        $selectedUser = $request->input('user') ?? ($users->first() ?? null);

        $activeSession = null;
        if ($selectedUser) {
            $activeSession = PulseLivestreamSession::where('asset_user_id', $selectedUser)
                ->whereIn('status', ['pending', 'active'])
                ->latest('id')
                ->first();
        }

        $userMappings = $this->getUserMappingsMap();

        return view('pulse.livestream', compact('users', 'selectedUser', 'activeSession', 'userMappings'));
    }

    /**
     * Endpoint and User Mappings Dashboard
     */
    public function userMappings(Request $request)
    {
        // Auto-discover any new endpoints from telemetry logs
        PulseUserMapping::syncFromTelemetryLogs();

        $search = $request->input('search');
        $status = $request->input('status');

        $mappings = PulseUserMapping::with('user.team', 'user.designation')
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $term = '%' . $search . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('asset_user_id', 'like', $term)
                        ->orWhere('hostname', 'like', $term)
                        ->orWhereHas('user', function ($uq) use ($term) {
                            $uq->where('name', 'like', $term)
                               ->orWhere('email', 'like', $term)
                               ->orWhere('offical_mobile', 'like', $term);
                        });
                });
            })
            ->orderBy('status', 'asc') // unmapped first, then mapped
            ->orderByDesc('updated_at')
            ->paginate(25)
            ->withQueryString();

        // Calculate usage statistics per endpoint
        $endpointStats = [];
        foreach ($mappings as $map) {
            $key = $map->asset_user_id;
            $screenshotCount = PulseScreenshot::where('asset_user_id', $key)->count();
            $appCount = PulseAppActivity::where('asset_user_id', $key)->count();
            $appDuration = PulseAppActivity::where('asset_user_id', $key)->sum('duration_seconds') ?: 0;
            $browserCount = PulseBrowserActivity::where('asset_user_id', $key)->count();
            $lastScreenshot = PulseScreenshot::where('asset_user_id', $key)->max('created_on');
            $lastApp = PulseAppActivity::where('asset_user_id', $key)->max('captured_at');
            $lastBrowser = PulseBrowserActivity::where('asset_user_id', $key)->max('captured_at');
            
            $dates = array_filter([$lastScreenshot, $lastApp, $lastBrowser]);
            $lastSeen = !empty($dates) ? max($dates) : null;

            $endpointStats[$key] = [
                'screenshots'  => $screenshotCount,
                'apps'         => $appCount,
                'duration'     => $appDuration,
                'browsers'     => $browserCount,
                'last_seen'    => $lastSeen,
            ];
        }

        // Active employees list for dropdown
        $allUsers = User::select('id', 'name', 'email', 'offical_mobile')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $totalEndpoints = PulseUserMapping::count();
        $mappedEndpoints = PulseUserMapping::where('status', 'mapped')->whereNotNull('user_id')->count();
        $unmappedEndpoints = PulseUserMapping::where('status', 'unmapped')->orWhereNull('user_id')->count();

        return view('pulse.user_mappings', compact(
            'mappings',
            'endpointStats',
            'allUsers',
            'totalEndpoints',
            'mappedEndpoints',
            'unmappedEndpoints'
        ));
    }

    /**
     * Map or update an endpoint mapping to an employee
     */
    public function saveUserMapping(Request $request)
    {
        $request->validate([
            'asset_user_id' => 'required|string|max:191',
            'user_id'       => 'nullable|exists:users,id',
            'notes'         => 'nullable|string|max:500',
        ]);

        $assetUserId = trim($request->asset_user_id);
        $userId = $request->filled('user_id') ? (int)$request->user_id : null;

        $mapping = PulseUserMapping::updateOrCreate(
            ['asset_user_id' => $assetUserId],
            [
                'user_id'  => $userId,
                'status'   => $userId ? 'mapped' : 'unmapped',
                'notes'    => $request->notes,
            ]
        );

        // Backfill existing activity logs with the newly mapped user_id
        if ($userId) {
            PulseAppActivity::where('asset_user_id', $assetUserId)->update(['user_id' => $userId]);
            PulseBrowserActivity::where('asset_user_id', $assetUserId)->update(['user_id' => $userId]);
            PulseScreenshot::where('asset_user_id', $assetUserId)->update(['user_id' => $userId]);
        }

        return redirect()->back()->with('success', "Endpoint '{$assetUserId}' successfully " . ($userId ? 'mapped to employee.' : 'unmapped.'));
    }

    /**
     * Run automatic heuristic matching for unmapped endpoints
     */
    public function autoMatchUserMappings(Request $request)
    {
        $unmapped = PulseUserMapping::where('status', 'unmapped')->orWhereNull('user_id')->get();
        $matchedCount = 0;

        foreach ($unmapped as $map) {
            $matchedUserId = PulseUserMapping::attemptAutoMatch($map->asset_user_id);
            if ($matchedUserId) {
                $map->update([
                    'user_id' => $matchedUserId,
                    'status'  => 'mapped',
                    'notes'   => 'Auto-matched by name/email on ' . now()->format('Y-m-d H:i'),
                ]);

                // Backfill
                PulseAppActivity::where('asset_user_id', $map->asset_user_id)->update(['user_id' => $matchedUserId]);
                PulseBrowserActivity::where('asset_user_id', $map->asset_user_id)->update(['user_id' => $matchedUserId]);
                PulseScreenshot::where('asset_user_id', $map->asset_user_id)->update(['user_id' => $matchedUserId]);

                $matchedCount++;
            }
        }

        return redirect()->back()->with('success', "Auto-matching completed. {$matchedCount} endpoints automatically linked to employees.");
    }

    /**
     * Delete an endpoint mapping
     */
    public function deleteUserMapping($id)
    {
        $mapping = PulseUserMapping::findOrFail($id);
        $name = $mapping->asset_user_id;
        $mapping->delete();

        return redirect()->back()->with('success', "Mapping for '{$name}' removed successfully.");
    }
}
