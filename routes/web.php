<?php

use App\Http\Controllers\AccountAdvanceController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AdvanceRequestController;
use App\Http\Controllers\AssetAllocationController;
use App\Http\Controllers\AssetCategoryController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetDocumentController;
use App\Http\Controllers\AssetRepairController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\MdmEnrollmentController;
use App\Http\Controllers\DeviceCommandAdminController;
use App\Http\Controllers\AttendanceLocationController;
use App\Http\Controllers\AttendanceSettingController;
use App\Http\Controllers\RunPayrollController;
use App\Http\Controllers\HrAppraisalController;
use App\Http\Controllers\UserAppraisalController;
use App\Http\Controllers\UserAppraisalKpiController;
use App\Http\Controllers\ManagerAppraisalController;
use App\Http\Controllers\Api\NaukriMitrApiController;
use App\Http\Controllers\HrDocumentController;
// use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CallReviewSettingController;
// use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CompOffController;
use App\Http\Controllers\ContactInfoController;
use App\Http\Controllers\CustomerController;
// use App\Http\Controllers\CustomerJobController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DayShiftScheduleController;
use App\Http\Controllers\EmployeeFamilyController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\MobileAppUserDeviceIdController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\CallReviewerUserAccessController;
use App\Http\Controllers\AttendanceLeaveReportController;
use App\Http\Controllers\AttendanceOnDutyReportController;
use App\Http\Controllers\AttendanceWFHReportController;
use App\Http\Controllers\AttendanceCompOffReportController;
use App\Http\Controllers\TimesheetReportController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\ManagerAdvanceController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\OnDutyController;
use App\Http\Controllers\PersonalInfoController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PunchAuditReportController;
use App\Http\Controllers\AppraisalCycleController;
use App\Http\Controllers\RatingMasterController;
use App\Http\Controllers\KpiTemplateController;
// use App\Http\Controllers\RecruiterAssignmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AttendanceReportController;
// use App\Http\Controllers\SaleController;
// use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\SetvetingsController;
use App\Http\Controllers\ShiftScheduleController;
use App\Http\Controllers\SIMRechargeController;
// use App\Http\Controllers\SourcingReportController;
use App\Http\Controllers\SubActivityController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskReportController;
use App\Http\Controllers\TeamController;
// use App\Http\Controllers\TenderController;
use App\Http\Controllers\TimesheetApprovalController;
use App\Http\Controllers\TimesheetController;
use App\Http\Controllers\ToolsMasterController;
use App\Http\Controllers\UploadMobileAppController;
use App\Http\Controllers\UserAttendanceLocationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceRemarkController;
use App\Http\Controllers\InvoiceSettingController;
use App\Http\Controllers\ReviewCallReportController;
use App\Http\Controllers\PulseAdminController;
use App\Http\Controllers\Api\PulseLivestreamApiController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\WorkFromHomeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GroupMemberController;
use App\Http\Controllers\SupportGroupController;
use App\Http\Controllers\SlaPolicyController;
use App\Http\Controllers\GroupTypeController;
use App\Http\Controllers\WatcherController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\PolicyParamListController;
use App\Http\Controllers\PolicyParamController;
use App\Http\Controllers\Api\UserLocationApiController;
use App\Http\Controllers\UserLocationWebController;
use App\Http\Controllers\DesktopSettingController;
use App\Http\Controllers\SalaryStructureController;
use App\Http\Controllers\EmployeeSalaryController;
use App\Http\Controllers\PayrollPeriodController;
use App\Http\Controllers\PayrollRunController;
use App\Http\Controllers\SalarySlipTemplateController;
use App\Http\Controllers\SalarySlipController;
use App\Http\Controllers\SalaryComponentsListController;
use App\Http\Controllers\TdsTaxSlabController;
use App\Http\Controllers\ProfessionalTaxSlabController;
use App\Http\Controllers\PayrollSettingsController;
use App\Http\Controllers\EmployeeTaxDeclarationController;
use App\Http\Controllers\CustomerContractorMappingController;
use App\Http\Controllers\MonthlyAttendanceReportController;
use App\Http\Controllers\AttendanceRecalculationController;
use App\Http\Controllers\UserAttendanceSettingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OnboardingTaskTemplateController;
use App\Http\Controllers\PolicyMasterController;
use App\Http\Controllers\UserPolicyAcceptanceController;
use App\Http\Controllers\UserDocumentController;
use App\Http\Controllers\DesignationMasterController;
use App\Http\Controllers\UserOnboardingController;
use App\Http\Controllers\UserLiveLocationSettingController;
use App\Http\Controllers\UserOnboardingTaskController;
use App\Http\Controllers\ChatboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\UserViolationController;
use App\Http\Controllers\UserViolationRemarkController;
use App\Http\Controllers\WorkingDayMinHourController;
use App\Http\Controllers\BranchTransferRequestController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\OffboardingTaskTemplateController;
use App\Http\Controllers\UserOffboardingTaskController;
use App\Http\Controllers\ResignationReasonController;
use App\Http\Controllers\UserResignationController;
use App\Http\Controllers\FaceRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerSettingController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\BiometricController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['tenant', 'auth', 'session.timeout'])->group(function () {


    // NaukriMitr Tasks
    Route::get('/naukri-mitr/tasks', [
        NaukriMitrApiController::class,
        'getTasks'
    ])->name('naukri-mitr.tasks');

    Route::get('/biometric', [BiometricController::class, 'index'])->name('biometric.index');
    Route::get('/biometric/users/search', [BiometricController::class, 'searchAppUsers'])->name('biometric.users.search');
    Route::post('/biometric/providers', [BiometricController::class, 'storeProvider'])->name('biometric.providers.store');
    Route::put('/biometric/providers/{providerId}', [BiometricController::class, 'updateProvider'])->name('biometric.providers.update');
    Route::delete('/biometric/providers/{providerId}', [BiometricController::class, 'destroyProvider'])->name('biometric.providers.destroy');
    Route::post('/biometric/locations', [BiometricController::class, 'storeLocation'])->name('biometric.locations.store');
    Route::put('/biometric/locations/{locationId}', [BiometricController::class, 'updateLocation'])->name('biometric.locations.update');
    Route::post('/biometric/devices', [BiometricController::class, 'storeDevice'])->name('biometric.devices.store');
    Route::put('/biometric/devices/{deviceId}', [BiometricController::class, 'updateDevice'])->name('biometric.devices.update');
    Route::post('/biometric/mappings', [BiometricController::class, 'storeMapping'])->name('biometric.mappings.store');
    Route::put('/biometric/users/{biometricUserId}', [BiometricController::class, 'updateBiometricUser'])->name('biometric.users.update');
    Route::post('/biometric/import', [BiometricController::class, 'import'])->name('biometric.import');
    Route::get('/biometric/export', [BiometricController::class, 'export'])->name('biometric.export');


    Route::middleware('role:admin,it admin')->group(function () {

        // Start User Management
        Route::resource('users', UserController::class);
        // Route::resource('mobile-app-user-devices',MobileAppUserDeviceIdController::class)->except(['show']);
        Route::resource('mobile-app-user-devices', MobileAppUserDeviceIdController::class);

        Route::resource('personal-info', PersonalInfoController::class);

        Route::get('/users/{user}/address', [UserController::class, 'address'])
            ->name('users.contact-info');

        Route::get('/users/{user}/personal-info', [UserController::class, 'personalInfo'])
            ->name('users.personal-info');

        Route::resource('personal-info', PersonalInfoController::class)->except(['create', 'index', 'show', 'destroy']);

        Route::put('/contact-info/{contactInfo}', [ContactInfoController::class, 'update'])
            ->name('contact-info.update');

        // Store Contact Information
        Route::post('/contact-info', [ContactInfoController::class, 'store'])
            ->name('contact-info.store');

        // Update Contact Information
        Route::resource('employee-family', EmployeeFamilyController::class);
    });


    // List all offboarding tasks
    Route::get(
        'user-offboarding-tasks',
        [UserOffboardingTaskController::class, 'index']
    )->name('user-offboarding-tasks.index');

    // Bulk update tasks
    Route::post(
        'user/offboarding/tasks/bulk-update',
        [UserOffboardingTaskController::class, 'bulkUpdate']
    )
        ->name('user-updateindex');

    // Resource routes except index
    Route::resource(
        'user-offboarding-tasks',
        UserOffboardingTaskController::class
    )->except([
        'index',
    ]);



    /*
    |--------------------------------------------------------------------------
    | Dashboard, Profile, Logout Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/data', [DashboardController::class, 'getDashboardData'])->name('dashboard.data');
    // Route::get('/profile', [DashboardController::class, 'index'])->name('profile');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // My Profile
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile');

    Route::get('/profile/id-card', [ProfileController::class, 'idCard'])
        ->name('profile.id-card');

    // Change Password Routes
    Route::get('/change-password', [ChangePasswordController::class, 'index'])
        ->name('password.change');

    Route::post('/change-password', [ChangePasswordController::class, 'update'])
        ->name('password.update');


    /*
    |--------------------------------------------------------------------------
    | Notification Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');


    Route::get('/notifications/{id}/redirect', [NotificationController::class, 'redirect'])
        ->name('notifications.redirect');

    Route::post('/notifications/update', [NotificationController::class, 'updateNotification'])
        ->name('notifications.update');

    Route::middleware('role:admin')->group(function () {

        Route::get('/notifications/create', [NotificationController::class, 'create'])
            ->name('notifications.create');

        Route::post('/notifications', [NotificationController::class, 'store'])
            ->name('notifications.store');
    });


    /*
    |------------------------------------------------------------------------
    | User Routes
    */





    //chatboard

    // =========================================================
    // CHATBOARD ROUTES
    // =========================================================


    // Private routes: Sirf logged-in users access kar sakte hain.
    Route::middleware(['auth'])->group(function () {

        Route::get('/chatboard', [ChatboardController::class, 'index'])
            ->name('chatboard.index');

        Route::get('/chatboard/history', [ChatboardController::class, 'history'])
            ->name('chatboard.history');

        Route::get('/chatboard/models', [ChatboardController::class, 'geminiModels'])
            ->name('chatboard.models');
    });


    /*
    |--------------------------------------------------------------------------
    | Attendance Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,manager,employee,contractor')->group(function () {

        Route::post('/leave-requests/{id}/cancel', [LeaveRequestController::class, 'cancel'])
            ->name('leave-requests.cancel');


        Route::post('/attendance/punch', [AttendanceController::class, 'punch'])->name('attendance.punch');
        Route::get('/user/map-tracking', [UserLocationWebController::class, 'index'])->name('user.map-tracking');

        Route::get('/user/map-tracking', [UserLocationWebController::class, 'index'])->name('user.map-tracking');
        Route::get('/web-api/user/location', [UserLocationApiController::class, 'index'])->name('web-api.user-location');

        Route::get('/manager/attendance/requests', [AttendanceController::class, 'managerRequests'])->name('manager.attendance.requests');


        Route::post('/manager/attendance/{id}/process', [AttendanceController::class, 'managerProcess'])->name('manager.attendance.process');

        Route::resource('attendance', AttendanceController::class);

        // Day-wise Minimum Working Hours
        Route::get('/working-day-hours', [
            WorkingDayMinHourController::class,
            'index'
        ])->name('working-day-hours');

        // Edit Working Hours
        Route::get('/working-day-hours/{id}/edit', [
            WorkingDayMinHourController::class,
            'edit'
        ])->name('working-day-hours.edit');

        // Update Working Hours
        Route::put('/working-day-hours/{id}', [
            WorkingDayMinHourController::class,
            'update'
        ])->name('working-day-hours.update');


        Route::resource('holidays', HolidayController::class);

        Route::prefix('attendance-reports/punch-report')->name('attendance-reports.punch-report.')->group(function () {

            Route::get('/', [PunchAuditReportController::class, 'index'])->name('index');

            Route::get('/export', [PunchAuditReportController::class, 'export'])->name('export');
        });


        // leave report
        Route::prefix('attendance-reports/leave-report')
            ->name('attendance-reports.leave-report.')
            ->group(function () {

                Route::get('/', [AttendanceLeaveReportController::class, 'index'])
                    ->name('index');

                Route::get('/export', [AttendanceLeaveReportController::class, 'export'])
                    ->name('export');
            });

        /* on duty routes */
        Route::get('/on-duty/', [OnDutyController::class, 'index'])->name('onduty.index');

        Route::get(
            '/on-duty/create',
            [OnDutyController::class, 'create']
        )->name('onduty.create');

        Route::post(
            '/on-duty',
            [OnDutyController::class, 'store']
        )->name('onduty.store');

        Route::get(
            '/on-duty/{id}/edit',
            [OnDutyController::class, 'edit']
        )->name('onduty.edit');

        Route::put(
            '/on-duty/{id}',
            [OnDutyController::class, 'update']
        )->name('onduty.update');

        Route::post(
            '/on-duty/{id}/cancel',
            [OnDutyController::class, 'cancel']
        )->name('onduty.cancel');



        // on duty report
        Route::prefix('attendance-reports/on-duty-report')
            ->name('attendance-reports.on-duty-report.')
            ->group(function () {

                Route::get('/', [AttendanceOnDutyReportController::class, 'index'])
                    ->name('index');

                Route::get('/export', [AttendanceOnDutyReportController::class, 'export'])
                    ->name('export');
            });



        /* compoff routes */
        Route::get(
            '/comp-off/',
            [CompOffController::class, 'index']
        )->name('compoff.index');

        Route::get(
            '/comp-off/create',
            [CompOffController::class, 'create']
        )->name('compoff.create');

        Route::post(
            '/comp-off',
            [CompOffController::class, 'store']
        )->name('compoff.store');

        Route::get(
            '/comp-off/{id}/edit',
            [CompOffController::class, 'edit']
        )->name('compoff.edit');

        Route::put(
            '/comp-off/{id}',
            [CompOffController::class, 'update']
        )->name('compoff.update');

        // Employee Comp Off Cancellation
        Route::post(
            '/comp-off/{id}/cancel',
            [CompOffController::class, 'cancel']
        )->name('compoff.cancel');


        // comp off report

        Route::prefix('attendance-reports/compoff-report')
            ->name('attendance-reports.compoff-report.')
            ->group(function () {

                Route::get('/', [AttendanceCompOffReportController::class, 'index'])
                    ->name('index');

                Route::get('/export', [AttendanceCompOffReportController::class, 'export'])
                    ->name('export');
            });



        /* work from home routes */
        Route::get(
            '/wfh/',
            [WorkFromHomeController::class, 'index']
        )->name('wfh.index');

        Route::get(
            '/wfh/create',
            [WorkFromHomeController::class, 'create']
        )->name('wfh.create');

        Route::post(
            '/wfh',
            [WorkFromHomeController::class, 'store']
        )->name('wfh.store');

        Route::get(
            '/wfh/{id}/edit',
            [WorkFromHomeController::class, 'edit']
        )->name('wfh.edit');

        Route::put(
            '/wfh/{id}',
            [WorkFromHomeController::class, 'update']
        )->name('wfh.update');
    });

    Route::post(
        '/wfh/{id}/cancel',
        [WorkFromHomeController::class, 'cancel']
    )->name('wfh.cancel');

    /*
|--------------------------------------------------------------------------
| ADMIN EMPLOYEE PUNCH IN / PUNCH OUT
|--------------------------------------------------------------------------
*/
    Route::middleware('role:admin')
        ->prefix('admin/attendance')
        ->name('attendance.admin-punch.')
        ->group(function () {

            // Show Admin Punch Form
            Route::get('/create', [AttendanceController::class, 'adminPunchCreate'])
                ->name('create');

            // Save Employee Punch In / Punch Out
            Route::post('/store', [AttendanceController::class, 'adminPunchStore'])
                ->name('store');
        });

    // wfh report
    Route::prefix('attendance-reports')
        ->name('attendance-reports.')
        ->group(function () {

            Route::get(
                '/wfh-report',
                [AttendanceWFHReportController::class, 'index']
            )->name('wfh-report.index');

            Route::get(
                '/wfh-report/export',
                [AttendanceWFHReportController::class, 'export']
            )->name('wfh-report.export');

            // Attendance  Reports
            Route::prefix('reports')
                ->name('reports.')
                ->group(function () {

                    // Daily Report
                    Route::get('/daily', [AttendanceReportController::class, 'index'])
                        ->name('daily');

                    Route::get('/daily/export', [AttendanceReportController::class, 'export'])
                        ->name('daily.export');




                    // Monthly Report
                    Route::get('/monthly', [MonthlyAttendanceReportController::class, 'index'])
                        ->name('monthly');

                    Route::get('/monthly/export', [MonthlyAttendanceReportController::class, 'export'])
                        ->name('monthly.export');


                    // recalculation        

                    Route::get(
                        '/recalculate',
                        [AttendanceRecalculationController::class, 'index']
                    )->name('recalculate');

                    Route::post(
                        '/recalculate',
                        [AttendanceRecalculationController::class, 'recalculate']
                    )->name('recalculate.submit');
                });
        });




    // Face Request - Admin Only
    Route::get('/face-requests', [FaceRequestController::class, 'index'])
        ->name('face-request.index');

    Route::get('/face-requests/{id}', [FaceRequestController::class, 'show'])
        ->name('face-request.show');

    Route::patch('/face-requests/{id}/approve', [FaceRequestController::class, 'approve'])
        ->name('face-request.approve');

    Route::patch('/face-requests/{id}/reject', [FaceRequestController::class, 'reject'])
        ->name('face-request.reject');

    // attendance-locations
    Route::middleware(['role:admin'])->group(function () {

        Route::resource('attendance-locations', AttendanceLocationController::class);

        Route::resource('user-attendance-locations', UserAttendanceLocationController::class);

        Route::resource('settings/shift-schedule', ShiftScheduleController::class);
        Route::resource('settings/day-shift-schedule', DayShiftScheduleController::class);

        // user location seetings  

        Route::resource('user-live-location-settings', UserLiveLocationSettingController::class);






        Route::resource('leave-types', LeaveTypeController::class);


        Route::resource('attendance-settings', AttendanceSettingController::class)
            ->only(['index', 'edit', 'update']);

        Route::resource('user-attendance-settings', UserAttendanceSettingController::class);



        /*
    |--------------------------------------------------------------------------
    | UNIView Admin Activity & Monitoring Review Routes
    |--------------------------------------------------------------------------
    */
        Route::middleware('role:admin')->prefix('uniview')->name('uniview.')->group(function () {
            Route::get('/', [PulseAdminController::class, 'overview'])->name('overview');
            Route::get('/livestream', [PulseAdminController::class, 'livestream'])->name('livestream');
            Route::get('/screenshots', [PulseAdminController::class, 'screenshots'])->name('screenshots');
            Route::get('/screenshot-file/{id}', [PulseAdminController::class, 'viewScreenshot'])->name('screenshot.file');
            Route::get('/browser-activity', [PulseAdminController::class, 'browserActivity'])->name('browser-activity');
            Route::get('/app-activity', [PulseAdminController::class, 'appActivity'])->name('app-activity');
            Route::get('/app-activity/details', [PulseAdminController::class, 'appDetails'])->name('app-activity.details');


            // User & Endpoint Mapping Routes
            Route::get('/user-mappings', [PulseAdminController::class, 'userMappings'])->name('user-mappings');
            Route::post('/user-mappings/save', [PulseAdminController::class, 'saveUserMapping'])->name('user-mappings.save');
            Route::post('/user-mappings/auto-match', [PulseAdminController::class, 'autoMatchUserMappings'])->name('user-mappings.auto-match');
            Route::post('/user-mappings/delete/{id}', [PulseAdminController::class, 'deleteUserMapping'])->name('user-mappings.delete');

            // Live Screen Stream Admin Controller Endpoints (Web Session Authenticated)
            Route::post('/livestream/start', [PulseLivestreamApiController::class, 'startSession'])->name('livestream.start');
            Route::post('/livestream/stop', [PulseLivestreamApiController::class, 'stopSession'])->name('livestream.stop');
            Route::get('/livestream/feed/{userId}', [PulseLivestreamApiController::class, 'getFeed'])->name('livestream.feed');
            Route::get('/livestream/online-users', [PulseLivestreamApiController::class, 'getOnlineUsers'])->name('livestream.users');
        });
    });

    /*
|--------------------------------------------------------------------------
| Onboarding & HR Corner Routes
|--------------------------------------------------------------------------
*/

    Route::middleware('role:admin,hr')->group(function () {

        Route::resource('onboarding/task-template', OnboardingTaskTemplateController::class)
            ->parameters(['task-template' => 'taskTemplate'])
            ->names('onboarding.task-template');



        Route::patch(
            '/onboarding/tasks/{task}/status',
            [UserOnboardingTaskController::class, 'updateStatus']
        )->name('onboarding.tasks.updateStatus');


        Route::post(
            '/onboarding/tasks/bulk-update-statuses',
            [UserOnboardingTaskController::class, 'bulkUpdateStatuses']
        )->name('onboarding.tasks.bulkUpdateStatuses');

        /*
|--------------------------------------------------------------------------
| User Violations
|--------------------------------------------------------------------------
*/

        Route::resource('user_violations', UserViolationController::class)
            ->parameters([
                'user_violations' => 'userViolation'
            ])
            ->names('user_violations');


        /*
|--------------------------------------------------------------------------
| User Violation Remarks
|--------------------------------------------------------------------------
*/

        Route::post(
            'user-violations/{userViolation}/remarks',
            [UserViolationRemarkController::class, 'store']
        )->name('user-violations.remarks.store');

        Route::put(
            'user-violations/{userViolation}/remarks/{remark}',
            [UserViolationRemarkController::class, 'update']
        )->name('user-violations.remarks.update');

        Route::delete(
            'user-violations/{userViolation}/remarks/{remark}',
            [UserViolationRemarkController::class, 'destroy']
        )->name('user-violations.remarks.destroy');

        // policy master

        // Route::resource('hr-corner/policies', PolicyMasterController::class)
        //     ->parameters(['policies' => 'policy' ])->names('policy');

        Route::resource('hr-corner/policies', PolicyMasterController::class)
            ->parameters(['policies' => 'policy'])
            ->names('hr-corner.policies');

        // HR Corner - Policies
        // Route::resource('hr-corner/policies', PolicyMasterController::class)
        //  ->parameters(['policies' => 'policy' ]) ->names('hr-corner.policies');

        //Policy Acceptance
        Route::resource('hr-corner/policy-acceptance', UserPolicyAcceptanceController::class)
            ->parameters(['policy-acceptance' => 'policyAcceptance'])
            ->names('policy-acceptance');

        // user doc 
        Route::resource('hr-corner/doc-library', UserDocumentController::class)
            ->parameters(['doc-library' => 'document'])
            ->names('doc-library');

        // user onboarding
        Route::resource('onboarding/initiate', UserOnboardingController::class)
            ->parameters(['initiate' => 'onboarding'])
            ->names('onboarding.initiate');

        //user task

        Route::resource('onboarding/tasks', UserOnboardingTaskController::class)
            ->except(['show'])->names('onboarding.tasks');


        // HR Documents (Generated letters & compliance documents)
        Route::get('hr-corner/hr-documents/templates', [HrDocumentController::class, 'templates'])->name('hr-documents.templates');
        Route::get('hr-corner/hr-documents/templates/{template}/edit', [HrDocumentController::class, 'editTemplate'])->name('hr-documents.templates.edit');
        Route::put('hr-corner/hr-documents/templates/{template}', [HrDocumentController::class, 'updateTemplate'])->name('hr-documents.templates.update');
        Route::get('hr-corner/hr-documents/type-data/{documentType}', [HrDocumentController::class, 'getTypeData'])->name('hr-documents.type-data');
        Route::post('hr-corner/hr-documents/preview', [HrDocumentController::class, 'preview'])->name('hr-documents.preview');
        Route::get('hr-corner/hr-documents/{hr_document}/download', [HrDocumentController::class, 'download'])->name('hr-documents.download');
        Route::get('hr-corner/hr-documents/{hr_document}/view-file', [HrDocumentController::class, 'viewFile'])->name('hr-documents.view-file');
        Route::resource('hr-corner/hr-documents', HrDocumentController::class)->names('hr-documents')->where(['hr_document' => '[0-9]+']);
        Route::get('hr-corner/hr-documents/templates/create', [HrDocumentController::class, 'createTemplate'])->name('hr-documents.templates.create');
        Route::post('hr-corner/hr-documents/templates', [HrDocumentController::class, 'storeTemplate'])->name('hr-documents.templates.store');
        Route::delete('hr-corner/hr-documents/templates/{template}', [HrDocumentController::class, 'destroyTemplate'])->name('hr-documents.templates.destroy');
        Route::get('hr-corner/hr-documents/types', [HrDocumentController::class, 'types'])->name('hr-documents.types');
        Route::post('hr-corner/hr-documents/types', [HrDocumentController::class, 'storeType'])->name('hr-documents.types.store');
        Route::put('hr-corner/hr-documents/types/{documentType}', [HrDocumentController::class, 'updateType'])->name('hr-documents.types.update');
        Route::delete('hr-corner/hr-documents/types/{documentType}', [HrDocumentController::class, 'destroyType'])->name('hr-documents.types.destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | Timesheets -> My Timesheets Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,manager,office admin,it admin,hr,accounts,sourcing,sales,contractor,employee')->group(function () {

        Route::get('/timesheets/previous-week', [TimesheetController::class, 'previousWeek'])->name('timesheets.previous-week');

        Route::post('/timesheets/{timesheet}/submit', [TimesheetController::class, 'submit'])->name('timesheets.submit');

        Route::resource('customer-contractor-mapping', CustomerContractorMappingController::class)->parameters(
            ['customer-contractor-mapping' => 'mapping']
        )->names('customer_contractor_mapping')->except(['show']);

        Route::resource('timesheets', TimesheetController::class);


        Route::get('/timesheets/day-summary', [
            TimesheetController::class,
            'daySummary'
        ])->name('timesheets.day-summary');
    });

    /*
    |--------------------------------------------------------------------------
    | Timesheets -> Manager Approvals Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,manager')->group(function () {

        Route::get('/leave-requests/manager', [LeaveRequestController::class, 'managerIndex'])
            ->name('leave-requests.manager');

        Route::post('/leave-requests/{id}/approved', [LeaveRequestController::class, 'approved'])
            ->name('leave-requests.approved');

        Route::post('/leave-requests/{id}/rejected', [LeaveRequestController::class, 'rejected'])
            ->name('leave-requests.rejected');


        Route::prefix('timesheet-approvals')
            ->name('timesheet-approvals.')
            ->group(function () {

                Route::get('/', [TimesheetApprovalController::class, 'index'])
                    ->name('index');

                Route::get('/{timesheet}', [TimesheetApprovalController::class, 'show'])
                    ->name('show');

                Route::post('/{timesheet}/approve', [TimesheetApprovalController::class, 'approve'])
                    ->name('approve');

                Route::post('/{timesheet}/reject', [TimesheetApprovalController::class, 'reject'])
                    ->name('reject');
            });
    });


    /*
|--------------------------------------------------------------------------
| Timesheet Reports
|--------------------------------------------------------------------------
*/

    Route::middleware('role:admin,manager')->group(function () {


        // Summary Report
        Route::get(
            '/timesheet/summary-report',
            [TimesheetReportController::class, 'summary']
        )->name('timesheet.summary-report');


        // Status Report
        Route::get(
            '/timesheet/status-report',
            [TimesheetReportController::class, 'status']
        )->name('timesheet.status-report');




        // Summary Export
        Route::get(
            '/timesheet/summary-export',
            [TimesheetReportController::class, 'summaryExport']
        )->name('timesheet.summary-export');



        // Status Export
        Route::get(
            '/timesheet/status-export',
            [TimesheetReportController::class, 'statusExport']
        )->name('timesheet.status-export');



        // Summary Mail
        Route::post(
            '/timesheet/summary-mail',
            [TimesheetReportController::class, 'summaryMail']
        )->name('timesheet.summary-mail');



        // Status Mail
        Route::post(
            '/timesheet/status-mail',
            [TimesheetReportController::class, 'statusMail']
        )->name('timesheet.status-mail');
    });




    /*
    |--------------------------------------------------------------------------
    | Timesheets -> Reports Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    /*
    |--------------------------------------------------------------------------
    | Timesheets -> Setting Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {
        // Project
        Route::resource('projects', ProjectController::class)
            ->except(['create', 'edit', 'show', 'destroy']);

        // Activity
        Route::resource('activities', ActivityController::class)
            ->except(['create', 'edit', 'show', 'destroy']);

        // Sub Activity
        Route::resource('sub-activities', SubActivityController::class)
            ->except(['create', 'edit', 'show', 'destroy']);
    });

    /*
    |--------------------------------------------------------------------------
    | Sourcing Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,sourcing')->group(function () {

        // Customer Route
        Route::post('customers/filter', [CustomerController::class, 'filter'])
            ->name('customers.filter');

        Route::get('customers-reset', function () {

            session()->forget('customer_filters');

            return redirect()->route('customers.index');
        })->name('customers.reset');

        Route::get('customers-export', [CustomerController::class, 'export'])
            ->name('customers.export');

        Route::resource('customers', CustomerController::class);

        Route::post('/customers/sync', [CustomerController::class, 'syncCustomers'])
            ->name('customers.sync');


        // Customer Job Route
        // Route::post('customer-jobs/filter', [CustomerJobController::class, 'filter'])
        //     ->name('customer-jobs.filter');

        // Route::get('customer-jobs-reset', function () {

        //     session()->forget('customer_job_filters');

        //     return redirect()->route('customer-jobs.index');
        // })->name('customer-jobs.reset');

        // Route::get('customer-jobs-export', [CustomerJobController::class, 'export'])
        //     ->name('customer-jobs.export');

        // Route::resource('customer-jobs', CustomerJobController::class);



        // Route::resource('customer-contractor-mapping', CustomerContractorMappingController::class)->parameters(
        //     ['customer-contractor-mapping' => 'mapping'])->names('customer_contractor_mapping')->except(['show']);
        // Candidates Route
        // Route::post('candidates/filter', [CandidateController::class, 'filter'])
        //     ->name('candidates.filter');

        // Route::get('candidates-reset', function () {

        //     session()->forget('candidate_filters');

        //     return redirect()->route('candidates.index');
        // })->name('candidates.reset');

        // Route::resource('candidates', CandidateController::class);

        // Route::get('candidates-export', [CandidateController::class, 'export'])
        //     ->name('candidates.export');



        /*
|--------------------------------------------------------------------------
| Candidate Kanban
|--------------------------------------------------------------------------
*/

        // Route::get(
        //     '/candidates-kanban',
        //     [CandidateController::class, 'kanban']
        // )->name('candidates.kanban');


        // Route::get(
        //     '/candidates/{id}/kanban-task',
        //     [CandidateController::class, 'kanbanCandidate']
        // )->name('candidates.kanban.task');


        // Route::post(
        //     '/candidates/{id}/update-kanban-status',
        //     [CandidateController::class, 'updateKanbanStatus']
        // )->name('candidates.kanban.update-status');


        // Route::post(
        //     '/candidates/{id}/kanban-quick-action',
        //     [CandidateController::class, 'kanbanQuickAction']
        // )->name('candidates.kanban.quick-action');


        // Route::post(
        //     '/candidates/{id}/kanban-remark',
        //     [CandidateController::class, 'kanbanRemark']
        // )->name('candidates.kanban.remark');



        // Sourcing Reports Routes
        // Route::get('/reports/sourcing', [SourcingReportController::class, 'index'])
        //     ->name('reports.sourcing');

        // Route::get(
        //     '/reports/sourcing/export',
        //     [SourcingReportController::class, 'export']
        // )->name('reports.sourcing.export');

        // Job Assignment 
        //     Route::get(
        //         '/recruiter-assignments',
        //         [RecruiterAssignmentController::class, 'index']
        //     )->name('recruiter-assignments.index');

        //     Route::post(
        //         '/recruiter-assignments/toggle',
        //         [RecruiterAssignmentController::class, 'toggle']
        //     )->name('recruiter-assignments.toggle');

        //     Route::get(
        //         '/my-assignments',
        //         [RecruiterAssignmentController::class, 'myAssignments']
        //     )->name('my-assignments.index');


        //     // Audit Routes
        //     Route::get('audit', [AuditController::class, 'index'])->name('audit.index');

        //     Route::post('audit/filter', [AuditController::class, 'filter'])->name('audit.filter');

        //     Route::get('audit-reset', function () {

        //         session()->forget('audit_filters');

        //         return redirect()->route('audit.index');
        //     })->name('audit.reset');

        //     Route::get('audit-export', [AuditController::class, 'export'])
        //         ->name('audit.export');

        //     Route::get('/audit/data', [AuditController::class, 'getData']);
    });

    /*
    |--------------------------------------------------------------------------
    | Sales Routes
    |--------------------------------------------------------------------------
    */
    // Route::middleware('role:admin,sales,tender executive')->group(function () {

    //     Route::post('sales/filter', [SaleController::class, 'filter'])
    //         ->name('sales.filter');

    //     Route::get('sales', [SaleController::class, 'index'])
    //         ->name('sales.index');

    //     Route::get('sales/reset', function () {

    //         session()->forget('sale_filters');

    //         return redirect()->route('sales.index');
    //     })->name('sales.reset');

    //     Route::resource('sales', SaleController::class)
    //         ->except('index');

    //     Route::get(
    //         'sales-export',
    //         [SaleController::class, 'export']
    //     )->name('sales.export');


    //     // Tender Route
    //     Route::post('tenders/filter', [TenderController::class, 'filter'])
    //         ->name('tenders.filter');

    //     Route::get('tenders/reset', [TenderController::class, 'reset'])
    //         ->name('tenders.reset');

    //     Route::get('tenders/reset', function () {

    //         session()->forget('tender_filters');

    //         return redirect()->route('tenders.index');
    //     })->name('tenders.reset');

    //     Route::get('/tenders/export', [TenderController::class, 'export'])
    //         ->name('tenders.export');

    //     Route::resource('tenders', TenderController::class);


    //     // Sales Report
    //     Route::get(
    //         '/reports/sales',
    //         [SalesReportController::class, 'index']
    //     )->name('reports.sales');

    //     Route::get(
    //         '/reports/sales/export',
    //         [SalesReportController::class, 'export']
    //     )->name('reports.sales.export');
    // });



    /*
    |--------------------------------------------------------------------------
    | Asset Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,accounts,manager')->group(function () {
        Route::resource('asset', AssetController::class);
        Route::resource('policy', PolicyController::class);

        Route::resource(
            'policy-param-list',
            PolicyParamListController::class
        )->only([
            'index',
            'edit',
            'update',
        ]);


        Route::get(
            '/policy/{policy}/params',
            [PolicyParamController::class, 'index']
        )->name('policy.params.index');

        Route::get(
            '/policy/{policy}/params/create',
            [PolicyParamController::class, 'create']
        )->name('policy.params.create');

        Route::post(
            '/policy/{policy}/params',
            [PolicyParamController::class, 'store']
        )->name('policy.params.store');

        Route::get(
            '/policy/{policy}/params/{policyParam}/edit',
            [PolicyParamController::class, 'edit']
        )->name('policy.params.edit');

        Route::put(
            '/policy/{policy}/params/{policyParam}',
            [PolicyParamController::class, 'update']
        )->name('policy.params.update');

        Route::delete(
            '/policy/{policy}/params/{policyParam}',
            [PolicyParamController::class, 'destroy']
        )->name('policy.params.destroy');

        Route::resource('asset_categories', AssetCategoryController::class)->parameters(['asset_categories' => 'assetcategory']);
        Route::resource('vendors', VendorController::class);
        Route::resource('asset-allocations', AssetAllocationController::class)->parameters(['asset-allocations' => 'allocation']);
        Route::resource('asset-repairs', AssetRepairController::class)->parameters(['asset-repairs' => 'repair']);
        Route::get('asset-repairs/history/{asset_id}', [AssetRepairController::class, 'history'])->name('asset-repairs.history');
        Route::resource('sim-recharges', SIMRechargeController::class);
        Route::get('asset-documents/download/{document}', [AssetDocumentController::class, 'download'])->name('asset-documents.download');
        Route::get('asset-documents/view/{document}', [AssetDocumentController::class, 'view'])->name('asset-documents.view');
        Route::resource('asset-documents', AssetDocumentController::class)->parameters(['asset-documents' => 'document']);
    });


    /*
|--------------------------------------------------------------------------
| Payroll Routes
|--------------------------------------------------------------------------
*/

    Route::middleware('role:admin,accounts')->group(function () {

        // Salary Structure
        Route::resource('salary-structures', SalaryStructureController::class)
            ->except(['show']);



        Route::get(
            '/employee-salaries/structure-components/{id}',
            [EmployeeSalaryController::class, 'getSalaryStructureComponents']
        )->name('employee-salaries.structure-components');




        // Employee Salary
        Route::post(
            '/employee-salaries/preview',
            [EmployeeSalaryController::class, 'preview']
        )->name('employee-salaries.preview');

        Route::resource('employee-salaries', EmployeeSalaryController::class)
            ->except(['show']);




        // Payroll Period
        Route::post(
            '/payroll-periods/{payrollPeriod}/mark-processed',
            [PayrollPeriodController::class, 'markProcessed']
        )->name('payroll-periods.mark-processed');

        Route::post(
            '/payroll-periods/{payrollPeriod}/lock',
            [PayrollPeriodController::class, 'lock']
        )->name('payroll-periods.lock');

        Route::resource('payroll-periods', PayrollPeriodController::class)
            ->except(['show']);

        // Payroll Run
        Route::get(
            '/payroll-runs/export',
            [PayrollRunController::class, 'export']
        )->name('payroll-runs.export');

        Route::post(
            '/payroll-runs/bulk-approve',
            [PayrollRunController::class, 'bulkApprove']
        )->name('payroll-runs.bulk-approve');

        Route::post(
            '/payroll-runs/bulk-mark-paid',
            [PayrollRunController::class, 'bulkMarkPaid']
        )->name('payroll-runs.bulk-mark-paid');

        Route::post(
            '/payroll-runs/{payrollRun}/approve',
            [PayrollRunController::class, 'approve']
        )->name('payroll-runs.approve');

        Route::post(
            '/payroll-runs/{payrollRun}/recalculate',
            [PayrollRunController::class, 'recalculate']
        )->name('payroll-runs.recalculate');

        Route::post(
            '/payroll-runs/{payrollRun}/reverse',
            [PayrollRunController::class, 'reverse']
        )->name('payroll-runs.reverse');

        Route::resource('payroll-runs', PayrollRunController::class)
            ->except(['show']);



        Route::resource(
            'salary-components-list',
            SalaryComponentsListController::class
        )->except(['show']);

        Route::get('/payroll-settings', [PayrollSettingsController::class, 'index'])
            ->name('payroll-settings.index');
        Route::post('/payroll-settings', [PayrollSettingsController::class, 'update'])
            ->name('payroll-settings.update');

        Route::resource('tds-tax-slabs', TdsTaxSlabController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::resource('professional-tax-slabs', ProfessionalTaxSlabController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::resource('employee-tax-declarations', EmployeeTaxDeclarationController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        //run payrool
        Route::get(
            '/payroll-periods/{payrollPeriod}/run-payroll',
            [RunPayrollController::class, 'create']
        )->name('payroll-periods.run-payroll.create');

        Route::post(
            '/payroll-periods/{payrollPeriod}/run-payroll',
            [RunPayrollController::class, 'run']
        )->name('payroll-periods.run-payroll.run');
    });



    /*
|--------------------------------------------------------------------------
| Salary Slip Routes
|--------------------------------------------------------------------------
*/

    Route::get(
        '/salary-slips',
        [SalarySlipController::class, 'index']
    )->name('salary-slips.index');

    Route::get(
        '/salary-slips/{payrollRun}/pdf',
        [SalarySlipController::class, 'pdf']
    )->name('salary-slips.pdf');



    // Salary Slip Templates - All Logged-in Users
    Route::resource(
        'salary-slip-templates',
        SalarySlipTemplateController::class
    )->except(['show']);
    // /*
    // |--------------------------------------------------------------------------
    // | Call Review Routes
    // |--------------------------------------------------------------------------


    //performance employee Reports
    Route::resource('appraisal-cycles', AppraisalCycleController::class)
        ->except(['show']);


    Route::resource('appraisal-cycles', AppraisalCycleController::class);

    Route::get(
        'appraisal-cycles/{appraisalCycle}/initiate',
        [AppraisalCycleController::class, 'initiate']
    )->name('appraisal-cycles.initiate');

    Route::post(
        'appraisal-cycles/{appraisalCycle}/initiate',
        [AppraisalCycleController::class, 'initiateStore']
    )->name('appraisal-cycles.initiate.store');

    Route::middleware(['auth'])->group(function () {

        Route::resource(
            'user-appraisals',
            UserAppraisalController::class
        );
    });


    Route::get(
        '/user-appraisal-kpis/{userAppraisal}',
        [UserAppraisalKpiController::class, 'index']
    )->name('user-appraisal-kpis.index');


    Route::post(
        'user-appraisal-kpis/{userAppraisal}/submit-for-approval',
        [UserAppraisalKpiController::class, 'submitForApproval']
    )->name('user-appraisal-kpis.submit-for-approval');

    Route::post(
        '/user-appraisal-kpis/{userAppraisal}/submit',
        [UserAppraisalKpiController::class, 'submitForApproval']
    )->name('user-appraisal-kpis.submit');


    // Route::get('/sales-modules', [ChatboardController::class, 'salesModules'])
    // ->name('chatboard.sales-modules');


    //today

    Route::get(
        'user-appraisals/{userAppraisal}/edit-kpis',
        [UserAppraisalController::class, 'editKpis']
    )->name('user-appraisals.edit-kpis');

    //today

    Route::get(
        'user-appraisals/{userAppraisal}/edit-kpis',
        [UserAppraisalController::class, 'editKpis']
    )->name('user-appraisals.edit-kpis');

    Route::put(
        '/user-appraisal-kpis/{userAppraisalKpi}',
        [UserAppraisalKpiController::class, 'update']
    )->name('user-appraisal-kpis.update');

    Route::delete(
        '/user-appraisal-kpis/{userAppraisalKpi}',
        [UserAppraisalKpiController::class, 'destroy']
    )->name('user-appraisal-kpis.destroy');



    Route::post(
        'manager-appraisals/{userAppraisal}/approve',
        [UserAppraisalKpiController::class, 'approve']
    )->name('manager-appraisals.approve');

    Route::post(
        'manager-appraisals/{userAppraisal}/reject',
        [UserAppraisalKpiController::class, 'reject']
    )->name('manager-appraisals.reject');


    // HR approval

    Route::post(
        'hr-appraisals/{id}/approve',
        [UserAppraisalController::class, 'hrApprove']
    )->name('hr-appraisals.approve');

    Route::post(
        'hr-appraisals/{id}/reject',
        [UserAppraisalController::class, 'hrReject']
    )->name('hr-appraisals.reject');

    Route::post(
        'manager-appraisals/{id}/resubmit-to-hr',
        [UserAppraisalController::class, 'managerResubmitToHr']
    )->name('manager-appraisals.resubmit-to-hr');

    // End HR Approval

    // resubmit manager
    Route::post(
        'manager-appraisals/{id}/resubmit-to-hr',
        [UserAppraisalController::class, 'managerResubmitToHr']
    )->name('manager-appraisals.resubmit-to-hr');

    // HR controller Route
    Route::get(
        'hr-appraisals',
        [HrAppraisalController::class, 'index']
    )->name('hr-appraisals.index');




    // manager appraisal


    Route::middleware(['auth'])->group(function () {

        Route::get(
            '/manager-appraisals',
            [ManagerAppraisalController::class, 'index']
        )->name('manager-appraisals.index');

        Route::get(
            '/manager-appraisals/{userAppraisal}',
            [ManagerAppraisalController::class, 'show']
        )->name('manager-appraisals.show');
    });


    Route::post(
        '/user-appraisal-kpis/{userAppraisal}/approve',
        [UserAppraisalKpiController::class, 'approve']
    )->name('user-appraisal-kpis.approve');

    Route::post(
        '/user-appraisal-kpis/{userAppraisal}/reject',
        [UserAppraisalKpiController::class, 'reject']
    )->name('user-appraisal-kpis.reject');

    //today code

    Route::get(
        'user-appraisals/{userAppraisal}/assign-kpi',
        [UserAppraisalKpiController::class, 'create']
    )->name('user-appraisals.assign-kpi');

    Route::post(
        'user-appraisals/{userAppraisal}/assign-kpi',
        [UserAppraisalKpiController::class, 'store']
    )->name('user-appraisals.assign-kpi.store');

    Route::delete(
        'user-appraisal-kpis/{userAppraisalKpi}',
        [UserAppraisalKpiController::class, 'destroy']
    )->name('user-appraisal-kpis.destroy');

    Route::get(
        'user-appraisal-kpis/{userAppraisalKpi}/edit',
        [UserAppraisalKpiController::class, 'edit']
    )->name('user-appraisal-kpis.edit');

    Route::put(
        'user-appraisal-kpis/{userAppraisalKpi}',
        [UserAppraisalKpiController::class, 'update']
    )->name('user-appraisal-kpis.update');

    Route::get(
        '/user-appraisal-kpis/{userAppraisalKpi}/edit',
        [UserAppraisalKpiController::class, 'edit']
    )->name('user-appraisal-kpis.edit');





    Route::resource('rating-master', RatingMasterController::class)
        ->except(['show']);

    Route::resource('kpi-templates', KpiTemplateController::class)
        ->except(['show']);

    // */
    // Route::middleware('role:admin')->group(function () {

    //     // Call Review
    //     Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');

    //     Route::get('/reviews/export-excel', [ReviewController::class, 'exportExcel'])->name('reviews.export.excel');

    //     Route::get('/reviews/export-pdf', [ReviewController::class, 'exportPdf'])->name('reviews.export.pdf');

    //     Route::get('/reviews/history/{id}', [ReviewController::class, 'history'])
    //         ->name('reviews.history');

    //     Route::post('/reviews/save-note', [ReviewController::class, 'saveNote'])->name('reviews.saveNote');

    //     Route::resource('call-review-settings', CallReviewSettingController::class)
    //         ->only(['index', 'edit', 'update']);

    //         //call user 

    //      Route::resource('call-reviewer-user-access', CallReviewerUserAccessController::class );

    // Settings 
    // Route::group(['prefix' => 'settings', 'as' => 'settings.'], function () {

    //     Route::get('/', [SettingsController::class, 'index'])->name('index');

    //     Route::resource('system-settings', SystemSettingController::class)->except(['create', 'edit', 'show']);
    // });
    // });




    Route::middleware(['tenant', 'auth'])->group(function () {





        Route::resource('branches', BranchController::class);





        // Aapke existing routes yahan hain


        // Branch Transfer Request CRUD Routes
        Route::get(
            '/branch-transfer-requests',
            [BranchTransferRequestController::class, 'index']
        )->name('branch-transfer-requests.index');

        Route::get(
            '/branch-transfer-requests/create',
            [BranchTransferRequestController::class, 'create']
        )->name('branch-transfer-requests.create');

        Route::post(
            '/branch-transfer-requests',
            [BranchTransferRequestController::class, 'store']
        )->name('branch-transfer-requests.store');

        Route::get(
            '/branch-transfer-requests/{branchTransferRequest}/edit',
            [BranchTransferRequestController::class, 'edit']
        )->name('branch-transfer-requests.edit');

        Route::put(
            '/branch-transfer-requests/{branchTransferRequest}',
            [BranchTransferRequestController::class, 'update']
        )->name('branch-transfer-requests.update');

        Route::get(
            '/branch-transfer-requests/{branchTransferRequest}',
            [BranchTransferRequestController::class, 'show']
        )->name('branch-transfer-requests.show');

        Route::post(
            '/branch-transfer-requests/{branchTransferRequest}/approve',
            [BranchTransferRequestController::class, 'approve']
        )->name('branch-transfer-requests.approve');

        Route::post(
            '/branch-transfer-requests/{branchTransferRequest}/reject',
            [BranchTransferRequestController::class, 'reject']
        )->name('branch-transfer-requests.reject');

        Route::post(
            '/branch-transfer-requests/{branchTransferRequest}/cancel',
            [BranchTransferRequestController::class, 'cancel']
        )->name('branch-transfer-requests.cancel');

        Route::delete(
            '/branch-transfer-requests/{branchTransferRequest}',
            [BranchTransferRequestController::class, 'destroy']
        )->name('branch-transfer-requests.destroy');
    });














    /*
|--------------------------------------------------------------------------
| Call Review Routes
|--------------------------------------------------------------------------
*/

    // Admin + Employee → ONLY Call Log
    Route::middleware('role:admin,employee,contractor')->group(function () {
        Route::resource('leave-requests', LeaveRequestController::class);

        // Call Log
        Route::get('/reviews', [ReviewController::class, 'index'])
            ->name('reviews.index');
    });

    // ONLY ADMIN
    Route::middleware('role:admin')->group(function () {

        // Export Excel
        Route::get('/reviews/export-excel', [ReviewController::class, 'exportExcel'])
            ->name('reviews.export.excel');

        // Export PDF
        Route::get('/reviews/export-pdf', [ReviewController::class, 'exportPdf'])
            ->name('reviews.export.pdf');

        // History
        Route::get('/reviews/history/{id}', [ReviewController::class, 'history'])
            ->name('reviews.history');

        // Save Note
        Route::post('/reviews/save-note', [ReviewController::class, 'saveNote'])
            ->name('reviews.saveNote');

        // Call Review Settings
        Route::resource('call-review-settings', CallReviewSettingController::class)
            ->only(['index', 'edit', 'update']);

        // Reviewer User Access
        Route::resource(
            'call-reviewer-user-access',
            CallReviewerUserAccessController::class
        );

        // Review Call Report
        Route::get(
            '/reviews/call_activity_report',
            [ReviewCallReportController::class, 'index']
        )->name('reviews.call_activity_report.index');
    });

    /*
    |--------------------------------------------------------------------------
    | System Setting Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {
        Route::resource('upload-mobile-app', UploadMobileAppController::class);
        // Route::resource('tools-master', ToolsMasterController::class);

        Route::get('/tools-master', [ToolsMasterController::class, 'edit'])
            ->name('tools-master.edit');

        Route::put('/tools-master', [ToolsMasterController::class, 'update'])
            ->name('tools-master.update');

        // Customer Setting Routes
        Route::get('/customer-setting', [CustomerSettingController::class, 'edit'])
            ->name('customer-setting.edit');

        Route::put('/customer-setting', [CustomerSettingController::class, 'update'])
            ->name('customer-setting.update');
    });


    /*
|--------------------------------------------------------------------------
| EXPENSE MODULE ROUTES
|--------------------------------------------------------------------------
*/
    // 1. Employee Expense Requests 
    Route::resource('expenses', ExpenseController::class);

    Route::get('/expenses/{expense}/items', [ExpenseController::class, 'itemsIndex'])->name('expenses.items.index');
    Route::get('/expenses/{expense}/items/{item}/edit', [ExpenseController::class, 'itemsIndex'])->name('expenses.items.edit');
    Route::post('/expenses/{expense}/items', [ExpenseController::class, 'storeItem'])->name('expenses.items.store');
    Route::put('/expenses/{expense}/items/{item}', [ExpenseController::class, 'updateItem'])->name('expenses.items.update');
    Route::delete('/expenses/{expense}/items/{item}', [ExpenseController::class, 'deleteItem'])->name('expenses.items.destroy');

    Route::post('/expenses/{expense}/submit', [ExpenseController::class, 'submit'])->name('expenses.submit');
    Route::get('/expenses/form')->name('expenses.form');


    // 2. Manager Expense Approvals
    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/manager/requests', [ManagerController::class, 'requests'])->name('manager.requests');
        Route::get('/manager/request/{id}', [ManagerController::class, 'show'])->name('manager.show');
        Route::post('/manager/approve/{id}', [ManagerController::class, 'approve'])->name('manager.approve');
        Route::post('/manager/reject/{id}', [ManagerController::class, 'reject'])->name('manager.reject');
    });

    // 3. Accounts Expense Processing
    Route::middleware('role:admin,accounts')->group(function () {
        Route::get('/accounts/requests', [AccountController::class, 'requests'])->name('accounts.requests');
        Route::get('/account/requests', [AccountController::class, 'requests'])->name('account.requests');
        Route::get('/account/process/{id}', [AccountController::class, 'showProcess'])->name('account.showProcess');
        Route::post('/account/process/{id}', [AccountController::class, 'process'])->name('account.process');
    });

    // 4. Expense Category
    Route::middleware('role:admin,accounts,manager')->group(function () {
        Route::resource('expense-categories', ExpenseCategoryController::class);
    });

    /*
|--------------------------------------------------------------------------
| ADVANCE MODULE ROUTES
|--------------------------------------------------------------------------
*/
    // 1. Employee Advance Requests & Items

    Route::resource('advances', AdvanceRequestController::class);
    Route::get('/advances/{advance}/items', [AdvanceRequestController::class, 'itemsIndex'])->name('advances.items.index');
    Route::get('/advances/{advance}/items/{item}/edit', [AdvanceRequestController::class, 'itemsIndex'])->name('advances.items.edit');
    Route::post('/advances/{advance}/items', [AdvanceRequestController::class, 'storeItem'])->name('advances.items.store');
    Route::put('/advances/{advance}/items/{item}', [AdvanceRequestController::class, 'updateItem'])->name('advances.items.update');
    Route::delete('/advances/{advance}/items/{item}', [AdvanceRequestController::class, 'deleteItem'])->name('advances.items.destroy');
    Route::post('/advances/{advance}/submit', [AdvanceRequestController::class, 'submit'])->name('advances.submit');


    // 2. Manager Advance Approvals
    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/manager/advances', [ManagerAdvanceController::class, 'index'])->name('manager.advances.index');
        Route::get('/manager/advances/{advance}', [ManagerAdvanceController::class, 'show'])->name('manager.advances.show');
        Route::post('/manager/advances/approve/{advance}', [ManagerAdvanceController::class, 'approve'])->name('manager.advances.approve');
        Route::post('/manager/advances/reject/{advance}', [ManagerAdvanceController::class, 'reject'])->name('manager.advances.reject');
    });

    // 3. Accounts Advance Processing
    Route::middleware('role:admin,accounts')->group(function () {
        Route::get('/accounts/advances', [AccountAdvanceController::class, 'requests'])->name('accounts.advances.requests');
        Route::get('/account/advances', [AccountAdvanceController::class, 'requests'])->name('account.advances.requests');
        Route::get('/accounts/advances/process/{advance}', [AccountAdvanceController::class, 'showProcess'])->name('accounts.advances.showProcess');
        Route::post('/accounts/advances/process/{advance}', [AccountAdvanceController::class, 'process'])->name('accounts.advances.process');
    });

    /*
    |--------------------------------------------------------------------------
    | MANAGER ATTENDANCE APPROVALS (COMP OFF, WFH, ON DUTY)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,manager')->group(function () {
        /* Manager Comp Off Routes */
        Route::get('/manager/compoff/requests', [CompOffController::class, 'managerRequests'])->name('manager.compoff.requests');
        Route::post('/manager/compoff/{id}/process', [CompOffController::class, 'managerProcess'])->name('manager.compoff.process');

        /* Manager Work From Home Routes */
        Route::get('/manager/wfh/requests', [WorkFromHomeController::class, 'managerRequests'])->name('manager.wfh.requests');
        Route::post('/manager/wfh/{id}/process', [WorkFromHomeController::class, 'managerProcess'])->name('manager.wfh.process');

        /* Manager On Duty Routes */
        Route::get('/manager/onduty/requests', [OnDutyController::class, 'managerRequests'])->name('manager.onduty.requests');
        Route::post('/manager/onduty/{id}/process', [OnDutyController::class, 'managerProcess'])->name('manager.onduty.process');
    });


    // Route::get('/tasks/export', [TaskController::class, 'export'])
    //     ->name('tasks.export');

    // Route::resource('tasks', TaskController::class);
    //   //kanban Route
    // Route::get('/tasks-kanban', [TaskController::class, 'kanban'])
    //     ->name('tasks.kanban');





    //     Route::get(
    //         '/tasks-kanban',
    //         [TaskController::class, 'kanban']
    //     )->name('tasks.kanban');


    //     /*
    // |--------------------------------------------------------------------------
    // | GET SINGLE TASK FOR KANBAN
    // |--------------------------------------------------------------------------
    // */
    //     Route::get(
    //         '/tasks/{id}/kanban-task',
    //         [TaskController::class, 'kanbanTask']
    //     )->name('tasks.kanban.task');


    //     /*
    // |--------------------------------------------------------------------------
    // | ADD REMARK - MULTIPLE REMARKS ALLOWED
    // |--------------------------------------------------------------------------
    // */
    //     Route::post(
    //         '/tasks/{id}/kanban-remark',
    //         [TaskController::class, 'kanbanRemark']
    //     )->name('tasks.kanban.remark');


    //     /*
    // |--------------------------------------------------------------------------
    // | THREE DOT - UPDATE TASK DETAILS
    // |--------------------------------------------------------------------------
    // */


    //     Route::post(
    //         '/tasks/{id}/kanban-update',
    //         [TaskController::class, 'kanbanUpdate']
    //     )->name('tasks.kanban.update');


    //     /*
    // |--------------------------------------------------------------------------
    // | DRAG & DROP STATUS
    // |--------------------------------------------------------------------------
    // */
    //     Route::post(
    //         '/tasks/{id}/update-status',
    //         [TaskController::class, 'updateStatus']
    //     )->name('tasks.update-status');

    // //taskreports performance;
    // Route::get(
    //     '/task-performance-report',
    //     [TaskReportController::class, 'performance']
    // )->name('task.performance.report');


    // Route::get(
    //     '/task-delay-report',
    //     [TaskReportController::class, 'delay']
    // )->name('task.delay.report');


    // Route::get(
    //     '/task-workload-report',
    //     [TaskReportController::class, 'workload']
    // )->name('task.workload.report');


    // //excel export
    // Route::get(
    //     '/task-performance-export',
    //     [TaskReportController::class, 'performanceExport']
    // )->name('task.performance.export');


    // Route::get(
    //     '/task-delay-export',
    //     [TaskReportController::class, 'delayExport']
    // )->name('task.delay.export');


    // Route::get(
    //     '/task-workload-export',
    //     [TaskReportController::class, 'workloadExport']
    // )->name('task.workload.export');


    // Route::resource('invoices', InvoiceController::class);
    Route::resource('invoices', InvoiceController::class)
        ->except(['show']);


    Route::resource('invoice-settings', InvoiceSettingController::class)
        ->only(['index', 'edit', 'update']);


    Route::get(
        '/invoices/export',
        [InvoiceController::class, 'export']
    )->name('invoices.export');

    Route::get(
        '/invoices/export-mail',
        [InvoiceController::class, 'exportMail']
    )->name('invoices.exportMail');


    // Route::post(
    //     '/tasks/{task}/remarks',
    //     [TaskRemarkController::class, 'store']
    // )->name('tasks.remarks.store');

    // Route::delete(
    //     '/task-remarks/{remark}',
    //     [TaskRemarkController::class, 'destroy']
    // )->name('task-remarks.destroy');



    Route::resource('teams', TeamController::class);
    Route::resource('designation-master', DesignationMasterController::class);



    // Destop setting

    Route::middleware('role:admin')->group(function () {
        Route::resource('desktop-settings', DesktopSettingController::class)
            ->only(['index', 'show', 'edit', 'update']);
    });


    /*
|--------------------------------------------------------------------------
| OFFBOARDING TASK TEMPLATES
|--------------------------------------------------------------------------
*/

    Route::resource(
        'offboarding-task-templates',
        OffboardingTaskTemplateController::class
    )->except([
        'show',
    ]);

    /*
|--------------------------------------------------------------------------
| RESIGNATION REASONS
|--------------------------------------------------------------------------
*/

    Route::resource(
        'resignation-reasons',
        ResignationReasonController::class
    );

    /*
|--------------------------------------------------------------------------
| DESKTOP SETTINGS
|--------------------------------------------------------------------------
*/

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::resource(
            'desktop-settings',
            DesktopSettingController::class
        )->only([
            'index',
            'show',
            'edit',
            'update',
        ]);
    });

    /*
|--------------------------------------------------------------------------
| USER RESIGNATIONS
|--------------------------------------------------------------------------
*/

    Route::resource(
        'user-resignations',
        UserResignationController::class
    )->middleware('auth');

    /*
|--------------------------------------------------------------------------
| USER RESIGNATION HR APPROVAL
|--------------------------------------------------------------------------
*/

    Route::middleware('auth')->group(function () {

        Route::post('/chatboard/send', [ChatboardController::class, 'send'])
            ->name('chatboard.send');
        Route::get(
            'user-resignations/{id}/approval',
            [UserResignationController::class, 'approvalPage']
        )->name('user-resignations.approval');

        Route::post(
            'user-resignations/{id}/approve',
            [UserResignationController::class, 'approve']
        )->name('user-resignations.approve');

        Route::post(
            'user-resignations/{id}/reject',
            [UserResignationController::class, 'reject']
        )->name('user-resignations.reject');
    });

    /*
    |--------------------------------------------------------------------------
    | Service Desk
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,manager')->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('sub-categories', SubCategoryController::class);
        Route::resource('support-groups', SupportGroupController::class);
        Route::resource('group-members', GroupMemberController::class);
        Route::resource('sla-policies', SlaPolicyController::class);
        Route::resource('group-types', GroupTypeController::class);
    });

    Route::middleware('role:admin,employee,customer,contractor')->group(function () {
        Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
        Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
        Route::get('/tickets/{id}', [TicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{id}/conversations', [TicketController::class, 'storeConversation'])->name('tickets.conversations.store');
        Route::post('/tickets/{id}/update-attributes', [TicketController::class, 'updateAttributes'])->name('tickets.update-attributes');
        Route::post('/tickets/{id}/assign', [TicketController::class, 'assign'])->name('tickets.assign');
        Route::post('/tickets/{id}/assign-to-me', [TicketController::class, 'assignToMe'])->name('tickets.assign-to-me');
        Route::get('/tickets/attachments/{id}/download', [TicketController::class, 'downloadAttachment'])->name('tickets.attachments.download');
        Route::resource('watchers', WatcherController::class)->only(['index', 'store', 'destroy']);
    });
    Route::prefix('mdm')->name('mdm.')->group(function () {
        Route::get('/enrollment', [MdmEnrollmentController::class, 'index'])->name('enrollment.index');
        Route::post('/enrollment/generate', [MdmEnrollmentController::class, 'generate'])->name('enrollment.generate');
        Route::get('/devices/{device}/heartbeat', [MdmEnrollmentController::class, 'getHeartbeat'])->name('devices.heartbeat');
        Route::post('/devices/{device}/heartbeat', [MdmEnrollmentController::class, 'triggerHeartbeat'])->name('devices.heartbeat.trigger');
        Route::get('/devices/{device}/commands', [MdmEnrollmentController::class, 'getCommands'])->name('devices.commands.index');
        Route::post('/devices/{device}/commands', [MdmEnrollmentController::class, 'sendCommand'])->name('devices.commands.send');
        Route::post('/devices/{device}/commands/{command}/ack', [MdmEnrollmentController::class, 'ackCommand'])->name('devices.commands.ack');

        // MDM Command Line & Remote Management Admin Panel
        Route::get('/commands', [DeviceCommandAdminController::class, 'index'])->name('commands.index');
        Route::post('/commands/dispatch', [DeviceCommandAdminController::class, 'dispatchCommand'])->name('commands.dispatch');
        Route::get('/commands/logs', [DeviceCommandAdminController::class, 'getLogs'])->name('commands.logs');
        Route::post('/commands/{command}/retry', [DeviceCommandAdminController::class, 'retryCommand'])->name('commands.retry');
        Route::post('/commands/{command}/cancel', [DeviceCommandAdminController::class, 'cancelCommand'])->name('commands.cancel');
        Route::post('/commands/{command}/ack', [DeviceCommandAdminController::class, 'ackCommand'])->name('commands.ack');
        Route::post('/commands/cli-execute', [DeviceCommandAdminController::class, 'cliExecute'])->name('commands.cli');
    });
});



//  Route::middleware('role:admin,employee,contractor')->group(function () {

//         // Start User Management
//         Route::resource('users', UserController::class);
//         Route::resource('mobile-app-user-devices',MobileAppUserDeviceIdController::class)->except(['show']);

//         Route::resource('personal-info', PersonalInfoController::class);

//         Route::get('/users/{user}/address', [UserController::class, 'address'])
//             ->name('users.contact-info');

//         Route::get('/users/{user}/personal-info', [UserController::class, 'personalInfo'])
//             ->name('users.personal-info');

//         Route::resource('personal-info', PersonalInfoController::class)->except(['create', 'index', 'show', 'destroy']);

//         Route::put('/contact-info/{contactInfo}', [ContactInfoController::class, 'update'])
//             ->name('contact-info.update');

//         // Store Contact Information
//         Route::post('/contact-info', [ContactInfoController::class, 'store'])
//             ->name('contact-info.store');

//         // Update Contact Information
//         Route::resource('employee-family', EmployeeFamilyController::class);
//     });



// Public route: Guest aur logged-in users dono message bhej sakte hain.


Route::post(
    '/chatboard/sales-modules',
    [ChatboardController::class, 'getSalesModules']
)->name('chatboard.sales-modules');

/*
|--------------------------------------------------------------------------
| Public Landing Routes (guest middleware NAHI, sab ke liye khule)
|--------------------------------------------------------------------------
| Logged-in ho ya purani cookie wala user, landing site sabko khulni chahiye.
| Pehle ye `guest` group ke andar thi, jis se redirect loop ban raha tha.
*/

