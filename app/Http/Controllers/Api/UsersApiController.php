<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CallReviewerUserAccess;
use App\Models\UserLiveLocationSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Models\PersonalInfo;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UsersApiController extends Controller
{
    /**
     * Get users based on logged-in user's access.
     */
   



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



public function createUser(Request $request)
{
    // Only authenticated admin can create users
    $loggedInUser = $request->user();

    if (!$loggedInUser || !$loggedInUser->hasRole(['admin'])) {
        return response()->json([
            'success' => false,
            'message' => 'You are not authorized to create users.'
        ], 403);
    }

    // Validation
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email',

        'personal_mobile' => 'required|string|max:20',
        'offical_mobile' => 'required|string|max:20',

        'roles' => 'required|array|min:1',
        'roles.*' => 'required|string|in:admin,manager,office admin,it admin,hr,accounts,sourcing,sales,contractor,employee,customer,tender executive',

        'team_id' => 'nullable|integer|exists:teams,id',
        'branch_id' => 'required|integer|exists:branches,id',

        'base_location_id' => 'nullable|integer|exists:branches,id',
        'current_location_id' => 'nullable|integer|exists:branches,id',

        'status' => 'required|in:active,inactive,resigned,onboarding',
        'manager_id' => 'nullable|integer|exists:users,id',

        'password' => 'required|string|min:8|confirmed',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed.',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        DB::beginTransaction();

        $user = User::create([
            'name' => $request->name,
            'email' => strtolower(trim($request->email)),

            'personal_mobile' => $request->personal_mobile,
            'offical_mobile' => $request->offical_mobile,

            'roles' => array_map('strtolower', $request->roles),

            'team_id' => $request->team_id,
            'branch_id' => $request->branch_id,

            'base_location_id' => $request->base_location_id,
            'current_location_id' => $request->current_location_id,

            'status' => $request->status,
            'manager_id' => $request->manager_id,

            'password' => Hash::make($request->password),
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'User created successfully.',
            'data' => [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->roles,
                'status' => $user->status,
                'branch_id' => $user->branch_id,
                'team_id' => $user->team_id,
            ]
        ], 201);

    } catch (\Throwable $e) {

        DB::rollBack();

        \Log::error('Create User API Error', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Unable to create user.'
        ], 500);
    }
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


// public function personalDetails(Request $request)
//     {
//         $user = $request->user();

//         if (!$user) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Unauthenticated.',
//                 'data' => null,
//             ], 401);
//         }

//         $user->load('personalInfo');

//         return response()->json([
//             'success' => true,
//             'message' => 'Personal details fetched successfully.',
//             'data' => [
//                 'user' => [
//                     'id' => $user->id,
//                     'name' => $user->name,
//                     'email' => $user->email,
//                     'personal_mobile' => $user->personal_mobile,
//                     'offical_mobile' => $user->offical_mobile,
//                 ],
//                 'personal_info' => $user->personalInfo,
//             ],
//         ], 200);
//     }
    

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
                'employee_id' => $user->employee_id,
                'name' => $user->name,
                'email' => $user->email,
                'personal_mobile' => $user->personal_mobile,
                'offical_mobile' => $user->offical_mobile,
            ],
            'personal_info' => $user->personalInfo,
        ],
    ], 200);
}

// public function sendOtp(Request $request)
// {
//     $request->validate([
//         'email' => 'required|email'
//     ]);

//     try {

//         $email = strtolower(trim($request->email));

//         /*
//         |--------------------------------------------------------------------------
//         | Connect to ATS Attenz Database
//         |--------------------------------------------------------------------------
//         */

//         $config = DB::connection()->getConfig();
//         $config['database'] = 'ats_user_attenz';

//         $attenzDB = DB::build($config);

//         /*
//         |--------------------------------------------------------------------------
//         | Find User
//         |--------------------------------------------------------------------------
//         */

//         $user = $attenzDB->table('users')
//             ->whereRaw('LOWER(TRIM(email)) = ?', [$email])
//             ->first();

//         if (!$user) {
//             return response()->json([
//                 'status' => false,
//                 'message' => 'This email is not registered.'
//             ], 404);
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | Generate OTP
//         |--------------------------------------------------------------------------
//         */

//         $otp = (string) random_int(100000, 999999);

//         /*
//         |--------------------------------------------------------------------------
//         | Save OTP
//         |--------------------------------------------------------------------------
//         */

//         $attenzDB->table('users')
//             ->where('id', $user->id)
//             ->update([
//                 'otp' => $otp
//             ]);

//         /*
//         |--------------------------------------------------------------------------
//         | Verify OTP
//         |--------------------------------------------------------------------------
//         */

