<?php

// namespace App\Http\Controllers\Api;

// use App\Http\Controllers\Controller;
// use App\Models\User;
// use App\Models\CallReviewerUserAccess;
// use App\Services\TenantService;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Support\Facades\Validator;

// class AuthApiController extends Controller
// {
//     protected $tenantService;

//     public function __construct(TenantService $tenantService)
//     {
//         $this->tenantService = $tenantService;
//     }

//     // public function login(Request $request)
//     // {
//     //     $validator = Validator::make($request->all(), [
//     //         'email'       => ['required', 'email'],
//     //         'password'    => ['required', 'string'],
//     //         'client_code' => ['required', 'string'],
//     //     ]);

//     //     if ($validator->fails()) {
//     //         return response()->json([
//     //             'success' => false,
//     //             'message' => 'Validation failed.',
//     //             'errors'  => $validator->errors(),
//     //         ], 422);
//     //     }

//     //     $clientCode = $request->client_code;

//     //     try {

//     //         // Get Master Token
//     //         $masterToken = $this->tenantService
//     //             ->getAccessToken($clientCode);

//     //         // Get Tenant Details
//     //         $tenant = $this->tenantService
//     //             ->getTenantConfig(
//     //                 $clientCode,
//     //                 $masterToken
//     //             );


//     //         // Configure Tenant DB
//     //         $this->tenantService
//     //             ->configureTenant($tenant);

//     //         // User Authentication
//     //         $user = User::where('email', $request->email)->first();

//     //         if (!$user || !Hash::check($request->password, $user->password)) {


//     //             return response()->json([
//     //                 'success' => false,
//     //                 'message' => 'Invalid email or password.',
//     //             ], 401);
//     //         }

//     //         if ($user->status !== 'active') {

//     //             return response()->json([
//     //                 'success' => false,
//     //                 'message' => 'Your account is inactive.',
//     //             ], 403);
//     //         }
//     //     } catch (\Exception $e) {

//     //         return response()->json([
//     //             'success' => false,
//     //             'message' => $e->getMessage(),
//     //         ], 400);
//     //     }

//     //     /*
//     //     |--------------------------------------------------------------------------
//     //     | Mobile Application Security
//     //     |--------------------------------------------------------------------------
//     //     */
//     //     if ($request->filled('application')) {

//     //         $validator = Validator::make($request->all(), [
//     //             'auth_type'        => 'required|in:imei,device_id',
//     //             'application'      => 'required|in:attendance,call review',
//     //             'mobile_imei_1'    => 'nullable',
//     //             'mobile_imei_2'    => 'nullable',
//     //             'mobile_device_id' => 'nullable',
//     //         ]);

//     //         if ($validator->fails()) {
//     //             return response()->json([
//     //                 'success' => false,
//     //                 'message' => 'Validation failed.',
//     //                 'errors'  => $validator->errors(),
//     //             ], 422);
//     //         }

//     //         $personalApps = $user->personal_mobile_app ?? [];
//     //         $officialApps = $user->offical_mobile_app ?? [];

//     //         if (is_string($personalApps)) {
//     //             $personalApps = json_decode($personalApps, true);
//     //         }

//     //         if (is_string($officialApps)) {
//     //             $officialApps = json_decode($officialApps, true);
//     //         }

//     //         if (in_array($request->application, $personalApps)) {

//     //             $mobileType = 'personal';
//     //         } elseif (in_array($request->application, $officialApps)) {

//     //             $mobileType = 'official';
//     //         } else {

//     //             return response()->json([
//     //                 'success' => false,
//     //                 'message' => 'Application not assigned to this user.',
//     //             ], 403);
//     //         }

//     //         // IMEI Check
//     //         if ($request->auth_type == 'imei') {

//     //             if ($mobileType == 'personal') {

//     //                 $validImei =
//     //                     $request->mobile_imei_1 == $user->personal_imei_1 &&
//     //                     $request->mobile_imei_2 == $user->personal_imei_2;
//     //             } else {

//     //                 $validImei =
//     //                     $request->mobile_imei_1 == $user->offical_imei_1 ||
//     //                     $request->mobile_imei_2 == $user->offical_imei_2;
//     //             }

//     //             if (!$validImei) {
//     //                 return response()->json([
//     //                     'success' => false,
//     //                     'message' => 'Unauthorized IMEI.',
//     //                 ], 403);
//     //             }
//     //         }

//     //         // Device ID Check
//     //         if ($request->auth_type == 'device_id') {

//     //             $expectedDeviceId =
//     //                 $mobileType == 'personal'
//     //                 ? $user->personal_device_id
//     //                 : $user->offical_device_id;

//     //             if ($expectedDeviceId != $request->mobile_device_id) {
//     //                 return response()->json([
//     //                     'success' => false,
//     //                     'message' => 'Unauthorized device.',
//     //                 ], 403);
//     //             }
//     //         }
//     //     }

//     //     /*
//     //     |--------------------------------------------------------------------------
//     //     | Generate API Token
//     //     |--------------------------------------------------------------------------
//     //     */
//     //     $token = $user
//     //         ->createToken('API')
//     //         ->plainTextToken;

//     //     $client = $tenant['client_master'] ?? [];

//     //     $isAdmin = in_array(
//     //         'admin',
//     //         $user->roles ?? []
//     //     );

//     //     /*
//     //     |--------------------------------------------------------------------------
//     //     | Call Listener Access
//     //     |--------------------------------------------------------------------------
//     //     |
//     //     | Get listener access for Call Review.
//     //     |
//     //     | Admin:
//     //     |     listen and record
//     //     |
//     //     | Other users:
//     //     |     Get access from call_reviewer_user_access table.
//     //     |
//     //     */
//     //     $callListenerAccess = 'listen and record';
        
       

//     //     if (!$user->hasRole('admin')) {

//     //         $callReviewerAccess = CallReviewerUserAccess::where(
//     //             'user_id',
//     //             $user->id
//     //         )->first();

//     //         $callListenerAccess = $callReviewerAccess?->listener_access;
            
