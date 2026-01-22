@extends('layouts.main')

@section('page-title', '')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Edit Payslip - {{ $payslip->employee->name }} ({{ $payslip->month }})</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('payslips.update', $payslip->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Monthly Salary</label>
                            <input type="number" step="0.01" name="monthly_salary" class="form-control salary-input" 
                                   value="{{ $payslip->monthly_salary }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Working Days</label>
                            <input type="number" name="working_days" class="form-control salary-input" 
                                   value="{{ $payslip->working_days }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Leave Days</label>
                            <input type="number" name="leave_days" class="form-control salary-input" 
                                   value="{{ $payslip->leave_days }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Leave Hours</label>
                            <input type="number" step="0.01" name="leave_hours" class="form-control salary-input" 
                                   value="{{ $payslip->leave_hours }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Per Day Salary</label>
                            <input type="text" class="form-control" id="per_day_salary" 
                                   value="{{ $payslip->per_day_salary }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Per Hour Salary</label>
                            <input type="text" class="form-control" id="per_hour_salary" 
                                   value="{{ $payslip->per_hour_salary }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Deduction Amount</label>
                            <input type="text" class="form-control" id="deduction_amount" 
                                   value="{{ $payslip->deduction_amount }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Net Salary</label>
                            <input type="text" class="form-control" id="net_salary" 
                                   value="{{ $payslip->net_salary }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('payslips.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Update Payslip
                    </button>
                </div>
                
            </form>
        </div>
    </div>
</div>
@endsection



@push('scripts')
<script>
document.addEventListener('input', function (e) {
    if (!e.target.classList.contains('salary-input')) return;

    const monthlySalary = parseFloat(document.querySelector('[name="monthly_salary"]').value) || 0;
    const workingDays = parseFloat(document.querySelector('[name="working_days"]').value) || 0;
    const leaveDays = parseFloat(document.querySelector('[name="leave_days"]').value) || 0;
    const leaveHours = parseFloat(document.querySelector('[name="leave_hours"]').value) || 0;

    if (workingDays <= 0) return;

    const perDaySalary = monthlySalary / workingDays;
    const perHourSalary = perDaySalary / 8;
    const deduction = (leaveDays * perDaySalary) + (leaveHours * perHourSalary);
    const netSalary = Math.max(0, monthlySalary - deduction);

    document.getElementById('per_day_salary').value = perDaySalary.toFixed(2);
    document.getElementById('per_hour_salary').value = perHourSalary.toFixed(2);
    document.getElementById('deduction_amount').value = deduction.toFixed(2);
    document.getElementById('net_salary').value = netSalary.toFixed(2);
});
</script>
@endpush