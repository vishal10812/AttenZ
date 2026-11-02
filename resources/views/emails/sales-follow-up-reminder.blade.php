<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily CRM Sales Follow-up Report</title>
    <style>
        body {
            font-family: 'Segoe UI', Helvetica, Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333333;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }
        .wrapper {
            width: 100%;
            background-color: #f4f6f9;
            padding: 20px 0;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }
        .header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 30px 40px;
            text-align: left;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            color: #94a3b8;
        }
        .content {
            padding: 40px;
        }
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #0f172a;
            margin-top: 0;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
        }
        .section-title-icon {
            margin-right: 8px;
            font-size: 20px;
        }
        .table-responsive {
            margin-bottom: 35px;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13px;
        }
        th {
            background-color: #f8fafc;
            color: #64748b;
            font-weight: 600;
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }
        td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            vertical-align: top;
        }
        tr:last-child td {
            border-bottom: none;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 11px;
            font-weight: 500;
            border-radius: 4px;
            text-align: center;
        }
        .badge-new { background-color: #e0f2fe; color: #0369a1; }
        .badge-discussion { background-color: #fef3c7; color: #d97706; }
        .badge-hold { background-color: #f1f5f9; color: #475569; }
        .badge-other { background-color: #f1f5f9; color: #475569; }
        
        .badge-today { background-color: #dcfce7; color: #15803d; font-weight: 600; }
        .badge-overdue { background-color: #fee2e2; color: #b91c1c; font-weight: 600; }
        .badge-future { background-color: #e0f2fe; color: #0369a1; }

        .lead-info {
            font-weight: 600;
            color: #0f172a;
        }
        .company-info {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }
        .contact-info {
            font-size: 12px;
            color: #475569;
            line-height: 1.4;
        }
        .remark-text {
            font-style: italic;
            color: #64748b;
            max-width: 250px;
            word-wrap: break-word;
        }
        .empty-state {
            padding: 30px;
            text-align: center;
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 6px;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 35px;
        }
        .footer {
            background-color: #f8fafc;
            padding: 25px 40px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #94a3b8;
        }
        .footer a {
            color: #3b82f6;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            
            <!-- Header -->
            <div class="header">
                <h1>Daily CRM Sales Follow-up Report</h1>
                <p>Generated on {{ today()->format('l, d F Y') }}</p>
            </div>

            <!-- Content -->
            <div class="content">
                
                <!-- Due Today Section -->
                <div class="section-title">
                    <span class="section-title-icon">🎯</span> Due Today ({{ $todayFollowUps->count() }})
                </div>

                @if($todayFollowUps->isEmpty())
                    <div class="empty-state">
                        No follow-ups scheduled for today. Good job keeping things up to date!
                    </div>
                @else
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width: 25%;">Client / Company</th>
                                    <th style="width: 20%;">Contact Info</th>
                                    <th style="width: 15%;">Status / Type</th>
                                    <th style="width: 25%;">Requirement</th>
                                    <th style="width: 15%;">Latest Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($todayFollowUps as $sale)
                                    <tr>
                                        <td>
                                            <div class="lead-info">{{ $sale->client_contact ?? 'N/A' }}</div>
                                            <div class="company-info">🏢 {{ $sale->company ?? 'N/A' }}</div>
                                        </td>
                                        <td>
                                            <div class="contact-info">
                                                📞 {{ $sale->mobile ?? 'N/A' }}<br>
                                                ✉️ {{ $sale->email ?? 'N/A' }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge @if($sale->status === 'New') badge-new @elseif($sale->status === 'Under Discussion') badge-discussion @elseif($sale->status === 'On-Hold') badge-hold @else badge-other @endif">
                                                {{ $sale->status }}
                                            </span>
                                            <div style="font-size: 11px; color: #64748b; margin-top: 4px;">
                                                {{ $sale->type }}
                                            </div>
                                        </td>
                                        <td>
                                            <div style="line-height: 1.4;">{{ \Illuminate\Support\Str::limit($sale->requirement, 100) }}</div>
                                            <div style="font-size: 11px; color: #94a3b8; margin-top: 4px;">
                                                Assigned: {{ $sale->creator?->name ?? 'System' }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="remark-text">
                                                {{ $sale->remarkHistories->first() ? \Illuminate\Support\Str::limit($sale->remarkHistories->first()->remarks, 80) : 'No remarks' }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <!-- Remaining / Other Followups Section -->
                <div class="section-title">
                    <span class="section-title-icon">⏳</span> Remaining & Pending Follow-ups ({{ $remainingFollowUps->count() }})
                </div>

                @if($remainingFollowUps->isEmpty())
                    <div class="empty-state">
                        No other pending follow-ups found.
                    </div>
                @else
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width: 25%;">Client / Company</th>
                                    <th style="width: 15%;">Due Date</th>
                                    <th style="width: 20%;">Contact Info</th>
                                    <th style="width: 15%;">Status / Type</th>
                                    <th style="width: 25%;">Latest Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($remainingFollowUps as $sale)
                                    @php
                                        $dueDate = \Carbon\Carbon::parse($sale->follow_up_date);
                                        $isOverdue = $dueDate->isPast() && !$dueDate->isToday();
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="lead-info">{{ $sale->client_contact ?? 'N/A' }}</div>
                                            <div class="company-info">🏢 {{ $sale->company ?? 'N/A' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge {{ $isOverdue ? 'badge-overdue' : 'badge-future' }}">
                                                {{ $dueDate->format('d-M-Y') }}
                                            </span>
                                            @if($isOverdue)
                                                <div style="font-size: 10px; color: #b91c1c; font-weight: bold; margin-top: 4px;">
                                                    ⚠️ OVERDUE
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="contact-info">
                                                📞 {{ $sale->mobile ?? 'N/A' }}<br>
                                                ✉️ {{ $sale->email ?? 'N/A' }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge @if($sale->status === 'New') badge-new @elseif($sale->status === 'Under Discussion') badge-discussion @elseif($sale->status === 'On-Hold') badge-hold @else badge-other @endif">
                                                {{ $sale->status }}
                                            </span>
                                            <div style="font-size: 11px; color: #64748b; margin-top: 4px;">
                                                {{ $sale->type }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="remark-text">
                                                {{ $sale->remarkHistories->first() ? \Illuminate\Support\Str::limit($sale->remarkHistories->first()->remarks, 80) : 'No remarks' }}
                                            </div>
                                            <div style="font-size: 11px; color: #94a3b8; margin-top: 4px;">
                                                Assigned: {{ $sale->creator?->name ?? 'System' }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>

            <!-- Footer -->
            <div class="footer">
                <p>This is an automated report generated by the CRM Scheduler.</p>
                <p>To manage your leads, please visit the <a href="{{ config('app.url') }}/sales">CRM Portal</a>.</p>
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            </div>

        </div>
    </div>
</body>
</html>