//     //         //  dd($callListenerAccess);
//     //     }

//     //     return response()->json([

//     //         'success' => true,

//     //         'message' => 'Access token generated successfully.',

//     //         'token' => $clientCode . '::' . $token,

//     //         'client' => [
//     //             'client_id'    => $client['id'] ?? null,
//     //             'client_name'  => $client['client_name'] ?? null,
//     //             'client_email' => $client['client_spoc_email'] ?? null,
//     //             'status'       => $client['status'] ?? null,
//     //             'status_msg'   => $client['status_message'] ?? null,
//     //             'client_logo'  => $client['logo_path'] ?? null,
//     //         ],

//     //         'user' => [
//     //             'id'                  => $user->id,
//     //             'name'                => $user->name,
//     //             'email'               => $user->email,
//     //             'roles' =>               $user->roles,
//     //             'user_type' => $isAdmin ? 'admin' : 'other',
//     //             'call_listener_access' => $callListenerAccess,
//     //         ],
//     //     ]);
//     // }

//     public function login(Request $request)
//     {
//         $validator = Validator::make($request->all(), [
//             'email'       => ['required', 'email'],
//             'password'    => ['required', 'string'],
//             'client_code' => ['required', 'string'],
//         ]);

//         if ($validator->fails()) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Validation failed.',
//                 'errors'  => $validator->errors(),
//             ], 422);
//         }

//         $clientCode = $request->client_code;

//         try {

//             // Get Master Token
//             $masterToken = $this->tenantService
//                 ->getAccessToken($clientCode);

//             // Get Tenant Details
//             $tenant = $this->tenantService
//                 ->getTenantConfig(
//                     $clientCode,
//                     $masterToken
//                 );

//             // Configure Tenant DB
//             $this->tenantService
//                 ->configureTenant($tenant);

//             // User Authentication
//             $user = User::where('email', $request->email)->first();

//             if (!$user || !Hash::check($request->password, $user->password)) {

//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Invalid email or password.',
//                 ], 401);
//             }

//             // User Status Check
//             if ($user->status !== 'active') {

//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Your account is inactive.',
//                 ], 403);
//             }
//         } catch (\Exception $e) {

//             return response()->json([
//                 'success' => false,
//                 'message' => $e->getMessage(),
//             ], 400);
//         }

//         /*
//     |--------------------------------------------------------------------------
//     | Mobile Application Security
//     |--------------------------------------------------------------------------
//     */

//         if ($request->filled('application_id')) {

//             $validator = Validator::make($request->all(), [
//                 'auth_type'        => 'required|in:imei,device_id',
//                 'application_id'   => 'required|integer',
//                 'mobile_imei_1'    => 'nullable',
//                 'mobile_imei_2'    => 'nullable',
//                 'mobile_device_id' => 'required_if:auth_type,device_id',
//             ]);

//             if ($validator->fails()) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Validation failed.',
//                     'errors'  => $validator->errors(),
//                 ], 422);
//             }

//             /*
//         |--------------------------------------------------------------------------
//         | Device ID Authentication
//         |--------------------------------------------------------------------------
//         |
//         | Device will be checked directly from:
//         | mobile_app_user_device_id
//         |
//         | Match:
//         | user_id
//         | app_id
//         | device_id
//         | active = yes
//         |
//         */

//             if ($request->auth_type === 'device_id') {

//                 $deviceExists = DB::table('mobile_app_user_device_id')
//                     ->where('user_id', $user->id)
//                     ->where('app_id', $request->application_id)
//                     ->where('device_id', trim($request->mobile_device_id))
//                     ->where('active', 'yes')
//                     ->exists();

//                 if (!$deviceExists) {

//                     return response()->json([
//                         'success' => false,
//                         'message' => 'Unauthorized device.',
//                     ], 403);
//                 }
//             }

//             /*
//         |--------------------------------------------------------------------------
//         | IMEI Authentication
//         |--------------------------------------------------------------------------
//         |
//         | Existing IMEI logic
//         |
//         */

//             if ($request->auth_type === 'imei') {

//                 $validImei = false;

//                 if ($request->mobile_imei_1) {

//                     if (
//                         $request->mobile_imei_1 == $user->personal_imei_1 ||
//                         $request->mobile_imei_1 == $user->offical_imei_1
//                     ) {
//                         $validImei = true;
//                     }
//                 }

//                 if ($request->mobile_imei_2 && !$validImei) {

//                     if (
//                         $request->mobile_imei_2 == $user->personal_imei_2 ||
//                         $request->mobile_imei_2 == $user->offical_imei_2
//                     ) {
//                         $validImei = true;
//                     }
//                 }

//                 if (!$validImei) {

//                     return response()->json([
//                         'success' => false,
//                         'message' => 'Unauthorized IMEI.',
//                     ], 403);
//                 }
//             }
//         }

//         /*
//     |--------------------------------------------------------------------------
//     | Generate API Token
//     |--------------------------------------------------------------------------
//     */

//         $token = $user
//             ->createToken('API')
//             ->plainTextToken;

//         $client = $tenant['client_master'] ?? [];

//         $isAdmin = in_array(
//             'admin',
//             $user->roles ?? []
//         );

//         /*
//     |--------------------------------------------------------------------------
//     | Call Listener Access
//     |--------------------------------------------------------------------------
//     |
//     | Get listener access for Call Review.
//     |
//     | Admin:
//     |     listen and record
//     |
//     | Other users:
//     |     Get access from call_reviewer_user_access table.
//     |
//     */

//         $callListenerAccess = 'listen and record';

//         if ($user->hasRole('admin')) {

//             $callReviewerAccess = CallReviewerUserAccess::where(
//                 'user_id',
//                 $user->id
//             )->first();

//             $callListenerAccess = $callReviewerAccess?->listener_access;
//         }

        
//         /*
//     |--------------------------------------------------------------------------
//     | Response
//     |--------------------------------------------------------------------------
//     */

//         return response()->json([

//             'success' => true,

//             'message' => 'Access token generated successfully.',