//         $savedOtp = $attenzDB->table('users')
//             ->where('id', $user->id)
//             ->value('otp');

//         if ((string) $savedOtp !== $otp) {

//             return response()->json([
//                 'status' => false,
//                 'message' => 'OTP could not be saved.'
//             ], 500);
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | Create OTP Mailable
//         |--------------------------------------------------------------------------
//         */

//         $mailable = new \App\Mail\ForgotPasswordOtpMail($otp);

//         /*
//         |--------------------------------------------------------------------------
//         | Send Email Using Existing MailService
//         |--------------------------------------------------------------------------
//         */

//         app(\App\Services\MailService::class)->send(
//             $user->email,
//             $mailable,
//             'Forgot Password OTP'
//         );

//         /*
//         |--------------------------------------------------------------------------
//         | Success Response
//         |--------------------------------------------------------------------------
//         */

//         return response()->json([
//             'status' => true,
//             'message' => 'OTP saved and email sent successfully.'
//         ], 200);

//     } catch (\Throwable $e) {

//         /*
//         |--------------------------------------------------------------------------
//         | Error Logging
//         |--------------------------------------------------------------------------
//         */

//         \Log::error('Forgot Password OTP Error', [
//             'message' => $e->getMessage(),
//             'file' => $e->getFile(),
//             'line' => $e->getLine(),
//             'trace' => $e->getTraceAsString()
//         ]);

//         /*
//         |--------------------------------------------------------------------------
//         | Debug Response (Temporary)
//         |--------------------------------------------------------------------------
//         */

//         return response()->json([
//             'status' => false,
//             'message' => 'OTP saved but email sending failed.',
//             'debug_error' => $e->getMessage(),
//             'debug_file' => $e->getFile(),
//             'debug_line' => $e->getLine()
//         ], 500);
//     }
// }


