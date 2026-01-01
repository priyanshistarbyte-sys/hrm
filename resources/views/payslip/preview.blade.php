<form action="{{ route('payslips.store') }}" method="POST">
@csrf
<input type="hidden" name="month" value="{{ $month }}">

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Employee</th>
            <th>Monthly Salary</th>
            <th>Working Days</th>
            <th>Total Hours</th>
            <th>Per Hour Salary</th>
            <th>Holidays</th>
            <th>Leave Days</th>
            <th>Leave Hours</th>
            <th>Deduction</th>
            <th>Net Salary</th>
        </tr>
    </thead>
    <tbody>
        @foreach($previewData as $i => $row)
        <tr>
            <input type="hidden" name="rows[{{ $i }}][employee_id]" value="{{ $row['employee_id'] }}">

            <td>{{ $row['name'] }}</td>

            <td><input class="form-control" name="rows[{{ $i }}][monthly_salary]" value="{{ $row['monthly_salary'] }}"></td>
            <td><input class="form-control" name="rows[{{ $i }}][working_days]" value="{{ $row['working_days'] }}"></td>
            <td><input class="form-control" name="rows[{{ $i }}][total_hours]" value="{{ $row['total_hours'] }}"></td>
            <td><input class="form-control" name="rows[{{ $i }}][per_hour_salary]" value="{{ $row['per_hour_salary'] }}"></td>
            <td><input class="form-control" name="rows[{{ $i }}][holidays]" value="{{ $row['holidays'] }}"></td>
            <td><input class="form-control" name="rows[{{ $i }}][leave_days]" value="{{ $row['leave_days'] }}"></td>
            <td><input class="form-control" name="rows[{{ $i }}][leave_hours]" value="{{ $row['leave_hours'] }}"></td>
            <td><input class="form-control" name="rows[{{ $i }}][deduction]" value="{{ $row['deduction'] }}"></td>
            <td><input class="form-control" name="rows[{{ $i }}][net_salary]" value="{{ $row['net_salary'] }}"></td>
        </tr>
        @endforeach
    </tbody>
</table>

<button class="btn btn-success">Save Payslips</button>
</form>
