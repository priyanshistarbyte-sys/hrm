<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip Generated</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f5f7; font-family:Arial, Helvetica, sans-serif; color:#333;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f5f7; padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:8px; overflow:hidden;">
                    <tr>
                        <td style="background-color:#2563eb; padding:20px 32px; color:#ffffff; font-size:20px; font-weight:bold;">
                            Payslip Generated
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px;">Dear {{ $payslip->employee->name ?? 'Employee' }},</p>

                            <p style="margin:0 0 16px;">
                                Your payslip for <strong>{{ $payslip->month }}</strong> has been generated.
                                Here is a summary:
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; margin:8px 0 24px;">
                                <tr>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">Month</td>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">{{ $payslip->month }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">Monthly Salary</td>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">₹ {{ number_format($payslip->monthly_salary, 2) }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">Working Days</td>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">{{ $payslip->working_days }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">Leave Days</td>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">{{ $payslip->leave_days }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">Deduction</td>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb;">₹ {{ number_format($payslip->deduction_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb; font-weight:bold;">Net Salary</td>
                                    <td style="padding:8px 12px; border:1px solid #e5e7eb; font-weight:bold;">₹ {{ number_format($payslip->net_salary, 2) }}</td>
                                </tr>
                            </table>

                            <p style="margin:0 0 8px;">You can log in to the portal to view or download the full payslip.</p>
                            <p style="margin:24px 0 0; color:#6b7280; font-size:13px;">This is an automated message, please do not reply.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