//             'token' => $clientCode . '::' . $token,

//             'client' => [
//                 'client_id'    => $client['id'] ?? null,
//                 'client_name'  => $client['client_name'] ?? null,
//                 'client_email' => $client['client_spoc_email'] ?? null,
//                 'status'       => $client['status'] ?? null,
//                 'status_msg'   => $client['status_message'] ?? null,
//                 'client_logo'  => $client['logo_path'] ?? null,
//             ],

//             'user' => [
//                 'id'                   => $user->id,
//                 'name'                 => $user->name,
//                 'email'                => $user->email,
//                 'roles' =>               $user->roles,
//                 'user_type'            => $isAdmin ? 'admin' : 'other',
//                 'call_listener_access' => $callListenerAccess,
//             ],
//         ]);
//     }
// }
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CallReviewerUserAccess;
use App\Services\TenantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\MobileAppUserDeviceId;
 
class AuthApiController extends Controller
{
    protected $tenantService;
 
    public function __construct(TenantService $tenantService)
    {
        $this->tenantService = $tenantService;
    }
 
    // public function login(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'email'       => ['required', 'email'],
    //         'password'    => ['required', 'string'],
    //         'client_code' => ['required', 'string'],
    //     ]);
 
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Validation failed.',
    //             'errors'  => $validator->errors(),
    //         ], 422);
    //     }
 
    //     $clientCode = $request->client_code;
 
    //     try {
 
    //         /*
    //         |--------------------------------------------------------------------------
    //         | Get Master Token
    //         |--------------------------------------------------------------------------
    //         */
 
    //         $masterToken = $this->tenantService
    //             ->getAccessToken($clientCode);
 
    //         /*
    //         |--------------------------------------------------------------------------
    //         | Get Tenant Details
    //         |--------------------------------------------------------------------------
    //         */
 
    //         $tenant = $this->tenantService
    //             ->getTenantConfig(
    //                 $clientCode,
    //                 $masterToken
    //             );
 
    //         /*
    //         |--------------------------------------------------------------------------
    //         | Configure Tenant DB
    //         |--------------------------------------------------------------------------
    //         */
 
    //         $this->tenantService
    //             ->configureTenant($tenant);
 
    //         /*
    //         |--------------------------------------------------------------------------
    //         | User Authentication
    //         |--------------------------------------------------------------------------
    //         */
 
    //         $user = User::where('email', $request->email)->first();
 
    //         if (!$user || !Hash::check($request->password, $user->password)) {
 
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Invalid email or password.',
    //             ], 401);
    //         }
 
    //         if ($user->status !== 'active') {
 
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Your account is inactive.',
    //             ], 403);
    //         }
    //     } catch (\Exception $e) {
 
    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage(),
    //         ], 400);
    //     }
 
    //     /*
    //     |--------------------------------------------------------------------------
    //     | Mobile Application Security
    //     |--------------------------------------------------------------------------
    //     */
 
    //     if ($request->filled('application')) {
 
    //         $validator = Validator::make($request->all(), [
    //             'auth_type'        => 'required|in:imei,device_id',
    //             'application'      => 'required|in:attendance,call review',
    //             'mobile_imei_1'    => 'nullable',
    //             'mobile_imei_2'    => 'nullable',
    //             'mobile_device_id' => 'nullable',
    //         ]);
 
    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Validation failed.',
    //                 'errors'  => $validator->errors(),
    //             ], 422);
    //         }
 
    //         $personalApps = $user->personal_mobile_app ?? [];
    //         $officialApps = $user->offical_mobile_app ?? [];
 
    //         if (is_string($personalApps)) {
    //             $personalApps = json_decode($personalApps, true);
    //         }
 
    //         if (is_string($officialApps)) {
    //             $officialApps = json_decode($officialApps, true);
    //         }
 
    //         if (!is_array($personalApps)) {
    //             $personalApps = [];
    //         }
 
    //         if (!is_array($officialApps)) {
    //             $officialApps = [];
    //         }
 
    //         if (in_array($request->application, $personalApps)) {
 
    //             $mobileType = 'personal';
    //         } elseif (in_array($request->application, $officialApps)) {
 
    //             $mobileType = 'official';
    //         } else {
 
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Application not assigned to this user.',
    //             ], 403);
    //         }
 
    //         /*
    //         |--------------------------------------------------------------------------
    //         | IMEI Check
    //         |--------------------------------------------------------------------------
    //         */
 
    //         if ($request->auth_type == 'imei') {
 
    //             if ($mobileType == 'personal') {
 
    //                 $validImei =
    //                     $request->mobile_imei_1 == $user->personal_imei_1 &&
    //                     $request->mobile_imei_2 == $user->personal_imei_2;
    //             } else {
 
    //                 $validImei =
    //                     $request->mobile_imei_1 == $user->offical_imei_1 ||
    //                     $request->mobile_imei_2 == $user->offical_imei_2;
    //             }
 
    //             if (!$validImei) {
 
    //                 return response()->json([
    //                     'success' => false,
    //                     'message' => 'Unauthorized IMEI.',
    //                 ], 403);
    //             }
    //         }
 
    //         /*
    //         |--------------------------------------------------------------------------
    //         | Device ID Check
    //         |--------------------------------------------------------------------------
    //         */
 
    //         if ($request->auth_type == 'device_id') {
 
    //             $expectedDeviceId =
    //                 $mobileType == 'personal'
    //                 ? $user->personal_device_id
    //                 : $user->offical_device_id;
 
    //             if ($expectedDeviceId != $request->mobile_device_id) {
 
    //                 return response()->json([
    //                     'success' => false,
    //                     'message' => 'Unauthorized device.',
    //                 ], 403);
    //             }
    //         }
    //     }
 
    //     /*
    //     |--------------------------------------------------------------------------
    //     | Generate API Token
    //     |--------------------------------------------------------------------------
    //     */
 
    //     $token = $user
    //         ->createToken('API')
    //         ->plainTextToken;
 
