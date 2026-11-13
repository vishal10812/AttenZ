<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class BiometricController extends Controller
{
    public function index()
    {
        $logFilters = request()->validate([
            'device_ids' => ['nullable', 'array'],
            'device_ids.*' => ['integer'],
            'log_from' => ['nullable', 'date'],
            'log_to' => ['nullable', 'date', 'after_or_equal:log_from'],
            'employee_code' => ['nullable', 'string', 'max:100'],
            'log_status' => ['nullable', 'in:all,processed,unmapped,invalid,raw'],
            'device_search' => ['nullable', 'string', 'max:100'],
            'device_provider' => ['nullable', 'integer', 'exists:biometric_providers,id'],
            'device_location' => ['nullable', 'integer', 'exists:biometric_locations,id'],
            'device_method' => ['nullable', 'in:all,REALTIME_PUSH,SCHEDULED_SYNC,DB_SYNC,CSV_IMPORT,MANUAL'],
            'device_status' => ['nullable', 'in:all,active,inactive'],
        ]);
        $logsFilterApplied = request()->boolean('apply_logs_filter');
        $selectedDeviceIds = array_values(array_unique(array_map('intval', $logFilters['device_ids'] ?? [])));

        $tenantId = $this->tenantId();

        $locationQuery = DB::table('biometric_locations')
            ->where('tenant_id', $tenantId)
            ->orderBy('location_name')
            ->orderBy('floor_name');
        $locations = (clone $locationQuery)->get();
        $locationRows = $locationQuery->paginate(15, ['*'], 'location_page')->withQueryString();
        $attendanceLocations = DB::table('attendance_locations')
            ->select('id', 'location_name')
            ->orderBy('location_name')
            ->get();

        $deviceOptionsQuery = DB::table('biometric_devices as devices')
            ->join('biometric_providers as providers', 'providers.id', '=', 'devices.provider_id')
            ->leftJoin('biometric_locations as locations', 'locations.id', '=', 'devices.location_id')
            ->where('devices.tenant_id', $tenantId)
            ->select([
                'devices.*',
                'providers.provider_name',
                'locations.location_name',
                'locations.floor_name',
            ])
            ->orderBy('devices.device_name');
        $devices = (clone $deviceOptionsQuery)->get();
        $deviceQuery = clone $deviceOptionsQuery;
        if (!empty($logFilters['device_search'])) {
            $search = trim($logFilters['device_search']);
            $deviceQuery->where(function ($query) use ($search) {
                $query->where('devices.device_name', 'like', '%' . $search . '%')
                    ->orWhere('devices.device_code', 'like', '%' . $search . '%')
                    ->orWhere('devices.serial_number', 'like', '%' . $search . '%')
                    ->orWhere('devices.ip_address', 'like', '%' . $search . '%');
            });
        }
        if (!empty($logFilters['device_provider'])) $deviceQuery->where('devices.provider_id', $logFilters['device_provider']);
        if (!empty($logFilters['device_location'])) $deviceQuery->where('devices.location_id', $logFilters['device_location']);
        if (!empty($logFilters['device_method']) && $logFilters['device_method'] !== 'all') $deviceQuery->where('devices.sync_method', $logFilters['device_method']);
        if (($logFilters['device_status'] ?? 'all') === 'active') $deviceQuery->where('devices.status', true);
        if (($logFilters['device_status'] ?? 'all') === 'inactive') $deviceQuery->where('devices.status', false);
        $deviceRows = $deviceQuery->paginate(10, ['devices.*', 'providers.provider_name', 'locations.location_name', 'locations.floor_name'], 'device_page')->withQueryString();

        $providerUsage = DB::table('biometric_devices')
            ->select('provider_id', DB::raw('COUNT(*) as devices_count'))
            ->groupBy('provider_id');
        $providers = DB::table('biometric_providers')
            ->leftJoinSub($providerUsage, 'provider_usage', 'provider_usage.provider_id', '=', 'biometric_providers.id')
            ->select('biometric_providers.*', DB::raw('COALESCE(provider_usage.devices_count, 0) as devices_count'))
            ->orderBy('provider_name')
            ->get();
        $editingProvider = request()->filled('edit_provider')
            ? DB::table('biometric_providers')->where('id', request()->integer('edit_provider'))->first()
            : null;
        $editingLocation = request()->filled('edit_location')
            ? DB::table('biometric_locations')->where('tenant_id', $tenantId)->where('id', request()->integer('edit_location'))->first()
            : null;
        $editingDevice = request()->filled('edit_device')
            ? DB::table('biometric_devices')->where('tenant_id', $tenantId)->where('id', request()->integer('edit_device'))->first()
            : null;
        $editingBiometricUser = request()->filled('edit_biometric_user')
            ? DB::table('biometric_users as biometric_users')
                ->leftJoin('users', 'users.id', '=', 'biometric_users.attendance_user_id')
                ->leftJoin('biometric_devices as devices', 'devices.id', '=', 'biometric_users.device_id')
                ->where('biometric_users.tenant_id', $tenantId)
                ->where('biometric_users.id', request()->integer('edit_biometric_user'))
                ->select('biometric_users.*', 'users.name as linked_user_name', 'users.email as linked_user_email', 'devices.device_name')
                ->first()
            : null;
        $biometricUsers = DB::table('biometric_users as biometric_users')
            ->leftJoin('users', 'users.id', '=', 'biometric_users.attendance_user_id')
            ->leftJoin('biometric_devices as devices', 'devices.id', '=', 'biometric_users.device_id')
            ->where('biometric_users.tenant_id', $tenantId)
            ->select([
                'biometric_users.*',
                'users.name as linked_user_name',
                'users.email as linked_user_email',
                'devices.device_name',
            ])
            ->orderBy('biometric_users.name')
            ->paginate(15, ['biometric_users.*', 'users.name as linked_user_name', 'users.email as linked_user_email', 'devices.device_name'], 'biometric_user_page')
            ->withQueryString();

        $logsQuery = DB::table('biometric_logs_raw as logs')
            ->join('biometric_devices as devices', 'devices.id', '=', 'logs.device_id')
            ->leftJoin('biometric_employee_mapping as mappings', function ($join) {
                $join->on('mappings.biometric_code', '=', 'logs.biometric_code')
                    ->on('mappings.tenant_id', '=', 'logs.tenant_id');
            })
            ->leftJoin('users', 'users.id', '=', 'mappings.employee_id')
            ->leftJoin('biometric_users as biometric_users', function ($join) {
                $join->on('biometric_users.biometric_code', '=', 'logs.biometric_code')
                    ->on('biometric_users.tenant_id', '=', 'logs.tenant_id')
                    ->where(function ($query) {
                        $query->whereColumn('biometric_users.device_id', 'logs.device_id')
                            ->orWhereNull('biometric_users.device_id');
                    });
            })
            ->where('logs.tenant_id', $tenantId)
            ->select([
                'logs.*',
                'devices.device_name',
                'users.name as employee_name',
                'biometric_users.name as biometric_user_name',
            ])
            ->orderByDesc('logs.punch_time');

        if (!$logsFilterApplied) {
            $logsQuery->whereRaw('1 = 0');
        }

        if ($selectedDeviceIds) {
            $logsQuery->whereIn('logs.device_id', $selectedDeviceIds);
        }
        if (!empty($logFilters['log_from'])) {
            $logsQuery->whereDate('logs.punch_time', '>=', $logFilters['log_from']);
        }
        if (!empty($logFilters['log_to'])) {
            $logsQuery->whereDate('logs.punch_time', '<=', $logFilters['log_to']);
        }
        if (!empty($logFilters['employee_code'])) {
            $logsQuery->where('logs.biometric_code', 'like', '%' . trim($logFilters['employee_code']) . '%');
        }
        switch ($logFilters['log_status'] ?? 'all') {
            case 'processed':
                $logsQuery->where('logs.processed', true);
                break;
            case 'unmapped':
                $logsQuery->where('logs.processing_error', 'like', '%No active user mapping%');
                break;
            case 'invalid':
                $logsQuery->where('logs.processing_error', 'like', '%Punch type was not recognized%');
                break;
            case 'raw':
                $logsQuery->where('logs.processed', false)->whereNull('logs.processing_error');
                break;
        }

        $recentLogs = $logsQuery
            ->paginate(10, ['logs.*', 'devices.device_name', 'users.name as employee_name', 'biometric_users.name as biometric_user_name'], 'log_page')
            ->withQueryString();

        return view('biometric.index', compact('locations', 'locationRows', 'attendanceLocations', 'devices', 'deviceRows', 'providers', 'biometricUsers', 'recentLogs', 'logFilters', 'selectedDeviceIds', 'logsFilterApplied', 'editingLocation', 'editingDevice', 'editingBiometricUser', 'editingProvider'));
    }

    public function searchAppUsers(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $users = DB::table('users')
            ->select('id', 'name', 'email')
            ->when($term !== '', function ($query) use ($term) {
                $query->where(function ($search) use ($term) {
                    $search->where('name', 'like', '%' . $term . '%')
                        ->orWhere('email', 'like', '%' . $term . '%');
                    if (ctype_digit($term)) $search->orWhere('id', (int) $term);
                });
            })
            ->orderBy('name')
            ->paginate(20);

        return response()->json([
            'results' => $users->getCollection()->map(fn ($user) => [
                'id' => $user->id,
                'text' => $user->name . ($user->email ? ' — ' . $user->email : ''),
            ]),
            'pagination' => ['more' => $users->hasMorePages()],
        ]);
    }

    public function storeProvider(Request $request)
    {
        $data = $request->validate([
            'provider_name' => ['required', 'string', 'max:100'],
            'provider_code' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9_-]+$/'],
            'provider_type' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'boolean'],
        ]);
        $data['provider_code'] = strtoupper(trim($data['provider_code']));
        if (DB::table('biometric_providers')->where('provider_code', $data['provider_code'])->exists()) {
            return back()->withInput()->withErrors(['provider_code' => 'This provider code is already in use.']);
        }

        DB::table('biometric_providers')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return redirect()->route('biometric.index', ['tab' => 'providers'])->with('success', 'Biometric provider added.');
    }

    public function updateProvider(Request $request, int $providerId)
    {
        $data = $request->validate([
            'provider_name' => ['required', 'string', 'max:100'],
            'provider_code' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9_-]+$/'],
            'provider_type' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'boolean'],
        ]);
        $provider = DB::table('biometric_providers')->where('id', $providerId)->first();
        abort_unless($provider, 404);
        $data['provider_code'] = strtoupper(trim($data['provider_code']));
        if (DB::table('biometric_providers')->where('provider_code', $data['provider_code'])->where('id', '!=', $providerId)->exists()) {
            return back()->withInput()->withErrors(['provider_code' => 'This provider code is already in use.']);
        }

        DB::table('biometric_providers')->where('id', $providerId)->update($data + ['updated_at' => now()]);

        return redirect()->route('biometric.index', ['tab' => 'providers'])->with('success', 'Biometric provider updated.');
    }

    public function destroyProvider(int $providerId)
    {
        $provider = DB::table('biometric_providers')->where('id', $providerId)->first();
        abort_unless($provider, 404);
        if (DB::table('biometric_devices')->where('provider_id', $providerId)->exists()) {
            return back()->withErrors(['provider' => 'This provider is used by registered devices. Set it inactive instead of deleting it.']);
        }

        DB::table('biometric_providers')->where('id', $providerId)->delete();

        return redirect()->route('biometric.index', ['tab' => 'providers'])->with('success', 'Biometric provider deleted.');
    }

    public function storeLocation(Request $request)
    {
        $data = $request->validate([
            'location_name' => ['required', 'string', 'max:150'],
            'floor_name' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:2000'],
            'attendance_location_id' => ['nullable', 'integer', 'exists:attendance_locations,id'],
            'attendance_location_label' => ['nullable', 'string', 'max:150'],
        ]);

        $data['tenant_id'] = $this->tenantId();
        DB::table('biometric_locations')->insert($data + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('biometric.index', ['tab' => 'setup'])->with('success', 'Biometric floor/location added.');
    }

    public function updateLocation(Request $request, int $locationId)
    {
        $data = $request->validate([
            'location_name' => ['required', 'string', 'max:150'],
            'floor_name' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:2000'],
            'attendance_location_id' => ['nullable', 'integer', 'exists:attendance_locations,id'],
            'attendance_location_label' => ['nullable', 'string', 'max:150'],
        ]);
        $tenantId = $this->tenantId();
        $query = DB::table('biometric_locations')->where('tenant_id', $tenantId)->where('id', $locationId);
        abort_unless($query->exists(), 404);
        $query->update($data + ['updated_at' => now()]);

        return redirect()->route('biometric.index', ['tab' => 'setup'])->with('success', 'Biometric location updated.');
    }

    public function storeDevice(Request $request)
    {
        $data = $request->validate([
            'provider_id' => ['required', 'integer', 'exists:biometric_providers,id'],
            'location_id' => ['nullable', 'integer', 'exists:biometric_locations,id'],
            'device_name' => ['required', 'string', 'max:150'],
            'device_code' => ['required', 'string', 'max:50'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'ip_address' => ['nullable', 'ip'],
            'port' => ['nullable', 'string', 'max:20'],
            'timezone' => ['required', 'timezone'],
            'sync_method' => ['required', 'in:REALTIME_PUSH,SCHEDULED_SYNC,DB_SYNC,CSV_IMPORT,MANUAL'],
            'status' => ['nullable', 'boolean'],
        ]);

        $tenantId = $this->tenantId();
        $data['device_code'] = trim($data['device_code']);
        if ($data['device_code'] === '') {
            return back()->withInput()->withErrors(['device_code' => 'Device code is required.']);
        }

        if (DB::table('biometric_devices')->where('tenant_id', $tenantId)->where('device_code', $data['device_code'])->exists()) {
            return back()->withInput()->withErrors(['device_code' => 'This device code is already registered.']);
        }

        if (!empty($data['location_id']) && !DB::table('biometric_locations')->where('tenant_id', $tenantId)->where('id', $data['location_id'])->exists()) {
            return back()->withInput()->withErrors(['location_id' => 'Choose a location belonging to this tenant.']);
        }

        DB::table('biometric_devices')->insert($data + [
            'tenant_id' => $tenantId,
            'status' => array_key_exists('status', $data) ? (bool) $data['status'] : true,
            'sync_interval_minutes' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('biometric.index', ['tab' => 'records'])->with('success', 'Biometric device added.');
    }

    public function updateDevice(Request $request, int $deviceId)
    {
        $data = $request->validate([
            'provider_id' => ['required', 'integer', 'exists:biometric_providers,id'],
            'location_id' => ['nullable', 'integer', 'exists:biometric_locations,id'],
            'device_name' => ['required', 'string', 'max:150'],
            'device_code' => ['required', 'string', 'max:50'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'ip_address' => ['nullable', 'ip'],
            'port' => ['nullable', 'string', 'max:20'],
            'timezone' => ['required', 'timezone'],
            'sync_method' => ['required', 'in:REALTIME_PUSH,SCHEDULED_SYNC,DB_SYNC,CSV_IMPORT,MANUAL'],
            'status' => ['required', 'boolean'],
        ]);

        $tenantId = $this->tenantId();
        $device = DB::table('biometric_devices')->where('tenant_id', $tenantId)->where('id', $deviceId)->first();
        abort_unless($device, 404);
        $data['device_code'] = trim($data['device_code']);
        if ($data['device_code'] === '') {
            return back()->withInput()->withErrors(['device_code' => 'Device code is required.']);
        }
        if (DB::table('biometric_devices')->where('tenant_id', $tenantId)->where('device_code', $data['device_code'])->where('id', '!=', $deviceId)->exists()) {
            return back()->withInput()->withErrors(['device_code' => 'This device code is already registered.']);
        }
        if (!empty($data['location_id']) && !DB::table('biometric_locations')->where('tenant_id', $tenantId)->where('id', $data['location_id'])->exists()) {
            return back()->withInput()->withErrors(['location_id' => 'Choose a location belonging to this tenant.']);
        }

        DB::table('biometric_devices')->where('tenant_id', $tenantId)->where('id', $deviceId)->update($data + ['updated_at' => now()]);

        return redirect()->route('biometric.index', ['tab' => 'records'])->with('success', 'Biometric device updated.');
    }

    public function storeMapping(Request $request)
    {
        $data = $request->validate([
            'employee_name' => ['required', 'string', 'max:150'],
            'employee_email' => ['nullable', 'email', 'max:255'],
            'employee_mobile' => ['nullable', 'string', 'max:30'],
            'employee_id' => ['nullable', 'integer', 'exists:users,id'],
            'biometric_code' => ['required', 'string', 'max:100'],
            'device_id' => ['nullable', 'integer', 'exists:biometric_devices,id'],
        ]);

        $tenantId = $this->tenantId();
        $data['biometric_code'] = trim($data['biometric_code']);

        if (!empty($data['device_id']) && !DB::table('biometric_devices')->where('tenant_id', $tenantId)->where('id', $data['device_id'])->exists()) {
            return back()->withInput()->withErrors(['device_id' => 'Choose a device belonging to this tenant.']);
        }

        if (!empty($data['employee_id'])) {
            $existingMapping = DB::table('biometric_employee_mapping')
                ->where('tenant_id', $tenantId)
                ->where('biometric_code', $data['biometric_code'])
                ->where('device_id', $data['device_id'] ?? null)
                ->first();

            if ($existingMapping && (int) $existingMapping->employee_id !== (int) $data['employee_id']) {
                return back()->withInput()->withErrors(['biometric_code' => 'This code is already linked to another app user for that device.']);
            }
        }

        DB::transaction(function () use ($data, $tenantId) {
            $profileQuery = DB::table('biometric_users')
                ->where('tenant_id', $tenantId)
                ->where('biometric_code', $data['biometric_code']);

            if (!empty($data['device_id'])) {
                $profileQuery->where(function ($query) use ($data) {
                    $query->whereNull('device_id')->orWhere('device_id', $data['device_id']);
                })->orderByRaw('device_id IS NULL');
            } else {
                $profileQuery->whereNull('device_id');
            }

            $profile = $profileQuery->first();
            $profileValues = [
                'name' => trim($data['employee_name']),
                'email' => $data['employee_email'] ?? null,
                'mobile' => $data['employee_mobile'] ?? null,
                'updated_at' => now(),
            ];

            if (!empty($data['employee_id'])) {
                $profileValues['attendance_user_id'] = $data['employee_id'];
            }

            if ($profile) {
                DB::table('biometric_users')->where('id', $profile->id)->update($profileValues);
            } else {
                $profileValues += [
                    'tenant_id' => $tenantId,
                    'device_id' => $data['device_id'] ?? null,
                    'biometric_code' => $data['biometric_code'],
                    'attendance_user_id' => $data['employee_id'] ?? null,
                    'status' => true,
                    'created_at' => now(),
                ];
                DB::table('biometric_users')->insert($profileValues);
            }

            if (!empty($data['employee_id'])) {
                $mappingQuery = DB::table('biometric_employee_mapping')
                    ->where('tenant_id', $tenantId)
                    ->where('biometric_code', $data['biometric_code'])
                    ->where('device_id', $data['device_id'] ?? null);

                if ($mappingQuery->exists()) {
                    $mappingQuery->update(['employee_id' => $data['employee_id'], 'updated_at' => now()]);
                } else {
                    DB::table('biometric_employee_mapping')->insert([
                        'tenant_id' => $tenantId,
                        'employee_id' => $data['employee_id'],
                        'biometric_code' => $data['biometric_code'],
                        'device_id' => $data['device_id'] ?? null,
                        'status' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        return redirect()->route('biometric.index', ['tab' => 'users'])->with('success', 'Biometric user profile saved.');
    }

    public function updateBiometricUser(Request $request, int $biometricUserId)
    {
        $data = $request->validate([
            'employee_name' => ['required', 'string', 'max:150'],
            'employee_email' => ['nullable', 'email', 'max:255'],
            'employee_mobile' => ['nullable', 'string', 'max:30'],
            'employee_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);
        $tenantId = $this->tenantId();
        $profile = DB::table('biometric_users')->where('tenant_id', $tenantId)->where('id', $biometricUserId)->first();
        abort_unless($profile, 404);

        $mappingQuery = DB::table('biometric_employee_mapping')
            ->where('tenant_id', $tenantId)
            ->where('biometric_code', $profile->biometric_code);
        $profile->device_id === null
            ? $mappingQuery->whereNull('device_id')
            : $mappingQuery->where('device_id', $profile->device_id);

        if (!empty($data['employee_id'])) {
            $existingMapping = (clone $mappingQuery)->first();
            if ($existingMapping && (int) $existingMapping->employee_id !== (int) $data['employee_id']) {
                return back()->withInput()->withErrors(['employee_id' => 'This biometric code is already linked to another app user.']);
            }
        }

        DB::transaction(function () use ($data, $profile, $tenantId, $mappingQuery) {
            DB::table('biometric_users')->where('id', $profile->id)->update([
                'name' => trim($data['employee_name']),
                'email' => $data['employee_email'] ?? null,
                'mobile' => $data['employee_mobile'] ?? null,
                'attendance_user_id' => $data['employee_id'] ?? null,
                'updated_at' => now(),
            ]);

            if (empty($data['employee_id'])) {
                $mappingQuery->delete();
                return;
            }

            if ($mappingQuery->exists()) {
                $mappingQuery->update(['employee_id' => $data['employee_id'], 'status' => true, 'updated_at' => now()]);
            } else {
                DB::table('biometric_employee_mapping')->insert([
                    'tenant_id' => $tenantId,
                    'employee_id' => $data['employee_id'],
                    'biometric_code' => $profile->biometric_code,
                    'device_id' => $profile->device_id,
                    'status' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()->route('biometric.index', ['tab' => 'users'])->with('success', 'Biometric user updated.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'device_id' => ['required', 'integer'],
            'file' => ['required', 'file', 'mimes:csv,txt,xls,xlsx', 'max:25600'],
            'employee_code_column' => ['nullable', 'string', 'max:100'],
            'punch_time_column' => ['nullable', 'string', 'max:100'],
            'punch_type_column' => ['nullable', 'string', 'max:100'],
            'verify_mode_column' => ['nullable', 'string', 'max:100'],
        ]);

        $tenantId = $this->tenantId();
        $device = DB::table('biometric_devices')
            ->where('tenant_id', $tenantId)
            ->where('id', $request->integer('device_id'))
            ->first();

        if (!$device) {
            return back()->withErrors(['device_id' => 'Choose a valid device.']);
        }

        $uploadedFile = $request->file('file');
        $extension = strtolower($uploadedFile->getClientOriginalExtension());
        $handle = null;
        $delimiter = ',';
        $firstDataRow = null;
        $excelRows = null;

        try {
            if (in_array($extension, ['xls', 'xlsx'], true)) {
                $sheetRows = \PhpOffice\PhpSpreadsheet\IOFactory::load($uploadedFile->getRealPath())
                    ->getActiveSheet()->toArray(null, true, true, false);
                $headers = array_shift($sheetRows) ?: [];
                $excelRows = $sheetRows;
            } else {
                $handle = fopen($uploadedFile->getRealPath(), 'rb');
                if (!$handle) {
                    throw new \RuntimeException('The uploaded file could not be read.');
                }
                $firstLine = fgets($handle);
                if ($firstLine === false) {
                    throw new \RuntimeException('The uploaded file is empty.');
                }
                $delimiter = $this->detectDelimiter($firstLine);
                rewind($handle);
                $headers = fgetcsv($handle, 0, $delimiter, '"', '\\') ?: [];
            }
        } catch (Throwable $e) {
            if (is_resource($handle)) {
                fclose($handle);
            }
            return back()->withInput()->withErrors(['file' => 'Could not read this CSV or Excel file. Save it as CSV/XLSX and try again.']);
        }

        $headers = array_map(fn ($header) => trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $header)), $headers);
        if (count($headers) < 2) {
            if (is_resource($handle)) fclose($handle);
            return back()->withErrors(['file' => 'The file must contain at least two columns.']);
        }

        $hasHeader = $this->looksLikeHeader($headers);
        if (!$hasHeader) {
            $firstDataRow = $headers;
            $headers = array_map(fn ($index) => 'Column ' . ($index + 1), array_keys($firstDataRow));
        }

        $employeeIndex = $this->resolveColumn($headers, $request->input('employee_code_column'), [
            'employeecode', 'employeeid', 'employeeeno', 'employeeno', 'empid', 'empcode', 'userid', 'userno', 'pin', 'enrollnumber', 'enrollmentno', 'biometriccode', 'badgeid', 'personid', 'staffid', 'code',
        ]);
        $timeIndex = $this->resolveColumn($headers, $request->input('punch_time_column'), [
            'punchtime', 'checktime', 'datetime', 'timestamp', 'logtime', 'dateandtime', 'attendancetime', 'recordtime', 'eventtime', 'date', 'time',
        ]);
        $dateOnlyIndex = $this->resolveColumn($headers, null, ['punchdate', 'attendancedate', 'dateonly', 'date']);
        $clockOnlyIndex = $this->resolveColumn($headers, null, ['punchclock', 'clocktime', 'timeonly', 'time']);
        if ($dateOnlyIndex !== null && $clockOnlyIndex !== null) {
            $timeIndex = $dateOnlyIndex;
        }
        $typeIndex = $this->resolveColumn($headers, $request->input('punch_type_column'), [
            'punchstate', 'punch_type', 'inout', 'direction', 'state', 'status', 'io',
        ]);
        $verifyIndex = $this->resolveColumn($headers, $request->input('verify_mode_column'), [
            'verifymode', 'verificationmode', 'verifytype', 'mode',
        ]);
        if (!$hasHeader) {
            $inferred = $this->inferHeaderlessColumns($firstDataRow ?: []);
            $employeeIndex ??= $inferred['employee'];
            $timeIndex ??= $inferred['time'];
            $typeIndex ??= $inferred['type'];
        }
        $nameIndex = $this->resolveColumn($headers, null, ['employeename', 'username', 'name', 'personname']);
        $emailIndex = $this->resolveColumn($headers, null, ['employeeemail', 'email', 'mail']);
        $mobileIndex = $this->resolveColumn($headers, null, ['employeemobile', 'mobile', 'phone', 'phonenumber']);

        if ($employeeIndex === null || $timeIndex === null) {
            if (is_resource($handle)) fclose($handle);
            return back()->withInput()->withErrors([
                'file' => 'Could not detect employee code and punch time columns. Enter their exact header names or column numbers (for example: 2) below and upload again.',
            ]);
        }

        $counts = ['received' => 0, 'imported' => 0, 'unmapped' => 0, 'invalid' => 0, 'duplicates' => 0];
        $errors = [];
        $startedAt = now();
        $location = $device->location_id
            ? DB::table('biometric_locations')->where('id', $device->location_id)->first()
            : null;
        $mappedLocationId = $location && $location->attendance_location_id
            && DB::table('attendance_locations')->where('id', $location->attendance_location_id)->exists()
                ? $location->attendance_location_id
                : null;
        $locationLabel = $location
            ? ($location->attendance_location_label ?: trim($location->location_name . ($location->floor_name ? ' — ' . $location->floor_name : '')))
            : null;

        $rowReader = function () use ($handle, $delimiter, $firstDataRow, $excelRows) {
            if ($firstDataRow !== null) yield $firstDataRow;
            if ($excelRows !== null) {
                foreach ($excelRows as $row) yield $row;
                return;
            }
            while (($row = fgetcsv($handle, 0, $delimiter, '"', '\\')) !== false) yield $row;
        };

        foreach ($rowReader() as $values) {
            if ($values === [null] || $values === []) {
                continue;
            }

            $counts['received']++;
            $values = array_pad($values, count($headers), null);
            $row = array_combine($headers, array_slice($values, 0, count($headers)));
            $biometricCode = trim((string) ($values[$employeeIndex] ?? ''));
            $rawTime = trim((string) ($values[$timeIndex] ?? ''));
            if ($dateOnlyIndex !== null && $clockOnlyIndex !== null) {
                $rawTime = trim($rawTime . ' ' . (string) ($values[$clockOnlyIndex] ?? ''));
            }
            $rawType = $typeIndex !== null ? trim((string) ($values[$typeIndex] ?? '')) : '';
            $verifyMode = $verifyIndex !== null ? trim((string) ($values[$verifyIndex] ?? '')) : null;
            $employeeName = $nameIndex !== null ? trim((string) ($values[$nameIndex] ?? '')) : '';
            $employeeEmail = $emailIndex !== null ? trim((string) ($values[$emailIndex] ?? '')) : '';
            $employeeMobile = $mobileIndex !== null ? trim((string) ($values[$mobileIndex] ?? '')) : '';

            if ($biometricCode === '' || $rawTime === '') {
                $counts['invalid']++;
                $errors[] = 'A row is missing employee code or punch time.';
                continue;
            }

            try {
                $punchAt = Carbon::parse($rawTime, $device->timezone ?: 'Asia/Kolkata')->format('Y-m-d H:i:s');
            } catch (Throwable $e) {
                $counts['invalid']++;
                $errors[] = 'A row contains an unreadable punch time: ' . $rawTime;
                continue;
            }

            $punchType = $this->normalizePunchType($rawType);
            $sourceHash = hash('sha256', implode('|', [
                $device->id,
                mb_strtolower($biometricCode),
                $punchAt,
                mb_strtoupper($rawType),
                mb_strtolower((string) $verifyMode),
            ]));

            try {
                $outcome = DB::transaction(function () use (
                    $tenantId,
                    $device,
                    $location,
                    $locationLabel,
                    $mappedLocationId,
                    $biometricCode,
                    $punchAt,
                    $rawType,
                    $punchType,
                    $verifyMode,
                    $sourceHash,
                    $row,
                    $employeeName,
                    $employeeEmail,
                    $employeeMobile
                ) {
                    $existingRaw = DB::table('biometric_logs_raw')
                        ->where('tenant_id', $tenantId)
                        ->where('device_id', $device->id)
                        ->where('source_hash', $sourceHash)
                        ->first();

                    if ($existingRaw && $existingRaw->processed) {
                        return 'duplicate';
                    }

                    if ($employeeName !== '') {
                        $profileQuery = DB::table('biometric_users')
                            ->where('tenant_id', $tenantId)
                            ->where('device_id', $device->id)
                            ->where('biometric_code', $biometricCode);
                        $profile = $profileQuery->first();
                        $profileValues = [
                            'name' => $employeeName,
                            'email' => $employeeEmail ?: null,
                            'mobile' => $employeeMobile ?: null,
                            'updated_at' => now(),
                        ];
                        if ($profile) {
                            $profileQuery->update($profileValues);
                        } else {
                            DB::table('biometric_users')->insert($profileValues + [
                                'tenant_id' => $tenantId,
                                'device_id' => $device->id,
                                'biometric_code' => $biometricCode,
                                'status' => true,
                                'created_at' => now(),
                            ]);
                        }
                    }

                    $mapping = DB::table('biometric_employee_mapping')
                        ->where('tenant_id', $tenantId)
                        ->where('biometric_code', $biometricCode)
                        ->where('status', true)
                        ->where(function ($query) use ($device) {
                            $query->whereNull('device_id')->orWhere('device_id', $device->id);
                        })
                        ->orderByRaw('device_id IS NULL')
                        ->first();

                    if (!$mapping) {
                        $profileLink = DB::table('biometric_users')
                            ->where('tenant_id', $tenantId)
                            ->where('device_id', $device->id)
                            ->where('biometric_code', $biometricCode)
                            ->value('attendance_user_id');
                        if ($profileLink) {
                            $mapping = (object) ['employee_id' => $profileLink];
                        }
                    }

                    $processingError = !$punchType
                        ? 'Punch type was not recognized. Map the CSV state to IN or OUT.'
                        : (!$mapping ? 'No active user mapping exists for this biometric code.' : null);

                    $rawValues = [
                        'tenant_id' => $tenantId,
                        'device_id' => $device->id,
                        'biometric_code' => $biometricCode,
                        'punch_time' => $punchAt,
                        'punch_type' => $rawType ?: null,
                        'verify_mode' => $verifyMode ?: null,
                        'source_type' => 'CSV_IMPORT',
                        'raw_json' => json_encode($row, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
                        'source_hash' => $sourceHash,
                        'processed' => false,
                        'processing_error' => $processingError,
                        'updated_at' => now(),
                    ];
                    if ($existingRaw) {
                        DB::table('biometric_logs_raw')->where('id', $existingRaw->id)->update($rawValues);
                        $rawId = $existingRaw->id;
                    } else {
                        $rawId = DB::table('biometric_logs_raw')->insertGetId($rawValues + ['created_at' => now()]);
                    }

                    if ($processingError) {
                        return $mapping ? 'invalid' : 'unmapped';
                    }

                    $existingAttendance = Attendance::query()
                        ->where('user_id', $mapping->employee_id)
                        ->where('punch_at', $punchAt)
                        ->where('punch_type', $punchType)
                        ->where('punch_source', 'Biometric')
                        ->first();

                    if ($existingAttendance) {
                        $attendance = $existingAttendance;
                        $outcome = 'duplicate';
                    } else {
                        $attendance = Attendance::create([
                            'user_id' => $mapping->employee_id,
                            'attendance_location_id' => $mappedLocationId,
                            'location_type' => 'Biometric',
                            'location' => $locationLabel,
                            'attendance_date' => Carbon::parse($punchAt)->toDateString(),
                            'punch_at' => $punchAt,
                            'punch_type' => $punchType,
                            'punch_source' => 'Biometric',
                            'status' => 'auto_approved',
                            'remarks' => 'Imported from biometric device ' . $device->device_code,
                            'created_by' => auth()->id(),
                        ]);
                        $outcome = 'imported';
                    }

                    DB::table('biometric_logs_processed')->insert([
                        'tenant_id' => $tenantId,
                        'raw_log_id' => $rawId,
                        'employee_id' => $mapping->employee_id,
                        'biometric_code' => $biometricCode,
                        'device_id' => $device->id,
                        'punch_time' => $punchAt,
                        'punch_type' => $punchType,
                        'attendance_id' => $attendance->id,
                        'verify_mode' => $verifyMode ?: null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('biometric_logs_raw')->where('id', $rawId)->update([
                        'processed' => true,
                        'processing_error' => null,
                        'updated_at' => now(),
                    ]);

                    return $outcome;
                });

                $counter = $outcome === 'duplicate' ? 'duplicates' : $outcome;
                $counts[$counter]++;
            } catch (Throwable $e) {
                report($e);
                $counts['invalid']++;
                $errors[] = 'One row could not be saved. Check the application log for details.';
            }
        }

        if (is_resource($handle)) fclose($handle);

        DB::table('biometric_devices')->where('id', $device->id)->update([
            'last_sync_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('biometric_sync_jobs')->insert([
            'tenant_id' => $tenantId,
            'device_id' => $device->id,
            'start_time' => $startedAt,
            'end_time' => now(),
            'records_received' => $counts['received'],
            'records_processed' => $counts['imported'],
            'records_failed' => $counts['unmapped'] + $counts['invalid'],
            'status' => $counts['invalid'] || $counts['unmapped'] ? 'completed_with_errors' : 'completed',
            'remarks' => implode('; ', array_slice(array_unique($errors), 0, 3)) ?: null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('biometric.index')->with('import_result', $counts + [
            'messages' => array_slice(array_unique($errors), 0, 5),
        ]);
    }

    public function export(Request $request)
    {
        $data = $request->validate([
            'device_id' => ['required', 'integer'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $tenantId = $this->tenantId();
        $device = DB::table('biometric_devices')
            ->where('tenant_id', $tenantId)
            ->where('id', $data['device_id'])
            ->first();

        if (!$device) {
            return back()->withErrors(['device_id' => 'Choose a valid device.']);
        }

        $query = DB::table('biometric_logs_processed as processed')
            ->join('users', 'users.id', '=', 'processed.employee_id')
            ->where('processed.tenant_id', $tenantId)
            ->where('processed.device_id', $device->id)
            ->select([
                'processed.biometric_code',
                'users.name as employee_name',
                'processed.punch_time',
                'processed.punch_type',
                'processed.verify_mode',
            ])
            ->orderBy('processed.punch_time');

        if (!empty($data['from'])) {
            $query->whereDate('processed.punch_time', '>=', $data['from']);
        }
        if (!empty($data['to'])) {
            $query->whereDate('processed.punch_time', '<=', $data['to']);
        }

        return response()->streamDownload(function () use ($query, $device) {
            $output = fopen('php://output', 'wb');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['DeviceID', 'EmployeeCode', 'EmployeeName', 'PunchTime', 'PunchState', 'VerifyMode', 'WorkCode']);

            foreach ($query->cursor() as $row) {
                fputcsv($output, [
                    $device->device_code,
                    $row->biometric_code,
                    $row->employee_name,
                    $row->punch_time,
                    strtoupper($row->punch_type),
                    $row->verify_mode,
                    '',
                ]);
            }

            fclose($output);
        }, 'biometric-' . $device->device_code . '-' . now()->format('Ymd-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function tenantId(): int
    {
        return (int) (session('tenant_config.system_config.client_id') ?: 1);
    }

    private function detectDelimiter(string $line): string
    {
        $delimiters = [',' => substr_count($line, ','), ';' => substr_count($line, ';'), "\t" => substr_count($line, "\t"), '|' => substr_count($line, '|')];
        arsort($delimiters);

        return (string) array_key_first($delimiters);
    }

    private function looksLikeHeader(array $cells): bool
    {
        $headerWords = ['employee', 'empcode', 'empid', 'user', 'userid', 'pin', 'enroll', 'biometric', 'badge', 'person', 'staff', 'punch', 'check', 'datetime', 'timestamp', 'date', 'time', 'state', 'direction', 'verify', 'device', 'name'];
        foreach ($cells as $cell) {
            $value = strtolower(preg_replace('/[^a-z]/i', '', (string) $cell));
            foreach ($headerWords as $word) {
                if (str_contains($value, $word)) return true;
            }
        }
        return false;
    }

    private function inferHeaderlessColumns(array $cells): array
    {
        $time = $type = null;
        $idCandidates = [];
        foreach ($cells as $index => $cell) {
            $value = trim((string) $cell);
            if ($value === '') continue;
            if ($this->normalizePunchType($value) !== null) {
                $type ??= $index;
                continue;
            }
            if (preg_match('/^\d{1,4}[.\/-]\d{1,2}[.\/-]\d{1,4}(?:[ T]\d{1,2}:\d{2}(?::\d{2})?)?$/', $value)) {
                $time ??= $index;
                continue;
            }
            if (preg_match('/^[A-Za-z0-9_-]{1,64}$/', $value)) $idCandidates[] = $index;
        }
        return ['employee' => count($idCandidates) === 1 ? $idCandidates[0] : null, 'time' => $time, 'type' => $type];
    }

    private function resolveColumn(array $headers, ?string $requested, array $aliases): ?int
    {
        $normalize = fn ($value) => preg_replace('/[^a-z0-9]/', '', strtolower(trim((string) $value)));

        if ($requested) {
            $requested = $normalize($requested);
            if (preg_match('/^(?:column)?(\d+)$/', $requested, $match)) {
                $position = (int) $match[1] - 1;
                return array_key_exists($position, $headers) ? $position : null;
            }
            foreach ($headers as $index => $header) {
                if ($normalize($header) === $requested) {
                    return $index;
                }
            }
        }

        $normalizedAliases = array_map($normalize, $aliases);
        foreach ($headers as $index => $header) {
            if (in_array($normalize($header), $normalizedAliases, true)) {
                return $index;
            }
        }

        foreach ($headers as $index => $header) {
            $normalized = $normalize($header);
            foreach ($normalizedAliases as $alias) {
                if (strlen($alias) >= 5 && str_contains($normalized, $alias)) return $index;
            }
        }

        return null;
    }

    private function normalizePunchType(string $value): ?string
    {
        $value = strtoupper(str_replace([' ', '-'], '_', trim($value)));

        if (in_array($value, ['IN', 'CHECK_IN', 'CHECKIN', 'BREAK_IN', 'ARRIVAL', 'ENTRY', '0', '3'], true)) {
            return 'in';
        }

        if (in_array($value, ['OUT', 'CHECK_OUT', 'CHECKOUT', 'BREAK_OUT', 'DEPARTURE', 'EXIT', '1', '2'], true)) {
            return 'out';
        }

        return null;
    }
}
