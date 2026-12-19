<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Models\UserFaceRecognition;
use App\Services\ApiFileUploadService;
use App\Services\FirebaseService;
use App\Services\MailService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Throwable;

class FaceRecognitionApiController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id'     => ['required', 'integer', 'exists:users,id'],
            'face_vector' => ['required', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status'      => ['nullable', 'string', 'in:submitted,approved,rejected'],
            'created_by'  => ['nullable', 'integer', 'exists:users,id'],
            'updated_by'  => ['nullable', 'integer', 'exists:users,id'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $userId = (int) $request->input('user_id');
            $user = User::find($userId);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => "User not found for ID: {$userId}",
                ], 404);
            }

            $currentAuthId = auth()->id();

            $createdBy = $request->input('created_by') ?: ($currentAuthId ?: $userId);
            $updatedBy = $request->input('updated_by') ?: ($currentAuthId ?: $userId);
            $status = $request->input('status', 'submitted');

            // Preserve existing image path
            $imgPath = UserFaceRecognition::where('user_id', $userId)->value('img_path');

            // Upload image
            if ($request->hasFile('image')) {
                $imgPath = app(ApiFileUploadService::class)->upload(
                    $request->file('image'),
                    'face_images',
                    'public'
                );

                logger()->info('Face image upload result', [
                    'user_id'     => $userId,
                    'img_path'    => $imgPath,
                    'file_exists' => !empty($imgPath)
                        ? Storage::disk('public')->exists($imgPath)
                        : false,
                ]);

                if (empty($imgPath)) {
                    throw new \RuntimeException('Image upload service did not return a file path.');
                }
            }

            // Save face recognition record
            $faceRecord = UserFaceRecognition::updateOrCreate(
                ['user_id' => $userId],
                [
                    'face_vector' => $request->input('face_vector'),
                    'img_path'    => $imgPath,
                    'status'      => $status,
                    'created_by'  => $createdBy,
                    'updated_by'  => $updatedBy,
                ]
            );

            $faceRecord->refresh();

            logger()->info('Face recognition database result', [
                'database'  => $faceRecord->getConnection()->getDatabaseName(),
                'record_id' => $faceRecord->id,
                'user_id'   => $faceRecord->user_id,
                'img_path'  => $faceRecord->img_path,
            ]);

            /*
             * Notify all IT Admins
             */
            try {
                $itAdmins = User::all()->filter(function ($admin) {
                    return $admin->hasRole('it admin');
                })->values();

                if ($itAdmins->isEmpty()) {
                    logger()->warning('No IT Admin found for face recognition approval.', [
                        'employee_id' => $user->id,
                    ]);
                } else {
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
                    foreach ([$attendanceNotificationEmail, $user->email] as $email) {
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

                    // Create database notification for every IT Admin
                    foreach ($itAdmins as $itAdmin) {
                        try {
                            Notification::create([
                                'app_id'      => null,
                                'title'       => 'Face Recognition Approval Required',
                                'description' => $user->name
                                    . ' has submitted face recognition data. '
                                    . 'Please review and approve or reject it.',
                                'type'        => 'punch',
                                'category'    => 'action',
                                'read'        => 'no',
                                'deleted'     => 'no',
                                'created_by'  => $itAdmin->id,
                                'updated_by'  => $user->id,
                            ]);
                        } catch (Throwable $e) {
                            logger()->error('Face recognition notification save failed.', [
                                'it_admin_id' => $itAdmin->id,
                                'error'       => $e->getMessage(),
                            ]);
                        }
                    }

                    // Send single email with ALL IT Admins in TO and others in CC
                    if (!empty($toEmails)) {
                        try {
                            $subject = 'Face Recognition Approval Required';

                            $html = '
                                <h3>Face Recognition Approval Required</h3>
                                <p>Hello IT Admin Team,</p>
                                <p>A new face recognition request has been submitted.</p>
                                <table border="1" cellpadding="8" cellspacing="0">
                                    <tr>
                                        <th align="left">Employee Name</th>
                                        <td>' . e($user->name) . '</td>
                                    </tr>
                                    <tr>
                                        <th align="left">Employee Email</th>
                                        <td>' . e($user->email) . '</td>
                                    </tr>
                                    <tr>
                                        <th align="left">Face Record ID</th>
                                        <td>' . e($faceRecord->id) . '</td>
                                    </tr>
                                    <tr>
                                        <th align="left">Status</th>
                                        <td>' . e($faceRecord->status) . '</td>
                                    </tr>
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

                            logger()->info('Face recognition single email dispatched.', [
                                'to'          => $toEmails,
                                'cc'          => $cc,
                                'employee_id' => $user->id,
                            ]);
                        } catch (Throwable $e) {
                            logger()->error('Face recognition email failed.', [
                                'to'    => $toEmails,
                                'cc'    => $cc,
                                'error' => $e->getMessage(),
                            ]);
                        }
                    } else {
                        logger()->warning('No valid IT Admin email found.');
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
                                'Face Recognition Approval Required',
                                $user->name . ' has submitted face recognition data. Please review and approve or reject it.',
                                [
                                    'type'           => 'face_recognition',
                                    'status'         => (string) $faceRecord->status,
                                    'user_id'        => (string) $user->id,
                                    'face_record_id' => (string) $faceRecord->id,
                                ]
                            );

                            logger()->info('Face recognition Firebase push notification dispatched.', [
                                'token_count' => count($adminTokens),
                                'employee_id' => $user->id,
                                'result'      => $fcmResult,
                            ]);
                        } else {
                            logger()->info('No IT Admin FCM tokens found for face recognition push notification.', [
                                'employee_id' => $user->id,
                            ]);
                        }
                    } catch (Throwable $e) {
                        logger()->error('Face recognition Firebase push notification failed.', [
                            'employee_id' => $user->id,
                            'error'       => $e->getMessage(),
                        ]);
                    }
                }
            } catch (Throwable $e) {
                logger()->error('Face recognition IT Admin notification process failed.', [
                    'error' => $e->getMessage(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Face recognition data saved successfully.',
                'data'    => [
                    'id'          => (int) $faceRecord->id,
                    'user_id'     => (int) $faceRecord->user_id,
                    'user_name'   => $user->name,
                    'face_vector' => $faceRecord->face_vector,
                    'img_path'    => $faceRecord->img_path,
                    'status'      => $faceRecord->status,
                    'created_by'  => $faceRecord->created_by ? (int) $faceRecord->created_by : null,
                    'updated_by'  => $faceRecord->updated_by ? (int) $faceRecord->updated_by : null,
                    'created_at'  => $faceRecord->created_at ? $faceRecord->created_at->toDateTimeString() : null,
                    'updated_at'  => $faceRecord->updated_at ? $faceRecord->updated_at->toDateTimeString() : null,
                ],
            ], 200);
        } catch (Throwable $e) {
            logger()->error('Face recognition save failed', [
                'user_id' => $request->input('user_id'),
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to save face recognition data.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function show(Request $request, $userId = null): JsonResponse
    {
        $targetUserId = $userId ?? $request->query('user_id') ?? $request->input('user_id');

        if (empty($targetUserId)) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid user_id parameter.',
            ], 422);
        }

        try {
            $faceRecord = UserFaceRecognition::with('user:id,name,email')
                ->where('user_id', $targetUserId)
                ->latest('id')
                ->first();

            if (!$faceRecord) {
                return response()->json([
                    'success' => false,
                    'message' => "Face recognition data not found for user ID: {$targetUserId}",
                    'data'    => null,
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Face recognition data retrieved successfully.',
                'data'    => [
                    'id'               => (int) $faceRecord->id,
                    'user_id'          => (int) $faceRecord->user_id,
                    'user_name'        => $faceRecord->user ? $faceRecord->user->name : null,
                    'user_email'       => $faceRecord->user ? $faceRecord->user->email : null,
                    'face_vector'      => $faceRecord->face_vector,
                    'img_path'         => $faceRecord->img_path,
                    'status'           => $faceRecord->status,
                    'rejection_reason' => $faceRecord->status === 'rejected'
                        ? $faceRecord->rejection_reason
                        : null,
                    'created_by'       => $faceRecord->created_by ? (int) $faceRecord->created_by : null,
                    'updated_by'       => $faceRecord->updated_by ? (int) $faceRecord->updated_by : null,
                    'created_at'       => $faceRecord->created_at ? $faceRecord->created_at->toDateTimeString() : null,
                    'updated_at'       => $faceRecord->updated_at ? $faceRecord->updated_at->toDateTimeString() : null,
                ],
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve face recognition data.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function getPendingFaceRequests(): JsonResponse
    {
        try {
            $authUser = auth()->user();

            if (
                !$authUser ||
                (!$authUser->hasRole('admin') && !$authUser->hasRole('it admin'))
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized.',
                ], 403);
            }

            $requests = UserFaceRecognition::with('user:id,name,email')
                ->where('status', 'submitted')
                ->latest('id')
                ->get();

            $data = $requests->map(function ($face) {
                return [
                    'id'             => $face->id,
                    'user_id'        => $face->user_id,
                    'employee_name'  => $face->user->name ?? null,
                    'employee_email' => $face->user->email ?? null,
                    'face_vector'    => $face->face_vector,
                    'img_path'       => $face->img_path,
                    'status'         => $face->status,
                    'created_at'     => $face->created_at,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Pending face requests fetched successfully.',
                'count'   => $data->count(),
                'data'    => $data,
            ], 200);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch pending face requests.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function updateFaceApproval(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id'          => 'required|integer|exists:users,id',
            'status'           => 'required|in:approved,rejected',
            'rejection_reason' => 'required_if:status,rejected|nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $authUser = auth()->user();

            if (
                !$authUser ||
                (!$authUser->hasRole('admin') && !$authUser->hasRole('it admin'))
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized.',
                ], 403);
            }

            $faceRecord = UserFaceRecognition::where('user_id', $request->user_id)
                ->where('status', 'submitted')
                ->first();

            if (!$faceRecord) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pending face request not found for this user.',
                ], 404);
            }

            $faceRecord->status = $request->status;
            $faceRecord->rejection_reason = $request->status === 'rejected'
                ? $request->rejection_reason
                : null;

            $faceRecord->updated_by = $authUser->id;
            $faceRecord->save();

            return response()->json([
                'success' => true,
                'message' => 'Face recognition request ' . $request->status . ' successfully.',
                'data'    => [
                    'user_id'          => $faceRecord->user_id,
                    'status'           => $faceRecord->status,
                    'rejection_reason' => $faceRecord->rejection_reason,
                    'updated_by'       => $faceRecord->updated_by,
                ],
            ], 200);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update face approval.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
