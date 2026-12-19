<?php

use App\Http\Controllers\Api\AttendanceApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CallReviewApiController;
use App\Http\Controllers\Api\CelebrationApiController;
use App\Http\Controllers\Api\LeaveApiController;
use App\Http\Controllers\Api\SalesLeadApiController;
use App\Http\Controllers\Api\UserLocationApiController;
use App\Http\Controllers\Api\UsersApiController;
use App\Http\Controllers\Api\DesktopSettingApiController;
use App\Http\Controllers\Api\EnrollmentTokenApiController;
use App\Http\Controllers\Api\FaceRecognitionApiController;
use App\Http\Controllers\Api\PolicyApiController;
use App\Http\Controllers\Api\DeviceApiController;
use App\Http\Controllers\Api\OnDutyApiController;
use App\Http\Controllers\Api\SalarySlipApiController;
use App\Http\Controllers\Api\DeviceCommandApiController;
use App\Http\Controllers\Api\PulseUserMappingApiController;
use App\Http\Controllers\Api\WorkFromHomeApiController;
use App\Http\Controllers\Api\HierarchyApiController;
use App\Http\Controllers\Api\CompOffApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\PulseScreenshotApiController;
use App\Http\Controllers\TicketInboundEmailController;
use App\Http\Controllers\GraphWebhookController;
use App\Http\Controllers\Api\PulseBrowserActivityApiController;
use App\Http\Controllers\Api\PulseAppActivityApiController;
use App\Http\Controllers\Api\PulseLivestreamApiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LiveLocationSettingApiController;
use App\Http\Controllers\Api\UserDashboardApiController;
use App\Http\Controllers\Api\TimesheetApiController;
use App\Http\Controllers\Api\GetAssetAllocationApiController;
use App\Http\Controllers\Api\MobileAppUserDeviceIdApiController;
use App\Http\Controllers\Api\NaukriMitrApiController;
use App\Http\Controllers\Api\UserActivityLogApiController;

// PROTECTED ROUTES
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);
     Route::put('/v1/user/edit', [UsersApiController::class, 'editUser']);
     // Create User API
    Route::post('/v1/users/create', [UsersApiController::class, 'createUser']);
});

