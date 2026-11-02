<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        @page {
            margin: 28mm 20mm 25mm 20mm;
            header: page-header;
            footer: page-footer;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 13px;
            line-height: 1.6;
            color: #2c3e50;
        }
        .header {
            border-bottom: 2px solid #2563eb;
            padding-bottom: 12px;
            margin-bottom: 24px;
        }
        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #1e40af;
            letter-spacing: 0.5px;
        }
        .company-tagline {
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 20px;
            font-size: 12px;
        }
        .meta-table td {
            padding: 3px 0;
        }
        .meta-right {
            text-align: right;
        }
        .doc-number {
            font-weight: bold;
            color: #1e293b;
        }
        .doc-title {
            font-size: 16px;
            font-weight: bold;
            color: #1e3a8a;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin: 20px 0;
            padding: 6px;
            background-color: #f1f5f9;
            border-radius: 4px;
        }
        .content {
            margin-top: 15px;
            text-align: justify;
        }
        .content p {
            margin-bottom: 14px;
        }
        .content ul, .content ol {
            margin-bottom: 14px;
            padding-left: 20px;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 35px;
            border-top: 1px solid #cbd5e1;
            font-size: 10px;
            color: #64748b;
            text-align: center;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td>
                    <div class="company-name">{{ config('app.name', 'AttenZ') }}</div>
                    <div class="company-tagline">Human Resource Management & Compliance</div>
                </td>
                <td style="text-align: right; vertical-align: top;">
                    <div style="font-size: 11px; color: #64748b;">
                        Ref No: <span class="doc-number">{{ $docNumber }}</span><br>
                        Date: {{ now()->format('d M, Y') }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="doc-title">
        {{ $title }}
    </div>

    <div class="content">
        {!! $content !!}
    </div>

    <div class="footer">
        This is an official system-generated document issued by {{ config('app.name', 'AttenZ') }}. Document Ref: {{ $docNumber }}
    </div>

</body>
</html>
