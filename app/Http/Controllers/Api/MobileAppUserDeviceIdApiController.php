<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MobileAppUserDeviceId;
use App\Models\Notification;
use App\Mail\MobileDeviceRegistrationMail;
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
                'errors'  => $validator->errors()
            ], 422);
        }

        try {

            // Check tenant database configuration
            if (!config('database.connections.tenant.database')) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Tenant database is not configured.'
                ], 400);
            }

            // Verify tenant client ID
            $clientId = $request->attributes->get('client_id');

            if (!$clientId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Tenant client ID not found.'
                ], 401);
            }

            // Find employee
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Email does not exist.'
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
                ]
            ], 200);

        } catch (Throwable $e) {

            logger()->error('Mobile device registration failed', [
                'message' => $e->getMessage(),
                'email'   => $request->email,
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save notification and send approval email to IT Admins.
     *
     * To: All IT Admin users
     * CC: Attendance Notification Email + Employee Email
     */
    private function notifyAdmins($device, $employee, $operation)
    {
        try {

            // Fetch all users having exact role: it admin
            $itAdmins = User::all()->filter(function ($user) {
                return $user->hasRole('it admin');
            })->values();

            // Check if IT Admin users exist
            if ($itAdmins->isEmpty()) {

                logger()->warning('No IT Admin found for mobile device approval.', [
                    'employee_id'  => $employee->id,
                    'checked_role' => 'it admin',
                ]);

                return;
            }

            logger()->info('IT Admin users found for mobile device approval.', [
                'admin_count' => $itAdmins->count(),
                'admin_ids'   => $itAdmins->pluck('id')->all(),
            ]);

            // Get attendance notification email from tenant configuration
            $tenantConfig =
                session('tenant_config.system_config')
                ?? session('tenant_config')
                ?? [];

            $attendanceNotificationEmail =
                $tenantConfig['attendance_notification_email'] ?? null;

            // Prepare CC recipients
            $cc = array_values(array_unique(array_filter([
                $attendanceNotificationEmail,
                $employee->email,
            ])));

            foreach ($itAdmins as $itAdmin) {

                // Save database notification for IT Admin
                try {

                    Notification::create([
                        'app_id'      => $device->app_id,
                        'title'       => 'Mobile Device Approval Required',
                        'description' => $employee->name
                            . ' has '
                            . ($operation === 'updated'
                                ? 'updated'
                                : 'registered')
                            . ' a mobile device. Please review and approve it.',
                        'type'        => 'punch',
                        'category'    => 'action',
                        'read'        => 'no',
                        'deleted'     => 'no',
                        'created_by'  => $itAdmin->id,
                        'updated_by'  => $employee->id,
                    ]);

                    logger()->info('IT Admin mobile device notification saved.', [
                        'it_admin_id' => $itAdmin->id,
                    ]);

                } catch (Throwable $e) {

                    logger()->error('IT Admin mobile device notification save failed.', [
                        'it_admin_id' => $itAdmin->id,
                        'message'     => $e->getMessage(),
                    ]);
                }

                // Send email to IT Admin
                try {

                    if (!empty($itAdmin->email)) {

                        app(MailService::class)->send(
                            $itAdmin->email,
                            new MobileDeviceRegistrationMail(
                                $device,
                                $employee,
                                $operation
                            ),
                            null,
                            null,
                            $cc
                        );

                        logger()->info('Mobile device registration email dispatched.', [
                            'it_admin_id' => $itAdmin->id,
                            'email'       => $itAdmin->email,
                        ]);

                    } else {

                        logger()->warning('IT Admin email not found.', [
                            'it_admin_id' => $itAdmin->id,
                        ]);
                    }

                } catch (Throwable $e) {

                    logger()->error('Mobile device registration email to IT Admin failed.', [
                        'it_admin_id' => $itAdmin->id,
                        'email'       => $itAdmin->email,
                        'message'     => $e->getMessage(),
                    ]);
                }
            }

        } catch (Throwable $e) {

            logger()->error('Mobile device IT Admin notification process failed.', [
                'message' => $e->getMessage(),
            ]);
        }
    }
}