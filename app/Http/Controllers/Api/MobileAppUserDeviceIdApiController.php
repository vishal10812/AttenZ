<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MobileAppUserDeviceId;
use App\Models\Notification;
use App\Models\User;
use App\Services\FirebaseService;
use App\Services\MailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class MobileAppUserDeviceIdApiController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_code'         => 'required|string|max:100',
            'app_id'              => 'required|integer',
            'email'               => 'required|email',
            'device_id'           => 'required|string|max:255',
            'mobile_number'       => 'nullable|string|max:20',
            'mobile_name'         => 'nullable|string|max:100',
            'mobile_model'        => 'nullable|string|max:255',
            'mobile_brand_name'   => 'nullable|string|max:255',
            'app_current_version' => 'nullable|string|max:25',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            // Check tenant database configuration
            if (!config('database.connections.tenant.database')) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Tenant database is not configured.',
                ], 400);
            }

            // Verify tenant client ID
            $clientId = $request->attributes->get('client_id');

            if (!$clientId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Tenant client ID not found.',
                ], 401);
            }

            // Find employee
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Email does not exist.',
                ], 404);
            }

            // Find existing device for this employee and app
            $device = MobileAppUserDeviceId::where('app_id', $request->app_id)
                ->where('user_id', $user->id)
                ->first();

            if ($device) {
                // Update existing device
                $device->device_id = $request->device_id;

                if ($request->has('mobile_number')) {
                    $device->mobile_number = $request->input('mobile_number');
                }
                if ($request->has('mobile_name')) {
                    $device->mobile_name = $request->input('mobile_name');
                }
                if ($request->has('mobile_model')) {
                    $device->mobile_model = $request->input('mobile_model');
                }
                if ($request->has('mobile_brand_name')) {
                    $device->mobile_brand_name = $request->input('mobile_brand_name');
                }
                if ($request->has('app_current_version')) {
                    $device->app_current_version = $request->input('app_current_version');
                }

                $device->active = 'pending_approval';
                $device->updated_by = $user->id;
                $device->save();

                $message = 'Device ID updated successfully.';
                $operation = 'updated';
            } else {
                // Create new device
                $device = MobileAppUserDeviceId::create([
                    'app_id'              => $request->app_id,
                    'user_id'             => $user->id,
                    'device_id'           => $request->device_id,
                    'mobile_number'       => $request->input('mobile_number'),
                    'mobile_name'         => $request->input('mobile_name'),
                    'mobile_model'        => $request->input('mobile_model'),
                    'mobile_brand_name'   => $request->input('mobile_brand_name'),
                    'app_current_version' => $request->input('app_current_version'),
                    'active'              => 'pending_approval',
                    'created_by'          => $user->id,
                    'updated_by'          => $user->id,
                ]);

                $message = 'Device ID saved successfully.';
                $operation = 'registered';
            }

            // Notify all IT Admin users
            $this->notifyAdmins($device, $user, $operation);

            return response()->json([
                'status'  => true,
                'message' => $message,
                'data'    => [
                    'id'                  => $device->id,
                    'app_id'              => $device->app_id,
                    'user_id'             => $device->user_id,
                    'email'               => $user->email,
                    'device_id'           => $device->device_id,
                    'mobile_number'       => $device->mobile_number,
                    'mobile_name'         => $device->mobile_name,
                    'mobile_model'        => $device->mobile_model,
                    'mobile_brand_name'   => $device->mobile_brand_name,
                    'app_current_version' => $device->app_current_version,
                    'active'              => $device->active,
                ],
            ], 200);
        } catch (Throwable $e) {
            logger()->error('Mobile device registration failed', [
                'message' => $e->getMessage(),
                'email'   => $request->email,
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Save notification for all IT Admins and send ONE email with all IT Admins in TO and others in CC.
     */
    private function notifyAdmins($device, $employee, $operation)
    {
        try {
            $itAdmins = User::all()->filter(function ($user) {
                return $user->hasRole('it admin');
            })->values();

            if ($itAdmins->isEmpty()) {
                logger()->warning('No IT Admin found for mobile device approval.', [
                    'employee_id'  => $employee->id,
                    'checked_role' => 'it admin',
                ]);
                return;
            }

            $tenantConfig = session('tenant_config') ?? [];
            $systemConfig = (array) data_get($tenantConfig, 'system_config', $tenantConfig);
            $attendanceNotificationEmail = $systemConfig['attendance_notification_email'] ?? null;

            // All valid unique IT Admin emails in TO
            $toEmails = $itAdmins
                ->pluck('email')
                ->filter(fn ($email) => !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL))
                ->map(fn ($email) => trim($email))
                ->unique(fn ($email) => strtolower($email))
                ->values()
                ->all();

            $toLower = array_map('strtolower', $toEmails);

            // Remaining recipients (attendance notification + employee email) in CC
            $cc = [];
            foreach ([$attendanceNotificationEmail, $employee->email] as $email) {
                if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }
                $email = trim($email);
                $key = strtolower($email);
                if (!in_array($key, $toLower, true) && !isset($cc[$key])) {
                    $cc[$key] = $email;
                }
            }
            $cc = array_values($cc);

            // Database notification for every IT Admin
            foreach ($itAdmins as $itAdmin) {
                try {
                    Notification::create([
                        'app_id'      => $device->app_id,
                        'title'       => 'Mobile Device Approval Required',
                        'description' => $employee->name
                            . ' has '
                            . ($operation === 'updated' ? 'updated' : 'registered')
                            . ' a mobile device. Please review and approve it.',
                        'type'        => 'punch',
                        'category'    => 'action',
                        'read'        => 'no',
                        'deleted'     => 'no',
                        'created_by'  => $itAdmin->id,
                        'updated_by'  => $employee->id,
                    ]);
                } catch (Throwable $e) {
                    logger()->error('IT Admin mobile device notification save failed.', [
                        'it_admin_id' => $itAdmin->id,
                        'message'     => $e->getMessage(),
                    ]);
                }
            }

            // Send single email with ALL IT Admins in TO and others in CC
            if (!empty($toEmails)) {
                try {
                    $subject = 'Mobile Device Approval Required';
                    $deviceName = data_get($device, 'mobile_name') ?: data_get($device, 'device_name', 'N/A');

                    $html = '
                        <h3>Mobile Device Approval Required</h3>
                        <p>Hello IT Admin Team,</p>
                        <p>A new mobile device registration request has been '
                            . ($operation === 'updated' ? 'updated.' : 'submitted.') . '</p>
                        <table border="1" cellpadding="8" cellspacing="0">
                            <tr><th align="left">Employee Name</th><td>' . e($employee->name) . '</td></tr>
                            <tr><th align="left">Employee Email</th><td>' . e($employee->email) . '</td></tr>
                            <tr><th align="left">Device ID</th><td>' . e(data_get($device, 'device_id', 'N/A')) . '</td></tr>
                            <tr><th align="left">Device Name</th><td>' . e($deviceName) . '</td></tr>
                            <tr><th align="left">Operation</th><td>' . e(ucfirst($operation)) . '</td></tr>
                        </table>
                        <p>Please review this request from the admin panel.</p>
                    ';

                    app(MailService::class)->send(
                        $toEmails,
                        null,
                        $subject,
                        $html,
                        $cc
                    );

                    logger()->info('Mobile device single email dispatched.', [
                        'to'          => $toEmails,
                        'cc'          => $cc,
                        'employee_id' => $employee->id,
                    ]);
                } catch (Throwable $e) {
                    logger()->error('Mobile device registration email failed.', [
                        'to'      => $toEmails,
                        'cc'      => $cc,
                        'message' => $e->getMessage(),
                    ]);
                }
            } else {
                logger()->warning('No valid IT Admin email found.', [
                    'employee_id' => $employee->id,
                ]);
            }

            /*
             * Send Firebase push notification to all IT Admins with FCM token
             */
            try {
                $adminTokens = $itAdmins
                    ->pluck('fcm_token')
                    ->filter(function ($token) {
                        return !empty(trim((string) $token));
                    })
                    ->map(function ($token) {
                        return trim((string) $token);
                    })
                    ->unique()
                    ->values()
                    ->all();

                if (!empty($adminTokens)) {
                    $fcmResult = app(FirebaseService::class)->sendToMany(
                        $adminTokens,
                        'Mobile Device Approval Required',
                        $employee->name
                            . ' has '
                            . ($operation === 'updated' ? 'updated' : 'registered')
                            . ' a mobile device. Please review and approve it.',
                        [
                            'type'        => 'mobile_device',
                            'operation'   => (string) $operation,
                            'user_id'     => (string) $employee->id,
                            'device_id'   => (string) data_get($device, 'device_id', ''),
                            'record_id'   => (string) $device->id,
                        ]
                    );

                    logger()->info('Mobile device Firebase push notification dispatched.', [
                        'token_count' => count($adminTokens),
                        'employee_id' => $employee->id,
                        'result'      => $fcmResult,
                    ]);
                } else {
                    logger()->info('No IT Admin FCM tokens found for mobile device push notification.', [
                        'employee_id' => $employee->id,
                    ]);
                }
            } catch (Throwable $e) {
                logger()->error('Mobile device Firebase push notification failed.', [
                    'employee_id' => $employee->id,
                    'message'     => $e->getMessage(),
                ]);
            }
        } catch (Throwable $e) {
            logger()->error('Mobile device IT Admin notification process failed.', [
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function getPendingDeviceRequests(Request $request)
    {
        try {
            $requests = MobileAppUserDeviceId::where('active', 'pending_approval')
                ->orderBy('created_at', 'desc')
                ->get();

            $userIds = $requests->pluck('user_id')->unique();

            $users = User::whereIn('id', $userIds)
                ->get()
                ->keyBy('id');

            $data = $requests->map(function ($device) use ($users) {
                $user = $users->get($device->user_id);

                return [
                    'id'                  => $device->id,
                    'app_id'              => $device->app_id,
                    'user_id'             => $device->user_id,
                    'employee_name'       => $user->name ?? null,
                    'employee_email'      => $user->email ?? null,
                    'device_id'           => $device->device_id,
                    'mobile_number'       => $device->mobile_number,
                    'mobile_name'         => $device->mobile_name,
                    'mobile_model'        => $device->mobile_model,
                    'mobile_brand_name'   => $device->mobile_brand_name,
                    'app_current_version' => $device->app_current_version,
                    'status'              => $device->active,
                    'created_at'          => $device->created_at,
                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Pending device requests fetched successfully.',
                'count'   => $data->count(),
                'data'    => $data,
            ], 200);
        } catch (Throwable $e) {
            logger()->error('Pending device requests fetch failed.', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function updateDeviceApproval(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
            'status'  => 'required|in:approved,rejected',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $user = auth()->user();

            if (
                !$user ||
                (!$user->hasRole('admin') && !$user->hasRole('it admin'))
            ) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized.',
                ], 403);
            }

            $device = MobileAppUserDeviceId::where('user_id', $request->user_id)
                ->where('active', 'pending_approval')
                ->first();

            if (!$device) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Pending device request not found for this user.',
                ], 404);
            }

            // Approved = yes, Rejected = no
            $device->active = $request->status === 'approved' ? 'yes' : 'no';
            $device->updated_by = $user->id;
            $device->save();

            return response()->json([
                'status'  => true,
                'message' => 'Device request ' . $request->status . ' successfully.',
                'data'    => [
                    'user_id'    => $device->user_id,
                    'device_id'  => $device->device_id,
                    'active'     => $device->active,
                    'updated_by' => $user->id,
                ],
            ], 200);
        } catch (Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