Route::prefix('v1')->group(function () {
    
    // Route::post('/forgot-password', [UsersApiController::class, 'sendOtp']);
    
    Route::post('/forgot-password-send-otp', [UsersApiController::class, 'sendOtp']);
    
    Route::post('/verify-otp', [UsersApiController::class, 'verifyOtp']);
    
    Route::post('/updated-password', [UsersApiController::class, 'updatedPassword']);

    Route::post('/login', [AuthApiController::class, 'login']);
    
   // PUBLIC API - NO SANCTUM TOKEN, BUT TENANT REQUIRED
Route::post('/mobile-app/device-register', [
    MobileAppUserDeviceIdApiController::class,
    'store'
])->middleware('tenant');

    Route::middleware(['tenant', 'auth:sanctum'])->group(function () {
        
        
        
        
        // Mobile Device Approval APIs
// Admin & IT Admin - Get Pending Requests
Route::get('/mobile-device/pending', [
    MobileAppUserDeviceIdApiController::class,
    'getPendingDeviceRequests'
]);

// Admin & IT Admin - Approve / Reject Request
Route::post('/mobile-device/approval', [
    MobileAppUserDeviceIdApiController::class,
    'updateDeviceApproval'
]);

// face  aproval  


Route::get('/face-recognition/pending', [
    FaceRecognitionApiController::class,
    'getPendingFaceRequests'
]);

Route::post('/face-recognition/approval', [
    FaceRecognitionApiController::class,
    'updateFaceApproval'
]);
        
        
       
        
        
       Route::post('/user/edit', [UsersApiController::class, 'editUser']);
       
       
       // User Activity Log APIs

Route::post('/user-activity', [
    UserActivityLogApiController::class,
    'store'
]);

Route::get('/getLastLogin', [
    UserActivityLogApiController::class,
    'getLastLogin'
]);

Route::get('/getLastActive', [
    UserActivityLogApiController::class,
    'getLastActive'
]);

Route::get('/getUserActivities', [
    UserActivityLogApiController::class,
    'getUserActivities'
]);
        
        
                // Timesheet APIs
        Route::post('/timesheets', [TimesheetApiController::class, 'create']);
        Route::post('/timesheets/{id}/edit', [TimesheetApiController::class, 'edit']);
        
        Route::get('/timesheets/naukri-mitr-tasks', [
    TimesheetApiController::class,
    'getNaukriMitrTasks'
]);
        
        
        // NaukriMitr Access Token API
Route::get('/naukri-mitr/token', [
    NaukriMitrApiController::class,
    'getToken'
]);


// NaukriMitr Tasks API
Route::get('/naukri-mitr/tasks', [
    NaukriMitrApiController::class,
    'getTasks'
]);
        
        Route::get('/get-timesheet', [TimesheetApiController::class, 'getTimesheets']);
        
        
        // Timesheet Master APIs

// Get Projects with Activities and SubActivities
Route::get('/projects', [TimesheetApiController::class, 'getProjects']);

// Get Customers
Route::get('/customers', [TimesheetApiController::class, 'getCustomers']);
        
        // Asset Allocation API
Route::get('/getAssetAllocation', [
    GetAssetAllocationApiController::class,
    'getAssetAllocation'
]);
        
        
                    //Hierarchy Chart API (returns complete chart data)
        Route::get('/hierarchy', [HierarchyApiController::class, 'index']);
 
          // Get notifications - app_id in URL
        Route::get('/notifications', [NotificationApiController::class, 'index']);
        
        //
         Route::post('/update-notification', [NotificationApiController::class, 'update']);


        // Attendance APIs
        Route::get('/user-locations/{user_id}', [AttendanceApiController::class, 'userLocations']);
        Route::post('/user-punch', [AttendanceApiController::class, 'userPunch']);
        Route::get('/user-punches', [AttendanceApiController::class, 'getUserPunches']);
        
        //   Route::post('/attendance-duration-reason', [AttendanceApiController::class, 'storeAttendanceDuration']);
        
        Route::post(
    '/attendance-duration-reason',
    [AttendanceApiController::class, 'storeAttendanceDuration']
);


Route::get(
    '/attendance-duration-reason',
    [AttendanceApiController::class, 'getAttendanceDuration']
);
        
 
 Route::post(
    '/employee/home-location-change-request',
    [AttendanceApiController::class, 'employeeHomeLocationChangeRequest']
);


Route::post(
    '/home/location/update',
    [AttendanceApiController::class, 'reviewHomeLocationUpdate']
);


Route::get(
    '/home/location/requests',
    [AttendanceApiController::class, 'getHomeLocationRequests']
);


Route::post(
    '/review-home-location-update',
    [AttendanceApiController::class, 'reviewHomeLocationUpdate']
);



        // Attendance Punch Audit
        Route::get('/attendance-punch-audit', [AttendanceApiController::class, 'getAttendancePunchAudit']);
        Route::post('/attendance-punch-audit', [AttendanceApiController::class, 'storeAttendancePunchAudit']);
        
        Route::post('/punch-request', [AttendanceApiController::class, 'punchRequest']);
        
 
        // Manager/Admin - Get pending punch requests
        Route::get('/punch-request', [AttendanceApiController::class, 'getPunchRequests']);
 
        // Manager/Admin - Approve / Reject punch request
        Route::post('/attendance/punch-request/update-status', [AttendanceApiController::class, 'processPunchRequest']);
        // Route::get('/leave-requests', [LeaveApiController::class, 'getLeaveRequests']);
        // Manager/Admin - Get pending leave requests
        Route::get('/leave-requests', [LeaveApiController::class, 'leaveRequests']);
         Route::post('/leave-request/update-status', [LeaveApiController::class, 'updateStatus']);
       
       
        // Work From Home Request APIs

        Route::post('/wfh/requests', [WorkFromHomeApiController::class,'getWorkFromHomeRequests']);

        Route::post('/wfh/apply', [WorkFromHomeApiController::class, 'applyWorkFromHome']);

        Route::post('/wfh/status', [WorkFromHomeApiController::class, 'updateWorkFromHomeStatus']);

        Route::get('/wfh/manager', [WorkFromHomeApiController::class, 'getManagerWorkFromHomeRequests']);

       
          // comp off api 
        
        Route::post('/comp-off/requests', [CompOffApiController::class,'getCompOffRequests']);
        Route::post('/comp-off/apply', [CompOffApiController::class,'applyCompOff']);
        Route::post('/comp-off/status', [CompOffApiController::class,'updateCompOffStatus']);
        Route::get('/comp-off/manager', [CompOffApiController::class, 'getManagerCompOffRequests']);
      
        
       
 
         // Manager/Admin - Get pending punch requests
        //  Route::get('/punch-request', [AttendanceApiController::class, 'getPunchRequests']);
 
        // Manager/Admin - Approve / Reject punch request
         Route::post('/punch-request/{id}/process', [AttendanceApiController::class, 'processPunchRequest']);
 

        // Holidays APIs
        Route::get('/holidays', [AttendanceApiController::class, 'holidays']);

        // Get Users APIs
        Route::get('/users', [UsersApiController::class, 'getUsersApi']);
        
         // Get Logged-in User Personal Details
        Route::get('/user/personal-details', [UsersApiController::class, 'personalDetails']);

        // Call Review APIs
        Route::get('/reviews', [CallReviewApiController::class, 'getCallReviews']);
        Route::post('/reviews/saveCallLog', [CallReviewApiController::class, 'saveCallReview']);
        Route::post('/reviews/saveMultipleCallLogs', [CallReviewApiController::class, 'saveMultipleCallReviews']);
        Route::post('/reviews/saveNote', [CallReviewApiController::class, 'saveNoteCallReview']);
        Route::post('/reviews/saveRecording', [CallReviewApiController::class,'saveRecordingCallReview']);
        Route::get('/reviews/{id}/history', [CallReviewApiController::class, 'history']);
        Route::get('/leads/{lead_id}/recordings', [CallReviewApiController::class, 'getLeadRecordings']);
        Route::get('/candidates/{candidate_id}/recordings',[CallReviewApiController::class, 'getCandidateRecordings']);
        Route::post('/update-call-review', [CallReviewApiController::class, 'updateCallReview']);
        Route::post('/reviews/saveCalllogHistory', [CallReviewApiController::class, 'storeCalllogReviewHistory']);
        Route::get('/reviews/getCalllogHistory', [CallReviewApiController::class, 'getCalllogReviewHistory']);
 
        

        // Leave Api  vis
        Route::get('/leave/balance', [LeaveApiController::class, 'leaveBalance']);
        Route::post('/leave/apply', [LeaveApiController::class, 'applyLeave']);
        Route::get('/leave/history', [LeaveApiController::class, 'leaveHistory']);
        
          // On Duty Request APIs
 
        // Manager/Admin - Get pending On Duty requests vishal
        Route::post('/on-duty-requests', [OnDutyApiController::class, 'getOnDutyRequests']);
 
        // on duty apply status  
        Route::post('/on-duty/apply', [OnDutyApiController::class, 'applyOnDuty' ]);
 
        // on Duty status
        Route::post('/on-duty/status', [OnDutyApiController::class, 'updateOnDutyStatus']);
 
        //on duty manager
        Route::get('/on-duty/manager', [ OnDutyApiController::class,'getManagerOnDutyRequests']);
 

        // Attendance Setting Api
        Route::get('/getAttendancePunchSettingApi', [AttendanceApiController::class, 'getAttendancePunchSettingApi']);

        // Call Review Setting Api
        Route::get('/getCallReviewSettingApi', [CallReviewApiController::class, 'getCallReviewSettingApi']);

        // Create Lead in Sales CRM
        Route::post('/createSalesLeadApi', [SalesLeadApiController::class, 'createSalesLeadApi']);
        Route::post('/updateSalesLeadApi', [SalesLeadApiController::class, 'updateSalesLeadApi']);

        // Celebration Api
        Route::get('/celebrations', [CelebrationApiController::class, 'celebrations']);
        
        // Inbound email webhook parser
        Route::post('/tickets/inbound-email', [TicketInboundEmailController::class, 'handleWebhook'])
            ->name('tickets.inbound-email');

        // Microsoft Graph subscription notification webhook
        Route::post('/graph/webhook', [GraphWebhookController::class, 'handleWebhook'])
            ->name('graph.webhook');


        // User Location tracking endpoint
        Route::post('/user/location', [UserLocationApiController::class, 'store']);
        Route::get('/user/location', [UserLocationApiController::class, 'index']);
        Route::post('/user/fcm-token', [UsersApiController::class, 'updateFcmToken']);
        
        Route::get(
    '/get-user-location-report',
    [UserLocationApiController::class, 'getUserLocationReport']
);
        // Live Tracking Batch API
        Route::post('/live-tracking/batch', [UserLocationApiController::class, 'batch']);
        
        // Live Location Settings API
Route::post('/live-location/settings', [LiveLocationSettingApiController::class, 'index']);

        
 
         // Salary Slip API
        Route::post('/salary-slip', [SalarySlipApiController::class, 'show']);
         
         // API 1: Enrollment Token / QR Generate
        Route::post('/enrollment-token', [EnrollmentTokenApiController::class, 'store']);
 
        // API 2: Policy Create / Update
        // Route::post('/policy', [PolicyApiController::class, 'storeOrUpdate']);
 
        // API 3: Policy Get
        // Route::get('/policy', [PolicyApiController::class, 'getPolicyByDevice']);
        // Route::get('/policy/{device_id}', [PolicyApiController::class, 'getPolicyByDevice']);
        
        // Route::get('/policy', [PolicyApiController::class, 'getPolicyByDevice']);
        // Route::get('/policy/{device_id}', [PolicyApiController::class, 'getPolicyByDevice']);
        
        Route::post('/policies', [PolicyApiController::class, 'storeOrUpdate']);
        Route::post('/policy', [PolicyApiController::class, 'storeOrUpdate']);
        Route::get('/policies/{device_id?}', [PolicyApiController::class, 'getPolicyByDevice']);
        Route::get('/policy/{device_id?}', [PolicyApiController::class, 'getPolicyByDevice']);
        Route::get('/policy-param-list', [PolicyApiController::class, 'getParamList']);
        Route::get('/policy-params', [PolicyApiController::class, 'getParamList']);
        
        // MDM Public Policy Root routes for legacy APKs (without /v1 prefix)
        // Route::match(['get', 'post'], '/policy/{asset_id?}', [PolicyApiController::class, 'getPolicyByDevice']);
        // Route::match(['get', 'post'], '/policies/{asset_id?}', [PolicyApiController::class, 'getPolicyByDevice']);
     
        // API 4: Device Register
        Route::post('/devices/register', [DeviceApiController::class, 'register']);
     
        // API 5: Command Create
        Route::post('/devices/commands', [DeviceCommandApiController::class, 'store']);
        Route::post('/devices/{device_id}/commands', [DeviceCommandApiController::class, 'store']);
     
        // API 6: Command List / Poll (Device polls pending commands)
        Route::get('/devices/commands', [DeviceCommandApiController::class, 'index']);
        Route::get('/devices/{device_id}/commands', [DeviceCommandApiController::class, 'index']);
     
        // API 7: Command Acknowledge
        Route::post('/devices/commands/ack', [DeviceCommandApiController::class, 'acknowledge']);
        Route::post('/devices/{device_id}/commands/{command_id}/ack', [DeviceCommandApiController::class, 'acknowledge']);
        
        Route::post('/devices/fcm-command', [DeviceCommandApiController::class, 'fcmCommand']);
        Route::post('/devices/{asset_id}/fcm-command', [DeviceCommandApiController::class, 'fcmCommand']);
        Route::post('/assets/fcm-command', [DeviceCommandApiController::class, 'fcmCommand']);
        Route::post('/assets/{asset_id}/fcm-command', [DeviceCommandApiController::class, 'fcmCommand']);
        Route::post('/fcm/command', [DeviceCommandApiController::class, 'fcmCommand']);
 
        // API 9: Devices List (For Admin Panel)
        Route::get('/devices', [DeviceApiController::class, 'index']);
        
        // API 8: Device Heartbeat
        Route::post('/devices/heartbeat', [DeviceApiController::class, 'heartbeat']);
        Route::post('/devices/{device_id}/heartbeat', [DeviceApiController::class, 'heartbeat']);
        
                // UNIView Desktop Settings API
       
        // UNIView Pulse Screenshot API
       // UNIView Service Agent Endpoints (Tenant Connection Middleware)
   
        // //shikhar
        // Route::delete('/leave/delete/{id}', [LeaveApiController::class, 'deleteLeave']);
        // Route::get('/leave/transactions', [LeaveApiController::class, 'leaveTransactions']);
 
        // // Manager / Admin Leave Management APIs
        // Route::get('/manager/leave-requests', [LeaveApiController::class, 'managerLeaveRequests']);
        // Route::post('/manager/leave-requests/{id}/process', [LeaveApiController::class, 'processLeaveRequest']);
        // Route::post('/manager/leave-requests/{id}/approve', [LeaveApiController::class, 'approveLeave']);
        // Route::post('/manager/leave-requests/{id}/reject', [LeaveApiController::class, 'rejectLeave']);
 
        // Route::get('/leave/details/{id}', [LeaveApiController::class, 'getLeaveDetails']);
        // Route::post('/leave/update/{id}', [LeaveApiController::class, 'updateLeave']);
 
    
 
    // Face Recognition API aliases
    Route::post('/face-recognition', [FaceRecognitionApiController::class, 'store']);
    Route::get('/face-recognition/{user_id?}', [FaceRecognitionApiController::class, 'show']);





    // Public Service Agent Endpoints (Background Client Sync)
    Route::get('/desktopsettings', [DesktopSettingApiController::class, 'index']);
    Route::get('/desktop-settings', [DesktopSettingApiController::class, 'index']);
    
    
    //dashboard api
    
    Route::post('/user-dashboard/attendance-metrics', [
    UserDashboardApiController::class,
    'getAttendanceMetrics'
]);



    
    
    
    Route::get('/mobile-apps/{application}/download-latest', [EnrollmentTokenApiController::class, 'downloadLatestApk']);
    Route::get('/mobile-apps/{application}/latest.apk', [EnrollmentTokenApiController::class, 'downloadLatestApk']);
    
      // UNIView Live Screen Streaming Admin / Viewer APIs
        // Route::post('/pulse/livestream/start', [PulseLivestreamApiController::class, 'startSession']);
        // Route::post('/pulse/livestream/stop', [PulseLivestreamApiController::class, 'stopSession']);
        // Route::get('/pulse/livestream/feed/{userId}', [PulseLivestreamApiController::class, 'getFeed']);
        // Route::get('/pulse/livestream/online-users', [PulseLivestreamApiController::class, 'getOnlineUsers']);
 
    
});
    // UNIView Service Agent & Livestream Endpoints (Tenant Connection Middleware)
    Route::middleware('tenant')->group(function () {
        Route::get('/desktopsettings', [DesktopSettingApiController::class, 'index']);
        Route::post('/pulse-screenshot', [PulseScreenshotApiController::class, 'store']);
        Route::get('/pulse-screenshot', [PulseScreenshotApiController::class, 'index']);
        Route::post('/pulse-browser-activity', [PulseBrowserActivityApiController::class, 'store']);
        Route::get('/pulse-browser-activity', [PulseBrowserActivityApiController::class, 'index']);
        Route::post('/pulse-app-activity', [PulseAppActivityApiController::class, 'store']);
        Route::get('/pulse-app-activity', [PulseAppActivityApiController::class, 'index']);
        Route::get('/pulse-user-mappings', [PulseUserMappingApiController::class, 'index']);
       
        // UNIView Live Screen Streaming APIs
        Route::post('/pulse/livestream/status', [PulseLivestreamApiController::class, 'checkStatus']);
        Route::post('/pulse/livestream/frame', [PulseLivestreamApiController::class, 'uploadFrame']);
        Route::post('/pulse/livestream/start', [PulseLivestreamApiController::class, 'startSession']);
        Route::post('/pulse/livestream/stop', [PulseLivestreamApiController::class, 'stopSession']);
        Route::get('/pulse/livestream/feed/{userId}', [PulseLivestreamApiController::class, 'getFeed']);
        Route::get('/pulse/livestream/online-users', [PulseLivestreamApiController::class, 'getOnlineUsers']);
        
        Route::get('/pulse/livestream/stream/{userId}', [PulseLivestreamApiController::class, 'streamMjpeg']);
        Route::get('/pulse/livestream/frame-image/{userId}', [PulseLivestreamApiController::class, 'getLatestFrameImage']);
    });
        
        
Route::get('/mobile-apps/{application}/download-latest', [EnrollmentTokenApiController::class, 'downloadLatestApk']);
Route::get('/mobile-apps/{application}/latest.apk', [EnrollmentTokenApiController::class, 'downloadLatestApk']);
Route::match(['GET', 'POST'], '/pulse/livestream/view-url', [PulseLivestreamApiController::class, 'getViewUrl']);

});





// Route::get('/toolsMasterSettings', [ToolsMasterApiController::class, 'index']);

// Route::get('/atsClientsSysConfigAPI/{customer_code}', [AtsClientsSysConfigApiController::class, 'getAtsSysConfig']);

// Route::get('/lmsClientsSysConfigAPI/{customer_code}', [LmsClientsSysConfigApiController::class, 'getLmsSysConfig']);