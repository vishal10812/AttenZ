<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserFaceRecognition;
use Illuminate\Http\JsonResponse;
use App\Services\ApiFileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Notification;
use App\Services\MailService;
use Throwable;
use Exception;

class FaceRecognitionApiController extends Controller
{
    /**
     * POST API: Save or Update Face Recognition Vector Data by User ID.
     *
     * Expected parameters:
     * - user_id (required, exists:users,id)
     * - face_vector (required, string)
     * - status (optional, in:submitted,approved,rejected - default: submitted)
     * - created_by (optional, nullable)
     * - updated_by (optional, nullable)
     */
    // public function store(Request $request): JsonResponse
    // {
    //     $validator = Validator::make($request->all(), [
    //         'user_id'     => ['required', 'integer', 'exists:users,id'],
    //         'face_vector' => ['required', 'string'],
    //         'status'      => ['nullable', 'string', 'in:submitted,approved,rejected'],
    //         'created_by'  => ['nullable', 'integer', 'exists:users,id'],
    //         'updated_by'  => ['nullable', 'integer', 'exists:users,id'],
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Validation failed.',
    //             'errors'  => $validator->errors(),
    //         ], 422);
    //     }

    //     try {
    //         $userId = (int) $request->input('user_id');
    //         $user = User::find($userId);

    //         if (!$user) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => "User not found for ID: {$userId}",
    //             ], 404);
    //         }

    //         $currentAuthId = null;
    //         try {
    //             $currentAuthId = auth()->id();
    //         } catch (\Throwable $th) {
    //             $currentAuthId = null;
    //         }

    //         $createdBy = $request->input('created_by') ?: ($currentAuthId ?: $userId);
    //         $updatedBy = $request->input('updated_by') ?: ($currentAuthId ?: $userId);
    //         $status = $request->input('status', 'submitted');

    //         // Update existing or create new record for user_id
    //         $faceRecord = UserFaceRecognition::updateOrCreate(
    //             ['user_id' => $userId],
    //             [
    //                 'face_vector' => $request->input('face_vector'),
    //                 'status'      => $status,
    //                 'created_by'  => $createdBy,
    //                 'updated_by'  => $updatedBy,
    //             ]
    //         );

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Face recognition data saved successfully.',
    //             'data'    => [
    //                 'id'          => (int) $faceRecord->id,
    //                 'user_id'     => (int) $faceRecord->user_id,
    //                 'user_name'   => $user->name,
    //                 'face_vector' => $faceRecord->face_vector,
    //                 'status'      => $faceRecord->status,
    //                 'created_by'  => $faceRecord->created_by ? (int) $faceRecord->created_by : null,
    //                 'updated_by'  => $faceRecord->updated_by ? (int) $faceRecord->updated_by : null,
    //                 'created_at'  => $faceRecord->created_at ? $faceRecord->created_at->toDateTimeString() : null,
    //                 'updated_at'  => $faceRecord->updated_at ? $faceRecord->updated_at->toDateTimeString() : null,
    //             ],
    //         ], 200);

