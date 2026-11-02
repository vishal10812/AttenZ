<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daily Sourcing Interview Status Report</title>
</head>
<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; line-height: 1.6; background-color: #f9fafb; margin: 0; padding: 20px;">

    <div style="max-width: 800px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; border: 1px solid #e5e7eb; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); padding: 24px; text-align: center; color: #ffffff;">
            <h1 style="margin: 0; font-size: 24px; font-weight: 600; letter-spacing: -0.5px;">Sourcing Interview Status Report</h1>
            <p style="margin: 4px 0 0 0; font-size: 14px; color: #bfdbfe;">Generated on {{ now()->format('d-M-Y H:i') }}</p>
        </div>

        <div style="padding: 24px;">
            <p style="font-size: 15px; color: #4b5563;">Hello Team,</p>
            <p style="font-size: 15px; color: #4b5563; margin-bottom: 24px;">Please find below the sourcing summary of candidates whose current status is <strong>Under Interview</strong>.</p>

            <!-- Table 1: Today's Interviews -->
            <div style="margin-bottom: 32px;">
                <div style="display: flex; align-items: center; margin-bottom: 12px; border-bottom: 2px solid #3b82f6; padding-bottom: 6px;">
                    <h2 style="margin: 0; font-size: 18px; color: #1e3a8a; font-weight: 600;">🗓️ Today's Scheduled Interviews</h2>
                </div>
                
                @if($todayInterviews->isEmpty())
                    <p style="font-size: 14px; color: #6b7280; font-style: italic; background-color: #f3f4f6; padding: 12px; border-radius: 6px; margin: 0;">No interviews scheduled for today.</p>
                @else
                    <div style="overflow-x: auto;">
                        <table border="0" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                            <thead>
                                <tr style="background-color: #eff6ff; color: #1e3a8a; font-weight: bold; border-bottom: 1px solid #dbeafe;">
                                    <th style="padding: 12px 10px;">Candidate Name</th>
                                    <th style="padding: 12px 10px;">Job Position</th>
                                    <th style="padding: 12px 10px;">Customer</th>
                                    <th style="padding: 12px 10px;">Interview Time</th>
                                    <th style="padding: 12px 10px;">Level</th>
                                    <th style="padding: 12px 10px;">Recruiter</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($todayInterviews as $candidate)
                                    <tr style="border-bottom: 1px solid #f3f4f6;">
                                        <td style="padding: 10px; font-weight: 600; color: #111827;">{{ $candidate->candidate_name }}</td>
                                        <td style="padding: 10px; color: #374151;">{{ $candidate->position ? $candidate->position->job_title : ($candidate->customerJob ? $candidate->customerJob->job_title : 'N/A') }}</td>
                                        <td style="padding: 10px; color: #4b5563;">{{ $candidate->customer ? $candidate->customer->company_name : 'N/A' }}</td>
                                        <td style="padding: 10px; font-family: monospace; color: #1e40af; font-weight: 600;">
                                            {{ $candidate->interview_date ? \Carbon\Carbon::parse($candidate->interview_date)->format('H:i A') : 'N/A' }}
                                        </td>
                                        <td style="padding: 10px;"><span style="background-color: #dbeafe; color: #1e40af; padding: 2px 6px; border-radius: 4px; font-size: 11px; font-weight: bold;">{{ $candidate->interview_level ?? 'N/A' }}</span></td>
                                        <td style="padding: 10px; color: #4b5563;">{{ $candidate->creator ? $candidate->creator->name : 'System' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Table 2: Other Candidates Under Interview -->
            <div>
                <div style="display: flex; align-items: center; margin-bottom: 12px; border-bottom: 2px solid #6b7280; padding-bottom: 6px;">
                    <h2 style="margin: 0; font-size: 18px; color: #374151; font-weight: 600;">👥 Other Candidates (Under Interview Status)</h2>
                </div>

                @if($otherInterviews->isEmpty())
                    <p style="font-size: 14px; color: #6b7280; font-style: italic; background-color: #f3f4f6; padding: 12px; border-radius: 6px; margin: 0;">No other candidates under interview status.</p>
                @else
                    <div style="overflow-x: auto;">
                        <table border="0" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                            <thead>
                                <tr style="background-color: #f3f4f6; color: #374151; font-weight: bold; border-bottom: 1px solid #e5e7eb;">
                                    <th style="padding: 12px 10px;">Candidate Name</th>
                                    <th style="padding: 12px 10px;">Job Position</th>
                                    <th style="padding: 12px 10px;">Customer</th>
                                    <th style="padding: 12px 10px;">Interview Date</th>
                                    <th style="padding: 12px 10px;">Level</th>
                                    <th style="padding: 12px 10px;">Recruiter</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($otherInterviews as $candidate)
                                    <tr style="border-bottom: 1px solid #f3f4f6;">
                                        <td style="padding: 10px; font-weight: 600; color: #111827;">{{ $candidate->candidate_name }}</td>
                                        <td style="padding: 10px; color: #374151;">{{ $candidate->position ? $candidate->position->job_title : ($candidate->customerJob ? $candidate->customerJob->job_title : 'N/A') }}</td>
                                        <td style="padding: 10px; color: #4b5563;">{{ $candidate->customer ? $candidate->customer->company_name : 'N/A' }}</td>
                                        <td style="padding: 10px; color: #6b7280;">
                                            {{ $candidate->interview_date ? \Carbon\Carbon::parse($candidate->interview_date)->format('d-M-Y H:i') : 'Not Scheduled' }}
                                        </td>
                                        <td style="padding: 10px;"><span style="background-color: #e5e7eb; color: #374151; padding: 2px 6px; border-radius: 4px; font-size: 11px; font-weight: bold;">{{ $candidate->interview_level ?? 'N/A' }}</span></td>
                                        <td style="padding: 10px; color: #4b5563;">{{ $candidate->creator ? $candidate->creator->name : 'System' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>

        <!-- Footer -->
        <div style="background-color: #f9fafb; border-top: 1px solid #e5e7eb; padding: 16px; text-align: center; font-size: 12px; color: #6b7280;">
            <p style="margin: 0;">This is an automated notification from the {{ config('app.name', 'Unibs UNIOne') }} system.</p>
        </div>

    </div>

</body>
</html>