Route::get('/', [FrontendController::class, 'index'])->name('landing.home');

Route::get('/features', [FrontendController::class, 'features'])->name('landing.features');
Route::get('/about', [FrontendController::class, 'about'])->name('landing.about');
Route::get('/blogs', [FrontendController::class, 'blogs'])->name('landing.blogs');
Route::get('/privacy-policy', [FrontendController::class, 'privacy'])->name('landing.privacy-policy');
Route::get('/terms-conditions', [FrontendController::class, 'terms'])->name('landing.terms-conditions');

Route::get('/attendance-management', [FrontendController::class, 'attendance'])->name('landing.attendance-management');
Route::get('/geo-fencing', [FrontendController::class, 'geo_fencing'])->name('landing.geo-fencing');
Route::get('/face-recognition', [FrontendController::class, 'face_recognition'])->name('landing.face-recognition');
Route::get('/attendance-history-reports', [FrontendController::class, 'attendance_history_reports'])->name('landing.attendance-history-reports');
Route::get('/employee-leave-management', [FrontendController::class, 'employee_leave_management'])->name('landing.employee-leave-management');
Route::get('/employee-working-hours', [FrontendController::class, 'employee_working_hours'])->name('landing.employee-working-hours');
Route::get('/employee-payroll-management', [FrontendController::class, 'employee_payroll_management'])->name('landing.employee-payroll-management');
Route::get('/employee-attendance-email-notifications', [FrontendController::class, 'employee_attendance_email_notifications'])->name('landing.employee-attendance-email-notifications');