public function sendOtp(Request $request)
{
    $validator = \Validator::make($request->all(), [
        'email'       => 'required|email',
        'client_code' => 'required|string'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status'  => false,
            'message' => 'Validation failed.',
            'errors'  => $validator->errors()
        ], 422);
    }

    try {

        $email      = strtolower(trim($request->email));
        $clientCode = trim($request->client_code);

        /*
        |--------------------------------------------------------------------------
        | Step 1: Connect to ATS Attenz Database
        |--------------------------------------------------------------------------
        */

        $config = DB::connection()->getConfig();
        $config['database'] = 'ats_user_attenz';

        $attenzDB = DB::build($config);

        /*
        |--------------------------------------------------------------------------
        | Step 2: Find User
        |--------------------------------------------------------------------------
        */

        $user = $attenzDB->table('users')
            ->whereRaw('LOWER(TRIM(email)) = ?', [$email])
            ->first();

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'This email is not registered.'
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Step 3: Get Tenant Configuration
        |--------------------------------------------------------------------------
        */

        $tenantService = app(\App\Services\TenantService::class);

        $masterToken = $tenantService->getAccessToken();

        $tenant = $tenantService->getTenantConfig(
            $clientCode,
            $masterToken
        );

        if (
            !is_array($tenant) ||
            !isset($tenant['system_config']) ||
            !is_array($tenant['system_config'])
        ) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid tenant configuration.'
            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | Step 4: Configure Tenant
        |--------------------------------------------------------------------------
        */

        $tenantService->configureTenant($tenant);

        /*
        |--------------------------------------------------------------------------
        | Step 5: Store Tenant Configuration in Session
        |--------------------------------------------------------------------------
        */

        session()->put('tenant_config', $tenant);

        /*
        |--------------------------------------------------------------------------
        | Step 6: Validate Mail Configuration
        |--------------------------------------------------------------------------
        */

        $systemConfig = $tenant['system_config'];

        $supportUser = $systemConfig['support_user']
            ?? $systemConfig['support_email']
            ?? null;

        if (empty($supportUser)) {
            return response()->json([
                'status'  => false,
                'message' => 'Support email not configured.'
            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | Step 7: Generate OTP
        |--------------------------------------------------------------------------
        */

        $otp = (string) random_int(100000, 999999);

        /*
        |--------------------------------------------------------------------------
        | Step 8: Save OTP and Reset Verification
        |--------------------------------------------------------------------------
        */

        $updated = $attenzDB->table('users')
            ->where('id', $user->id)
            ->update([
                'otp'          => $otp,
                'otp_verified' => 0,
                'updated_at'   => now()
            ]);

        if (!$updated) {
            return response()->json([
                'status'  => false,
                'message' => 'OTP could not be saved.'
            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | Step 9: Verify OTP Saved Successfully
        |--------------------------------------------------------------------------
        */

        $savedUser = $attenzDB->table('users')
            ->where('id', $user->id)
            ->first();

        if (
            !$savedUser ||
            (string) $savedUser->otp !== $otp ||
            (int) $savedUser->otp_verified !== 0
        ) {
            return response()->json([
                'status'  => false,
                'message' => 'OTP could not be saved.'
            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | Step 10: Create Mailable
        |--------------------------------------------------------------------------
        */

        $mailable = new \App\Mail\ForgotPasswordOtpMail($otp);

        /*
        |--------------------------------------------------------------------------
        | Step 11: Send Email
        |--------------------------------------------------------------------------
        */

        app(\App\Services\MailService::class)->send(
            $user->email,
            $mailable,
            'Forgot Password OTP'
        );

        /*
        |--------------------------------------------------------------------------
        | Step 12: Success Response
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'status'  => true,
            'message' => 'OTP saved and email sent successfully.'
        ], 200);

    } catch (\Throwable $e) {

        \Log::error('Forgot Password OTP Error', [
            'message' => $e->getMessage(),
            'file'    => $e->getFile(),
            'line'    => $e->getLine()
        ]);

        return response()->json([
            'status'  => false,
            'message' => 'Unable to send OTP. Please try again.'
        ], 500);
    }
}

// public function verifyOtp(Request $request)
// {
//     $request->validate([
//         'otp' => 'required|digits:6'
//     ]);

//     try {

//         $otp = trim($request->otp);

//         // Connect to ATS Attenz database
//         $config = DB::connection()->getConfig();
//         $config['database'] = 'ats_user_attenz';

//         $attenzDB = DB::build($config);

//         // Find user using OTP
//         $users = $attenzDB->table('users')
//             ->where('otp', $otp)
//             ->limit(2)
//             ->get();

//         if ($users->count() === 0) {
//             return response()->json([
//                 'flag' => 0,
//                 'status' => false,
//                 'message' => 'Invalid OTP.'
//             ], 400);
//         }

//         // Avoid ambiguity if two users have the same OTP
//         if ($users->count() > 1) {
//             return response()->json([
//                 'flag' => 0,
//                 'status' => false,
//                 'message' => 'OTP is ambiguous. Please request a new OTP.'
//             ], 409);
//         }

//         $user = $users->first();

//         // OTP verified: clear OTP
//         $attenzDB->table('users')
//             ->where('id', $user->id)
//             ->where('otp', $otp)
//             ->update([
//                 'otp' => null
//             ]);

//         return response()->json([
//             'flag' => 1,
//             'status' => true,
//             'message' => 'OTP verified successfully.'
//         ], 200);

//     } catch (\Throwable $e) {

//         \Log::error('OTP Verification Error', [
//             'message' => $e->getMessage(),
//             'file' => $e->getFile(),
//             'line' => $e->getLine()
//         ]);

//         return response()->json([
//             'flag' => 0,
//             'status' => false,
//             'message' => 'OTP verification failed.'
//         ], 500);
//     }
// }


public function verifyOtp(Request $request)
{
    $validator = \Validator::make($request->all(), [
        'email'       => 'required|email',
        'client_code' => 'required|string',
        'otp'         => 'required|digits:6'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'flag' => 0,
            'status' => false,
            'message' => 'Validation failed.',
            'errors' => $validator->errors()
        ], 422);
    }

    try {

        $email = strtolower(trim($request->email));
        $clientCode = trim($request->client_code);
        $otp = trim($request->otp);

        /*
        |--------------------------------------------------------------------------
        | Step 1: Connect to ATS Attenz Database
        |--------------------------------------------------------------------------
        */

        $config = DB::connection()->getConfig();
        $config['database'] = 'ats_user_attenz';

        $attenzDB = DB::build($config);

        /*
        |--------------------------------------------------------------------------
        | Step 2: Find User Using Email and OTP
        |--------------------------------------------------------------------------
        */

        $users = $attenzDB->table('users')
            ->whereRaw('LOWER(TRIM(email)) = ?', [$email])
            ->where('otp', $otp)
            ->limit(2)
            ->get();

        if ($users->count() === 0) {
            return response()->json([
                'flag' => 0,
                'status' => false,
                'message' => 'Invalid OTP for this email.'
            ], 400);
        }

        if ($users->count() > 1) {
            return response()->json([
                'flag' => 0,
                'status' => false,
                'message' => 'Multiple matching records found.'
            ], 409);
        }

        $user = $users->first();

        /*
        |--------------------------------------------------------------------------
        | Step 3: Mark OTP as Verified
        |--------------------------------------------------------------------------
        */

        $updated = $attenzDB->table('users')
            ->where('id', $user->id)
            ->where('otp', $otp)
            ->update([
                'otp' => null,
                'otp_verified' => 1
            ]);

        if (!$updated) {
            return response()->json([
                'flag' => 0,
                'status' => false,
                'message' => 'OTP verification failed.'
            ], 500);
        }

        return response()->json([
            'flag' => 1,
            'status' => true,
            'message' => 'OTP verified successfully. You can now update your password.',
            'email' => $email
        ], 200);

    } catch (\Throwable $e) {

        \Log::error('OTP Verification Error', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);

        return response()->json([
            'flag' => 0,
            'status' => false,
            'message' => 'OTP verification failed.'
        ], 500);
    }
}


public function updatedPassword(Request $request)
{
    $validator = \Validator::make($request->all(), [
        'email'        => 'required|email',
        'client_code'  => 'required|string',
        'new_password' => 'required|string|min:8',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation failed.',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        $email = strtolower(trim($request->email));
        $clientCode = trim($request->client_code);

        // Connect to ATS Attenz database
        $config = DB::connection()->getConfig();
        $config['database'] = 'ats_user_attenz';

        $attenzDB = DB::build($config);

        // Find user by email
        $user = $attenzDB->table('users')
            ->whereRaw('LOWER(TRIM(email)) = ?', [$email])
            ->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        // Check OTP verification
        if ((int) $user->otp_verified !== 1) {
            return response()->json([
                'status' => false,
                'message' => 'Please verify OTP before updating password.'
            ], 403);
        }

        // Update password only if OTP is verified
        $updated = $attenzDB->table('users')
            ->where('id', $user->id)
            ->where('otp_verified', 1)
            ->update([
                'password' => \Illuminate\Support\Facades\Hash::make(
                    $request->new_password
                ),
                'otp_verified' => 0,
                'otp' => null,
                'updated_at' => now()
            ]);

        if (!$updated) {
            return response()->json([
                'status' => false,
                'message' => 'Password could not be updated.'
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'Password updated successfully.'
        ], 200);

    } catch (\Throwable $e) {

        \Log::error('Updated Password API Error', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);

        return response()->json([
            'status' => false,
            'message' => 'Password update failed.'
        ], 500);
    }
}


public function editUser(Request $request)
{
    $user = $request->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated'
        ], 401);
    }

    // Validate request
   $validator = \Illuminate\Support\Facades\Validator::make(
    $request->all(),
    [
        'name' => 'sometimes|required|string|max:255',
        'dob' => 'sometimes|nullable|date_format:Y-m-d',
        'password' => 'sometimes|nullable|string|min:8',
        'profile_photo' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]
);
    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    $validated = $validator->validated();

    DB::beginTransaction();

    $newPhotoPath = null;
    $oldPhotoPath = null;

    try {

        // --------------------------------
        // 1. USERS TABLE
        // --------------------------------

        if (array_key_exists('name', $validated)) {
            $user->name = $validated['name'];
        }

        if (!empty($validated['password'])) {
            // User model has hashed password cast
            $user->password = $validated['password'];
        }

        $user->save();


        // --------------------------------
        // 2. PERSONAL_INFOS TABLE
        // --------------------------------

        $personalInfo = PersonalInfo::where(
            'user_id',
            $user->id
        )->first();

        if (!$personalInfo) {
            $personalInfo = new PersonalInfo();
            $personalInfo->user_id = $user->id;
        }

        if (array_key_exists('dob', $validated)) {
            $personalInfo->dob = $validated['dob'];
        }


        // --------------------------------
        // 3. PROFILE PHOTO
        // --------------------------------

        if ($request->hasFile('profile_photo')) {

            $oldPhotoPath = $personalInfo->employee_photo;

            $newPhotoPath = $request->file('profile_photo')
                ->store('profile_photos', 'public');

            $personalInfo->employee_photo = $newPhotoPath;
        }

        $personalInfo->save();

        DB::commit();


        // Delete old photo only after successful DB commit
        if ($newPhotoPath && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }


        // --------------------------------
        // 4. UPDATED RESPONSE
        // --------------------------------

        $user->refresh();
        $personalInfo->refresh();

        return response()->json([
            'success' => true,
            'message' => 'User profile updated successfully',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'dob' => $personalInfo->dob,

                'profile_photo' => $personalInfo->employee_photo
                    ? asset('storage/' . $personalInfo->employee_photo)
                    : null,

                'password_updated' => !empty($validated['password']),
            ]
        ], 200);

    } catch (\Throwable $e) {

        DB::rollBack();

        // Remove newly uploaded file if DB update fails
        if ($newPhotoPath) {
            Storage::disk('public')->delete($newPhotoPath);
        }

        \Log::error('User Edit API Error', [
            'message' => $e->getMessage(),
            'line' => $e->getLine()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'User profile update failed'
        ], 500);
    }
}





}