    //     /*
    //     |--------------------------------------------------------------------------
    //     | Get Client Details
    //     |--------------------------------------------------------------------------
    //     */
 
    //     $client = $tenant['client_master'] ?? [];
 
    //     /*
    //     |--------------------------------------------------------------------------
    //     | Get User Roles
    //     |--------------------------------------------------------------------------
    //     |
    //     | Roles selected from Edit User page are stored in users.roles.
    //     | Make sure API always returns them as an array.
    //     |
    //     */
 
    //     $userRoles = $user->roles ?? [];
 
    //     if (is_string($userRoles)) {
 
    //         $decodedRoles = json_decode($userRoles, true);
 
    //         if (
    //             json_last_error() === JSON_ERROR_NONE &&
    //             is_array($decodedRoles)
    //         ) {
    //             $userRoles = $decodedRoles;
    //         } else {
    //             $userRoles = [];
    //         }
    //     }
 
    //     if (!is_array($userRoles)) {
    //         $userRoles = [];
    //     }
 
    //     /*
    //     |--------------------------------------------------------------------------
    //     | Admin Check
    //     |--------------------------------------------------------------------------
    //     */
 
    //     $isAdmin = in_array('admin', $userRoles);
 
    //     /*
    //     |--------------------------------------------------------------------------
    //     | Call Listener Access
    //     |--------------------------------------------------------------------------
    //     |
    //     | Default:
    //     |     Listen & Record
    //     |
    //     | If User Access is configured:
    //     |     Use the configured listener_access value.
    //     |
    //     */
 
    //     $callListenerAccess = 'Listen & Record';
 
    //     $callReviewerAccess = CallReviewerUserAccess::where(
    //         'user_id',
    //         $user->id
    //     )->first();
 
    //     if (
    //         $callReviewerAccess &&
    //         !empty($callReviewerAccess->listener_access)
    //     ) {
    //         $callListenerAccess = $callReviewerAccess->listener_access;
    //     }
 
    //     /*
    //     |--------------------------------------------------------------------------
    //     | API Response
    //     |--------------------------------------------------------------------------
    //     */
 
    //     return response()->json([
 
    //         'success' => true,
 
    //         'message' => 'Access token generated successfully.',
 
    //         'token' => $clientCode . '::' . $token,
 
    //         'client' => [
    //             'client_id'    => $client['id'] ?? null,
    //             'client_name'  => $client['client_name'] ?? null,
    //             'client_email' => $client['client_spoc_email'] ?? null,
    //             'status'       => $client['status'] ?? null,
    //             'status_msg'   => $client['status_message'] ?? null,
    //             'client_logo'  => $client['logo_path'] ?? null,
    //         ],
 
    //         'user' => [
    //             'id' => $user->id,
    //             'name' => $user->name,
    //             'email' => $user->email,
 
    //             // Existing user type
    //             'user_type' => $isAdmin ? 'admin' : 'other',
 
    //             // Roles selected from Edit User page
    //             'roles' => $userRoles,
 