    //     } catch (Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to save face recognition data.',
    //             'error'   => config('app.debug') ? $e->getMessage() : null,
    //         ], 500);
    //     }
    // }
    
    

// public function store(Request $request): JsonResponse
// {
//     $validator = Validator::make($request->all(), [
//         'user_id'     => ['required', 'integer', 'exists:users,id'],
//         'face_vector' => ['required', 'string'],
//         'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
//         'status'      => ['nullable', 'string', 'in:submitted,approved,rejected'],
//         'created_by'  => ['nullable', 'integer', 'exists:users,id'],
//         'updated_by'  => ['nullable', 'integer', 'exists:users,id'],
//     ]);

//     if ($validator->fails()) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Validation failed.',
//             'errors'  => $validator->errors(),
//         ], 422);
//     }

//     try {
//         $userId = (int) $request->input('user_id');
//         $user = User::find($userId);

//         if (!$user) {
//             return response()->json([
//                 'success' => false,
//                 'message' => "User not found for ID: {$userId}",
//             ], 404);
//         }

//         $currentAuthId = null;

//         try {
//             $currentAuthId = auth()->id();
//         } catch (\Throwable $th) {
//             $currentAuthId = null;
//         }

//         $createdBy = $request->input('created_by') ?: ($currentAuthId ?: $userId);
//         $updatedBy = $request->input('updated_by') ?: ($currentAuthId ?: $userId);
//         $status = $request->input('status', 'submitted');

//         // Preserve existing image path if no new image is uploaded
//         $imgPath = UserFaceRecognition::where('user_id', $userId)
//             ->value('img_path');

//         // Upload image using ApiFileUploadService
//         if ($request->hasFile('image')) {
//             $imgPath = app(ApiFileUploadService::class)->upload(
//                 $request->file('image'),
//                 'face_images',
//                 'public'
//             );

//             logger()->info('Face image upload result', [
//                 'user_id' => $userId,
//                 'img_path' => $imgPath,
//                 'file_exists' => !empty($imgPath)
//                     ? \Illuminate\Support\Facades\Storage::disk('public')->exists($imgPath)
//                     : false,
//             ]);

//             if (empty($imgPath)) {
//                 throw new \RuntimeException(
//                     'Image upload service did not return a file path.'
//                 );
//             }
//         }

//         // Update existing or create new record
//         $faceRecord = UserFaceRecognition::updateOrCreate(
//             ['user_id' => $userId],
//             [
//                 'face_vector' => $request->input('face_vector'),
//                 'img_path'    => $imgPath,
//                 'status'      => $status,
//                 'created_by'  => $createdBy,
//                 'updated_by'  => $updatedBy,
//             ]
//         );
          
          
//           logger()->info('Face image database verification', [
//     'database' => $faceRecord->getConnection()->getDatabaseName(),
//     'table' => $faceRecord->getTable(),
//     'img_path_variable' => $imgPath,
//     'img_path_model' => $faceRecord->img_path,
//     'img_path_raw' => $faceRecord->getRawOriginal('img_path'),
//     'fillable' => $faceRecord->getFillable(),
// ]);

// $faceRecord->refresh();

// logger()->info('Face image after refresh', [
//     'database' => $faceRecord->getConnection()->getDatabaseName(),
//     'img_path' => $faceRecord->getRawOriginal('img_path'),
// ]);
//         // Reload the saved record from the database
//         $faceRecord->refresh();

//         logger()->info('Face recognition database result', [
//             'record_id' => $faceRecord->id,
//             'user_id'   => $faceRecord->user_id,
//             'img_path'  => $faceRecord->img_path,
//         ]);

//         return response()->json([
//             'success' => true,
//             'message' => 'Face recognition data saved successfully.',
//             'data'    => [
//                 'id'          => (int) $faceRecord->id,
//                 'user_id'     => (int) $faceRecord->user_id,
//                 'user_name'   => $user->name,
//                 'face_vector' => $faceRecord->face_vector,
//                 'img_path'    => $faceRecord->img_path,
//                 'status'      => $faceRecord->status,
//                 'created_by'  => $faceRecord->created_by
//                     ? (int) $faceRecord->created_by
//                     : null,
//                 'updated_by'  => $faceRecord->updated_by
//                     ? (int) $faceRecord->updated_by
//                     : null,
//                 'created_at'  => $faceRecord->created_at
//                     ? $faceRecord->created_at->toDateTimeString()
//                     : null,
//                 'updated_at'  => $faceRecord->updated_at
//                     ? $faceRecord->updated_at->toDateTimeString()
//                     : null,
//             ],
//         ], 200);

//     } catch (\Exception $e) {
//         logger()->error('Face recognition save failed', [
//             'user_id' => $request->input('user_id'),
//             'error'   => $e->getMessage(),
//         ]);

//         return response()->json([
//             'success' => false,
//             'message' => 'Failed to save face recognition data.',
//             'error'   => config('app.debug') ? $e->getMessage() : null,
//         ], 500);
//     }
// }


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

