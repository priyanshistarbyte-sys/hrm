<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave {{ $statusLabel }}</title>
</head>
@php
    $accent = $leave->status === 'Approve' ? '#16a34a' : '#dc2626';
@endphp
<body style="margin:0; padding:0; background-color:#f4f5f7; font-family:Arial, Helvetica, sans-serif; color:#333;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f5f7; padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:8px; overflow:hidden;">
                    <tr>
                        <td style="background-color:{{ $accent }}; padding:20px 32px; color:#ffffff; font-size:20px; font-weight:bold;">
                            Leave {{ $statusLabel }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px;">Dear {{ $leave->employee->name ?? 'Employee' }},</p>

                            <p style="margin:0 0 16px;">
                                Your leave request has been
                                <strong style="color:{{ $accent }};">{{ $statusLabel }}</strong>.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; margin:8px 0 24px;">
                                <tr>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">From</td>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">{{ $leave->start_date }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">To</td>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">{{ $leave->end_date }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">Type</td>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">{{ $leave->leave_type == 1 ? 'Full Day' : 'Hourly' }}</td>
                                </tr>
                                @if($leave->leave_type == 2)
                                <tr>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">Hours</td>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">{{ $leave->hours }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">Reason</td>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">{{ $leave->reason }}</td>
                                </tr>
                            </table>

                            <p style="margin:0 0 8px;">You can log in to the portal for more details.</p>
                            <p style="margin:24px 0 0; color:#6b7280; font-size:13px;">This is an automated message, please do not reply.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
