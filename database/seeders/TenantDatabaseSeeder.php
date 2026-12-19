<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class TenantDatabaseSeeder extends Seeder
{
    /**
     * Run the tenant database seeder.
     *
     * @param array $clientData ['spoc_name', 'spoc_email', 'spoc_mobile', 'client_name', 'client_code', 'password']
     * @param string|null $connection The database connection name (null = default connection)
     * @return array
     */
    public function run(array $clientData = [], ?string $connection = null): array
    {
        $db = $connection ? DB::connection($connection) : DB::connection();
        $schema = $db->getSchemaBuilder();
        $now = now();

        $clientCode = strtolower($clientData['client_code'] ?? 'uni');
        $clientName = $clientData['client_name'] ?? 'Uni Business Solutions';
        $adminName  = $clientData['spoc_name'] ?? $clientData['admin_name'] ?? ($clientName . ' Admin');
        $adminEmail = $clientData['spoc_email'] ?? $clientData['admin_email'] ?? ('admin@' . $clientCode . '.com');
        $adminPhone = $clientData['spoc_mobile'] ?? $clientData['admin_phone'] ?? '9999999999';
        $adminPassword = $clientData['password'] ?? $clientData['admin_password'] ?? 'Admin@123456';

        // ----------------------------------------------------
        // 1. Teams Master
        // ----------------------------------------------------
        $adminTeamId = 1;
        if ($schema->hasTable('teams')) {
            $teams = [
                ['team_name' => 'Administration'],
                ['team_name' => 'Product Development'],
                ['team_name' => 'Sales'],
                ['team_name' => 'Sourcing'],
                ['team_name' => 'Accounts'],
                ['team_name' => 'Digital Marketing'],
            ];
            foreach ($teams as $t) {
                $existingTeam = $db->table('teams')->where('team_name', $t['team_name'])->first();
                if (!$existingTeam) {
                    $insertedId = $db->table('teams')->insertGetId([
                        'team_name'  => $t['team_name'],
                        'created_by' => 1,
                        'updated_by' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    if ($t['team_name'] === 'Administration') {
                        $adminTeamId = $insertedId;
                    }
                } else {
                    if ($t['team_name'] === 'Administration') {
                        $adminTeamId = $existingTeam->id;
                    }
                }
            }
        }

        // ----------------------------------------------------
        // 2. Designation Master
        // ----------------------------------------------------
        $topDesignationId = null;
        if ($schema->hasTable('designation_master')) {
            $designations = [
                ['designation_code' => 'CEO', 'designation_name' => 'Chief Executive Officer', 'designation_level' => 1, 'description' => 'Chief Executive Officer / Top Executive', 'is_top_designation' => 1, 'is_active' => 1],
                ['designation_code' => 'MD', 'designation_name' => 'Managing Director', 'designation_level' => 1, 'description' => 'Managing Director', 'is_top_designation' => 1, 'is_active' => 1],
                ['designation_code' => 'CTO', 'designation_name' => 'Chief Technology Officer', 'designation_level' => 9, 'description' => 'Responsible for technology strategy, technical direction and engineering leadership.', 'is_top_designation' => 1, 'is_active' => 1],
                ['designation_code' => 'TECH_DIR', 'designation_name' => 'Technical Director', 'designation_level' => 7, 'description' => 'Leads technical teams, architecture and major technology initiatives.', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'ENG_MGR', 'designation_name' => 'Engineering Manager', 'designation_level' => 5, 'description' => 'Manages software development teams, delivery and engineering processes.', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'TECH_LEAD', 'designation_name' => 'Technical Lead', 'designation_level' => 4, 'description' => 'Provides technical leadership, code guidance and development team support.', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'SR_DEV', 'designation_name' => 'Senior Software Developer', 'designation_level' => 3, 'description' => 'Develops and maintains software applications and provides technical guidance to developers.', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'SOFTWARE_DEV', 'designation_name' => 'Software Developer', 'designation_level' => 2, 'description' => 'Develops, tests and maintains software applications according to business requirements.', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'JR_DEV', 'designation_name' => 'Junior Software Developer', 'designation_level' => 1, 'description' => 'Supports software development, testing and maintenance activities.', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'VP', 'designation_name' => 'Vice President', 'designation_level' => 3, 'description' => 'Vice President', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'AVP', 'designation_name' => 'Assistant Vice President', 'designation_level' => 3, 'description' => 'Assistant Vice President', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'GM', 'designation_name' => 'General Manager', 'designation_level' => 4, 'description' => 'General Manager', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'DGM', 'designation_name' => 'Deputy General Manager', 'designation_level' => 4, 'description' => 'Deputy General Manager', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'SR_MGR', 'designation_name' => 'Senior Manager', 'designation_level' => 5, 'description' => 'Senior Manager', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'MANAGER', 'designation_name' => 'Manager', 'designation_level' => 5, 'description' => 'Operations Manager', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'ASST_MGR', 'designation_name' => 'Assistant Manager', 'designation_level' => 5, 'description' => 'Assistant Manager', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'TL', 'designation_name' => 'Team Leader', 'designation_level' => 6, 'description' => 'Team Leader', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'SR_EXEC', 'designation_name' => 'Senior Executive', 'designation_level' => 7, 'description' => 'Senior Executive', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'EXEC', 'designation_name' => 'Executive', 'designation_level' => 7, 'description' => 'Executive Officer', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'ASSOC', 'designation_name' => 'Associate', 'designation_level' => 7, 'description' => 'Associate Officer', 'is_top_designation' => 0, 'is_active' => 1],
                ['designation_code' => 'INTERN', 'designation_name' => 'Intern', 'designation_level' => 8, 'description' => 'Trainee / Intern', 'is_top_designation' => 0, 'is_active' => 1],
            ];

            foreach ($designations as $d) {
                if (!$db->table('designation_master')->where('designation_code', $d['designation_code'])->exists()) {
                    $id = $db->table('designation_master')->insertGetId(array_merge($d, [
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]));
                    if ($d['designation_code'] === 'CTO' || ($d['designation_code'] === 'CEO' && !$topDesignationId)) {
                        $topDesignationId = $id;
                    }
                }
            }
        }

        // ----------------------------------------------------
        // 3. Branches
        // ----------------------------------------------------
        $branchId = null;
        if ($schema->hasTable('branches')) {
            if (!$db->table('branches')->exists()) {
                $branchData = [
                    'branch_name' => 'Head Office (Main Branch)',
                    'city'        => 'Noida',
                    'state'       => 'Uttar Pradesh',
                    'country'     => 'India',
                    'status'      => 'Active',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
                if ($schema->hasColumn('branches', 'branch_code')) {
                    $branchData['branch_code'] = 'HQ-01';
                }
                $branchId = $db->table('branches')->insertGetId($branchData);
            } else {
                $branchId = $db->table('branches')->value('id');
            }
        }

        // ----------------------------------------------------
        // 4. Root Administrator User
        // ----------------------------------------------------
        $adminUserId = 1;
        if ($schema->hasTable('users')) {
            $existingAdmin = $db->table('users')->where('email', $adminEmail)->first();
            if (!$existingAdmin) {
                $allRoles = [
                    'admin',
                    'manager',
                    'office admin',
                    'it admin',
                    'hr',
                    'accounts',
                    'sourcing',
                    'sales',
                    'employee',
                    'tender executive'
                ];

                $userData = [
                    'name'               => $adminName,
                    'email'              => $adminEmail,
                    'personal_mobile'    => $adminPhone,
                    'offical_mobile'     => $adminPhone,
                    'roles'              => json_encode($allRoles),
                    'status'             => 'active',
                    'password'           => Hash::make($adminPassword),
                    'email_verified_at'  => $now,
                    'created_at'         => $now,
                    'updated_at'         => $now,
                ];

                if ($schema->hasColumn('users', 'manager_id')) {
                    $userData['manager_id'] = 1;
                }
                if ($schema->hasColumn('users', 'team_id')) {
                    $userData['team_id'] = $adminTeamId;
                }
                if ($schema->hasColumn('users', 'branch_id')) {
                    $userData['branch_id'] = $branchId;
                }
                if ($schema->hasColumn('users', 'designation_id')) {
                    $userData['designation_id'] = $topDesignationId;
                }
                if ($schema->hasColumn('users', 'personal_imei_1')) {
                    $userData['personal_imei_1'] = 'N/A';
                    $userData['personal_imei_2'] = 'N/A';
                    $userData['offical_imei_1']  = 'N/A';
                    $userData['offical_imei_2']  = 'N/A';
                    $userData['personal_device_id'] = 'N/A';
                    $userData['offical_device_id'] = 'N/A';
                }

                $adminUserId = $db->table('users')->insertGetId($userData);
            } else {
                $adminUserId = $existingAdmin->id;
            }
        }

        // ----------------------------------------------------
        // 5. ATS Clients Master Record (for client self-reference)
        // ----------------------------------------------------
        if ($schema->hasTable('ats_clients_master')) {
            if (!$db->table('ats_clients_master')->where('client_code', $clientCode)->exists()) {
                $db->table('ats_clients_master')->insert([
                    'client_code'            => $clientCode,
                    'client_name'            => $clientName,
                    'client_ship_to_address' => 'Main Office',
                    'client_bill_to_address' => 'Main Office',
                    'client_spoc_name'       => $adminName,
                    'client_spoc_email'      => $adminEmail,
                    'client_spoc_mobile'     => $adminPhone,
                    'status'                 => 'active',
                    'created_at'             => $now,
                    'updated_at'             => $now,
                ]);
            }
        }

        // ----------------------------------------------------
        // 6. Attendance Settings
        // ----------------------------------------------------
        if ($schema->hasTable('attendance_settings')) {
            $settings = [
                ['param_name' => 'Enable_Auto_Punch_In',                 'param_value' => 'true',                 'remarks' => 'Automatic Punch In Trigger'],
                ['param_name' => 'Enable_Auto_Punch_Out',                'param_value' => 'true',                 'remarks' => 'Automatic Punch Out Trigger'],
                ['param_name' => 'app_manual_punch_remarks',            'param_value' => 'Manual Punch On Mobile', 'remarks' => 'Default note for manual mobile punch'],
                ['param_name' => 'app_auto_punch_remarks',              'param_value' => 'Auto Punch by App',    'remarks' => 'Default note for automated app punch'],
                ['param_name' => 'auto_punch_scan_intervel',            'param_value' => '15',                   'remarks' => 'Scan interval in minutes'],
                ['param_name' => 'geo_fencing_enabled',                 'param_value' => 'true',                 'remarks' => 'Enforce geofence boundary validation'],
                ['param_name' => 'required_face_match',                 'param_value' => 'true',                 'remarks' => 'Biometric face match verification'],
                ['param_name' => 'track_user_live_location',            'param_value' => 'true',                 'remarks' => 'Background GPS location streaming'],
                ['param_name' => 'past_attendance_max_regularize_Days', 'param_value' => '5',                    'remarks' => 'Max days allowed for attendance regularization'],
                ['param_name' => 'max_regularization_requests_per_week', 'param_value' => '2',                    'remarks' => 'Maximum regularization requests allowed per week'],
            ];

            foreach ($settings as $s) {
                if (!$db->table('attendance_settings')->where('param_name', $s['param_name'])->exists()) {
                    $db->table('attendance_settings')->insert(array_merge($s, [
                        'created_by' => $adminUserId,
                        'updated_by' => $adminUserId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]));
                }
            }
        }

        // ----------------------------------------------------
        // 7. Working Day Minimum Hours
        // ----------------------------------------------------
        if ($schema->hasTable('working_day_min_hours')) {
            if (!$db->table('working_day_min_hours')->exists()) {
                $workingDays = [
                    ['day' => 'Monday',    'minimum_hours' => 9.00],
                    ['day' => 'Tuesday',   'minimum_hours' => 9.00],
                    ['day' => 'Wednesday', 'minimum_hours' => 9.00],
                    ['day' => 'Thursday',  'minimum_hours' => 9.00],
                    ['day' => 'Friday',    'minimum_hours' => 9.00],
                    ['day' => 'Saturday',  'minimum_hours' => 8.00],
                    ['day' => 'Sunday',    'minimum_hours' => 0.00],
                ];
                foreach ($workingDays as $wd) {
                    $db->table('working_day_min_hours')->insert(array_merge($wd, [
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]));
                }
            }
        }

        // ----------------------------------------------------
        // 8. Shift Schedule & Day Shifts
        // ----------------------------------------------------
        if ($schema->hasTable('shift_schedules')) {
            $shift = $db->table('shift_schedules')->where('shift_schedule', 'General Shift (09:30 AM - 06:30 PM)')->first();
            $shiftId = $shift ? $shift->id : $db->table('shift_schedules')->insertGetId([
                'shift_schedule' => 'General Shift (09:30 AM - 06:30 PM)',
                'created_by'     => $adminUserId,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);

            if ($schema->hasTable('day_shift_schedules')) {
                foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day) {
                    if (!$db->table('day_shift_schedules')->where('shift_schedule_id', $shiftId)->where('day', $day)->exists()) {
                        $db->table('day_shift_schedules')->insert([
                            'shift_schedule_id' => $shiftId,
                            'day'               => $day,
                            'start_time'        => '09:30:00',
                            'end_time'          => '18:30:00',
                            'grace_minutes'     => 15,
                            'created_by'        => $adminUserId,
                            'created_at'        => $now,
                            'updated_at'        => $now,
                        ]);
                    }
                }
            }
        }

        // ----------------------------------------------------
        // 9. Leave Types
        // ----------------------------------------------------
        if ($schema->hasTable('leave_types')) {
            $leaveTypes = [
                ['leave_name' => 'Earned Leave',        'accrual_type' => 'Monthly', 'accrual' => 1.50, 'max_balance' => 18.00, 'require_balance' => 1, 'paid' => 1],
                ['leave_name' => 'Comp Off',            'accrual_type' => 'Monthly', 'accrual' => 0.00, 'max_balance' => 18.00, 'require_balance' => 1, 'paid' => 1],
                ['leave_name' => 'Leave Without Pay',   'accrual_type' => 'Monthly', 'accrual' => 0.00, 'max_balance' => 18.00, 'require_balance' => 0, 'paid' => 0],
                ['leave_name' => 'Casual Leave',        'accrual_type' => 'Monthly', 'accrual' => 1.00, 'max_balance' => 12.00, 'require_balance' => 1, 'paid' => 1],
                ['leave_name' => 'Sick Leave',          'accrual_type' => 'Yearly',  'accrual' => 6.00, 'max_balance' => 12.00, 'require_balance' => 1, 'paid' => 1],
            ];

            foreach ($leaveTypes as $lt) {
                if (!$db->table('leave_types')->where('leave_name', $lt['leave_name'])->exists()) {
                    $db->table('leave_types')->insert(array_merge($lt, [
                        'status'     => 'active',
                        'created_by' => $adminUserId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]));
                }
            }
        }

        // ----------------------------------------------------
        // 10. Family Relationships Lookup
        // ----------------------------------------------------
        if ($schema->hasTable('family_relationships')) {
            $relationships = ['Father', 'Mother', 'Spouse', 'Son', 'Daughter', 'Brother', 'Sister'];
            foreach ($relationships as $rel) {
                if (!$db->table('family_relationships')->where('relationship_code', $rel)->exists()) {
                    $db->table('family_relationships')->insert([
                        'relationship_code' => $rel,
                        'created_by'        => $adminUserId,
                        'created_at'        => $now,
                        'updated_at'        => $now,
                    ]);
                }
            }
        }

        // ----------------------------------------------------
        // 11. Appraisal Cycle & Rating Master & KPI Templates
        // ----------------------------------------------------
        if ($schema->hasTable('appraisal_cycle')) {
            $year = date('Y');
            $cycleName = "FY{$year} Annual Appraisal";
            if (!$db->table('appraisal_cycle')->where('name', $cycleName)->exists()) {
                $db->table('appraisal_cycle')->insert([
                    'name'       => $cycleName,
                    'start_date' => "{$year}-01-01",
                    'end_date'   => "{$year}-12-31",
                    'status'     => 'Active',
                    'created_by' => $adminUserId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        if ($schema->hasTable('rating_master')) {
            $ratings = [
                ['rating_value' => 5.00, 'rating_name' => 'Outstanding',           'description' => 'Consistently exceeds expectations'],
                ['rating_value' => 4.00, 'rating_name' => 'Exceeds Expectations',  'description' => 'Frequently exceeds standards'],
                ['rating_value' => 3.00, 'rating_name' => 'Meets Expectations',    'description' => 'Competent and meets expectations'],
                ['rating_value' => 2.00, 'rating_name' => 'Needs Improvement',     'description' => 'Partially meets expectations'],
                ['rating_value' => 1.00, 'rating_name' => 'Unsatisfactory',        'description' => 'Poor performance'],
            ];
            foreach ($ratings as $r) {
                if (!$db->table('rating_master')->where('rating_value', $r['rating_value'])->exists()) {
                    $db->table('rating_master')->insert(array_merge($r, [
                        'created_by' => $adminUserId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]));
                }
            }
        }

        if ($schema->hasTable('kpi_template')) {
            $kpis = [
                ['name' => 'Daily Productivity', 'target' => 8.00,  'weightage' => 20.00, 'description' => 'Measures daily productivity and completion of assigned work.'],
                ['name' => 'Task Completion',    'target' => 95.00, 'weightage' => 20.00, 'description' => 'Percentage of assigned tasks completed within expected timeline.'],
                ['name' => 'Quality of Work',    'target' => 90.00, 'weightage' => 20.00, 'description' => 'Measures accuracy and quality of completed work.'],
                ['name' => 'Attendance',         'target' => 95.00, 'weightage' => 15.00, 'description' => 'Measures attendance and adherence to working schedules.'],
                ['name' => 'Timely Delivery',    'target' => 90.00, 'weightage' => 15.00, 'description' => 'Measures completion of assigned work within deadlines.'],
                ['name' => 'Communication',      'target' => 90.00, 'weightage' => 10.00, 'description' => 'Measures communication, coordination and timely updates.'],
            ];
            foreach ($kpis as $kpi) {
                if (!$db->table('kpi_template')->where('name', $kpi['name'])->exists()) {
                    $db->table('kpi_template')->insert(array_merge($kpi, [
                        'team_id'    => $adminTeamId,
                        'is_active'  => 1,
                        'created_by' => $adminUserId,
                        'updated_by' => $adminUserId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]));
                }
            }
        }

        // ----------------------------------------------------
        // 12. Projects, Activities & Sub-Activities
        // ----------------------------------------------------
        if ($schema->hasTable('projects')) {
            $projectsData = [
                [
                    'name' => 'Software Development',
                    'activities' => ['SAP', 'Laravel', 'Corporate Trainings', 'Mobile Apps Development', 'Websites Development', 'Others']
                ],
                [
                    'name' => 'General Operations & HR',
                    'activities' => ['Break', 'Leaves', 'Meetings', 'Holidays', 'Candidate Interaction', 'Contractor Interaction', 'Social Media', 'Others']
                ],
                [
                    'name' => 'Sales & Business Development',
                    'activities' => ['Tenders', 'Social Media', 'Leads', 'Customers Interaction', 'Others']
                ],
                [
                    'name' => 'Accounts & Finance',
                    'activities' => [
                        'Invoicing',
                        'Tally',
                        'GST',
                        'TDS',
                        'EPF',
                        'ESI',
                        'Expense Management',
                        'Account Reconciliation',
                        'Assets Management',
                        'Attendance Management',
                        'Tools Management',
                        'Payroll Processing',
                        'Others'
                    ]
                ]
            ];

            foreach ($projectsData as $proj) {
                $projRow = $db->table('projects')->where('name', $proj['name'])->first();
                $projId = $projRow ? $projRow->id : $db->table('projects')->insertGetId([
                    'name'       => $proj['name'],
                    'status'     => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                if ($schema->hasTable('activities')) {
                    foreach ($proj['activities'] as $actName) {
                        $actRow = $db->table('activities')->where('project_id', $projId)->where('name', $actName)->first();
                        $actId = $actRow ? $actRow->id : $db->table('activities')->insertGetId([
                            'name'       => $actName,
                            'project_id' => $projId,
                            'status'     => 'active',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);

                        if ($schema->hasTable('sub_activities')) {
                            if (!$db->table('sub_activities')->where('activity_id', $actId)->exists()) {
                                $db->table('sub_activities')->insert([
                                    'name'        => 'General ' . $actName,
                                    'project_id'  => $projId,
                                    'activity_id' => $actId,
                                    'status'      => 'active',
                                    'created_at'  => $now,
                                    'updated_at'  => $now,
                                ]);
                            }
                        }
                    }
                }
            }
        }

        // ----------------------------------------------------
        // 13. Asset Categories & Expense Categories
        // ----------------------------------------------------
        if ($schema->hasTable('asset_categories')) {
            $assetCats = ['laptop', 'phone', 'Sim', 'Tablet', 'Monitor', 'Accessories'];
            foreach ($assetCats as $ac) {
                if (!$db->table('asset_categories')->where('category_name', $ac)->exists()) {
                    $db->table('asset_categories')->insert([
                        'category_name' => $ac,
                        'status'        => 'active',
                        'created_by'    => $adminUserId,
                        'updated_by'    => $adminUserId,
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ]);
                }
            }
        }

        if ($schema->hasTable('expense_categories')) {
            $expenseCats = ['Porter', 'Conveyance', 'Speed Post', 'Travel & Lodging', 'Food & Meals', 'Office Supplies', 'Miscellaneous'];
            foreach ($expenseCats as $ec) {
                if (!$db->table('expense_categories')->where('category_name', $ec)->exists()) {
                    $db->table('expense_categories')->insert([
                        'category_name' => $ec,
                        'created_by'    => $adminUserId,
                        'updated_by'    => $adminUserId,
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ]);
                }
            }
        }

        // ----------------------------------------------------
        // 14. MDM Policy Parameters & Master Policy
        // ----------------------------------------------------
        if ($schema->hasTable('policy_param_list')) {
            $mdmParams = [
                ['param_name' => 'allow_camera',             'default_param_value' => 'false'],
                ['param_name' => 'allow_screen_capture',     'default_param_value' => 'false'],
                ['param_name' => 'allow_app_install',        'default_param_value' => 'false'],
                ['param_name' => 'allow_factory_reset',      'default_param_value' => 'false'],
                ['param_name' => 'camera_disabled',          'default_param_value' => 'false'],
                ['param_name' => 'bluetooth_configurable',  'default_param_value' => 'false'],
                ['param_name' => 'block_uninstall',          'default_param_value' => 'false'],
                ['param_name' => 'screen_capture_disabled',  'default_param_value' => 'false'],
                ['param_name' => 'allow_usb_file_transfer',  'default_param_value' => 'false'],
                ['param_name' => 'allow_hotspot',            'default_param_value' => 'false'],
                ['param_name' => 'allow_location',           'default_param_value' => 'false'],
                ['param_name' => 'allow_debugging',          'default_param_value' => 'false'],
                ['param_name' => 'allow_safe_boot',          'default_param_value' => 'false'],
                ['param_name' => 'password_required',        'default_param_value' => 'false'],
            ];

            foreach ($mdmParams as $p) {
                if (!$db->table('policy_param_list')->where('param_name', $p['param_name'])->exists()) {
                    $db->table('policy_param_list')->insert(array_merge($p, [
                        'created_by' => $adminUserId,
                        'updated_by' => $adminUserId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]));
                }
            }
        }

        if ($schema->hasTable('policies')) {
            if (!$db->table('policies')->where('policy_name', 'Company MDM Policy')->exists()) {
                $db->table('policies')->insert([
                    'policy_name' => 'Company MDM Policy',
                    'version'     => 1,
                    'status'      => 'active',
                    'created_by'  => $adminUserId,
                    'updated_by'  => $adminUserId,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }
        }

        // ----------------------------------------------------
        // 15. Employee Onboarding Task Templates
        // ----------------------------------------------------
        if ($schema->hasTable('onboarding_task_template')) {
            $onboardingTasks = [
                ['task_name' => 'Create Email ID',           'owner_type' => 'IT',      'due_days' => 1, 'display_order' => 1],
                ['task_name' => 'Laptop Allocation',         'owner_type' => 'IT',      'due_days' => 2, 'display_order' => 2],
                ['task_name' => 'SIM Card',                  'owner_type' => 'ADMIN',   'due_days' => 3, 'display_order' => 3],
                ['task_name' => 'ID Card',                    'owner_type' => 'HR',      'due_days' => 5, 'display_order' => 4],
                ['task_name' => 'Bank Account Verification', 'owner_type' => 'HR',      'due_days' => 7, 'display_order' => 5],
                ['task_name' => 'PF/UAN Setup',              'owner_type' => 'HR',      'due_days' => 7, 'display_order' => 6],
                ['task_name' => 'Team Introduction',         'owner_type' => 'MANAGER', 'due_days' => 7, 'display_order' => 7],
            ];

            foreach ($onboardingTasks as $ot) {
                if (!$db->table('onboarding_task_template')->where('task_name', $ot['task_name'])->exists()) {
                    $db->table('onboarding_task_template')->insert(array_merge($ot, [
                        'is_mandatory' => 1,
                        'is_active'    => 1,
                        'created_by'   => $adminUserId,
                        'updated_by'   => $adminUserId,
                        'created_at'   => $now,
                        'updated_at'   => $now,
                    ]));
                }
            }
        }

        // ----------------------------------------------------
        // 16. Service Desk / ITSM (SLAs, Support Groups, Categories)
        // ----------------------------------------------------
        if ($schema->hasTable('sla_policies')) {
            $slaPolicies = [
                ['sla_name' => 'Default Critical SLA Policy', 'priority_level' => 'Critical', 'response_minutes' => 120, 'resolution_minutes' => 480,  'description' => 'Default fallback SLA policy for Critical priority'],
                ['sla_name' => 'Default Medium SLA Policy',   'priority_level' => 'Medium',   'response_minutes' => 120, 'resolution_minutes' => 1440, 'description' => 'Automated fallback SLA policy for Medium priority'],
            ];

            foreach ($slaPolicies as $sla) {
                if (!$db->table('sla_policies')->where('sla_name', $sla['sla_name'])->exists()) {
                    $db->table('sla_policies')->insert(array_merge($sla, [
                        'active'     => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]));
                }
            }
        }

        $groupTypeId = null;
        if ($schema->hasTable('group_types')) {
            $gt = $db->table('group_types')->where('name', 'IT Support')->first();
            $groupTypeId = $gt ? $gt->id : $db->table('group_types')->insertGetId([
                'name'        => 'IT Support',
                'description' => 'Internal Technical Support',
                'status'      => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        if ($schema->hasTable('support_groups')) {
            if (!$db->table('support_groups')->where('group_name', 'L1')->exists()) {
                $db->table('support_groups')->insert([
                    'group_type_id' => $groupTypeId,
                    'group_name'    => 'L1',
                    'description'   => 'Level 1 Support Triage Group',
                    'email'         => 'support@' . $clientCode . '.com',
                    'status'        => 1,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }

        if ($schema->hasTable('categories')) {
            $cat = $db->table('categories')->where('category_name', 'IT Support & Infrastructure')->first();
            $catId = $cat ? $cat->id : $db->table('categories')->insertGetId([
                'category_name' => 'IT Support & Infrastructure',
                'description'   => 'Hardware, software and account support',
                'status'        => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);

            if ($schema->hasTable('sub_categories')) {
                if (!$db->table('sub_categories')->where('category_id', $catId)->exists()) {
                    $db->table('sub_categories')->insert([
                        'category_id'       => $catId,
                        'sub_category_name' => 'General Technical Issue',
                        'description'       => 'Default technical support subcategory',
                        'status'            => 1,
                        'created_at'        => $now,
                        'updated_at'        => $now,
                    ]);
                }
            }
        }

        // ----------------------------------------------------
        // 17. Payroll Masters (Salary Components, Structures, Templates)
        // ----------------------------------------------------
        if ($schema->hasTable('salary_components_list')) {
            $components = [
                ['component_name' => 'Basic',             'type' => 'earning',   'calculation_type' => 'fixed', 'display_order' => 1, 'is_taxable' => 1, 'is_pf_applicable' => 1, 'is_esi_applicable' => 1],
                ['component_name' => 'HRA',               'type' => 'earning',   'calculation_type' => 'fixed', 'display_order' => 2, 'is_taxable' => 1, 'is_pf_applicable' => 0, 'is_esi_applicable' => 1],
                ['component_name' => 'Conveyance',        'type' => 'earning',   'calculation_type' => 'fixed', 'display_order' => 3, 'is_taxable' => 1, 'is_pf_applicable' => 0, 'is_esi_applicable' => 0],
                ['component_name' => 'Special Allowance', 'type' => 'earning',   'calculation_type' => 'fixed', 'display_order' => 4, 'is_taxable' => 1, 'is_pf_applicable' => 0, 'is_esi_applicable' => 0],
                ['component_name' => 'EPF',               'type' => 'deduction', 'calculation_type' => 'fixed', 'display_order' => 5, 'is_taxable' => 0, 'is_pf_applicable' => 0, 'is_esi_applicable' => 0],
                ['component_name' => 'ESI',               'type' => 'deduction', 'calculation_type' => 'fixed', 'display_order' => 6, 'is_taxable' => 0, 'is_pf_applicable' => 0, 'is_esi_applicable' => 0],
                ['component_name' => 'TDS',               'type' => 'deduction', 'calculation_type' => 'fixed', 'display_order' => 7, 'is_taxable' => 0, 'is_pf_applicable' => 0, 'is_esi_applicable' => 0],
            ];

            foreach ($components as $c) {
                if (!$db->table('salary_components_list')->where('component_name', $c['component_name'])->exists()) {
                    $db->table('salary_components_list')->insert(array_merge($c, [
                        'active'     => 1,
                        'created_by' => $adminUserId,
                        'updated_by' => $adminUserId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]));
                }
            }
        }

        if ($schema->hasTable('salary_structures')) {
            $struct = $db->table('salary_structures')->where('structure_name', 'Executive')->first();
            $structId = $struct ? $struct->id : $db->table('salary_structures')->insertGetId([
                'structure_name' => 'Executive',
                'description'    => 'Standard Executive Structure',
                'is_active'      => 1,
                'created_by'     => (int)$adminUserId,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);

            if ($schema->hasTable('salary_structure_components')) {
                if (!$db->table('salary_structure_components')->where('salary_structure_id', $structId)->exists()) {
                    $db->table('salary_structure_components')->insert([
                        'salary_structure_id' => $structId,
                        'component_id'        => 1,
                        'amount'              => 15000.00,
                        'display_order'       => 1,
                        'is_active'           => 1,
                        'created_by'          => (int)$adminUserId,
                        'created_at'          => $now,
                        'updated_at'          => $now,
                    ]);
                }
            }
        }

        if ($schema->hasTable('salary_slip_templates')) {
            if (!$db->table('salary_slip_templates')->exists()) {
                $db->table('salary_slip_templates')->insert([
                    'name'         => 'Standard Corporate Payslip',
                    'html_content' => '<div style="font-family: sans-serif; padding: 20px;"><h2>{{ company_name }}</h2><p>Payslip for {{ employee_name }} - {{ month_year }}</p></div>',
                    'is_default'   => 1,
                    'created_by'   => $adminUserId,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
            }
        }

        // ----------------------------------------------------
        // 18. Call Review Settings (Supports both column variants)
        // ----------------------------------------------------
        if ($schema->hasTable('call_review_settings')) {
            $isParamName = $schema->hasColumn('call_review_settings', 'param_name');
            $paramCol = $isParamName ? 'param_name' : 'setting_parameter';
            $valCol   = $isParamName ? 'param_value' : 'setting_value';
            $userCol  = $isParamName ? 'created_by' : 'user_id';
            $updCol   = $isParamName ? 'updated_by' : 'updated_by_user';

            $callSettings = [
                ['key' => 'MIN_CALL_DURATION_SECONDS', 'val' => '30',                 'rem' => 'Minimum duration for auditable calls'],
                ['key' => 'RECORDING_RETENTION_DAYS',   'val' => '90',                 'rem' => 'Retention period in days'],
                ['key' => 'AUTO_REVIEW_ENABLED',        'val' => '1',                  'rem' => 'Automatic call review assignment'],
                ['key' => 'unione_sales_remark_type',   'val' => 'Update From Mobile', 'rem' => 'Mobile sales remark type'],
                ['key' => 'ats_client_code',           'val' => $clientCode,          'rem' => 'Client identifier code for call reviewer'],
            ];

            foreach ($callSettings as $cs) {
                if (!$db->table('call_review_settings')->where($paramCol, $cs['key'])->exists()) {
                    $insertRow = [
                        $paramCol => $cs['key'],
                        $valCol   => $cs['val'],
                        'remarks' => $cs['rem'],
                        $userCol  => $adminUserId,
                        $updCol   => $adminUserId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    $db->table('call_review_settings')->insert($insertRow);
                }
            }
        }

        // ----------------------------------------------------
        // 19. Invoice Settings
        // ----------------------------------------------------
        if ($schema->hasTable('invoice_settings')) {
            if (!$db->table('invoice_settings')->exists()) {
                $db->table('invoice_settings')->insert([
                    'gst_percentage' => 18.00,
                    'tds_percentage' => 10.00,
                    'created_by'     => $adminUserId,
                    'updated_by'     => $adminUserId,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
            }
        }

        // ----------------------------------------------------
        // 20. System Settings & Application Settings
        // ----------------------------------------------------
        if ($schema->hasTable('system_settings')) {
            $isParamName = $schema->hasColumn('system_settings', 'param_name');
            $paramCol = $isParamName ? 'param_name' : 'setting_parameter';
            $valCol   = $isParamName ? 'param_value' : 'setting_value';
            $userCol  = $isParamName ? 'created_by' : 'user_id';
            $updCol   = $isParamName ? 'updated_by' : 'updated_by_user';

            $sysSettings = [
                ['key' => 'COMPANY_NAME',      'val' => json_encode([$clientName])],
                ['key' => 'TIMEZONE',          'val' => json_encode(['Asia/Kolkata'])],
                ['key' => 'DEFAULT_CURRENCY',  'val' => json_encode(['INR'])],
            ];

            foreach ($sysSettings as $ss) {
                if (!$db->table('system_settings')->where($paramCol, $ss['key'])->exists()) {
                    $db->table('system_settings')->insert([
                        $paramCol    => $ss['key'],
                        $valCol      => $ss['val'],
                        $userCol     => $adminUserId,
                        $updCol      => $adminUserId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }

        if ($schema->hasTable('settings')) {
            $appSettings = [
                ['param_name' => 'site_logo',                          'param_value' => '/images/logo.png', 'description' => 'The main website logo path'],
                ['param_name' => 'maintenance_mode',                    'param_value' => 'false',            'description' => 'Flag to trigger maintenance screen'],
                ['param_name' => 'idle_timeout_minutes',               'param_value' => '30',               'description' => 'Session inactivity limit in minutes'],
                ['param_name' => 'default_mobile_app',                 'param_value' => 'com.unione.app',   'description' => 'Default mobile package name'],
                ['param_name' => 'pulse_screenshot_interval_seconds',  'param_value' => '300',              'description' => 'Pulse screenshot interval in seconds'],
            ];

            foreach ($appSettings as $as) {
                if (!$db->table('settings')->where('param_name', $as['param_name'])->exists()) {
                    $db->table('settings')->insert(array_merge($as, [
                        'updated_on' => $now,
                        'updated_by' => $adminUserId,
                    ]));
                }
            }
        }

        // ----------------------------------------------------
        // 17. Payroll statutory settings
        // ----------------------------------------------------
        if ($schema->hasTable('settings')) {
            $payrollSettings = [
                'PAYROLL_EPF_EMPLOYEE_PERCENT' => '12',
                'PAYROLL_EPF_EMPLOYER_PERCENT' => '12',
                'PAYROLL_EPF_WAGE_CEILING' => '15000',
                'PAYROLL_ESI_EMPLOYEE_PERCENT' => '0.75',
                'PAYROLL_ESI_EMPLOYER_PERCENT' => '3.25',
                'PAYROLL_ESI_WAGE_LIMIT' => '21000',
                'PAYROLL_TDS_STANDARD_DEDUCTION' => '75000',
                'PAYROLL_TDS_CESS_PERCENT' => '4',
                'PAYROLL_TDS_SLABS' => json_encode([
                    ['upto' => 400000, 'rate' => 0],
                    ['upto' => 800000, 'rate' => 5],
                    ['upto' => 1200000, 'rate' => 10],
                    ['upto' => 1600000, 'rate' => 15],
                    ['upto' => 2000000, 'rate' => 20],
                    ['upto' => 2400000, 'rate' => 25],
                    ['upto' => null, 'rate' => 30],
                ]),
            ];

            foreach ($payrollSettings as $paramName => $paramValue) {
                if (!$db->table('settings')->where('param_name', $paramName)->exists()) {
                    $db->table('settings')->insert([
                        'param_name' => $paramName,
                        'param_value' => $paramValue,
                        'description' => 'Automatic payroll statutory calculation setting',
                        'updated_on' => $now,
                        'updated_by' => $adminUserId,
                    ]);
                }
            }
        }

        return [
            'admin_id'       => $adminUserId,
            'admin_name'     => $adminName,
            'admin_email'    => $adminEmail,
            'admin_password' => $adminPassword,
            'client_code'    => $clientCode,
            'client_name'    => $clientName,
        ];
    }
}
