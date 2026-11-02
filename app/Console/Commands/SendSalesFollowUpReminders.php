<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Sale;
use App\Models\ToolsMaster;
use App\Mail\SalesFollowUpReminderMail;
use App\Services\MailService;
use Carbon\Carbon;

class SendSalesFollowUpReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sales:send-follow-ups';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily CRM sales follow-up report to the sales email configured in Tools Master';

    /**
     * Execute the console command.
     *
     * @param MailService $mailService
     * @return int
     */
    public function handle(MailService $mailService)
    {
        $config = ToolsMaster::first();

        if (!$config || empty($config->sales_email)) {
            $this->error('Sales email configuration is not defined in Tools Master system settings.');
            return Command::FAILURE;
        }

        $salesEmail = $config->sales_email;
        $today = Carbon::today()->toDateString();
        
        // Finalized statuses to exclude from follow-ups
        $excludeStatuses = ['Won', 'Lost', 'Fake', 'Spam', 'Irrelevant'];

        // Get follow ups due today
        $todayFollowUps = Sale::with(['creator', 'remarkHistories'])
            ->whereDate('follow_up_date', $today)
            ->whereNotIn('status', $excludeStatuses)
            ->get();

        // Get remaining follow ups (future or overdue)
        $remainingFollowUps = Sale::with(['creator', 'remarkHistories'])
            ->whereDate('follow_up_date', '!=', $today)
            ->whereNotNull('follow_up_date')
            ->whereNotIn('status', $excludeStatuses)
            ->orderBy('follow_up_date', 'asc')
            ->get();

        $this->info("Found {$todayFollowUps->count()} follow-ups due today.");
        $this->info("Found {$remainingFollowUps->count()} remaining/pending follow-ups.");

        // Send the mail using MailService
        try {
            $mailService->send(
                $salesEmail,
                new SalesFollowUpReminderMail($todayFollowUps, $remainingFollowUps)
            );
            
            $this->info("Sales follow-up report successfully sent to {$salesEmail}.");
            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("Failed to send sales follow-up report: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