        $currentAuthId = null;

        try {
            $currentAuthId = auth()->id();
        } catch (\Throwable $th) {
            $currentAuthId = null;
        }

        $createdBy = $request->input('created_by') ?: ($currentAuthId ?: $userId);
        $updatedBy = $request->input('updated_by') ?: ($currentAuthId ?: $userId);
        $status = $request->input('status', 'submitted');

        // Preserve existing image path if no new image is uploaded
        $imgPath = UserFaceRecognition::where('user_id', $userId)
            ->value('img_path');

        // Upload image using ApiFileUploadService
        if ($request->hasFile('image')) {
            $imgPath = app(ApiFileUploadService::class)->upload(
                $request->file('image'),
                'face_images',
                'public'
            );

            logger()->info('Face image upload result', [
                'user_id' => $userId,
                'img_path' => $imgPath,
                'file_exists' => !empty($imgPath)
                    ? \Illuminate\Support\Facades\Storage::disk('public')->exists($imgPath)
                    : false,
            ]);

            if (empty($imgPath)) {
                throw new \RuntimeException(
                    'Image upload service did not return a file path.'
                );
            }
        }

        // Update existing or create new record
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

        logger()->info('Face image database verification', [
            'database' => $faceRecord->getConnection()->getDatabaseName(),
            'table' => $faceRecord->getTable(),
            'img_path_variable' => $imgPath,
            'img_path_model' => $faceRecord->img_path,
            'img_path_raw' => $faceRecord->getRawOriginal('img_path'),
            'fillable' => $faceRecord->getFillable(),
        ]);

        $faceRecord->refresh();

        logger()->info('Face image after refresh', [
            'database' => $faceRecord->getConnection()->getDatabaseName(),
            'img_path' => $faceRecord->getRawOriginal('img_path'),
        ]);

        // Reload the saved record from the database
        $faceRecord->refresh();

