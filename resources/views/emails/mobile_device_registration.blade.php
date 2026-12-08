<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mobile Device Registration</title>
</head>

<body style="margin:0; padding:20px; background-color:#f4f6f9; font-family:Arial, sans-serif;">

    <div style="max-width:650px; margin:auto; background:#ffffff; border:1px solid #e5e7eb; border-radius:8px; overflow:hidden;">

        <div style="background:#2563eb; color:#ffffff; padding:20px;">
            <h2 style="margin:0; font-size:20px;">
                Mobile Device {{ ucfirst($operation) }}
            </h2>
        </div>

        <div style="padding:25px;">

            <p style="font-size:15px; color:#333;">
                Hello Admin,
            </p>

            <p style="font-size:14px; color:#555; line-height:1.6;">
                A mobile device has been
                <strong>{{ $operation }}</strong>
                by an employee. Please review the device details and take the necessary approval action.
            </p>

            <h3 style="color:#2563eb; margin-top:25px;">
                Employee Details
            </h3>

            <table width="100%" cellpadding="10" cellspacing="0"
                   style="border-collapse:collapse; font-size:14px;">

                <tr>
                    <td style="border:1px solid #e5e7eb; width:35%; font-weight:bold;">
                        Employee Name
                    </td>
                    <td style="border:1px solid #e5e7eb;">
                        {{ $employee->name ?? 'N/A' }}
                    </td>
                </tr>

                <tr>
                    <td style="border:1px solid #e5e7eb; font-weight:bold;">
                        Email
                    </td>
                    <td style="border:1px solid #e5e7eb;">
                        {{ $employee->email ?? 'N/A' }}
                    </td>
                </tr>

            </table>

            <h3 style="color:#2563eb; margin-top:25px;">
                Device Details
            </h3>

            <table width="100%" cellpadding="10" cellspacing="0"
                   style="border-collapse:collapse; font-size:14px;">

                <tr>
                    <td style="border:1px solid #e5e7eb; width:35%; font-weight:bold;">
                        Device ID
                    </td>
                    <td style="border:1px solid #e5e7eb;">
                        {{ $device->device_id ?? 'N/A' }}
                    </td>
                </tr>

                <tr>
                    <td style="border:1px solid #e5e7eb; font-weight:bold;">
                        Mobile Number
                    </td>
                    <td style="border:1px solid #e5e7eb;">
                        {{ $device->mobile_number ?? 'N/A' }}
                    </td>
                </tr>

                <tr>
                    <td style="border:1px solid #e5e7eb; font-weight:bold;">
                        Mobile Name
                    </td>
                    <td style="border:1px solid #e5e7eb;">
                        {{ $device->mobile_name ?? 'N/A' }}
                    </td>
                </tr>

                <tr>
                    <td style="border:1px solid #e5e7eb; font-weight:bold;">
                        Mobile Model
                    </td>
                    <td style="border:1px solid #e5e7eb;">
                        {{ $device->mobile_model ?? 'N/A' }}
                    </td>
                </tr>

                <tr>
                    <td style="border:1px solid #e5e7eb; font-weight:bold;">
                        Brand
                    </td>
                    <td style="border:1px solid #e5e7eb;">
                        {{ $device->mobile_brand_name ?? 'N/A' }}
                    </td>
                </tr>

                <tr>
                    <td style="border:1px solid #e5e7eb; font-weight:bold;">
                        App Version
                    </td>
                    <td style="border:1px solid #e5e7eb;">
                        {{ $device->app_current_version ?? 'N/A' }}
                    </td>
                </tr>

                <tr>
                    <td style="border:1px solid #e5e7eb; font-weight:bold;">
                        Status
                    </td>
                    <td style="border:1px solid #e5e7eb;">
                        <span style="color:#d97706; font-weight:bold;">
                            Pending Approval
                        </span>
                    </td>
                </tr>

            </table>

            <p style="font-size:14px; color:#555; margin-top:25px;">
                Please log in to the admin panel to review this device registration.
            </p>

            <p style="font-size:14px; color:#333; margin-top:25px;">
                Regards,<br>
                <strong>AttenZ System</strong>
            </p>

        </div>

        <div style="background:#f9fafb; padding:15px; text-align:center; color:#888; font-size:12px;">
            This is an automated email. Please do not reply.
        </div>

    </div>

</body>
</html>