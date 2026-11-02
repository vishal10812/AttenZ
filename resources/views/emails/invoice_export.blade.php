<!DOCTYPE html>
<html>

<head>
    <title>Invoice Export Report</title>
</head>

<body>

    <h3>Invoice Export Report</h3>

    <p>
        Hello {{ Auth::user()->name ?? 'User' }},
    </p>

    <p>
        Your invoice export report is attached with this email.
    </p>

    <p>
        Regards,<br>
        {{ config('app.name') }}
    </p>

</body>

</html>