        logger()->info('Face recognition database result', [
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

                logger()->info('IT Admins found for face recognition approval.', [
                    'admin_count' => $itAdmins->count(),
                    'admin_ids' => $itAdmins->pluck('id')->all(),
                ]);

                $tenantConfig =
                    session('tenant_config.system_config')
                    ?? session('tenant_config')
                    ?? [];

                $attendanceNotificationEmail =
                    $tenantConfig['attendance_notification_email'] ?? null;

                $cc = array_values(array_unique(array_filter([
                    $attendanceNotificationEmail,
                    $user->email,
                ])));

                foreach ($itAdmins as $itAdmin) {

                    // Database notification
                    try {
                        Notification::create([
                            'app_id' => null,
                            'title' => 'Face Recognition Approval Required',
                            'description' => $user->name
                                . ' has submitted face recognition data. '
                                . 'Please review and approve or reject it.',
                            'type' => 'punch',
                            'category' => 'action',
                            'read' => 'no',
                            'deleted' => 'no',
                            'created_by' => $itAdmin->id,
                            'updated_by' => $user->id,
                        ]);

                        logger()->info('Face recognition notification saved.', [
                            'it_admin_id' => $itAdmin->id,
                            'employee_id' => $user->id,
                        ]);

                    } catch (Throwable $e) {
                        logger()->error('Face recognition notification save failed.', [
                            'it_admin_id' => $itAdmin->id,
                            'error' => $e->getMessage(),
                        ]);
                    }

                    // Email notification
                    try {
                        if (!empty($itAdmin->email)) {

                            $subject = 'Face Recognition Approval Required';

                            $html = '
                                <h3>Face Recognition Approval Required</h3>
                                <p>Hello ' . e($itAdmin->name) . ',</p>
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
                                $itAdmin->email,
                                null,
                                $subject,
                                $html,
                                $cc
                            );

                            logger()->info('Face recognition email dispatched.', [
                                'it_admin_id' => $itAdmin->id,
                                'email' => $itAdmin->email,
                            ]);

                        } else {
                            logger()->warning('IT Admin email not found.', [
                                'it_admin_id' => $itAdmin->id,
                            ]);
                        }

                    } catch (Throwable $e) {
                        logger()->error('Face recognition email failed.', [
                            'it_admin_id' => $itAdmin->id,
                            'email' => $itAdmin->email,
                            'error' => $e->getMessage(),
                        ]);
                    }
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
                'created_by'  => $faceRecord->created_by
                    ? (int) $faceRecord->created_by
                    : null,
                'updated_by'  => $faceRecord->updated_by
                    ? (int) $faceRecord->updated_by
                    : null,
                'created_at'  => $faceRecord->created_at
                    ? $faceRecord->created_at->toDateTimeString()
                    : null,
                'updated_at'  => $faceRecord->updated_at
                    ? $faceRecord->updated_at->toDateTimeString()
                    : null,
            ],
        ], 200);

    } catch (\Exception $e) {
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


    
    
    
    

    /**
     * GET API: Retrieve Face Recognition Vector Data by User ID.
     *
     * URL parameters:
     * - user_id (via path /api/v1/face-recognition/{user_id} or query ?user_id=...)
     */
    // public function show(Request $request, $userId = null): JsonResponse
    // {
    //     $targetUserId = $userId ?? $request->query('user_id') ?? $request->input('user_id');

    //     if (empty($targetUserId)) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Please provide a valid user_id parameter.',
    //         ], 422);
    //     }

    //     try {
    //         $faceRecord = UserFaceRecognition::with('user:id,name,email')
    //             ->where('user_id', $targetUserId)
    //             ->latest('id')
    //             ->first();

    //         if (!$faceRecord) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => "Face recognition data not found for user ID: {$targetUserId}",
    //                 'data'    => null,
    //             ], 404);
    //         }

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Face recognition data retrieved successfully.',
    //             'data'    => [
    //                 'id'          => (int) $faceRecord->id,
    //                 'user_id'     => (int) $faceRecord->user_id,
    //                 'user_name'   => $faceRecord->user ? $faceRecord->user->name : null,
    //                 'user_email'  => $faceRecord->user ? $faceRecord->user->email : null,
    //                 'face_vector' => $faceRecord->face_vector,
    //                 'status'      => $faceRecord->status,
    //                 'created_by'  => $faceRecord->created_by ? (int) $faceRecord->created_by : null,
    //                 'updated_by'  => $faceRecord->updated_by ? (int) $faceRecord->updated_by : null,
    //                 'created_at'  => $faceRecord->created_at ? $faceRecord->created_at->toDateTimeString() : null,
    //                 'updated_at'  => $faceRecord->updated_at ? $faceRecord->updated_at->toDateTimeString() : null,
    //             ],
    //         ], 200);

    //     } catch (Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to retrieve face recognition data.',
    //             'error'   => config('app.debug') ? $e->getMessage() : null,
    //         ], 500);
    //     }
    // }
    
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
                'id'                => (int) $faceRecord->id,
                'user_id'           => (int) $faceRecord->user_id,
                'user_name'         => $faceRecord->user ? $faceRecord->user->name : null,
                'user_email'        => $faceRecord->user ? $faceRecord->user->email : null,
                'face_vector'       => $faceRecord->face_vector,
                'img_path' => $faceRecord->img_path,
                'status'            => $faceRecord->status,
                'rejection_reason'  => $faceRecord->status === 'rejected'
                    ? $faceRecord->rejection_reason
                    : null,
                'created_by'        => $faceRecord->created_by ? (int) $faceRecord->created_by : null,
                'updated_by'        => $faceRecord->updated_by ? (int) $faceRecord->updated_by : null,
                'created_at'        => $faceRecord->created_at ? $faceRecord->created_at->toDateTimeString() : null,
                'updated_at'        => $faceRecord->updated_at ? $faceRecord->updated_at->toDateTimeString() : null,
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
    
}