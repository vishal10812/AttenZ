<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Candidate;
use App\Models\ToolsMaster;
use App\Mail\SourcingInterviewReportMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendSourcingInterviewReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sourcing:send-interview-report';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily sourcing report at 10 AM containing candidates under interview';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $config = ToolsMaster::on('master_db')->first() ?: ToolsMaster::first();
        
        if (!$config || !$config->sourcing_email) {
            $this->warn('Sourcing email configuration is not defined in Tools Master / System Settings.');
            Log::warning('SendSourcingInterviewReport: Sourcing email is not configured.');
            return Command::SUCCESS;
        }

        $sourcingEmail = $config->sourcing_email;
        $this->info("Fetching candidates under interview for email report to: {$sourcingEmail}");

        // Fetch candidates with status 'Under Interview'
        $allUnderInterview = Candidate::with(['customer', 'customerJob', 'creator'])
            ->where('status', 'Under Interview')
            ->get();

        // Separate today's interviews and other interviews
        $today = Carbon::today();
        
        $todayInterviews = $allUnderInterview->filter(function ($candidate) use ($today) {
            return $candidate->interview_date && Carbon::parse($candidate->interview_date)->isSameDay($today);
        });

        $otherInterviews = $allUnderInterview->reject(function ($candidate) use ($today) {
            return $candidate->interview_date && Carbon::parse($candidate->interview_date)->isSameDay($today);
        });

        try {
            Mail::to($sourcingEmail)->send(new SourcingInterviewReportMail($todayInterviews, $otherInterviews));
            
            $this->info("Sourcing interview report sent successfully to {$sourcingEmail}.");
            Log::info("SendSourcingInterviewReport: Report sent successfully to {$sourcingEmail}.");
        } catch (\Throwable $e) {
            $this->error("Failed to send sourcing report: " . $e->getMessage());
            Log::error("SendSourcingInterviewReport Error: " . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