Route::get('/blogs/employee-attendance-management', [FrontendController::class, 'employeeAttendanceManagement'])->name('landing.blog.employee-attendance');

Route::get('/contact', [FrontendController::class, 'contact'])->name('landing.contact');
Route::post('/contact/submit', [ContactController::class, 'submitContact'])->name('landing.contact.submit');

Route::get('/request-demo', [FrontendController::class, 'requestDemo'])->name('landing.request-demo');
Route::post('/request-demo', [FrontendController::class, 'submitRequestDemo'])->name('landing.request-demo.submit');


/*
|--------------------------------------------------------------------------
| Guest Only Routes (login)
|--------------------------------------------------------------------------
*/


Route::prefix('mdm')->name('mdm.')->group(function () {
    Route::get('/enrollment', [MdmEnrollmentController::class, 'index'])->name('enrollment.index');
    Route::post('/enrollment/generate', [MdmEnrollmentController::class, 'generate'])->name('enrollment.generate');
    Route::delete('/enrollment/{enrollmentToken}', [MdmEnrollmentController::class, 'destroy'])->name('enrollment.destroy');
});

Route::middleware('guest')->group(function () {

    // Client Code Page
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login.default');

    Route::get('/login/{customer_code}', [AuthController::class, 'login'])
        ->name('login');

    // AJAX: Verify Client Code
    Route::post('/client-code/verify', [AuthController::class, 'verifyClientCodeAjax'])
        ->name('client-code.verify');

    // Client Code Submit
    Route::post('/login', [AuthController::class, 'verifyClientCode'])
        ->name('login.client-code.default');

    Route::post('/login/{customer_code}', [AuthController::class, 'verifyClientCode'])
        ->name('login.client-code');

    // Email + Password Page
    Route::get('/login/{customer_code}/form', [AuthController::class, 'showLogin'])
        ->name('login.form');

    Route::post('/login/{customer_code}/form', [AuthController::class, 'authenticate'])
        ->name('login.authenticate');

    // Microsoft Login
    Route::get('/auth/microsoft', [AuthController::class, 'redirectToMicrosoft'])
        ->name('microsoft.redirect');

    Route::get('/auth/callback', [AuthController::class, 'handleMicrosoftCallback']);

    // Catch-all (e.g. /uni): SABSE LAST me rakhna zaroori hai,
    // warna ye /features, /login jaise routes ko kha lega.
    Route::get('/{customer_code?}', function () {
        return view('landing.index');
    })->name('home');

    Route::get('/sitemap.xml', function () {
        $routes = [
            'landing.home',
            'landing.features',
            'landing.about',
            'landing.blogs',
            'landing.blog.employee-attendance',
            'landing.contact',
            'landing.request-demo',
            'landing.privacy-policy',
            'landing.terms-conditions',
            'landing.attendance-management',
            'landing.geo-fencing',
            'landing.face-recognition',
            'landing.attendance-history-reports',
            'landing.employee-leave-management',
            'landing.employee-working-hours',
            'landing.employee-payroll-management',
            'landing.employee-attendance-email-notifications',
        ];

        $xml  = '<' . '?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($routes as $name) {
            $xml .= '  <url><loc>' . e(route($name)) . '</loc></url>' . "\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    })->name('sitemap');

    // Public Standalone Mobile Player Web Route (No login required - token/signature secured for Mobile WebView)
    Route::get('/uniview/livestream/player/{userId}', [PulseLivestreamApiController::class, 'mobileWebPlayer'])->name('uniview.livestream.player');
});
