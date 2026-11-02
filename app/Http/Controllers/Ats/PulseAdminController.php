<?php

namespace App\Http\Controllers;

use App\Models\PulseAppActivity;
use App\Models\PulseBrowserActivity;
use App\Models\PulseLivestreamSession;
use App\Models\PulseScreenshot;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class PulseAdminController extends Controller
{
    /**
     * Unified UNIView Admin Dashboard Overview
     */
    public function overview(Request $request)
    {
        $today = Carbon::today();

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

        // 4. Recent Screenshots
        $recentScreenshots = (clone $screenshotQuery)->orderByDesc('created_on')->take(8)->get();

        // 5. Recent App Activities
        $recentAppActivities = (clone $appQuery)->orderByDesc('captured_at')->take(10)->get();

        // 6. Recent Browser Searches
        $recentBrowserSearches = (clone $browserQuery)->orderByDesc('captured_at')->take(10)->get();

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
            'recentBrowserSearches'
        ));
    }

    /**
     * Screenshots Review Gallery
     */
    public function screenshots(Request $request)
    {
        $screenshots = PulseScreenshot::query()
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

        return view('pulse.screenshots', compact('screenshots', 'users'));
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

        return view('pulse.browser_activity', compact('activities', 'users', 'browsers'));
    }

    /**
     * Application & Software Activity Logs Review
     */
    public function appActivity(Request $request)
    {
        $activities = PulseAppActivity::query()
            ->when($request->filled('user'), fn($q) => $q->where('asset_user_id', $request->user))
            ->when($request->filled('app'), fn($q) => $q->where('app_name', 'like', '%' . $request->app . '%'))
            ->when($request->filled('from_date'), fn($q) => $q->whereDate('captured_at', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn($q) => $q->whereDate('captured_at', '<=', $request->to_date))
            ->orderByDesc('captured_at')
            ->paginate(30)
            ->withQueryString();

        $users = PulseAppActivity::select('asset_user_id')
            ->distinct()
            ->whereNotNull('asset_user_id')
            ->pluck('asset_user_id');

        $apps = PulseAppActivity::select('app_name')
            ->distinct()
            ->whereNotNull('app_name')
            ->pluck('app_name');

        return view('pulse.app_activity', compact('activities', 'users', 'apps'));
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

        return view('pulse.livestream', compact('users', 'selectedUser', 'activeSession'));
    }
}