    //             // Call Review access
    //             'call_listener_access' => $callListenerAccess,
    //         ],
    //     ]);
    // }
    //  not verify
//     public function login(Request $request)
// {
//     $validator = Validator::make($request->all(), [
//         'email'       => ['required', 'email'],
//         'password'    => ['required', 'string'],
//         'client_code' => ['required', 'string'],
//     ]);

//     if ($validator->fails()) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Validation failed.',
//             'errors'  => $validator->errors(),
//         ], 422);
//     }

//     $clientCode = $request->client_code;

//     try {

//         /*
//         |--------------------------------------------------------------------------
//         | Get Master Token
//         |--------------------------------------------------------------------------
//         */

//         $masterToken = $this->tenantService
//             ->getAccessToken($clientCode);

//         /*
//         |--------------------------------------------------------------------------
//         | Get Tenant Details
//         |--------------------------------------------------------------------------
//         */

//         $tenant = $this->tenantService
//             ->getTenantConfig(
//                 $clientCode,
//                 $masterToken
//             );

//         /*
//         |--------------------------------------------------------------------------
//         | Configure Tenant DB
//         |--------------------------------------------------------------------------
//         */

//         $this->tenantService
//             ->configureTenant($tenant);

//         /*
//         |--------------------------------------------------------------------------
//         | User Authentication
//         |--------------------------------------------------------------------------
//         */

//         $user = User::with('team')
//             ->where('email', $request->email)
//             ->first();

//         if (!$user || !Hash::check($request->password, $user->password)) {

//             return response()->json([
//                 'success' => false,
//                 'message' => 'Invalid email or password.',
//             ], 401);
//         }

//         if ($user->status !== 'active') {

//             return response()->json([
//                 'success' => false,
//                 'message' => 'Your account is inactive.',
//             ], 403);
//         }
//     } catch (\Exception $e) {

//         return response()->json([
//             'success' => false,
//             'message' => $e->getMessage(),
//         ], 400);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Mobile Application Security
//     |--------------------------------------------------------------------------
//     */

//     if ($request->filled('application')) {

//         $validator = Validator::make($request->all(), [
//             'auth_type'        => 'required|in:imei,device_id',
//             'application'      => 'required|in:attendance,call review',
//             'mobile_imei_1'    => 'nullable',
//             'mobile_imei_2'    => 'nullable',
//             'mobile_device_id' => 'nullable',
//         ]);

//         if ($validator->fails()) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Validation failed.',
//                 'errors'  => $validator->errors(),
//             ], 422);
//         }

//         $personalApps = $user->personal_mobile_app ?? [];
//         $officialApps = $user->offical_mobile_app ?? [];

//         if (is_string($personalApps)) {
//             $personalApps = json_decode($personalApps, true);
//         }

//         if (is_string($officialApps)) {
//             $officialApps = json_decode($officialApps, true);
//         }

//         if (!is_array($personalApps)) {
//             $personalApps = [];
//         }

//         if (!is_array($officialApps)) {
//             $officialApps = [];
//         }

//         if (in_array($request->application, $personalApps)) {

//             $mobileType = 'personal';
//         } elseif (in_array($request->application, $officialApps)) {

//             $mobileType = 'official';
//         } else {

//             return response()->json([
//                 'success' => false,
//                 'message' => 'Application not assigned to this user.',
//             ], 403);
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | IMEI Check
//         |--------------------------------------------------------------------------
//         */

//         if ($request->auth_type == 'imei') {

//             if ($mobileType == 'personal') {

//                 $validImei =
//                     $request->mobile_imei_1 == $user->personal_imei_1 &&
//                     $request->mobile_imei_2 == $user->personal_imei_2;
//             } else {

//                 $validImei =
//                     $request->mobile_imei_1 == $user->offical_imei_1 ||
//                     $request->mobile_imei_2 == $user->offical_imei_2;
//             }

//             if (!$validImei) {

//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Unauthorized IMEI.',
//                 ], 403);
//             }
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | Device ID Check
//         |--------------------------------------------------------------------------
//         */

//         if ($request->auth_type == 'device_id') {

//             $expectedDeviceId =
//                 $mobileType == 'personal'
//                 ? $user->personal_device_id
//                 : $user->offical_device_id;

//             if ($expectedDeviceId != $request->mobile_device_id) {

//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Unauthorized device.',
//                 ], 403);
//             }
//         }
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Generate API Token
//     |--------------------------------------------------------------------------
//     */

//     $token = $user
//         ->createToken('API')
//         ->plainTextToken;

//     /*
//     |--------------------------------------------------------------------------
//     | Get Client Details
//     |--------------------------------------------------------------------------
//     */

//     $client = $tenant['client_master'] ?? [];

//     /*
//     |--------------------------------------------------------------------------
//     | Get User Roles
//     |--------------------------------------------------------------------------
//     |
//     | Roles selected from Edit User page are stored in users.roles.
//     | Make sure API always returns them as an array.
//     |
//     */

//     $userRoles = $user->roles ?? [];

//     if (is_string($userRoles)) {

//         $decodedRoles = json_decode($userRoles, true);

//         if (
//             json_last_error() === JSON_ERROR_NONE &&
//             is_array($decodedRoles)
//         ) {
//             $userRoles = $decodedRoles;
//         } else {
//             $userRoles = [];
//         }
//     }

//     if (!is_array($userRoles)) {
//         $userRoles = [];
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Admin Check
//     |--------------------------------------------------------------------------
//     */

//     $isAdmin = in_array('admin', $userRoles);

//     /*
//     |--------------------------------------------------------------------------
//     | Call Listener Access
//     |--------------------------------------------------------------------------
//     |
//     | Default:
//     |     Listen & Record
//     |
//     | If User Access is configured:
//     |     Use the configured listener_access value.
//     |
//     */

//     $callListenerAccess = 'Listen & Record';

//     $callReviewerAccess = CallReviewerUserAccess::where(
//         'user_id',
//         $user->id
//     )->first();

//     if (
//         $callReviewerAccess &&
//         !empty($callReviewerAccess->listener_access)
//     ) {
//         $callListenerAccess = $callReviewerAccess->listener_access;
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | API Response
//     |--------------------------------------------------------------------------
//     */

//     return response()->json([

//         'success' => true,

//         'message' => 'Access token generated successfully.',

//         'token' => $clientCode . '::' . $token,

//         'client' => [
//             'client_id'    => $client['id'] ?? null,
//             'client_name'  => $client['client_name'] ?? null,
//             'client_email' => $client['client_spoc_email'] ?? null,
//             'status'       => $client['status'] ?? null,
//             'status_msg'   => $client['status_message'] ?? null,
//             'client_logo'  => $client['logo_path'] ?? null,
//         ],

//         'user' => [
//             'id' => $user->id,
//             'name' => $user->name,
//             'email' => $user->email,

//             // Team details
//             'team_id'   => $user->team_id,
//             'team_name' => $user->team?->team_name,

//             // Existing user type
//             'user_type' => $isAdmin ? 'admin' : 'other',

//             // Roles selected from Edit User page
//             'roles' => $userRoles,

//             // Call Review access
//             'call_listener_access' => $callListenerAccess,
//         ],
//     ]);
// }

// verify

// public function login(Request $request)
// {
//     $validator = Validator::make($request->all(), [
//         'email'       => ['required', 'email'],
//         'password'    => ['required', 'string'],
//         'client_code' => ['required', 'string'],
//     ]);

//     if ($validator->fails()) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Validation failed.',
//             'errors'  => $validator->errors(),
//         ], 422);
//     }

//     $clientCode = $request->client_code;

//     try {

//         /*
//         |--------------------------------------------------------------------------
//         | Get Master Token
//         |--------------------------------------------------------------------------
//         */

//         $masterToken = $this->tenantService
//             ->getAccessToken($clientCode);

//         /*
//         |--------------------------------------------------------------------------
//         | Get Tenant Details
//         |--------------------------------------------------------------------------
//         */

//         $tenant = $this->tenantService
//             ->getTenantConfig(
//                 $clientCode,
//                 $masterToken
//             );

//         /*
//         |--------------------------------------------------------------------------
//         | Configure Tenant DB
//         |--------------------------------------------------------------------------
//         */

//         $this->tenantService
//             ->configureTenant($tenant);

//         /*
//         |--------------------------------------------------------------------------
//         | User Authentication
//         |--------------------------------------------------------------------------
//         */

//         $user = User::with('team')
//             ->where('email', $request->email)
//             ->first();

//         if (!$user || !Hash::check($request->password, $user->password)) {

//             return response()->json([
//                 'success' => false,
//                 'message' => 'Invalid email or password.',
//             ], 401);
//         }

//         if ($user->status !== 'active') {

//             return response()->json([
//                 'success' => false,
//                 'message' => 'Your account is inactive.',
//             ], 403);
//         }

//     } catch (\Exception $e) {

//         return response()->json([
//             'success' => false,
//             'message' => $e->getMessage(),
//         ], 400);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Mobile Application Security
//     |--------------------------------------------------------------------------
//     */

//     if ($request->filled('application_id')) {

//         $validator = Validator::make($request->all(), [
//             'auth_type'        => 'required|in:imei,device_id',
//             'application_id'   => 'required',
//             'mobile_imei_1'    => 'nullable',
//             'mobile_imei_2'    => 'nullable',
//             'mobile_device_id' => 'nullable',
//         ]);

//         if ($validator->fails()) {

//             return response()->json([
//                 'success' => false,
//                 'message' => 'Validation failed.',
//                 'errors'  => $validator->errors(),
//             ], 422);
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | Get User Assigned Applications
//         |--------------------------------------------------------------------------
//         */

//         $personalApps = $user->personal_mobile_app ?? [];
//         $officialApps = $user->offical_mobile_app ?? [];

//         if (is_string($personalApps)) {
//             $personalApps = json_decode($personalApps, true);
//         }

//         if (is_string($officialApps)) {
//             $officialApps = json_decode($officialApps, true);
//         }

//         if (!is_array($personalApps)) {
//             $personalApps = [];
//         }

//         if (!is_array($officialApps)) {
//             $officialApps = [];
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | Application ID Check
//         |--------------------------------------------------------------------------
//         */

//         $applicationId = (string) $request->application_id;

//         $personalApps = array_map('strval', $personalApps);
//         $officialApps = array_map('strval', $officialApps);
        
//         dd($officialApps);

//         if (in_array($applicationId, $personalApps, true)) {

//             $mobileType = 'personal';

//         } elseif (in_array($applicationId, $officialApps, true)) {

//             $mobileType = 'official';

//         } else {

//             return response()->json([
//                 'success' => false,
//                 'message' => 'Application not assigned to this user.',
//             ], 403);
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | IMEI Check
//         |--------------------------------------------------------------------------
//         */

//         if ($request->auth_type == 'imei') {

//             if ($mobileType == 'personal') {

//                 $validImei =
//                     $request->mobile_imei_1 == $user->personal_imei_1 &&
//                     $request->mobile_imei_2 == $user->personal_imei_2;

//             } else {

//                 $validImei =
//                     $request->mobile_imei_1 == $user->offical_imei_1 ||
//                     $request->mobile_imei_2 == $user->offical_imei_2;
//             }

//             if (!$validImei) {

//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Unauthorized IMEI.',
//                 ], 403);
//             }
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | Device ID Check
//         |--------------------------------------------------------------------------
//         */

//         if ($request->auth_type == 'device_id') {

//             $expectedDeviceId =
//                 $mobileType == 'personal'
//                 ? $user->personal_device_id
//                 : $user->offical_device_id;
                
//                 dd($expectedDeviceId);

//             if ($expectedDeviceId != $request->mobile_device_id) {

//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Unauthorized device.',
//                 ], 403);
//             }
//         }
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Generate API Token
//     |--------------------------------------------------------------------------
//     */

//     $token = $user
//         ->createToken('API')
//         ->plainTextToken;

//     /*
//     |--------------------------------------------------------------------------
//     | Get Client Details
//     |--------------------------------------------------------------------------
//     */

//     $client = $tenant['client_master'] ?? [];

//     /*
//     |--------------------------------------------------------------------------
//     | Get User Roles
//     |--------------------------------------------------------------------------
//     */

//     $userRoles = $user->roles ?? [];

//     if (is_string($userRoles)) {

//         $decodedRoles = json_decode($userRoles, true);

//         if (
//             json_last_error() === JSON_ERROR_NONE &&
//             is_array($decodedRoles)
//         ) {
//             $userRoles = $decodedRoles;
//         } else {
//             $userRoles = [];
//         }
//     }

//     if (!is_array($userRoles)) {
//         $userRoles = [];
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Admin Check
//     |--------------------------------------------------------------------------
//     */

//     $isAdmin = in_array('admin', $userRoles);

//     /*
//     |--------------------------------------------------------------------------
//     | Call Listener Access
//     |--------------------------------------------------------------------------
//     */

//     $callListenerAccess = 'Listen & Record';

//     $callReviewerAccess = CallReviewerUserAccess::where(
//         'user_id',
//         $user->id
//     )->first();

//     if (
//         $callReviewerAccess &&
//         !empty($callReviewerAccess->listener_access)
//     ) {
//         $callListenerAccess = $callReviewerAccess->listener_access;
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | API Response
//     |--------------------------------------------------------------------------
//     */

//     return response()->json([

//         'success' => true,

//         'message' => 'Access token generated successfully.',

//         'token' => $clientCode . '::' . $token,

//         'client' => [
//             'client_id'    => $client['id'] ?? null,
//             'client_name'  => $client['client_name'] ?? null,
//             'client_email' => $client['client_spoc_email'] ?? null,
//             'status'       => $client['status'] ?? null,
//             'status_msg'   => $client['status_message'] ?? null,
//             'client_logo'  => $client['logo_path'] ?? null,
//         ],

//         'user' => [
//             'id' => $user->id,
//             'name' => $user->name,
//             'email' => $user->email,

//             // Team details
//             'team_id'   => $user->team_id,
//             'team_name' => $user->team?->team_name,

//             // Existing user type
//             'user_type' => $isAdmin ? 'admin' : 'other',

//             // Roles selected from Edit User page
//             'roles' => $userRoles,

//             // Call Review access
//             'call_listener_access' => $callListenerAccess,
//         ],
//     ]);
// }



// api change  with verify divice_id 
 
// public function login(Request $request)
// {
//     $validator = Validator::make($request->all(), [
//         'email'       => ['required', 'email'],
//         'password'    => ['required', 'string'],
//         'client_code' => ['required', 'string'],
//     ]);

//     if ($validator->fails()) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Validation failed.',
//             'errors'  => $validator->errors(),
//         ], 422);
//     }

//     $clientCode = $request->client_code;
    
//     // Temporary debug log
// logger()->info('Tenant login client code received', [
//     'client_code' => $clientCode,
// ]);

//     try {

//         /*
//         |--------------------------------------------------------------------------
//         | Get Master Token
//         |--------------------------------------------------------------------------
//         */

//         $masterToken = $this->tenantService
//             ->getAccessToken($clientCode);
            
//             // dd($masterToken);

//         /*
//         |--------------------------------------------------------------------------
//         | Get Tenant Details
//         |--------------------------------------------------------------------------
//         */

//         $tenant = $this->tenantService
//             ->getTenantConfig(
//                 $clientCode,
//                 $masterToken
//             );
            
//             // dd($tenant);

//         /*
//         |--------------------------------------------------------------------------
//         | Configure Tenant DB
//         |--------------------------------------------------------------------------
//         */

//         $this->tenantService
//             ->configureTenant($tenant);

//         /*
//         |--------------------------------------------------------------------------
//         | User Authentication
//         |--------------------------------------------------------------------------
//         */

//         $user = User::with('team')
//             ->where('email', $request->email)
//             ->first();

//         if (!$user || !Hash::check($request->password, $user->password)) {

//             return response()->json([
//                 'success' => false,
//                 'message' => 'Invalid email or password.',
//             ], 401);
//         }

//         if ($user->status !== 'active') {

//             return response()->json([
//                 'success' => false,
//                 'message' => 'Your account is inactive.',
//             ], 403);
//         }

//     } catch (\Exception $e) {

//         return response()->json([
//             'success' => false,
//             'message' => $e->getMessage(),
//         ], 400);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Mobile Application Security
//     |--------------------------------------------------------------------------
//     */

//     if ($request->filled('application_id')) {

//         $validator = Validator::make($request->all(), [
//             'auth_type'        => 'required|in:imei,device_id',
//             'application_id'   => 'required',
//             'mobile_imei_1'    => 'nullable',
//             'mobile_imei_2'    => 'nullable',
//             'mobile_device_id' => 'nullable',
//         ]);

//         if ($validator->fails()) {

//             return response()->json([
//                 'success' => false,
//                 'message' => 'Validation failed.',
//                 'errors'  => $validator->errors(),
//             ], 422);
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | Device ID Check
//         |--------------------------------------------------------------------------
//         */

//         if ($request->auth_type === 'device_id') {

//             $userDevice = MobileAppUserDeviceId::where(
//                 'user_id',
//                 $user->id
//             )
//             ->where(
//                 'app_id',
//                 $request->application_id
//             )
//             ->where(
//                 'device_id',
//                 $request->mobile_device_id
//             )
//             ->where(
//                 'active',
//                 1
//             )
//             ->first();

//             if (!$userDevice) {

//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Unauthorized device.',
//                 ], 403);
//             }
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | IMEI Check
//         |--------------------------------------------------------------------------
//         */

//         if ($request->auth_type === 'imei') {

//             if ($request->mobile_imei_1 || $request->mobile_imei_2) {

//                 $validImei =
//                     $request->mobile_imei_1 == $user->personal_imei_1 ||
//                     $request->mobile_imei_1 == $user->offical_imei_1 ||
//                     $request->mobile_imei_2 == $user->personal_imei_2 ||
//                     $request->mobile_imei_2 == $user->offical_imei_2;

//                 if (!$validImei) {

//                     return response()->json([
//                         'success' => false,
//                         'message' => 'Unauthorized IMEI.',
//                     ], 403);
//                 }

//             } else {

//                 return response()->json([
//                     'success' => false,
//                     'message' => 'IMEI is required.',
//                 ], 403);
//             }
//         }
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Generate API Token
//     |--------------------------------------------------------------------------
//     */

//     $token = $user
//         ->createToken('API')
//         ->plainTextToken;

//     /*
//     |--------------------------------------------------------------------------
//     | Get Client Details
//     |--------------------------------------------------------------------------
//     */

//     $client = $tenant['client_master'] ?? [];

//     /*
//     |--------------------------------------------------------------------------
//     | Get User Roles
//     |--------------------------------------------------------------------------
//     */

//     $userRoles = $user->roles ?? [];

//     if (is_string($userRoles)) {

//         $decodedRoles = json_decode($userRoles, true);

//         if (
//             json_last_error() === JSON_ERROR_NONE &&
//             is_array($decodedRoles)
//         ) {
//             $userRoles = $decodedRoles;
//         } else {
//             $userRoles = [];
//         }
//     }

//     if (!is_array($userRoles)) {
//         $userRoles = [];
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Admin Check
//     |--------------------------------------------------------------------------
//     */

//     $isAdmin = in_array('admin', $userRoles);

//     /*
//     |--------------------------------------------------------------------------
//     | Call Listener Access
//     |--------------------------------------------------------------------------
//     */

//     $callListenerAccess = 'Listen & Record';

//     $callReviewerAccess = CallReviewerUserAccess::where(
//         'user_id',
//         $user->id
//     )->first();

//     if (
//         $callReviewerAccess &&
//         !empty($callReviewerAccess->listener_access)
//     ) {
//         $callListenerAccess = $callReviewerAccess->listener_access;
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | API Response
//     |--------------------------------------------------------------------------
//     */

//     return response()->json([

//         'success' => true,

//         'message' => 'Access token generated successfully.',

//         'token' => $clientCode . '::' . $token,

//         'client' => [
//             'client_id'    => $client['id'] ?? null,
//             'client_name'  => $client['client_name'] ?? null,
//             'client_email' => $client['client_spoc_email'] ?? null,
//             'status'       => $client['status'] ?? null,
//             'status_msg'   => $client['status_message'] ?? null,
//             'client_logo'  => $client['logo_path'] ?? null,
//         ],

//         'user' => [
//             'id' => $user->id,
//             'name' => $user->name,
//             'email' => $user->email,

//             // Team details
//             'team_id'   => $user->team_id,
//             'team_name' => $user->team?->team_name,

//             // Existing user type
//             'user_type' => $isAdmin ? 'admin' : 'other',

//             // Roles selected from Edit User page
//             'roles' => $userRoles,

//             // Call Review access
//             'call_listener_access' => $callListenerAccess,
//         ],
//     ]);
// }


public function login(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email'       => ['required', 'email'],
        'password'    => ['required', 'string'],
        'client_code' => ['required', 'string'],
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed.',
            'errors'  => $validator->errors(),
        ], 422);
    }

    $clientCode = $request->client_code;

    // Temporary debug log
    logger()->info('Tenant login client code received', [
        'client_code' => $clientCode,
    ]);

    try {

        /*
        |--------------------------------------------------------------------------
        | Get Master Token
        |--------------------------------------------------------------------------
        */

        $masterToken = $this->tenantService
            ->getAccessToken($clientCode);

        /*
        |--------------------------------------------------------------------------
        | Get Tenant Details
        |--------------------------------------------------------------------------
        */

        $tenant = $this->tenantService
            ->getTenantConfig(
                $clientCode,
                $masterToken
            );

        /*
        |--------------------------------------------------------------------------
        | Configure Tenant DB
        |--------------------------------------------------------------------------
        */

        $this->tenantService
            ->configureTenant($tenant);

        /*
        |--------------------------------------------------------------------------
        | User Authentication
        |--------------------------------------------------------------------------
        */

        $user = User::with('team')
            ->where('email', $request->email)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {

            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], 401);
        }

        if ($user->status !== 'active') {

            return response()->json([
                'success' => false,
                'message' => 'Your account is inactive.',
            ], 403);
        }

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ], 400);
    }

    /*
    |--------------------------------------------------------------------------
    | Mobile Application Security
    |--------------------------------------------------------------------------
    */

    if ($request->filled('application_id')) {

        $validator = Validator::make($request->all(), [
            'auth_type'        => 'required|in:imei,device_id',
            'application_id'   => 'required',
            'mobile_imei_1'    => 'nullable',
            'mobile_imei_2'    => 'nullable',
            'mobile_device_id' => 'nullable',
        ]);

        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Device ID Check
        |--------------------------------------------------------------------------
        */

        if ($request->auth_type === 'device_id') {

            $userDevice = MobileAppUserDeviceId::where(
                'user_id',
                $user->id
            )
            ->where(
                'app_id',
                $request->application_id
            )
            ->where(
                'device_id',
                $request->mobile_device_id
            )
            ->where(
                'active',
                1
            )
            ->first();

            if (!$userDevice) {

                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized device.',
                ], 403);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | IMEI Check
        |--------------------------------------------------------------------------
        */

        if ($request->auth_type === 'imei') {

            if ($request->mobile_imei_1 || $request->mobile_imei_2) {

                $validImei =
                    $request->mobile_imei_1 == $user->personal_imei_1 ||
                    $request->mobile_imei_1 == $user->offical_imei_1 ||
                    $request->mobile_imei_2 == $user->personal_imei_2 ||
                    $request->mobile_imei_2 == $user->offical_imei_2;

                if (!$validImei) {

                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized IMEI.',
                    ], 403);
                }

            } else {

                return response()->json([
                    'success' => false,
                    'message' => 'IMEI is required.',
                ], 403);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Generate API Token
    |--------------------------------------------------------------------------
    */

    $token = $user
        ->createToken('API')
        ->plainTextToken;

    /*
    |--------------------------------------------------------------------------
    | Get Client Details
    |--------------------------------------------------------------------------
    */

    $client = $tenant['client_master'] ?? [];

    /*
    |--------------------------------------------------------------------------
    | Get Client Modules From Tools Database
    |--------------------------------------------------------------------------
    */

    $modules = [];

    $clientId = $client['id'] ?? null;

    if ($clientId) {

        $modules = DB::table('ats_user_tools.client_modules as cm')
            ->join(
                'ats_user_tools.modules as m',
                'cm.module_id',
                '=',
                'm.id'
            )
            ->where('cm.client_id', $clientId)
            ->select(
                'm.id',
                'm.name',
                'm.app_id'
            )
            ->distinct()
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Get User Roles
    |--------------------------------------------------------------------------
    */

    $userRoles = $user->roles ?? [];

    if (is_string($userRoles)) {

        $decodedRoles = json_decode($userRoles, true);

        if (
            json_last_error() === JSON_ERROR_NONE &&
            is_array($decodedRoles)
        ) {
            $userRoles = $decodedRoles;
        } else {
            $userRoles = [];
        }
    }

    if (!is_array($userRoles)) {
        $userRoles = [];
    }

    /*
    |--------------------------------------------------------------------------
    | Admin Check
    |--------------------------------------------------------------------------
    */

    $isAdmin = in_array('admin', $userRoles);

    /*
    |--------------------------------------------------------------------------
    | Call Listener Access
    |--------------------------------------------------------------------------
    */

    $callListenerAccess = 'Listen & Record';

    $callReviewerAccess = CallReviewerUserAccess::where(
        'user_id',
        $user->id
    )->first();

    if (
        $callReviewerAccess &&
        !empty($callReviewerAccess->listener_access)
    ) {
        $callListenerAccess = $callReviewerAccess->listener_access;
    }

    /*
    |--------------------------------------------------------------------------
    | API Response
    |--------------------------------------------------------------------------
    */

    return response()->json([

        'success' => true,

        'message' => 'Access token generated successfully.',

        'token' => $clientCode . '::' . $token,

        'client' => [
            'client_id'    => $client['id'] ?? null,
            'client_name'  => $client['client_name'] ?? null,
            'client_email' => $client['client_spoc_email'] ?? null,
            'status'       => $client['status'] ?? null,
            'status_msg'   => $client['status_message'] ?? null,
            'client_logo'  => $client['logo_path'] ?? null,
        ],

        // All modules mapped to this client
        'modules' => $modules,

        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,

            // Team details
            'team_id'   => $user->team_id,
            'team_name' => $user->team?->team_name,

            // Existing user type
            'user_type' => $isAdmin ? 'admin' : 'other',

            // Roles selected from Edit User page
            'roles' => $userRoles,

            // Call Review access
            'call_listener_access' => $callListenerAccess,
        ],
    ]);
}


}