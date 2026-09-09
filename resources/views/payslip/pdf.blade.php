<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .container {
            width: 100%;
            padding: 10px;
        }

        /* HEADER */
        .header {
            width: 100%;
            margin-bottom: 20px;
        }

        .company {
            float: left;
            width: 70%;
        }

        .company h2 {
            margin: 0;
            font-size: 20px;
        }

        .company p {
            margin: 3px 0;
            font-size: 11px;
        }

        .net-pay-box {
            float: right;
            width: 25%;
            text-align: center;
            border: 2px dashed #7ad77a;
            border-radius: 10px;
            padding: 10px;
            background-color: #f7fff7;
            font:#a2a9a1;
        }

        .clearfix {
            clear: both;
        }

        .title {
            text-align: center;
            font-size: 16px;
            margin: 20px 0;
            font:#f0f0f0;
        }

        .salary-title {
            padding-bottom: 20px;
            border-bottom: 1px solid #d5d5d5;
            border-top: 1px solid #d5d5d5;
            padding: 15px;
        }
        

        /* INFO TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        .info td {
            padding: 6px;
            font-size: 12px;
        }

        .info td.label {
            width: 25%;
            font-weight: bold;
        }

        /* EARNINGS & DEDUCTIONS */
        .box {
            width: 48%;
            float: left;
        }

        .box.right {
            float: right;
        }

        .box table th {
            background: #f2f2f2;
            padding: 8px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .box table td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        .total-row {
            font-weight: bold;
            background: #fafafa;
        }

        /* NET PAY */
        .net-total {
            margin-top: 20px;
            border: 2px dashed #7ad77a;
            border-radius: 5px;
            padding: 12px;
            text-align: center;
            font-size: 14px;
            padding: 10px;
            background-color: #f7fff7;
            font:#a2a9a1;
        }

        /* FOOTER */
        .footer {
            margin-top: 40px;
            font-size: 11px;
        }

        .sign {
            margin-top: 40px;
        }

        .sign div {
            width: 45%;
            float: left;
        }

        .sign div.right {
            float: right;
            text-align: right;
        }
       .logo {
            max-width: 150px;
            height: auto;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div class="company">
            <img src="{{ public_path('assets/images/vtbit-logo.jpg') }}" class="logo">
            <p>Digital Velly, 2044-45, Silver Business Point, VIP Cir, Mota Varachha</p>
            <p> Surat, Gujarat 394105</p>
        </div>

        <div class="net-pay-box">
            Net Payable<br>
            ₹ {{ number_format($payslip->net_salary, 2) }}
        </div>
        <div class="clearfix"></div>
    </div>

    <!-- TITLE -->
    <div class="title salary-title">
        Salary Slip – {{ \Carbon\Carbon::createFromFormat('Y-m', $payslip->month)->format('F Y') }}
    </div>

    <!-- EMPLOYEE INFO -->
    <table class="info">
    

        <tr>
            <td class="label">Employee Name</td>
            <td>{{ $payslip->employee->name }}</td>

            <td class="label">Working Days</td>
            <td>{{ $payslip->working_days }}</td>
        </tr>
        <tr>
            <td class="label">Email</td>
            <td>{{ $payslip->employee->email }}</td>

            <td class="label">Holiday Days</td>
            <td>{{ $payslip->holidays }}</td>
        </tr>
        <tr>
            <td class="label">Leave Days</td>
            <td>{{ $payslip->leave_days }}</td>

            <td class="label">Leave Hours</td>
            <td>{{ $payslip->leave_hours }}</td>
        </tr>
      
    </table>

    <br>

    <!-- EARNINGS -->
    <div class="box">
        <table>
            <tr>
                <th>Earnings</th>
                <th class="right">Amount (₹)</th>
            </tr>
            <tr>
                <td>Basic Salary</td>
                <td class="right">{{ number_format($payslip->monthly_salary, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>Total Earnings</td>
                <td class="right">{{ number_format($payslip->monthly_salary, 2) }}</td>
            </tr>
        </table>
    </div>

    <!-- DEDUCTIONS -->
    <div class="box right">
        <table>
            <tr>
                <th>Deductions</th>
                <th class="right">Amount (₹)</th>
            </tr>
            <tr>
                <td>Leave Deduction</td>
                <td class="right">{{ number_format($payslip->deduction_amount, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>Total Deduction</td>
                <td class="right">{{ number_format($payslip->deduction_amount, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="clearfix"></div>

    <!-- NET PAY -->
    <div class="net-total">
        Total Net Payable: ₹ {{ number_format($payslip->net_salary, 2) }}<br>
        <small>( {{ \NumberToWords::convert(intval($payslip->net_salary)) }} )</small>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>Salary: ₹ {{ number_format($payslip->monthly_salary, 2) }} (₹ {{ number_format($payslip->per_day_salary, 2) }} per day)</p>
        <p>This is a system-generated payslip, hence signature is not required.</p>
    </div>

    <!-- SIGNATURES -->
    <div class="sign">
        <div>Authorised By</div>
        <div class="right">Employee Signature</div>
        <div class="clearfix"></div>
    </div>

</div>
</body>
</html>
