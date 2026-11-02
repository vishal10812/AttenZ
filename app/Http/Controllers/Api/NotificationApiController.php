<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class NotificationApiController extends Controller
{
    // public function index(Request $request): JsonResponse
    // {
    //     $validator = Validator::make($request->all(), [
    //         'app_id' => ['required', 'integer', 'min:1'],
    //         'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
    //         'page' => ['nullable', 'integer', 'min:1'],
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Validation failed.',
    //             'errors' => $validator->errors(),
    //         ], 422);
    //     }

    //     $user = $request->user();

    //     if (!$user) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Unauthenticated.',
    //         ], 401);
    //     }

    //     $appId = (int) $request->input('app_id');
    //     $perPage = (int) $request->input('per_page', 20);

    //     $notifications = Notification::query()
    //         ->where('app_id', $appId)
    //         ->where('deleted', 'no')
    //         ->where(function ($query) use ($user) {
    //             $query->where('visibility', 'all')
    //                 ->orWhere(function ($subQuery) use ($user) {
    //                     $subQuery->where('visibility', 'creator')
    //                         ->where('created_by', $user->id);
    //                 });
    //         })
    //         ->orderByDesc('created_at')
    //         ->orderByDesc('id')
    //         ->paginate($perPage);

    //     $data = $notifications->getCollection()
    //         ->map(function ($notification) {
    //             return [
    //                 'id' => $notification->id,
    //                 'app_id' => $notification->app_id,
    //                 'title' => $notification->title,
    //                 'description' => $notification->description,
    //                 'type' => $notification->type,
    //                 'category' => $notification->category,
    //                 'visibility' => $notification->visibility,
    //                 'read' => $notification->read,
    //                 'created_by' => $notification->created_by,
    //                 'created_at' => $notification->created_at,
    //                 'updated_by' => $notification->updated_by,
    //                 'updated_at' => $notification->updated_at,
    //             ];
    //         })
    //         ->values();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Notifications fetched successfully.',
    //         'app_id' => $appId,
    //         'count' => $data->count(),
    //         'unread_count' => $data->where('read', 'no')->count(),
    //         'pagination' => [
    //             'current_page' => $notifications->currentPage(),
    //             'per_page' => $notifications->perPage(),
    //             'total' => $notifications->total(),
    //             'last_page' => $notifications->lastPage(),
    //             'next_page_url' => $notifications->nextPageUrl(),
    //             'prev_page_url' => $notifications->previousPageUrl(),
    //         ],
    //         'data' => $data,
    //     ]);
    // }
 
// public function index(Request $request): JsonResponse
// {
//     $validator = Validator::make($request->all(), [
//         'app_id' => ['required', 'integer', 'min:1'],
//         'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
//         'page' => ['nullable', 'integer', 'min:1'],
//     ]);

//     if ($validator->fails()) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Validation failed.',
//             'errors' => $validator->errors(),
//         ], 422);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Logged-in User
//     |--------------------------------------------------------------------------
//     */

//     $user = $request->user();

//     if (!$user) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Unauthenticated.',
//         ], 401);
//     }

//     $appId = (int) $request->input('app_id');
//     $perPage = (int) $request->input('per_page', 20);

//     /*
//     |--------------------------------------------------------------------------
//     | Notification Types
//     |--------------------------------------------------------------------------
//     |
//     | Supported:
//     | - compoff
//     | - wfh
//     | - onduty
//     |
//     */

//     $notificationTypes = [
//         'compoff',
//         'wfh',
//         'onduty',
//     ];

//     /*
//     |--------------------------------------------------------------------------
//     | Fetch Notifications
//     |--------------------------------------------------------------------------
//     |
//     | Employee:
//     | type       = compoff / wfh / onduty
//     | category   = information
//     | created_by = logged-in employee
//     |
//     | Manager:
//     | type       = compoff / wfh / onduty
//     | category   = action
//     | creator.manager_id = logged-in manager
//     |
//     | visibility is NOT used.
//     | recipient_id is NOT used.
//     |
//     */

//     $notifications = Notification::query()
//         ->where('app_id', $appId)
//         ->where('deleted', 'no')
//         ->where(function ($query) use ($user, $notificationTypes) {

//             /*
//             |--------------------------------------------------------------------------
//             | Employee Notifications
//             |--------------------------------------------------------------------------
//             */

//             $query->where(function ($subQuery) use ($user, $notificationTypes) {

//                 $subQuery
//                     ->whereIn('type', $notificationTypes)
//                     ->where('category', 'information')
//                     ->where('created_by', $user->id);

//             })

//             /*
//             |--------------------------------------------------------------------------
//             | Manager Notifications
//             |--------------------------------------------------------------------------
//             */

//             ->orWhere(function ($subQuery) use ($user, $notificationTypes) {

//                 $subQuery
//                     ->whereIn('type', $notificationTypes)
//                     ->where('category', 'action')
//                     ->whereHas('creator', function ($creatorQuery) use ($user) {

//                         $creatorQuery->where(
//                             'manager_id',
//                             $user->id
//                         );

//                     });

//             });

//         })
//         ->orderByDesc('created_at')
//         ->orderByDesc('id')
//         ->paginate($perPage);

//     /*
//     |--------------------------------------------------------------------------
//     | Response Data
//     |--------------------------------------------------------------------------
//     |
//     | visibility and deleted are not returned.
//     |
//     */

//     $data = $notifications->getCollection()
//         ->map(function ($notification) {

//             return [
//                 'id' => $notification->id,
//                 'app_id' => $notification->app_id,
//                 'title' => $notification->title,
//                 'description' => $notification->description,
//                 'type' => $notification->type,
//                 'category' => $notification->category,
//                 'read' => $notification->read,
//                 'created_by' => $notification->created_by,
//                 'created_at' => $notification->created_at,
//                 'updated_by' => $notification->updated_by,
//                 'updated_at' => $notification->updated_at,
//             ];
//         })
//         ->values();

//     /*
//     |--------------------------------------------------------------------------
//     | Response
//     |--------------------------------------------------------------------------
//     */

//     return response()->json([
//         'success' => true,
//         'message' => 'Notifications fetched successfully.',
//         'app_id' => $appId,
//         'user_id' => $user->id,
//         'count' => $data->count(),

//         'unread_count' => $data
//             ->where('read', 'no')
//             ->count(),

//         'pagination' => [
//             'current_page' => $notifications->currentPage(),
//             'per_page' => $notifications->perPage(),
//             'total' => $notifications->total(),
//             'last_page' => $notifications->lastPage(),
//             'next_page_url' => $notifications->nextPageUrl(),
//             'prev_page_url' => $notifications->previousPageUrl(),
//         ],

//         'data' => $data,
//     ]);
// }

public function index(Request $request): JsonResponse
{
    $validator = Validator::make($request->all(), [
        'app_id' => ['required', 'integer', 'min:1'],
        'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        'page' => ['nullable', 'integer', 'min:1'],
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed.',
            'errors' => $validator->errors(),
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | Logged-in User
    |--------------------------------------------------------------------------
    */

    $user = $request->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated.',
        ], 401);
    }

    $appId = (int) $request->input('app_id');

    $perPage = (int) $request->input('per_page', 20);

    $page = (int) $request->input('page', 1);

    /*
    |--------------------------------------------------------------------------
    | Notification Types
    |--------------------------------------------------------------------------
    */

   $notificationTypes = [
    'compoff',
    'leave',
    'performance',
    'punch',
    'generic',
    'wfh',
    'onduty',
];

    /*
    |--------------------------------------------------------------------------
    | Fetch Notifications
    |--------------------------------------------------------------------------
    |
    | Employee:
    | type       = compoff / wfh / onduty
    | category   = information
    | created_by = logged-in employee
    |
    | Manager:
    | type       = compoff / wfh / onduty
    | category   = action
    | creator.manager_id = logged-in manager
    |
    | Admin / All:
    | category = all
    |
    | visibility and recipient_id are not used.
    |
    */

    $notifications = Notification::query()
        ->where('app_id', $appId)
        ->where('deleted', 'no')
        ->where(function ($query) use ($user, $notificationTypes) {

            /*
            |--------------------------------------------------------------------------
            | Employee Notifications
            |--------------------------------------------------------------------------
            */

            $query->where(function ($subQuery) use ($user, $notificationTypes) {

                $subQuery
                    ->whereIn('type', $notificationTypes)
                    ->where('category', 'information');
                    

            })

            /*
            |--------------------------------------------------------------------------
            | Manager Notifications
            |--------------------------------------------------------------------------
            */

            ->orWhere(function ($subQuery) use ($user, $notificationTypes) {

                $subQuery
                    ->whereIn('type', $notificationTypes)
                    ->where('category', 'action')
                    ->whereHas('creator', function ($creatorQuery) use ($user) {

                        $creatorQuery->where(
                            'manager_id',
                            $user->id
                        );

                    });

            })

            /*
            |--------------------------------------------------------------------------
            | Admin / All Notifications
            |--------------------------------------------------------------------------
            */

            ->orWhere(function ($subQuery) {

                $subQuery->where('category', 'all');

            });

        })
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->paginate(
            $perPage,
            ['*'],
            'page',
            $page
        );

    /*
    |--------------------------------------------------------------------------
    | Response Data
    |--------------------------------------------------------------------------
    */

    $data = $notifications->getCollection()
        ->map(function ($notification) {

            return [
                'id' => $notification->id,
                'app_id' => $notification->app_id,
                'title' => $notification->title,
                'description' => $notification->description,
                'type' => $notification->type,
                'category' => $notification->category,
                'read' => $notification->read,
                'created_by' => $notification->created_by,
                'created_at' => $notification->created_at,
                'updated_by' => $notification->updated_by,
                'updated_at' => $notification->updated_at,
            ];

        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | Response
    |--------------------------------------------------------------------------
    */

    return response()->json([
        'success' => true,
        'message' => 'Notifications fetched successfully.',
        'app_id' => $appId,
        'user_id' => $user->id,

        /*
        |--------------------------------------------------------------------------
        | Current Page Information
        |--------------------------------------------------------------------------
        */

        'count' => $data->count(),

        'unread_count' => $data
            ->where('read', 'no')
            ->count(),

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        'pagination' => [
            'current_page' => $notifications->currentPage(),
            'per_page' => $notifications->perPage(),
            'total' => $notifications->total(),
            'last_page' => $notifications->lastPage(),
            'from' => $notifications->firstItem(),
            'to' => $notifications->lastItem(),
            'has_more_pages' => $notifications->hasMorePages(),
            'next_page' => $notifications->hasMorePages()
                ? $notifications->currentPage() + 1
                : null,
            'previous_page' => $notifications->currentPage() > 1
                ? $notifications->currentPage() - 1
                : null,
            'next_page_url' => $notifications->nextPageUrl(),
            'prev_page_url' => $notifications->previousPageUrl(),
        ],

        /*
        |--------------------------------------------------------------------------
        | Notifications
        |--------------------------------------------------------------------------
        */

        'data' => $data,
    ]);
}
    
    //  public function update(Request $request)
    // {
    //     $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
    //         'user_id' => 'required|integer|min:1',
    //         'app_id' => 'required|integer|min:1',
    //         'notification_id' => 'required|integer|min:1',
    //         'action' => 'required|in:read,delete',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Validation failed.',
    //             'errors' => $validator->errors(),
    //         ], 422);
    //     }

    //     $notification = \App\Models\Notification::where(
    //         'id',
    //         $request->notification_id
    //     )
    //         ->where('app_id', $request->app_id)
    //         ->where('created_by', $request->user_id)
    //         ->where('deleted', 'no')
    //         ->first();

    //     if (!$notification) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Notification not found.',
    //         ], 404);
    //     }

    //     if ($request->action === 'read') {
    //         $notification->read = 'yes';
    //         $notification->save();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Notification marked as read.',
    //             'notification_id' => $notification->id,
    //             'read' => $notification->read,
    //         ], 200);
    //     }

    //     if ($request->action === 'delete') {
    //         $notification->deleted = 'yes';
    //         $notification->save();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Notification deleted successfully.',
    //             'notification_id' => $notification->id,
    //             'deleted' => $notification->deleted,
    //         ], 200);
    //     }
    // }
    
//     public function update(Request $request): JsonResponse
// {
//     /*
//     |--------------------------------------------------------------------------
//     | Validation
//     |--------------------------------------------------------------------------
//     */

//     $validator = Validator::make($request->all(), [
//         'user_id' => ['required', 'integer', 'min:1'],
//         'app_id' => ['required', 'integer', 'min:1'],
//         'notification_id' => ['required', 'integer', 'min:1'],
//         'action' => ['required', 'in:read,delete'],
//     ]);

//     if ($validator->fails()) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Validation failed.',
//             'errors' => $validator->errors(),
//         ], 422);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Authenticated User
//     |--------------------------------------------------------------------------
//     */

//     $user = $request->user();

//     if (!$user) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Unauthenticated.',
//         ], 401);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Get Authenticated User Roles
//     |--------------------------------------------------------------------------
//     */

//     $userRoles = $user->roles ?? [];

//     if (is_string($userRoles)) {

//         $decodedRoles = json_decode($userRoles, true);

//         if (json_last_error() === JSON_ERROR_NONE && is_array($decodedRoles)) {
//             $userRoles = $decodedRoles;
//         } else {
//             $userRoles = preg_split(
//                 '/\s*,\s*/',
//                 trim($userRoles)
//             );
//         }
//     }

//     $userRoles = collect((array) $userRoles)
//         ->map(function ($role) {
//             return strtolower(trim((string) $role));
//         })
//         ->filter()
//         ->values()
//         ->toArray();

//     /*
//     |--------------------------------------------------------------------------
//     | Manager / Admin Check
//     |--------------------------------------------------------------------------
//     */

//     $isManager = in_array('manager', $userRoles, true)
//         || in_array('admin', $userRoles, true);


//     /*
//     |--------------------------------------------------------------------------
//     | DELETE NOTIFICATION
//     |--------------------------------------------------------------------------
//     */

//     if ($request->action === 'delete') {

//         $notificationQuery = Notification::query()
//             ->where('id', (int) $request->notification_id)
//             ->where('app_id', (int) $request->app_id)
//             ->where('deleted', 'no');

//         /*
//         |--------------------------------------------------------------------------
//         | Normal User
//         |
//         | Normal user can delete only their own notification.
//         |--------------------------------------------------------------------------
//         */

//         if (!$isManager) {

//             $notificationQuery->where(
//                 'created_by',
//                 (int) $request->user_id
//             );
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | Manager / Admin
//         |
//         | No created_by restriction.
//         |
//         | Therefore manager/admin can delete:
//         | - Own notification
//         | - Another user's notification
//         |--------------------------------------------------------------------------
//         */

//         $notification = $notificationQuery->first();

//         if (!$notification) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Notification not found.',
//             ], 404);
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | Soft Delete Notification
//         |--------------------------------------------------------------------------
//         */

//         $notification->deleted = 'yes';
//         $notification->updated_by = $user->id;
//         $notification->save();

//         return response()->json([
//             'success' => true,
//             'message' => 'Notification deleted successfully.',
//             'notification_id' => $notification->id,
//             'deleted' => $notification->deleted,
//         ], 200);
//     }


//     /*
//     |--------------------------------------------------------------------------
//     | MARK AS READ
//     |--------------------------------------------------------------------------
//     |
//     | Read action is allowed only for the user's own notification.
//     |
//     */

//     $notification = Notification::query()
//         ->where('id', (int) $request->notification_id)
//         ->where('app_id', (int) $request->app_id)
//         ->where(
//             'created_by',
//             (int) $request->user_id
//         )
//         ->where('deleted', 'no')
//         ->first();

//     if (!$notification) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Notification not found.',
//         ], 404);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Mark Notification as Read
//     |--------------------------------------------------------------------------
//     */

//     $notification->read = 'yes';
//     $notification->updated_by = $user->id;
//     $notification->save();

//     return response()->json([
//         'success' => true,
//         'message' => 'Notification marked as read.',
//         'notification_id' => $notification->id,
//         'read' => $notification->read,
//     ], 200);
// }



   public function update(Request $request): JsonResponse
     {
    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    $validator = Validator::make($request->all(), [
        'user_id' => ['required', 'integer', 'min:1'],
        'app_id' => ['required', 'integer', 'min:1'],
        'notification_id' => [
            'nullable',
            'required_without:notification_ids',
            'integer',
            'min:1',
        ],
        'notification_ids' => [
            'nullable',
            'required_without:notification_id',
            'array',
            'min:1',
        ],
        'notification_ids.*' => [
            'integer',
            'min:1',
            'distinct',
        ],
        'action' => ['required', 'in:read,delete'],
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed.',
            'errors' => $validator->errors(),
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | Authenticated User
    |--------------------------------------------------------------------------
    */

    $user = $request->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated.',
        ], 401);
    }

    /*
    |--------------------------------------------------------------------------
    | Get Authenticated User Roles
    |--------------------------------------------------------------------------
    */

    $userRoles = $user->roles ?? [];

    if (is_string($userRoles)) {

        $decodedRoles = json_decode($userRoles, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decodedRoles)) {
            $userRoles = $decodedRoles;
        } else {
            $userRoles = preg_split('/\s*,\s*/', trim($userRoles));
        }
    }

    $userRoles = collect((array) $userRoles)
        ->map(function ($role) {
            return strtolower(trim((string) $role));
        })
        ->filter()
        ->values()
        ->toArray();

    /*
    |--------------------------------------------------------------------------
    | Manager / Admin Check
    |--------------------------------------------------------------------------
    */

    $isManager = in_array('manager', $userRoles, true)
        || in_array('admin', $userRoles, true);

    /*
    |--------------------------------------------------------------------------
    | DELETE SINGLE OR MULTIPLE NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    if ($request->action === 'delete') {

        // Single notification ID ya multiple IDs
        $notificationIds = $request->filled('notification_ids')
            ? $request->input('notification_ids')
            : [$request->input('notification_id')];

        $notificationQuery = Notification::query()
            ->whereIn('id', $notificationIds)
            ->where('app_id', (int) $request->app_id)
            ->where('deleted', 'no');

        /*
        |--------------------------------------------------------------------------
        | Normal User
        |--------------------------------------------------------------------------
        */

        if (!$isManager) {
            $notificationQuery->where(
                'created_by',
                (int) $user->id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Manager / Admin
        |--------------------------------------------------------------------------
        */

        $notifications = $notificationQuery->get();

        if ($notifications->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Soft Delete Notifications
        |--------------------------------------------------------------------------
        */

        foreach ($notifications as $notification) {
            $notification->deleted = 'yes';
            $notification->updated_by = $user->id;
            $notification->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification(s) deleted successfully.',
            'deleted_count' => $notifications->count(),
            'notification_ids' => $notifications->pluck('id')->values(),
        ], 200);
    }

    /*
    |--------------------------------------------------------------------------
    | MARK AS READ
    |--------------------------------------------------------------------------
    */

    $notification = Notification::query()
        ->where('id', (int) $request->notification_id)
        ->where('app_id', (int) $request->app_id)
        ->where(
            'created_by',
            (int) $request->user_id
        )
        ->where('deleted', 'no')
        ->first();

    if (!$notification) {
        return response()->json([
            'success' => false,
            'message' => 'Notification not found.',
        ], 404);
    }

    /*
    |--------------------------------------------------------------------------
    | Mark Notification as Read
    |--------------------------------------------------------------------------
    */

    $notification->read = 'yes';
    $notification->updated_by = $user->id;
    $notification->save();

    return response()->json([
        'success' => true,
        'message' => 'Notification marked as read.',
        'notification_id' => $notification->id,
        'read' => $notification->read,
    ], 200);
}



}