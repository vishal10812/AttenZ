<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\User;
use App\Services\FirebaseService;
use App\Services\TenantService;
use Illuminate\Console\Command;

class AttendanceReminder extends Command
{
    protected $signature = 'attendance:reminder {clientCode}';

    protected $description = 'Send attendance reminder to users who have not punched in today';

    public function handle(
        TenantService $tenantService,
        FirebaseService $firebase
    ): int {

        $clientCode = $this->argument('clientCode');

        // Configure tenant
        $tenantService->setTenant($clientCode);

        /*
        |--------------------------------------------------------------------------
        | Reminder Time Check
        |--------------------------------------------------------------------------
        | Reminder will be sent only at:
        | 08:55
        | 09:00
        | 09:05
        | 09:10
        | 09:15
        |--------------------------------------------------------------------------
        */

        $currentTime = now()->format('H:i');

        $reminderTimes = [
            '08:55',
            '09:00',
            '09:05',
            '09:10',
            '09:15',
        ];

        if (!in_array($currentTime, $reminderTimes, true)) {

            $this->info(
                "No reminder required at {$currentTime}."
            );

            return self::SUCCESS;
        }

        $today = now()->toDateString();

        /*
        |--------------------------------------------------------------------------
        | Get Active Users Having FCM Token
        |--------------------------------------------------------------------------
        */

        $users = User::query()
            ->where('status', 1)
            ->whereNotNull('fcm_token')
            ->where('fcm_token', '!=', '')
            ->get([
                'id',
                'fcm_token',
            ]);

        $tokens = [];

        foreach ($users as $user) {

            /*
            |--------------------------------------------------------------------------
            | Check Today's Punch In
            |--------------------------------------------------------------------------
            |
            | If user has already punched in today,
            | no notification will be sent to that user.
            |
            */

            $punchedIn = Attendance::query()
                ->where('user_id', $user->id)
                ->where('attendance_date', $today)
                ->where('punch_type', 'in')
                ->exists();

            /*
            |--------------------------------------------------------------------------
            | Only users who have NOT punched in
            |--------------------------------------------------------------------------
            */

            if (!$punchedIn) {
                $tokens[] = $user->fcm_token;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Remove Duplicate / Empty Tokens
        |--------------------------------------------------------------------------
        */

        $tokens = collect($tokens)
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | No Users Remaining
        |--------------------------------------------------------------------------
        */

        if (empty($tokens)) {

            $this->info(
                'No users found who need attendance reminder.'
            );

            return self::SUCCESS;
        }

        /*
        |--------------------------------------------------------------------------
        | Send Notification
        |--------------------------------------------------------------------------
        */

        $result = $firebase->sendToMany(
            $tokens,
            'Attendance Reminder',
            'You have not punched in today. Please punch in.'
        );

        $this->info(
            'Reminder time: ' . $currentTime
        );

        $this->info(
            'Notification sent: ' .
                ($result['success_count'] ?? 0)
        );

        $this->info(
            'Notification failed: ' .
                ($result['failure_count'] ?? 0)
        );

        return self::SUCCESS;
    }
}