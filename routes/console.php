<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\DeleteExpiredScreenshotsJob;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::command('leaves:accrue')->monthlyOn(1, '00:01');
// Schedule::command('tickets:check-sla')->everyMinute();
// Schedule::command('tickets:fetch-emails')->everyMinute();
// Schedule::command('graph:renew-subscription')->daily();

$clientCode = 'uni';

// Poll mailbox (Microsoft Graph API / IMAP) for unread emails and convert into tickets every minute
Schedule::command("tickets:fetch-emails --client={$clientCode}")->everyMinute();

// Evaluate open tickets against SLA policy response and resolution milestones every minute
Schedule::command("tickets:check-sla --client={$clientCode}")->everyMinute();

// Renew Microsoft Graph webhook subscription every day (subscriptions expire every 3 days)
Schedule::command("graph:renew-subscriptions --client={$clientCode}")->daily();


Schedule::command("attendance:metrics {$clientCode}")
    ->dailyAt('04:00');
    
    
Schedule::command("attendance:reminder {$clientCode}")
    ->dailyAt('08:55')
    ->when(fn() => now()->dayOfWeek !== \Carbon\Carbon::SUNDAY);

Schedule::command("attendance:reminder {$clientCode}")
    ->dailyAt('09:00')
    ->when(fn() => now()->dayOfWeek !== \Carbon\Carbon::SUNDAY);

Schedule::command("attendance:reminder {$clientCode}")
    ->dailyAt('09:05')
    ->when(fn() => now()->dayOfWeek !== \Carbon\Carbon::SUNDAY);

Schedule::command("attendance:reminder {$clientCode}")
    ->dailyAt('09:10')
    ->when(fn() => now()->dayOfWeek !== \Carbon\Carbon::SUNDAY);

Schedule::command("attendance:reminder {$clientCode}")
    ->dailyAt('09:15')
    ->when(fn() => now()->dayOfWeek !== \Carbon\Carbon::SUNDAY);
    
    
    // Automatically delete expired Uniview screenshots
Schedule::job(new DeleteExpiredScreenshotsJob)
    ->dailyAt('02:00')
    ->withoutOverlapping();