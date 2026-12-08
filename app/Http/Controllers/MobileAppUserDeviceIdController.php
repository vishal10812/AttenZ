<?php

namespace App\Http\Controllers;

use App\Models\MobileAppUserDeviceId;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class MobileAppUserDeviceIdController extends Controller
{
    /**
     * Fetch mobile apps from shared Unibs tools API.
     */
    private function fetchMobileApps(): Collection
    {
        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer 4230|MKHLTFXtlB5aMJMZayKXvJo4fXChkhUreUnX76Pe810acc1e',
        ])->get(
            'https://tools.unibs.in/api/unioneClientsSysConfigApi/uni'
        );

        if ($response->successful()) {
            return collect($response->json('data.mobile_apps', []));
        }

        return collect();
    }

    /**
     * Display all mobile app user devices.
     */
    public function index(Request $request)
    {
        $query = MobileAppUserDeviceId::query();

        // Search filter
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('device_id', 'like', '%' . $search . '%')
                    ->orWhere('mobile_number', 'like', '%' . $search . '%')
                    ->orWhere('mobile_brand_name', 'like', '%' . $search . '%')
                    ->orWhere('mobile_model', 'like', '%' . $search . '%');
            });
        }

        // User filter
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // App filter
        if ($request->filled('app_id')) {
            $query->where('app_id', $request->app_id);
        }

        // Status filter
        if ($request->filled('active')) {
            $query->where('active', $request->active);
        }

        // Status-wise sorting
        $devices = $query
            ->orderByRaw("
                CASE
                    WHEN active = 'pending_approval' THEN 1
                    WHEN active = 'yes' THEN 2
                    WHEN active = 'no' THEN 3
                    ELSE 4
                END
            ")
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // User ID => User Name
        $userIds = $devices->pluck('user_id')
            ->filter()
            ->unique()
            ->values();

        $userNames = User::whereIn('id', $userIds)
            ->pluck('name', 'id');

        // Fetch mobile apps
        $mobileApps = $this->fetchMobileApps();

        $appNames = $mobileApps->pluck('app_name', 'id');

        // Users having registered devices
        $filterUsers = User::whereIn(
            'id',
            MobileAppUserDeviceId::query()
                ->distinct()
                ->pluck('user_id')
        )
            ->orderBy('name')
            ->get();

        return view(
            'mobile_app_user_device_id.index',
            compact(
                'devices',
                'userNames',
                'appNames',
                'mobileApps',
                'filterUsers'
            )
        );
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $users = User::where('status', 'Active')
            ->orderBy('name')
            ->get();

        $mobileApps = $this->fetchMobileApps();

        return view(
            'mobile_app_user_device_id.create',
            compact('users', 'mobileApps')
        );
    }

    /**
     * Store new device.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'app_id' => 'required|integer',
            'device_id' => 'required|string|max:255',
            'mobile_number' => 'nullable|string|max:20',
            'active' => 'required|in:yes,no,pending_approval',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        MobileAppUserDeviceId::create($validated);

        return redirect()
            ->route('mobile-app-user-devices.index')
            ->with('success', 'Device registered successfully.');
    }

    /**
     * Show single device details.
     */
    public function show(MobileAppUserDeviceId $mobileAppUserDevice)
    {
        $user = User::find($mobileAppUserDevice->user_id);

        $mobileApps = $this->fetchMobileApps();

        $appName = $mobileApps->firstWhere(
            'id',
            $mobileAppUserDevice->app_id
        )['app_name'] ?? '-';

        return view(
            'mobile_app_user_device_id.show',
            compact('mobileAppUserDevice', 'user', 'appName')
        );
    }

    /**
     * Show edit form.
     */
    public function edit(MobileAppUserDeviceId $mobileAppUserDevice)
    {
        $users = User::where('status', 'Active')
            ->orderBy('name')
            ->get();

        $mobileApps = $this->fetchMobileApps();

        return view(
            'mobile_app_user_device_id.edit',
            compact('mobileAppUserDevice', 'users', 'mobileApps')
        );
    }

    /**
     * Update device.
     */
    public function update(
        Request $request,
        MobileAppUserDeviceId $mobileAppUserDevice
    ) {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'app_id' => 'required|integer',
            'device_id' => 'required|string|max:255',
            'mobile_number' => 'nullable|string|max:20',
            'active' => 'required|in:yes,no,pending_approval',
        ]);

        $validated['updated_by'] = Auth::id();

        $mobileAppUserDevice->update($validated);

        return redirect()
            ->route('mobile-app-user-devices.index')
            ->with('success', 'Device updated successfully.');
    }

    /**
     * Delete device.
     */
    public function destroy(MobileAppUserDeviceId $mobileAppUserDevice)
    {
        $mobileAppUserDevice->delete();

        return redirect()
            ->route('mobile-app-user-devices.index')
            ->with('success', 'Device deleted successfully.');
    }
}