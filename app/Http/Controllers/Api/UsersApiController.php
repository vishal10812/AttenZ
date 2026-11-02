<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CallReviewerUserAccess;
use App\Models\UserLiveLocationSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsersApiController extends Controller
{
    /**
     * Get users based on logged-in user's access.
     */
    // public function getUsersApi()
    // {
    //     $loggedInUser = Auth::user();

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Admin User
    //     |--------------------------------------------------------------------------
    //     | Admin can see all users.
    //     */
    //     if ($loggedInUser->hasRole('admin')) {

    //         $users = User::select(
    //             'id',
    //             'name',
    //             'email',
    //             'roles',
    //             'status'
    //         )
    //             ->orderBy('name')
    //             ->get()
    //             ->map(function ($user) {
    //                 return [
    //                     'emp_id'          => $user->id,
    //                     'emp_name'        => $user->name,
    //                     'emp_email'       => $user->email,
    //                     'emp_role'        => is_array($user->roles)
    //                         ? implode(', ', $user->roles)
    //                         : $user->roles,
    //                     'status'          => ucfirst($user->status),
    //                     'listener_access' => 'listen and record',
    //                 ];
    //             });

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Users fetched successfully.',
    //             'data'    => $users,
    //         ], 200);
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Non-Admin User
    //     |--------------------------------------------------------------------------
    //     | Check whether logged-in user has access configuration.
    //     */
    //     $access = CallReviewerUserAccess::where(
    //         'user_id',
    //         $loggedInUser->id
    //     )->first();

    //     /*
    //     |--------------------------------------------------------------------------
    //     | No Access Configuration
    //     |--------------------------------------------------------------------------
    //     */
    //     if (!$access) {
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'No user access found.',
    //             'data'    => [],
    //         ], 200);
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Allowed User IDs
    //     |--------------------------------------------------------------------------
    //     |
    //     | user_access_for is stored as JSON:
    //     |
    //     | [1, 2, 3]
    //     |
    //     */
    //     $allowedUserIds = $access->user_access_for ?? [];

    //     /*
    //     |--------------------------------------------------------------------------
    //     | No Users Configured
    //     |--------------------------------------------------------------------------
    //     */
    //     if (empty($allowedUserIds)) {
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'No users configured for access.',
    //             'data'    => [],
    //         ], 200);
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Get Allowed Users
    //     |--------------------------------------------------------------------------
    //     */
    //     $users = User::select(
    //         'id',
    //         'name',
    //         'email',
    //         'roles',
    //         'status'
    //     )
    //         ->whereIn('id', $allowedUserIds)
    //         ->orderBy('name')
    //         ->get()
    //         ->map(function ($user) use ($access) {
    //             return [
    //                 'emp_id'          => $user->id,
    //                 'emp_name'        => $user->name,
    //                 'emp_email'       => $user->email,
    //                 'emp_role'        => is_array($user->roles)
    //                     ? implode(', ', $user->roles)
    //                     : $user->roles,
    //                 'status'          => ucfirst($user->status),
    //                 'listener_access' => $access->listener_access,
    //             ];
    //         });

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Response
    //     |--------------------------------------------------------------------------
    //     */
    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Users fetched successfully.',
    //         'data'    => $users,
    //     ], 200);
    // }
    
    

// public function getUsersApi()
// {
//     $loggedInUser = Auth::user();

//     /*
//     |--------------------------------------------------------------------------
//     | Pagination
//     |--------------------------------------------------------------------------
//     */

//     $perPage = 10;

//     /*
//     |--------------------------------------------------------------------------
//     | Admin User
//     |--------------------------------------------------------------------------
//     | Admin can see all users.
//     */

//     if ($loggedInUser->hasRole('admin')) {

//         $users = User::select(
//             'id',
//             'name',
//             'email',
//             'roles',
//             'status'
//         )
//             ->orderBy('name')
//             ->paginate($perPage);

//         $users->getCollection()->transform(function ($user) {
//             return [
//                 'emp_id'          => $user->id,
//                 'emp_name'        => $user->name,
//                 'emp_email'       => $user->email,
//                 'emp_role'        => is_array($user->roles)
//                     ? implode(', ', $user->roles)
//                     : $user->roles,
//                 'status'          => ucfirst($user->status),
//                 'listener_access' => 'listen and record',
//             ];
//         });

//         return response()->json([
//             'success' => true,
//             'message' => 'Users fetched successfully.',
//             'data'    => $users->items(),
//             'pagination' => [
//                 'current_page' => $users->currentPage(),
//                 'per_page'     => $users->perPage(),
//                 'total'        => $users->total(),
//                 'last_page'    => $users->lastPage(),
//                 'from'         => $users->firstItem(),
//                 'to'           => $users->lastItem(),
//             ],
//         ], 200);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Non-Admin User
//     |--------------------------------------------------------------------------
//     | Check whether logged-in user has access configuration.
//     */

//     $access = CallReviewerUserAccess::where(
//         'user_id',
//         $loggedInUser->id
//     )->first();

//     /*
//     |--------------------------------------------------------------------------
//     | No Access Configuration
//     |--------------------------------------------------------------------------
//     */

//     if (!$access) {
//         return response()->json([
//             'success' => true,
//             'message' => 'No user access found.',
//             'data'    => [],
//             'pagination' => [
//                 'current_page' => 1,
//                 'per_page'     => $perPage,
//                 'total'        => 0,
//                 'last_page'    => 1,
//                 'from'         => null,
//                 'to'           => null,
//             ],
//         ], 200);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Allowed User IDs
//     |--------------------------------------------------------------------------
//     |
//     | user_access_for is stored as JSON:
//     |
//     | [1, 2, 3]
//     |
//     */

//     $allowedUserIds = $access->user_access_for ?? [];

//     /*
//     |--------------------------------------------------------------------------
//     | No Users Configured
//     |--------------------------------------------------------------------------
//     */

//     if (empty($allowedUserIds)) {
//         return response()->json([
//             'success' => true,
//             'message' => 'No users configured for access.',
//             'data'    => [],
//             'pagination' => [
//                 'current_page' => 1,
//                 'per_page'     => $perPage,
//                 'total'        => 0,
//                 'last_page'    => 1,
//                 'from'         => null,
//                 'to'           => null,
//             ],
//         ], 200);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Get Allowed Users
//     |--------------------------------------------------------------------------
//     */

//     $users = User::select(
//         'id',
//         'name',
//         'email',
//         'roles',
//         'status'
//     )
//         ->whereIn('id', $allowedUserIds)
//         ->orderBy('name')
//         ->paginate($perPage);

//     $users->getCollection()->transform(function ($user) use ($access) {
//         return [
//             'emp_id'          => $user->id,
//             'emp_name'        => $user->name,
//             'emp_email'       => $user->email,
//             'emp_role'        => is_array($user->roles)
//                 ? implode(', ', $user->roles)
//                 : $user->roles,
//             'status'          => ucfirst($user->status),
//             'listener_access' => $access->listener_access,
//         ];
//     });

//     /*
//     |--------------------------------------------------------------------------
//     | Response
//     |--------------------------------------------------------------------------
//     */

//     return response()->json([
//         'success' => true,
//         'message' => 'Users fetched successfully.',
//         'data'    => $users->items(),
//         'pagination' => [
//             'current_page' => $users->currentPage(),
//             'per_page'     => $users->perPage(),
//             'total'        => $users->total(),
//             'last_page'    => $users->lastPage(),
//             'from'         => $users->firstItem(),
//             'to'           => $users->lastItem(),
//         ],
//     ], 200);
// }

    
   
// public function getUsersApi()
// {
//     $loggedInUser = Auth::user();

//     /*
//     |--------------------------------------------------------------------------
//     | Admin User
//     |--------------------------------------------------------------------------
//     | Admin can see all users.
//     */

//     if ($loggedInUser->hasRole('admin')) {

//         $users = User::select(
//             'id',
//             'name',
//             'email',
//             'roles',
//             'status'
//         )
//             ->orderBy('name')
//             ->get();

//         $users->transform(function ($user) {
//             return [
//                 'emp_id'          => $user->id,
//                 'emp_name'        => $user->name,
//                 'emp_email'       => $user->email,
//                 'emp_role'        => is_array($user->roles)
//                     ? implode(', ', $user->roles)
//                     : $user->roles,
//                 'status'          => ucfirst($user->status),
//                 'listener_access' => 'listen and record',
//             ];
//         });

//         return response()->json([
//             'success' => true,
//             'message' => 'Users fetched successfully.',
//             'data'    => $users,
//         ], 200);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Non-Admin User
//     |--------------------------------------------------------------------------
//     | Check whether logged-in user has access configuration.
//     */

//     $access = CallReviewerUserAccess::where(
//         'user_id',
//         $loggedInUser->id
//     )->first();

//     /*
//     |--------------------------------------------------------------------------
//     | No Access Configuration
//     |--------------------------------------------------------------------------
//     */

//     if (!$access) {
//         return response()->json([
//             'success' => true,
//             'message' => 'No user access found.',
//             'data'    => [],
//         ], 200);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Allowed User IDs
//     |--------------------------------------------------------------------------
//     |
//     | user_access_for is stored as JSON:
//     |
//     | [1, 2, 3]
//     |
//     */

//     $allowedUserIds = $access->user_access_for ?? [];

//     /*
//     |--------------------------------------------------------------------------
//     | No Users Configured
//     |--------------------------------------------------------------------------
//     */

//     if (empty($allowedUserIds)) {
//         return response()->json([
//             'success' => true,
//             'message' => 'No users configured for access.',
//             'data'    => [],
//         ], 200);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Get Allowed Users
//     |--------------------------------------------------------------------------
//     */

//     $users = User::select(
//         'id',
//         'name',
//         'email',
//         'roles',
//         'status'
//     )
//         ->whereIn('id', $allowedUserIds)
//         ->orderBy('name')
//         ->get();

//     $users->transform(function ($user) use ($access) {
//         return [
//             'emp_id'          => $user->id,
//             'emp_name'        => $user->name,
//             'emp_email'       => $user->email,
//             'emp_role'        => is_array($user->roles)
//                 ? implode(', ', $user->roles)
//                 : $user->roles,
//             'status'          => ucfirst($user->status),
//             'listener_access' => $access->listener_access,
//         ];
//     });

//     /*
//     |--------------------------------------------------------------------------
//     | Response
//     |--------------------------------------------------------------------------
//     */

//     return response()->json([
//         'success' => true,
//         'message' => 'Users fetched successfully.',
//         'data'    => $users,
//     ], 200);
// }



// added team id 
// public function getUsersApi()
// {
//     $loggedInUser = Auth::user();

//     /*
//     |--------------------------------------------------------------------------
//     | Admin User
//     |--------------------------------------------------------------------------
//     | Admin can see all users.
//     */

//     if ($loggedInUser->hasRole('admin')) {

//         $users = User::with('team')
//             ->select(
//                 'id',
//                 'name',
//                 'email',
//                 'roles',
//                 'status',
//                 'team_id'
//             )
//             ->orderBy('name')
//             ->get();

//         $users->transform(function ($user) {
//             return [
//                 'emp_id'          => $user->id,
//                 'emp_name'        => $user->name,
//                 'emp_email'       => $user->email,
//                 'emp_role'        => is_array($user->roles)
//                     ? implode(', ', $user->roles)
//                     : $user->roles,
//                 'status'          => ucfirst($user->status),
//                 'team_id'         => $user->team_id,
//                 'team_name'       => $user->team?->team_name,
//                 'listener_access' => 'listen and record',
//             ];
//         });

//         return response()->json([
//             'success' => true,
//             'message' => 'Users fetched successfully.',
//             'data'    => $users,
//         ], 200);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Non-Admin User
//     |--------------------------------------------------------------------------
//     | Check whether logged-in user has access configuration.
//     */

//     $access = CallReviewerUserAccess::where(
//         'user_id',
//         $loggedInUser->id
//     )->first();

//     /*
//     |--------------------------------------------------------------------------
//     | No Access Configuration
//     |--------------------------------------------------------------------------
//     */

//     if (!$access) {
//         return response()->json([
//             'success' => true,
//             'message' => 'No user access found.',
//             'data'    => [],
//         ], 200);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Allowed User IDs
//     |--------------------------------------------------------------------------
//     |
//     | user_access_for is stored as JSON:
//     |
//     | [1, 2, 3]
//     |
//     */

//     $allowedUserIds = $access->user_access_for ?? [];

//     /*
//     |--------------------------------------------------------------------------
//     | No Users Configured
//     |--------------------------------------------------------------------------
//     */

//     if (empty($allowedUserIds)) {
//         return response()->json([
//             'success' => true,
//             'message' => 'No users configured for access.',
//             'data'    => [],
//         ], 200);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Get Allowed Users
//     |--------------------------------------------------------------------------
//     */

//     $users = User::with('team')
//         ->select(
//             'id',
//             'name',
//             'email',
//             'roles',
//             'status',
//             'team_id'
//         )
//         ->whereIn('id', $allowedUserIds)
//         ->orderBy('name')
//         ->get();

//     $users->transform(function ($user) use ($access) {
//         return [
//             'emp_id'          => $user->id,
//             'emp_name'        => $user->name,
//             'emp_email'       => $user->email,
//             'emp_role'        => is_array($user->roles)
//                 ? implode(', ', $user->roles)
//                 : $user->roles,
//             'status'          => ucfirst($user->status),
//             'team_id'         => $user->team_id,
//             'team_name'       => $user->team?->team_name,
//             'listener_access' => $access->listener_access,
//         ];
//     });

//     /*
//     |--------------------------------------------------------------------------
//     | Response
//     |--------------------------------------------------------------------------
//     */

//     return response()->json([
//         'success' => true,
//         'message' => 'Users fetched successfully.',
//         'data'    => $users,
//     ], 200);
// }


public function getUsersApi()
{
    $loggedInUser = Auth::user();

    /*
    |--------------------------------------------------------------------------
    | Admin User
    |--------------------------------------------------------------------------
    | Admin can see all users.
    */

    if ($loggedInUser->hasRole('admin')) {

        $users = User::with('team')
            ->select(
                'id',
                'name',
                'email',
                'roles',
                'status',
                'team_id'
            )
            ->orderBy('name')
            ->get();

        $trackingSettings = UserLiveLocationSetting::whereIn(
            'user_id',
            $users->pluck('id')
        )->pluck('tracking_enabled', 'user_id');

        $users->transform(function ($user) use ($trackingSettings) {
            return [
                'emp_id'                 => $user->id,
                'emp_name'               => $user->name,
                'emp_email'              => $user->email,
                'emp_role'               => is_array($user->roles)
                    ? implode(', ', $user->roles)
                    : $user->roles,
                'status'                 => ucfirst($user->status),
                'team_id'                => $user->team_id,
                'team_name'              => $user->team?->team_name,
                'listener_access'        => 'listen and record',
                'live_location_enabled'  => (bool) ($trackingSettings[$user->id] ?? false),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Users fetched successfully.',
            'data'    => $users,
        ], 200);
    }

    /*
    |--------------------------------------------------------------------------
    | Non-Admin User
    |--------------------------------------------------------------------------
    | Check whether logged-in user has access configuration.
    */

    $access = CallReviewerUserAccess::where(
        'user_id',
        $loggedInUser->id
    )->first();

    /*
    |--------------------------------------------------------------------------
    | No Access Configuration
    |--------------------------------------------------------------------------
    */

    if (!$access) {
        return response()->json([
            'success' => true,
            'message' => 'No user access found.',
            'data'    => [],
        ], 200);
    }

    /*
    |--------------------------------------------------------------------------
    | Allowed User IDs
    |--------------------------------------------------------------------------
    |
    | user_access_for is stored as JSON:
    |
    | [1, 2, 3]
    |
    */

    $allowedUserIds = $access->user_access_for ?? [];

    /*
    |--------------------------------------------------------------------------
    | No Users Configured
    |--------------------------------------------------------------------------
    */

    if (empty($allowedUserIds)) {
        return response()->json([
            'success' => true,
            'message' => 'No users configured for access.',
            'data'    => [],
        ], 200);
    }

    /*
    |--------------------------------------------------------------------------
    | Get Allowed Users
    |--------------------------------------------------------------------------
    */

    $users = User::with('team')
        ->select(
            'id',
            'name',
            'email',
            'roles',
            'status',
            'team_id'
        )
        ->whereIn('id', $allowedUserIds)
        ->orderBy('name')
        ->get();

    $trackingSettings = UserLiveLocationSetting::whereIn(
        'user_id',
        $users->pluck('id')
    )->pluck('tracking_enabled', 'user_id');

    $users->transform(function ($user) use ($access, $trackingSettings) {
        return [
            'emp_id'                 => $user->id,
            'emp_name'               => $user->name,
            'emp_email'              => $user->email,
            'emp_role'               => is_array($user->roles)
                ? implode(', ', $user->roles)
                : $user->roles,
            'status'                 => ucfirst($user->status),
            'team_id'                => $user->team_id,
            'team_name'              => $user->team?->team_name,
            'listener_access'        => $access->listener_access,
            'live_location_enabled'  => (bool) ($trackingSettings[$user->id] ?? false),
        ];
    });

    /*
    |--------------------------------------------------------------------------
    | Response
    |--------------------------------------------------------------------------
    */

    return response()->json([
        'success' => true,
        'message' => 'Users fetched successfully.',
        'data'    => $users,
    ], 200);
}



    
   public function updateFcmToken(Request $request)
{
    $request->validate([
        'fcm_token' => 'required|string',
    ]);

    $user = Auth::user();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthenticated.',
        ], 401);
    }

    $newToken = $request->input('fcm_token');

    // Token nahi hai -> create/store
    // Token already hai -> update
    $user->fcm_token = $newToken;
    $user->save();

    return response()->json([
        'status' => true,
        'message' => 'FCM token saved successfully.',
        'data' => [
            'user_id' => $user->id,
            'fcm_token' => $user->fcm_token,
        ],
    ], 200);
}


public function personalDetails(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
                'data' => null,
            ], 401);
        }

        $user->load('personalInfo');

        return response()->json([
            'success' => true,
            'message' => 'Personal details fetched successfully.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'personal_mobile' => $user->personal_mobile,
                    'offical_mobile' => $user->offical_mobile,
                ],
                'personal_info' => $user->personalInfo,
            ],
        ], 200);
    }


}